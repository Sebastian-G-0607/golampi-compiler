<?php

require_once __DIR__ . '/Registers.php';
require_once __DIR__ . '/Utils.php';
require_once __DIR__ . '/Standard.php';


class StackObject
{
    const TYPE_INT = 'Int';
    const TYPE_FLOAT = 'Float';
    const TYPE_STRING = 'String';
    const TYPE_BOOL = 'Bool';
    const TYPE_RUNE = 'Rune';
    const TYPE_ARRAY = 'Array';
    const TYPE_VOID = 'Void';
    const TYPE_UNDEFINED = 'Undefined';

    public string $type;
    public int $length;
    public int $depth;
    public ?string $id;
    public ?array $dimensions;
    public int $offset;

    public function __construct(string $type, int $length, int $depth, ?string $id = null, ?array $dimensions = null, int $offset = 0)
    {
        $this->type = $type;
        $this->length = $length;
        $this->depth = $depth;
        $this->id = $id;
        $this->dimensions = $dimensions;
        $this->offset = $offset;
    }
}

class ArmGenerator
{
    private array $instructions = [];

    private array $funcInstructions = [];

    private StandardLibrary $stdLib;

    private array $stack = [];

    private int $depth = 0;

    private int $labelCounter = 0;

    public function __construct()
    {
        $this->stdLib = new StandardLibrary();
    }

    public function currentDepth(): int
    {
        return $this->depth;
    }

    public function useFunction(string $function): void
    {
        $this->stdLib->use($function);
    }

    public function pushObject(StackObject $obj): void
    {
        $this->stack[] = $obj;
    }

    public function commentStack(): void
    {
        $stackString = 'Stack: ';
        foreach ($this->stack as $obj) {
            $stackString .= "[{$obj->type}, {$obj->depth}, {$obj->id}] ";
        }

        $this->comment($stackString);
    }
    
    public function getInstructions(): array
    {
        return $this->instructions;
    }

    public function setInstructions(array $instructions): void
    {
        $this->instructions = $instructions;
    }

    public function addFunctionInstructions(string $instruction): void
    {
        $this->funcInstructions[] = $instruction;
    }

    public function getFrameLocal(int $index): StackObject
    {
        $locals = array_values(array_filter(
            $this->stack,
            fn (StackObject $o): bool => $o->type === 'Undefined'
        ));

        if (!isset($locals[$index])) {
            throw new \OutOfBoundsException("Frame local index {$index} out of range");
        }

        return $locals[$index];
    }

