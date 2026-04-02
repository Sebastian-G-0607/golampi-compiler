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
    const TYPE_STRUCT = 'Rune';
    const TYPE_ARRAY = 'Array';

    public string $type;
    public int $length;
    public int $depth;
    public ?string $id;

    public function __construct(string $type, int $length, int $depth, ?string $id = null)
    {
        $this->type = $type;
        $this->length = $length;
        $this->depth = $depth;
        $this->id = $id;
    }
}

class ArmGenerator
{
    private array $instructions = [];

    private StandardLibrary $stdLib;

    private array $stack = [];

    private int $depth = 0;

    private int $labelCounter = 0;

    public function __construct()
    {
        $this->stdLib = new StandardLibrary();
    }

    /* --- STACK OPERATIONS --- */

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

    public function pushConstant(StackObject $obj, mixed $value): void
    {
        switch ($obj->type) {
            case StackObject::TYPE_INT:
                $this->mov(Register::X0, (int) $value);
                $this->push(Register::X0);
                break;

            case StackObject::TYPE_FLOAT:
                $floatBits = unpack('q', pack('d', (float) $value))[1];

                $floatParts = [];
                for ($i = 0; $i < 4; $i++) {
                    $floatParts[$i] = ($floatBits >> ($i * 16)) & 0xFFFF;
                }

                $this->instructions[] = "MOVZ X0, #{$floatParts[0]}, LSL #0";
                for ($i = 1; $i < 4; $i++) {
                    $lsl = $i * 16;
                    $this->instructions[] = "MOVK X0, #{$floatParts[$i]}, LSL #{$lsl}";
                }

                $this->push(Register::X0);
                break;

            case StackObject::TYPE_STRING:
                $stringArray = Utils::stringTo1ByteArray((string) $value);

                $this->push(Register::HP);
                for ($i = 0; $i < count($stringArray); $i++) {
                    $charCode = $stringArray[$i];
                    $char = chr($charCode);

                    $this->comment("Pushing char {$charCode} to heap - ({$char})");

                    $this->mov('w0', $charCode);
                    $this->strb('w0', Register::HP);
                    $this->mov(Register::X0, 1);
                    $this->add(Register::HP, Register::HP, Register::X0);
                }
                break;

            case StackObject::TYPE_BOOL:
                $this->mov(Register::X0, $value ? 1 : 0);
                $this->push(Register::X0);
                break;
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

    public function topObject(): StackObject
    {
        return end($this->stack);
    }

    public function intObject(): StackObject
    {
        return new StackObject(StackObject::TYPE_INT, 8, $this->depth);
    }

    public function floatObject(): StackObject
    {
        return new StackObject(StackObject::TYPE_FLOAT, 8, $this->depth);
    }

    public function stringObject(): StackObject
    {
        return new StackObject(StackObject::TYPE_STRING, 8, $this->depth);
    }

    public function boolObject(): StackObject
    {
        return new StackObject(StackObject::TYPE_BOOL, 8, $this->depth);
    }

    public function cloneObject(StackObject $obj): StackObject
    {
        return new StackObject($obj->type, $obj->length, $obj->depth, $obj->id);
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

    /**
     * @return array{0: int, 1: StackObject}
     */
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

    /* ---- */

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

    public function div(string $rd, string $rs1, string $rs2): void
    {
        $this->instructions[] = "DIV {$rd}, {$rs1}, {$rs2}";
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

    public function mov(string $rd, int $imm): void
    {
        $this->instructions[] = "MOV {$rd}, #{$imm}";
    }

    public function push(string $rs): void
    {
        $this->instructions[] = "STR {$rs}, [SP, #-8]!";
    }

    public function pop(string $rd): void
    {
        $this->instructions[] = "LDR {$rd}, [SP], #8";
    }

    public function svc(): void
    {
        $this->instructions[] = "SVC #0";
    }

    public function scvtf(string $rd, string $rs): void
    {
        $this->instructions[] = "SCVTF {$rd}, {$rs}";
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
        $this->svc(); // make syscall
    }

    public function printInteger(string $rs): void
    {
        $this->stdLib->use('print_integer');
        $this->instructions[] = "MOV X0, {$rs}";
        $this->instructions[] = "BL print_integer";
        $this->newLine();
    }

    public function printString(string $rs): void
    {
        $this->stdLib->use('print_string');
        $this->instructions[] = "MOV X0, {$rs}";
        $this->instructions[] = "BL print_string";
        $this->newLine();
    }

    public function printFloat(): void
    {
        $this->stdLib->use('print_integer');
        $this->stdLib->use('print_double');
        $this->instructions[] = "BL print_double";
        $this->newLine();
    }

    public function comment(string $comment): void
    {
        $this->instructions[] = "// {$comment}";
    }

    public function newLine(): void
    {
        $this->mov(Register::X0, 1);
        $this->instructions[] = "ADR x1, newline";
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
        $sb .= ".text\n";
        $sb .= ".global _start\n";
        $sb .= "_start:\n";
        $sb .= "    adr x10, heap\n";

        $this->endProgram();
        foreach ($this->instructions as $instruction) {
            $sb .= $instruction . "\n";
        }

        $sb .= "\n\n\n// Standard Library\n";
        $sb .= $this->stdLib->getFunctionDefinitions();

        return $sb;
    }
}