    public function pushConstant(StackObject $obj, mixed $value): void
    {
        switch ($obj->type) {
            case StackObject::TYPE_INT:
                $this->mov(Register::X0, (int) $value);
                $this->push(Register::X0);
                break;

            case StackObject::TYPE_FLOAT:
                $floatBits = unpack('V', pack('f', (float) $value))[1];     // representación en 32 bits del float

                $lo = $floatBits & 0xFFFF;                                  // parte baja de los bits - primeros 16 bits
                $hi = ($floatBits >> 16) & 0xFFFF;                          // parte alta de los bits - últimos 16 bits

                $this->instructions[] = "MOVZ W0, #{$lo}";                  // cargar parte baja de los bits en la parte baja de W0
                                                                            // MOVZ guarda 16 bits en un registro y rellena con ceros todo lo demás.

                $this->instructions[] = "MOVK W0, #{$hi}, LSL #16";         // cargar parte alta de los bits en la parte alta de W0, sin modificar la parte baja
                                                                            // MOVK guarda 16 bits en un registro en la posición indicada por el shift, sin modificar los bits que ya están en el registro.
                                                                            // LSL #16 indica que los bits se deben colocar a partir del bit 16
                                                                            // [ 31 ... 16 | 15 ... 0 ] bits del registro W0

                $this->instructions[] = "FMOV S0, W0";                      // mover los bits de W0 a S0, interpretándolos como un float

                // Guardamos S0 en la pila virtual del compilador.
                $this->push(Register::S0);
                break;

            case StackObject::TYPE_STRING:
                $stringArray = Utils::stringTo1ByteArray((string) $value);

                $this->push(Register::HP);
                for ($i = 0; $i < count($stringArray); $i++) {
                    $charCode = $stringArray[$i];
                    $char = chr($charCode);

                    $this->comment("Pushing char {$charCode} to heap - ({$char})");

                    $this->mov(Register::W0, $charCode);
                    $this->strb(Register::W0, Register::HP);
                    $this->mov(Register::X0, 1);
                    $this->add(Register::HP, Register::HP, Register::X0);   // sumar 1 byte al heap pointer
                    $this->stdLib->use("concat_string");
                }
                break;
            
            case StackObject::TYPE_RUNE:
                $this->mov(Register::X0, (int) $value);
                $this->push(Register::X0);
                break;

            case StackObject::TYPE_BOOL:
                $this->mov(Register::X0, $value ? 1 : 0);
                $this->push(Register::X0);
                break;
            
            case StackObject::TYPE_ARRAY:
                $array = $value;
                $arrayLength = count($array);
                
                $obj->length = $arrayLength * 16;   // cada elemento del array ocupa 16 bytes en la pila virtual

                $element = $array[0];
                
                // guardar el primer elemento en el stack y nombrarlo
                if (is_int($element)) {
                    $elementObj = $this->intObject();
                    $this->pushConstant($elementObj, $element);
                    $this->tagObject($obj->id);
                    $this->setTopArrayDimensions($obj->dimensions);

                    // recorrer el resto de elementos del array y guardarlos en el stack
                    for ($i = 1; $i < count($array); $i++) {
                        $element = $array[$i];
                        $elementObj = $this->intObject();
                        $this->pushConstant($elementObj, $element);
                    }
                    return;

                } elseif (is_float($element)) {
                    $elementObj = $this->floatObject();
                    $this->pushConstant($elementObj, $element);
                    $this->tagObject($obj->id);
                    $this->setTopArrayDimensions($obj->dimensions);

                    // recorrer el resto de elementos del array y guardarlos en el stack
                    for ($i = 1; $i < count($array); $i++) {
                        $element = $array[$i];
                        $elementObj = $this->floatObject();
                        $this->pushConstant($elementObj, $element);
                    }
                    return;

                } elseif (is_string($element)) {
                    $elementObj = $this->stringObject();
                    $this->pushConstant($elementObj, $element);
                    $this->tagObject($obj->id);
                    $this->setTopArrayDimensions($obj->dimensions);

                    // recorrer el resto de elementos del array y guardarlos en el stack
                    for ($i = 1; $i < count($array); $i++) {
                        $element = $array[$i];
                        $elementObj = $this->stringObject();
                        $this->pushConstant($elementObj, $element);
                    }
                    return;

                } elseif (is_bool($element)) {
                    $elementObj = $this->boolObject();
                    $this->pushConstant($elementObj, $element);
                    $this->tagObject($obj->id);
                    $this->setTopArrayDimensions($obj->dimensions);

                    // recorrer el resto de elementos del array y guardarlos en el stack
                    for ($i = 1; $i < count($array); $i++) {
                        $element = $array[$i];
                        $elementObj = $this->boolObject();
                        $this->pushConstant($elementObj, $element);
                    }
                    return;

                } else {
                    throw new \Exception("Unsupported array element type: " . gettype($element));
                }
        }

        $this->pushObject($obj);
    }

    public function popObject(string $rd): StackObject
    {
        $obj = end($this->stack);
        array_pop($this->stack);

        $this->pop($rd);

        return $obj;
    }

    public function popVirtualObject(): void
    {
        array_pop($this->stack);
        return;
    }

    public function topObject(): StackObject
    {
        return end($this->stack);
    }

    public function intObject(): StackObject
    {
        return new StackObject(StackObject::TYPE_INT, 16, $this->depth);
    }

    public function floatObject(): StackObject
    {
        return new StackObject(StackObject::TYPE_FLOAT, 16, $this->depth);
    }

    public function stringObject(): StackObject
    {
        return new StackObject(StackObject::TYPE_STRING, 16, $this->depth);
    }

    public function runeObject(): StackObject
    {
        return new StackObject(StackObject::TYPE_RUNE, 16, $this->depth);
    }

    public function boolObject(): StackObject
    {
        return new StackObject(StackObject::TYPE_BOOL, 16, $this->depth);
    }

    public function arrayObject(): StackObject
    {
        return new StackObject(StackObject::TYPE_ARRAY, 16, $this->depth);
    }

    public function cloneObject(StackObject $obj): StackObject
    {
        return new StackObject($obj->type, $obj->length, $obj->depth, $obj->id, $obj->dimensions);
    }

    private function setTopArrayDimensions(?array $dimensions): void
    {
        $top = end($this->stack);
        if ($top instanceof StackObject) {
            $top->dimensions = $dimensions;
        }
    }

    public function newScope(): void
    {
        $this->depth++;
    }

    public function endScope(): int
    {
        $byteOffset = 0;

        for ($i = count($this->stack) - 1; $i >= 0; $i--) {
            if ($this->stack[$i]->depth === $this->depth) {
                $byteOffset += $this->stack[$i]->length;
                array_splice($this->stack, $i, 1);
            } else {
                break;
            }
        }

        $this->depth--;
        return $byteOffset;
    }

    public function tagObject(string $id): void
    {
        $last = end($this->stack);
        $last->id = $id;
    }

    public function getObject(string $id): array
    {
        $byteOffset = 0;

        for ($i = count($this->stack) - 1; $i >= 0; $i--) {
            if ($this->stack[$i]->id === $id) {
                return [$byteOffset, $this->stack[$i]];
            }

            $byteOffset += $this->stack[$i]->length;
        }

        echo $this->__toString() . "\n";
        throw new \Exception("Object {$id} not found in stack");
    }

    public function endInstruction(): void
    {
        $this->instructions[] = "";
    }

    public function add(string $rd, string $rs1, string $rs2): void
    {
        $this->instructions[] = "ADD {$rd}, {$rs1}, {$rs2}";
    }

    public function sub(string $rd, string $rs1, string $rs2): void
    {
        $this->instructions[] = "SUB {$rd}, {$rs1}, {$rs2}";
    }

    public function mul(string $rd, string $rs1, string $rs2): void
    {
        $this->instructions[] = "MUL {$rd}, {$rs1}, {$rs2}";
    }

    public function sdiv(string $rd, string $rs1, string $rs2): void
    {
        $this->instructions[] = "SDIV {$rd}, {$rs1}, {$rs2}";
    }

    public function udiv(string $rd, string $rs1, string $rs2): void
    {
        $this->instructions[] = "UDIV {$rd}, {$rs1}, {$rs2}";
    }

    public function msub(string $rd, string $rn, string $rm, string $ra): void
    {
        // rd = ra - rn * rm
        $this->instructions[] = "MSUB {$rd}, {$rn}, {$rm}, {$ra}";
    }

    public function mod(string $rd, string $rs1, string $rs2, string $tmp = Register::X2): void
    {
        // rd = rs1 % rs2
        // tmp = rs1 / rs2
        // rd  = rs1 - tmp * rs2
        $this->sdiv($tmp, $rs1, $rs2);
        $this->msub($rd, $tmp, $rs2, $rs1);
    }

    public function and(string $rd, string $rs1, string $rs2): void
    {
        $this->instructions[] = "AND {$rd}, {$rs1}, {$rs2}";
    }

    public function or(string $rd, string $rs1, string $rs2): void
    {
        $this->instructions[] = "ORR {$rd}, {$rs1}, {$rs2}";
    }

    public function addi(string $rd, string $rs1, int $imm): void
    {
        $this->instructions[] = "ADDI {$rd}, {$rs1}, #{$imm}";
    }

    public function str(string $rs1, string $rs2, int $offset = 0): void
    {
        $this->instructions[] = "STR {$rs1}, [{$rs2}, #{$offset}]";
    }

    public function strb(string $rs1, string $rs2): void
    {
        $this->instructions[] = "STRB {$rs1}, [{$rs2}]";
    }

    public function ldr(string $rd, string $rs1, int $offset = 0): void
    {
        $this->instructions[] = "LDR {$rd}, [{$rs1}, #{$offset}]";
    }

    public function adr(string $rd, string $label): void
    {
        $this->instructions[] = "ADR {$rd}, {$label}";
    }

    public function mov(string $rd, string|int $value): void
    {
        if (is_int($value)) {
            $this->instructions[] = "MOV {$rd}, #{$value}";
        } else if (is_string($value)) {
            $this->instructions[] = "MOV {$rd}, {$value}";
        } else {
            throw new \Exception("Invalid value type for MOV instruction");
        }
    }

    public function eor(string $rd, string $rs1, string $rs2): void
    {
        $this->instructions[] = "EOR {$rd}, {$rs1}, {$rs2}";
    }

    public function push(string $rs): void
    {
        $this->instructions[] = "STR {$rs}, [SP, #-16]!";
    }

    public function pop(string $rd): void
    {
        $this->instructions[] = "LDR {$rd}, [SP], #16";
    }

    public function svc(): void
    {
        $this->instructions[] = "SVC #0";
    }

    public function scvtf(string $rd, string $rs): void
    {
        $this->instructions[] = "SCVTF {$rd}, {$rs}";   // convierte rs a float y lo guarda en rd
    }

    public function fmov(string $rd, string $rs): void
    {
        $this->instructions[] = "FMOV {$rd}, {$rs}";
    }

    public function fadd(string $rd, string $rs1, string $rs2): void
    {
        $this->instructions[] = "FADD {$rd}, {$rs1}, {$rs2}";
    }

    public function fsub(string $rd, string $rs1, string $rs2): void
    {
        $this->instructions[] = "FSUB {$rd}, {$rs1}, {$rs2}";
    }

    public function fmul(string $rd, string $rs1, string $rs2): void
    {
        $this->instructions[] = "FMUL {$rd}, {$rs1}, {$rs2}";
    }

    public function fdiv(string $rd, string $rs1, string $rs2): void
    {
        $this->instructions[] = "FDIV {$rd}, {$rs1}, {$rs2}";
    }

    public function b(string $label): void
    {
        $this->instructions[] = "B {$label}";
    }

    public function br(string $rs): void
    {
        $this->instructions[] = "BR {$rs}";
    }

    public function bl(string $label): void
    {
        $this->instructions[] = "BL {$label}";
    }

    public function cbz(string $rs, string $label): void
    {
        $this->instructions[] = "CBZ {$rs}, {$label}";
    }

    public function cbnz(string $rs, string $label): void
    {
        $this->instructions[] = "CBNZ {$rs}, {$label}";
    }

    public function cmp(string $rs1, string $rs2): void
    {
        $this->instructions[] = "CMP {$rs1}, {$rs2}";
    }

    public function fcmp(string $rs1, string $rs2): void
    {
        $this->instructions[] = "FCMP {$rs1}, {$rs2}";
    }

    public function beq(string $label): void
    {
        $this->instructions[] = "BEQ {$label}";
    }

    public function bne(string $label): void
    {
        $this->instructions[] = "BNE {$label}";
    }

    public function bgt(string $label): void
    {
        $this->instructions[] = "BGT {$label}";
    }

    public function blt(string $label): void
    {
        $this->instructions[] = "BLT {$label}";
    }

    public function bge(string $label): void
    {
        $this->instructions[] = "BGE {$label}";
    }

    public function ble(string $label): void
    {
        $this->instructions[] = "BLE {$label}";
    }

    public function ret(): void
    {
        $this->instructions[] = "RET";
    }

    public function getLabel(): string
    {
        return 'L' . $this->labelCounter++;
    }

    public function setLabel(string $label): void
    {
        $this->instructions[] = "{$label}:";
    }

    public function retWithRegister(string $rs): void
    {
        $this->instructions[] = "RET {$rs}";
    }

    public function endProgram(): void
    {
        $this->mov(Register::X0, 0);
        $this->mov(Register::X8, 93); // syscall number for exit
        $this->svc();                 // make syscall
    }

    public function printInteger(string $rs): void
    {
        $this->stdLib->use('print_integer');
        $this->mov(Register::X0, $rs);
        $this->bl("print_integer");
    }

    public function printString(string $rs): void
    {
        $this->stdLib->use('print_string');
        $this->mov(Register::X0, $rs);
        $this->bl("print_string");
    }

    public function printFloat(): void
    {
        $this->stdLib->use('print_integer');
        $this->stdLib->use('print_float');
        $this->bl("print_float");
    }
    
    public function printBool(string $rs): void
    {
        $this->stdLib->use('print_bool');
        $this->bl("print_bool");
    }

    public function comment(string $comment): void
    {
        $this->instructions[] = "// {$comment}";
    }

    public function whiteSpace(): void
    {
        $this->mov(Register::X0, 1);
        $this->adr((Register::X1), 'whitespace');
        $this->mov(Register::X2, 1);
        $this->mov(Register::X8, 64);
        $this->svc();
    }

    public function newLine(): void
    {
        $this->mov(Register::X0, 1);
        $this->adr((Register::X1), 'newline');
        $this->mov(Register::X2, 1);
        $this->mov(Register::X8, 64);
        $this->svc();
    }

    public function __toString(): string
    {
        $sb = '';
        $sb .= ".data\n";
        $sb .= "heap: .space 4096\n";
        $sb .= "newline: .ascii \"\\n\"\n";
        $sb .= "whitespace: .ascii \" \"\n";
        $sb .= ".text\n";
        $sb .= ".global _start\n";
        $sb .= "_start:\n";
        $sb .= "    adr x10, heap\n\n";

        $this->endProgram();
        foreach ($this->instructions as $instruction) {
            $sb .= $instruction . "\n";
        }

        $sb .= "\n// Function definitions\n";
        foreach ($this->funcInstructions as $instruction) {
            $sb .= $instruction . "\n";
        }

        $sb .= "\n// Standard Library\n";
        $sb .= $this->stdLib->getFunctionDefinitions();

        return $sb;
    }
}
