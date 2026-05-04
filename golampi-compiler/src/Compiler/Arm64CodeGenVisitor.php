<?php

require_once __DIR__ . '/FrameVisitor.php';

use Context\ArrayAccessContext;
use Context\ArrayTypeAltContext;
use Context\NotContext;
use Context\PrimitiveTypeContext;
use Context\TypeContext;
use Context\AssignContext;
use Context\FuncDclContext;
use Context\ExpListContext;
use Context\ExprContext;
use Context\IntContext;
use Context\VarDclContext;
use Context\ShortVarDclContext;
use Context\BlockStmtContext;
use Context\ConstDclContext;
use Context\IfStmtContext;
use Context\SwitchStmtContext;
use Context\ForStmtContext;
use Context\WhileStmtContext;
use Context\InfiniteForStmtContext;
use Context\ContinueStmtContext;
use Context\ReturnStmtContext;
use Context\BreakStmtContext;
use Context\ArrayExprContext;
use Context\ArrayLiteralExprContext;
use Context\AddSubContext;
use Context\MulDivModContext;
use Context\ExprStmtContext;
use Context\RelationalContext;
use Context\EqualityContext;
use Context\AndContext;
use Context\OrContext;
use Context\ParensContext;
use Context\FloatContext;
use Context\BoolContext;
use Context\StringContext;
use Context\RuneContext;
use Context\PrintlnStmtContext;
use Context\IdContext;
use Context\CalleeContext;
use Context\ArgListContext;
use Context\RefArgContext;
use Context\ValArgContext;
use Context\FuncCallContext;
use Context\ArrayLiteralContext;
use Context\ArrayListContext;
use Context\ValueParamContext;
use Context\RefParamContext;
use Context\PostIncContext;
use Context\PostDecContext;
use Context\RangeForStmtContext;

class FunctionMetadata
{
    public int $FrameSize;
    public array $ReturnTypes;
    public array $ParamByReference;

    public function __construct(int $frameSize, array $returnTypes = [], array $paramByReference = [])
    {
        $this->FrameSize = $frameSize;
        $this->ReturnTypes = $returnTypes;
        $this->ParamByReference = $paramByReference;
    }
}

class Arm64CodeGenVisitor extends GolampiBaseVisitor
{
    public string $output;
    public array $functions = [];
    public ArmGenerator $g;
    private string $continueLabel = "";
    private string $breakLabel = "";
    private string $returnLabel = "";
    private array $declaredFunctions = [];
    private string $insideFunction = "";
    private int $framePointerOffset = 0;
    private int $callerAddressAdjustmentBytes = 0;


    public function __construct(array $functions, public ErrorsTable $errorRepo, string $output = ""){
        $this->functions = $functions;
        $this->output = $output;
        $this->g = new ArmGenerator();
    }

    private function getFunctionSlotAddress(StackObject $varObject, string $targetRegister = Register::X1): void
    {
        $this->g->mov($targetRegister, $varObject->offset * 16);
        $this->g->sub($targetRegister, Register::FP, $targetRegister);
    }

    private function getFunctionValueAddress(StackObject $varObject, string $targetRegister = Register::X1): void
    {
        $this->getFunctionSlotAddress($varObject, $targetRegister);

        if ($varObject->isReference) {
            $this->g->ldr($targetRegister, $targetRegister);
        }
    }

    private function getCallerValueAddressFromOffset(int $dynamicOffset, string $targetRegister = Register::X1): void
    {
        $effectiveOffset = $dynamicOffset + $this->callerAddressAdjustmentBytes;
        $this->g->mov($targetRegister, $effectiveOffset);
        $this->g->add($targetRegister, Register::SP, $targetRegister);
    }
    
    public function executeMain(): void
    {
        // primero se visitan todas las funciones
        foreach ($this->functions as $funcName => $funcCtx) {
            if ($funcName === 'main') {
                continue; // main se ejecuta al final
            }
            $this->visitFuncDcl($funcCtx);
        }

        $mainCtx = $this->functions['main'];

        foreach ($mainCtx->inst() as $inst) {
            $this->visit($inst);
        }
    }

    public function visitInt(IntContext $ctx): void
    {
        $value = $ctx->INT()->getText();
        $this->g->Comment("Integer literal: {$value}");
        
        $intObject = $this->g->intObject();
        $this->g->pushConstant($intObject, intval($value));
        return;
    }

    public function visitString(StringContext $ctx): void
    {
        $text = $ctx->STRING()->getText();
        
        $value = trim($text, '"');

        $this->g->Comment("String literal: {$value}");
        $stringObject = $this->g->stringObject();
        $this->g->pushConstant($stringObject, $value);
        return;
    }

    public function visitRune(RuneContext $ctx): void
    {
        $value = $ctx->RUNE()->getText();
        $this->g->Comment("Rune literal: {$value}");

        // conversión de caracter a su valor entero ascii
        $value = ord(trim($value, "'"));
        
        $runeObject = $this->g->runeObject();
        $this->g->pushConstant($runeObject, $value);
        return;
    }

    public function visitBool(BoolContext $ctx): void
    {
        $value = $ctx->BOOL()->getText() === 'true';
        $this->g->Comment("Boolean literal: " . ($value ? 'true' : 'false'));
        
        $boolObject = $this->g->boolObject();
        $this->g->pushConstant($boolObject, $value);
        return;
    }

    public function visitFloat(FloatContext $ctx): void
    {
        $value = $ctx->FLOAT()->getText();

        $this->g->Comment("Float literal: {$value}");
        $floatObject = $this->g->floatObject();

        $this->g->pushConstant($floatObject, floatval($value));
        return;
    }

    public function visitExprStmt(ExprStmtContext $context): void
    {
        $stackBefore = $this->g->stackSize();
        $this->visit($context->expr());

        // Solo limpiar si la expresión dejó un valor en el stack virtual.
        if ($this->g->stackSize() > $stackBefore) {
            $this->g->popObject(Register::X0);
        }
        return;
    }

    public function visitContinueStmt(ContinueStmtContext $context): void
    {
        $this->g->Comment("Continue statement");
        $this->g->b($this->continueLabel);
        return;
    }

    public function visitBreakStmt(BreakStmtContext $context): void
    {
        $this->g->Comment("Break statement");
        $this->g->b($this->breakLabel);
        return;
    }

    public function visitNot(NotContext $ctx): void
    {
        $this->visit($ctx->expr());
        $this->g->popObject(Register::X0); // obtener valor a negar
        $this->g->eor(Register::X0, Register::X0, 1); // realizar negación lógica (asumiendo que el valor es 0 o 1)

        // push del resultado al stack
        $this->g->push(Register::X0);
        $boolObject = $this->g->boolObject();
        $this->g->pushObject($boolObject);
        return;
    }

    public function visitPrintlnStmt(PrintlnStmtContext $ctx): void
    {
        foreach ($ctx->argList()->arg() as $arg) {
            $this->visit($arg);

            $varType = $this->g->topObject()->type;
            
            // Asignar el registro de destino correcto
            $targetReg = ($varType === StackObject::TYPE_FLOAT) ? Register::S0 : Register::X0;
            
            $var = $this->g->popObject($targetReg);

            $this->g->Comment("Print argument: " . ($var->id ?? 'literal') . " of type " . $var->type);
            
            if ($var->type === StackObject::TYPE_INT) {
                $this->g->printInteger($targetReg);
            } else if ($var->type === StackObject::TYPE_STRING) {
                $this->g->printString($targetReg);
            } else if ($var->type === StackObject::TYPE_FLOAT) {
                $this->g->printFloat();
            } else if ($var->type === StackObject::TYPE_BOOL) {
                $this->g->printBool($targetReg);
            } else if ($var->type === StackObject::TYPE_RUNE) {
                $this->g->printInteger($targetReg);
            } else {
                $this->g->printInteger($targetReg);
            }
            
            $this->g->whiteSpace();
        }

        $this->g->NewLine();
        $this->g->endInstruction();
        return;
    }

    public function visitVarDcl(VarDclContext $context): void
    {
        if (count($context->ID()) === 1){
            $type = $context->type();
            if ($type instanceof ArrayTypeAltContext) {
                $arrayDimensions = $this->extractArrayDimensions($type);

                // si no viene expresion de inicialización, se asigna un array con valores por defecto
                if ($context->expr(0) === null) {
                    $this->defaultValueForType($type, $context->ID(0)->getText());
                    $this->g->endInstruction();
                    return;
                }

                $array = $this->visit($context->expr(0));
                $arrayObject = $this->g->arrayObject();
                $arrayObject->id = $context->ID(0)->getText();
                $arrayObject->dimensions = $arrayDimensions;

                $primitiveStr = $this->getPrimitiveTypeName($type);
                $arrayObject->innerType = $primitiveStr !== null ? match ($primitiveStr) {
                    'int' => StackObject::TYPE_INT,
                    'float' => StackObject::TYPE_FLOAT,
                    'bool' => StackObject::TYPE_BOOL,
                    'string' => StackObject::TYPE_STRING,
                    'rune' => StackObject::TYPE_RUNE,
                    default => StackObject::TYPE_UNDEFINED,
                } : StackObject::TYPE_UNDEFINED;

                $this->g->pushConstant($arrayObject, $array);
                return;
            }

            $varName = $context->ID(0)->getText();
            $this->g->Comment("Declare variable: {$varName}");

            if ($context->expr(0) === null) {
                // si no hay una expresión de inicialización, se asigna un valor por defecto
                $this->defaultValueForType($type, $varName);

                if ($this->insideFunction !== "") {
                    $localObject = $this->g->getFrameLocal($this->framePointerOffset);
                    $valueObject = $this->g->popObject(Register::X0);

                    $this->g->mov(Register::X1, $localObject->offset * 16);
                    $this->g->sub(Register::X1, Register::FP, Register::X1);
                    $this->g->str(Register::X0, Register::X1);

                    $localObject->type = $valueObject->type;
                    $localObject->dimensions = $valueObject->dimensions;
                    $this->framePointerOffset++;
                    return;
                }

                if (!($type instanceof ArrayTypeAltContext)) {
                    $this->g->tagObject($varName);
                }
                $this->g->endInstruction();
                return;
            }

            $this->visit($context->expr(0));

            if ($this->insideFunction !== "") {
                [$_, $localObject] = $this->g->getObject($varName);
                $valueObject = $this->g->popObject(Register::X0);

                $this->g->mov(Register::X1, $localObject->offset * 16);
                $this->g->sub(Register::X1, Register::FP, Register::X1);
                $this->g->str(Register::X0, Register::X1);

                $localObject->type = $valueObject->type;
                $localObject->dimensions = $valueObject->dimensions;
                return;
            }
            $this->g->tagObject($varName);      // nombrar el ultimo elemento de la pila
            $this->g->endInstruction();
        }
        else
        {
            foreach ($context->expr() as $i => $expr) {
                $varName = $context->ID($i)->getText();
                $this->g->Comment("Declare variable: {$varName}");
                $this->visit($expr);

                if ($this->insideFunction !== "") {
                    [$_, $localObject] = $this->g->getObject($varName);
                    $valueObject = $this->g->popObject(Register::X0);

                    $this->g->mov(Register::X1, $localObject->offset * 16);
                    $this->g->sub(Register::X1, Register::FP, Register::X1);
                    $this->g->str(Register::X0, Register::X1);

                    $localObject->type = $valueObject->type;
                    return;
                }
                $this->g->tagObject($varName);
            }
        }
        return;
    }

    public function visitArrayExpr(ArrayExprContext $context): array
    {
        return $this->visit($context->arrayExp());
    }

    public function visitArrayLiteralExpr(ArrayLiteralExprContext $context): array
    {
        $plainArray = [];

        $typeName = $this->getPrimitiveTypeName($context->type());
        if ($typeName === null) {
            return [];
        }

        // obtener el array plano con los valores literales a guardar
        switch($typeName)
        {
            case "string":
                $array = $this->getPlainArray($context->array(), $plainArray, 'string');
                break;
            case "int":
                $array = $this->getPlainArray($context->array(), $plainArray, 'int');
                break;
            case "float":
                $array = $this->getPlainArray($context->array(), $plainArray, 'float');
                break;
            case "bool":
                $array = $this->getPlainArray($context->array(), $plainArray, 'bool');
                break;
            case "rune":
                $array = $this->getPlainArray($context->array(), $plainArray, 'rune');
                break;
        }
        return $array;
    }

    private function getPrimitiveTypeName(?TypeContext $typeContext): ?string
    {
        if ($typeContext === null) {
            return null;
        }

        if (!($typeContext instanceof PrimitiveTypeContext) && !($typeContext instanceof ArrayTypeAltContext)) {
            return null;
        }

        return $typeContext->primitive()?->getText();
    }

    private function extractArrayDimensions(ArrayTypeAltContext $typeContext): ?array
    {
        $dimensions = [];

        foreach ($typeContext->expr() as $dimensionExpr) {
            $rawValue = $dimensionExpr->getText();
            if (!is_numeric($rawValue)) {
                return null;
            }

            $dimensions[] = intval($rawValue);
        }

        return $dimensions;
    }

    private function rowMajorStride(array $dimensions, int $dimensionIndex): int
    {
        $stride = 1;
        for ($i = $dimensionIndex + 1; $i < count($dimensions); $i++) {
            $stride *= $dimensions[$i];
        }

        return $stride;
    }

    private function defaultValueForType(?TypeContext $typeContext, ?string $arrayIdentifier = null): void
    {
        $primitiveType = $this->getPrimitiveTypeName($typeContext);
        if ($primitiveType === null) {
            $this->g->pushConstant($this->g->intObject(), 0);
            return;
        }

        if ($typeContext instanceof ArrayTypeAltContext) {
            $dimensions = $this->extractArrayDimensions($typeContext);
            if ($dimensions === null || count($dimensions) === 0) {
                $this->g->pushConstant($this->g->intObject(), 0);
                return;
            }

            $flatValues = $this->buildDefaultFlatArray($dimensions, $primitiveType);
            $arrayObject = $this->g->arrayObject();
            $arrayObject->id = $arrayIdentifier;
            $arrayObject->dimensions = $dimensions;

            $this->g->pushConstant($arrayObject, $flatValues);
            return;
        }

        switch ($primitiveType) {
            case 'int':
                $this->g->pushConstant($this->g->intObject(), 0);
                return;
            case 'float':
                $this->g->pushConstant($this->g->floatObject(), 0.0);
                return;
            case 'rune':
                $this->g->pushConstant($this->g->runeObject(), ord("\0"));
                return;
            case 'string':
                $this->g->pushConstant($this->g->stringObject(), "");
                return;
            case 'bool':
                $this->g->pushConstant($this->g->boolObject(), false);
                return;
            default:
                $this->g->pushConstant($this->g->intObject(), 0);
                return;
        }
    }

    private function buildDefaultFlatArray(array $dimensions, string $primitiveType): array
    {
        $elements = 1;
        foreach ($dimensions as $dimension) {
            $elements *= $dimension;
        }

        $defaultElement = match ($primitiveType) {
            'int' => 0,
            'float' => 0.0,
            'rune' => ord("\0"),
            'string' => "",
            'bool' => false,
            default => 0,
        };

        return array_fill(0, $elements, $defaultElement);
    }

    // public function visitArrayLiteral(ArrayLiteralContext $context): void
    // {
    //     $plainArray = [];
    //     $exp = $context->getChild(0);
    //     if ($exp instanceof ExpListContext) {
    //         foreach ($exp->expr() as $value){
    //             $text = $value->getText();
    //             $plainArray[] = $text;
    //         }
    //     }
    //     else if ($exp instanceof ArrayListContext) {
    //         foreach ($context->arrayList()->expr() as $expr) {
    //             $this->visit($expr);
    //             $plainArray[] = $this->g->popObject(Register::X0);
    //         }
    //     }
    // }

    public function getPlainArray(ArrayLiteralContext $context, array &$plainArray, string $type): array
    {
        $child = $context->getChild(1);
        if ($child instanceof ExpListContext){
            foreach ($child->expr() as $expr){
                $plainArray[] = $this->parseArrayLiteralValue($expr->getText(), $type);
            }
        }
        else if ($child instanceof ArrayListContext){
            foreach ($child->array() as $array) {
                $this->getPlainArray($array, $plainArray, $type);
            }
        }

        return $plainArray;
    }

    public function visitConstDcl(ConstDclContext $context): void
    {
        $constName = $context->ID()->getText();
        $this->g->Comment("Declare constant: {$constName}");

        $this->visit($context->expr());

        if ($this->insideFunction !== "") {
            [$_, $localObject] = $this->g->getObject($constName);
            $valueObject = $this->g->popObject(Register::X0);

            $this->g->mov(Register::X1, $localObject->offset * 16);
            $this->g->sub(Register::X1, Register::FP, Register::X1);
            $this->g->str(Register::X0, Register::X1);

            $localObject->type = $valueObject->type;
            return;
        }

        $this->g->tagObject($constName);
        $this->g->endInstruction();
        return;
    }
    public function visitShortVarDcl(ShortVarDclContext $context): void
    {
        $ids = $context->ID();
        $ids = is_array($ids) ? $ids : [$ids];
        $numIds = count($ids);

        $exprs = $context->expr();
        $exprs = is_array($exprs) ? $exprs : [$exprs];
        $numExprs = count($exprs);

        $this->g->Comment("Short Variable Declaration (:=)");

        if ($numIds > 1 && $numExprs === 1) {
            $this->visit($exprs[0]); 

            $returnedObjects = [];
            for ($i = 0; $i < $numIds; $i++) {
                $returnedObjects[] = $this->g->popObject(Register::X0);
                
                $regTemp = "x" . (19 + $i);
                $this->g->mov($regTemp, Register::X0);
            }
            
            for ($i = 0; $i < $numIds; $i++) {
                $idIndex = $i; 
                $objIndex = ($numIds - 1) - $i; 
                
                $varName = $ids[$idIndex]->getText();
                $currentObj = $returnedObjects[$objIndex];
                $regTemp = "x" . (19 + $objIndex);

                if ($this->insideFunction !== "") {
                    [$_, $localObject] = $this->g->getObject($varName);
                    
                    $this->g->mov(Register::X1, $localObject->offset * 16);
                    $this->g->sub(Register::X1, Register::FP, Register::X1);
                    $this->g->str($regTemp, Register::X1);

                    $localObject->type = $currentObj->type;
                } else {
                    $this->g->push($regTemp);
                    $this->g->pushObject($currentObj);
                    $this->g->tagObject($varName);
                }
            }
        } 
        else {
            foreach ($exprs as $i => $expr) {
                $varName = $ids[$i]->getText();
                
                if ($expr instanceof ArrayExprContext) {
                    $arrayLiteralCtx = $expr->arrayExp();
                    $typeCtx = $arrayLiteralCtx->type();
                    
                    $arrayDimensions = [];
                    if ($typeCtx instanceof ArrayTypeAltContext) {
                        $arrayDimensions = $this->extractArrayDimensions($typeCtx);
                    }

                    // Se evalúa el arreglo
                    $array = $this->visit($expr);
                    
                    // Configuración del objeto en el stack virtual
                    $arrayObject = $this->g->arrayObject();
                    $arrayObject->id = $varName;
                    $arrayObject->dimensions = $arrayDimensions;

                    $primitiveStr = $this->getPrimitiveTypeName($typeCtx);
                    
                    // se asigna el tipo interno del array dependiendo del tipo primitivo declarado
                    $arrayObject->innerType = $primitiveStr !== null ? match ($primitiveStr) {
                        'int' => StackObject::TYPE_INT,
                        'float' => StackObject::TYPE_FLOAT,
                        'bool' => StackObject::TYPE_BOOL,
                        'string' => StackObject::TYPE_STRING,
                        'rune' => StackObject::TYPE_RUNE,
                        default => StackObject::TYPE_UNDEFINED,
                    } : StackObject::TYPE_UNDEFINED;
                    
                    $this->g->pushConstant($arrayObject, $array);
                    continue;
                }

                $this->visit($expr);

                if ($this->insideFunction !== "") {
                    [$_, $localObject] = $this->g->getObject($varName);
                    $valueObject = $this->g->popObject(Register::X0);

                    $this->g->mov(Register::X1, $localObject->offset * 16);
                    $this->g->sub(Register::X1, Register::FP, Register::X1);
                    $this->g->str(Register::X0, Register::X1);

                    $localObject->type = $valueObject->type;
                } else {
                    $this->g->tagObject($varName);
                }
            }
        }
        $this->g->endInstruction();
    }
    private function parseArrayLiteralValue(string $rawValue, string $type): mixed
    {
        switch ($type) {
            case 'int':
                return intval($rawValue);
            case 'float':
                return floatval($rawValue);
            case 'bool':
                return strtolower($rawValue) === 'true';
            case 'string':
                $unquoted = substr($rawValue, 1, -1);
                return stripcslashes($unquoted);
            case 'rune':
                $unquoted = substr($rawValue, 1, -1);
                $decoded = stripcslashes($unquoted);
                return isset($decoded[0]) ? ord($decoded[0]) : 0;
            default:
                return $rawValue;
        }
    }

    public function visitAssign(AssignContext $context): void
    {
        $lhsContext = $context->expr(0);
        $asgnOp = $context->asgnOp()->getText();

        $this->g->Comment("Assignment");

        $this->visit($context->expr(1));
        
        // Obtener el registro adecuado dependiendo si es Float o Int/String/Bool
        $lastValueType = $this->g->topObject()->type;
        $rhsRegister = ($lastValueType === StackObject::TYPE_FLOAT) ? Register::S0 : Register::X0;
        
        // Extraer el valor a asignar
        $lastValue = $this->g->popObject($rhsRegister);

        if ($lhsContext instanceof IdContext) {
            $varName = $lhsContext->getText();
            $this->g->Comment("Assign to variable: {$varName}");

            [$offset, $varObject] = $this->g->getObject($varName);

            if ($this->insideFunction !== "") {
                $this->getFunctionValueAddress($varObject, Register::X1);
            } else {
                $this->getCallerValueAddressFromOffset($offset, Register::X1);
            }

            if ($asgnOp !== '=') {
                $lhsRegister = ($varObject->type === StackObject::TYPE_FLOAT) ? Register::S1 : Register::X2;
                $this->g->ldr($lhsRegister, Register::X1);
                
                if ($varObject->type === StackObject::TYPE_FLOAT) {
                    switch ($asgnOp) {
                        case '+=': $this->g->fadd(Register::S0, Register::S1, Register::S0); break;
                        case '-=': $this->g->fsub(Register::S0, Register::S1, Register::S0); break;
                        case '*=': $this->g->fmul(Register::S0, Register::S1, Register::S0); break;
                        case '/=': $this->g->fdiv(Register::S0, Register::S1, Register::S0); break;
                    }
                } else {
                    switch ($asgnOp) {
                        case '+=': $this->g->add(Register::X0, Register::X2, Register::X0); break;
                        case '-=': $this->g->sub(Register::X0, Register::X2, Register::X0); break;
                        case '*=': $this->g->mul(Register::X0, Register::X2, Register::X0); break;
                        case '/=': $this->g->sdiv(Register::X0, Register::X2, Register::X0); break;
                    }
                }
            }

            $this->g->str($rhsRegister, Register::X1);                  // almacenar valor
            $varObject->type = $lastValue->type;                        // actualizar tipo

            // Retornar valor de asignación a la pila
            $this->g->push($rhsRegister);
            $this->g->pushObject($this->g->cloneObject($lastValue));
        } 
        elseif ($lhsContext instanceof CalleeContext) {
            $callsContext = $lhsContext->call();
            $callsContext = is_array($callsContext) ? $callsContext : [$callsContext];
            
            $isArrayAccess = true;
            foreach ($callsContext as $call) {
                if (!($call instanceof ArrayAccessContext)) {
                    $isArrayAccess = false; break;
                }
            }

            if ($isArrayAccess) {
                $arrayName = $lhsContext->expr()->getText();
                $this->g->Comment("Assign to array element: {$arrayName}");

                $this->g->push($rhsRegister);
                
                $this->callerAddressAdjustmentBytes += 16;

                [$baseOffset, $baseObject] = $this->g->getObject($arrayName);
                $dimensions = $baseObject->dimensions;

                $this->g->mov(Register::X2, 0); // Acumulador del índice

                foreach ($callsContext as $i => $call) {
                    /** @var ArrayAccessContext $call */
                    $this->visit($call->expr());
                    $this->g->popObject(Register::X3); // Extrae el índice evaluado

                    if ($dimensions !== null && count($dimensions) > 1 && $i < count($dimensions) - 1) {
                        $stride = $this->rowMajorStride($dimensions, $i);
                        $this->g->mov(Register::X4, $stride);
                        $this->g->mul(Register::X3, Register::X3, Register::X4);
                    }
                    $this->g->add(Register::X2, Register::X2, Register::X3);
                }

                if ($this->insideFunction !== "") {
                    $this->getFunctionValueAddress($baseObject, Register::X1);
                } else {
                    $this->getCallerValueAddressFromOffset($baseOffset, Register::X1);
                }

                $this->g->mov(Register::X4, 16);
                $this->g->mul(Register::X2, Register::X2, Register::X4);
                
                $this->g->sub(Register::X1, Register::X1, Register::X2);

                $this->g->pop($rhsRegister);
                
                $this->callerAddressAdjustmentBytes -= 16;

                if ($asgnOp !== '=') {
                    $lhsRegister = ($baseObject->type === StackObject::TYPE_FLOAT) ? Register::S1 : Register::X2;
                    $this->g->ldr($lhsRegister, Register::X1);
                    
                    if ($baseObject->type === StackObject::TYPE_FLOAT) {
                        switch ($asgnOp) {
                            case '+=': $this->g->fadd(Register::S0, Register::S1, Register::S0); break;
                            case '-=': $this->g->fsub(Register::S0, Register::S1, Register::S0); break;
                            case '*=': $this->g->fmul(Register::S0, Register::S1, Register::S0); break;
                            case '/=': $this->g->fdiv(Register::S0, Register::S1, Register::S0); break;
                        }
                    } else {
                        switch ($asgnOp) {
                            case '+=': $this->g->add(Register::X0, Register::X2, Register::X0); break;
                            case '-=': $this->g->sub(Register::X0, Register::X2, Register::X0); break;
                            case '*=': $this->g->mul(Register::X0, Register::X2, Register::X0); break;
                            case '/=': $this->g->sdiv(Register::X0, Register::X2, Register::X0); break;
                        }
                    }
                }

                $this->g->str($rhsRegister, Register::X1);

                $this->g->push($rhsRegister);
                $this->g->pushObject($this->g->cloneObject($lastValue));
            }
        }
        
        $this->g->endInstruction();        
        return;
    }

    public function visitId(IdContext $ctx): void
    {
        $varName = $ctx->getText();
        $this->g->Comment("Access variable: {$varName}");

        [$dynamicOffset, $varObject] = $this->g->getObject($varName);

        if($this->insideFunction !== "")
        {
            $this->getFunctionValueAddress($varObject, Register::X1);
        }
        else
        {
            $this->getCallerValueAddressFromOffset($dynamicOffset, Register::X1);
        }

        if ($varObject->type === StackObject::TYPE_ARRAY) {
            $this->g->push(Register::X1);
            
            $newObject = $this->g->cloneObject($varObject);
            $newObject->id = null;
            $newObject->depth = $this->g->currentDepth();
            $newObject->isReference = true; 
            
            $this->g->pushObject($newObject);
        } 
        else {
            $register = $varObject->type === StackObject::TYPE_FLOAT ? Register::S0 : Register::X0;
            $this->g->ldr($register, Register::X1);
            $this->g->push($register);

            $newObject = $this->g->cloneObject($varObject);
            $newObject->id = null;
            $newObject->depth = $this->g->currentDepth();
            $this->g->pushObject($newObject);
        }

        $this->g->endInstruction();
        return;
    }

    public function visitBlockStmt(BlockStmtContext $ctx): void
    {
        // generar un nuevo entorno
        $this->g->newScope();

        foreach ($ctx->inst() as $inst) {
            $this->visit($inst);
        }

        // salir del entorno
        $bytesToRemove = $this->g->endScope();
        
        if ($bytesToRemove > 0) {
            $this->g->mov(Register::X0, $bytesToRemove);
            $this->g->add(Register::SP, Register::SP, Register::X0); // limpiar stack al salir del scope
        }
        $this->g->endInstruction();
        return;
    }

    public function visitValArg(ValArgContext $context): void
    {
        $this->visit($context->expr());
        return;
    }

    public function visitRefArg(RefArgContext $context): void
    {
        $expr = $context->expr();
        if (!($expr instanceof IdContext)) {
            throw new Exception("Reference arguments must be identifiers");
        }

        $varName = $expr->getText();
        [$dynamicOffset, $varObject] = $this->g->getObject($varName);

        if ($this->insideFunction !== "") {
            if ($varObject->isReference) {
                // Reenviar referencia: el slot del parámetro guarda un puntero al dato real.
                $this->getFunctionValueAddress($varObject, Register::X0);
            } else {
                $this->getFunctionSlotAddress($varObject, Register::X0);
            }
        } else {
            $this->getCallerValueAddressFromOffset($dynamicOffset, Register::X0);
        }

        $this->g->push(Register::X0);

        $argObject = $this->g->cloneObject($varObject);
        $argObject->id = null;
        $argObject->depth = $this->g->currentDepth();
        $this->g->pushObject($argObject);
        return;
    }

    public function visitParens(ParensContext $context): void
    {
        $this->visit($context->expr());
        return;
    }

    public function visitAnd(AndContext $context): void
    {
        $this->visit($context->expr(0));
        
        $this->g->Comment("Perform logical AND operation");
        $this->g->popObject(Register::X0); // left operand
        
        // si el operando derecho es false, no es necesario evaluar el izquierdo (cortocircuito)
        $endLabel = $this->g->getLabel();
        $this->g->cbz(Register::X0, $endLabel);
        
        // si se encontró un true en el operando izquierdo, se evalúa el derecho
        $this->visit($context->expr(1));
        
        $this->g->popObject(Register::X1);  // righ operand
        $this->g->mov(Register::X0, 1);     // asumir resultado true
        $this->g->and(Register::X0, Register::X0, Register::X1);

        $this->g->setLabel($endLabel);

        // push del resultado al stack
        $this->g->push(Register::X0);
        $boolObject = $this->g->boolObject();
        $this->g->pushObject($boolObject);
        return;
    }

    public function visitOr(OrContext $context): void
    {
        $this->visit($context->expr(0));
        
        $this->g->Comment("Perform logical OR operation");
        $this->g->popObject(Register::X0); // left operand
        
        // si el operando derecho es true, no es necesario evaluar el izquierdo (cortocircuito)
        $endLabel = $this->g->getLabel();
        $this->g->cbnz(Register::X0, $endLabel);
        
        // si se encontró un true en el operando izquierdo, se evalúa el derecho
        $this->visit($context->expr(1));
        
        $this->g->popObject(Register::X1);  // righ operand
        $this->g->mov(Register::X0, 0);     // asumir resultado true
        $this->g->or(Register::X0, Register::X0, Register::X1);

        $this->g->setLabel($endLabel);

        // push del resultado al stack
        $this->g->push(Register::X0);
        $boolObject = $this->g->boolObject();
        $this->g->pushObject($boolObject);
        return;
    }

    public function visitPostInc(PostIncContext $context): void
    {
        $varName = $context->expr()->getText();

        $this->g->Comment("Assign to variable: {$varName}");

        $this->g->mov(Register::X0, 1); // valor a incrementar

        [$offset, $varObject] = $this->g->getObject($varName);

        if ($this->insideFunction !== "") {
            $this->getFunctionValueAddress($varObject, Register::X1);
        } else {
            $this->getCallerValueAddressFromOffset($offset, Register::X1);
        }

        // mover a x2 el valor actual de la variable para operaciones compuestas
        $this->g->ldr(Register::X2, Register::X1);
        $this->g->add(Register::X0, Register::X2, Register::X0);    // realizar incremento
        $this->g->str(Register::X0, Register::X1);                  // almacenar valor en la dirección de la variable

        // en el lenguaje se define que una asignación retorna un valor
        $this->g->push(Register::X0);
        
        $resultObject = $this->g->cloneObject($varObject);
        $resultObject->depth = $this->g->currentDepth();
        $resultObject->id = null;
        
        $this->g->pushObject($resultObject);  
    }

    public function visitPostDec(PostDecContext $context): void
    {
        $varName = $context->expr()->getText();

        $this->g->Comment("Assign to variable: {$varName}");

        $this->g->mov(Register::X0, 1); // valor a decrementar

        [$offset, $varObject] = $this->g->getObject($varName);

        if ($this->insideFunction !== "") {
            $this->getFunctionValueAddress($varObject, Register::X1);
        } else {
            $this->getCallerValueAddressFromOffset($offset, Register::X1);
        }

        // mover a x2 el valor actual de la variable para operaciones compuestas
        $this->g->ldr(Register::X2, Register::X1);
        $this->g->sub(Register::X0, Register::X2, Register::X0);    // realizar decremento
        $this->g->str(Register::X0, Register::X1);                  // almacenar valor en la dirección de la variable

        // en el lenguaje se define que una asignación retorna un valor
        $this->g->push(Register::X0);
        
        $resultObject = $this->g->cloneObject($varObject);
        $resultObject->depth = $this->g->currentDepth();
        $resultObject->id = null;
        
        $this->g->pushObject($resultObject);  
    }


    public function visitIfStmt(IfStmtContext $ctx): void
    {
        $this->g->Comment("If statement");
        // evaluar condición
        $this->visit($ctx->expr());
        $this->g->popObject(Register::X0);


        $hasElseStmt = $ctx->stmt(1);
        
        if ($hasElseStmt !== null) {
            $elseLabel = $this->g->getLabel();
            $endLabel = $this->g->getLabel();

            // si la condición es false, saltar al bloque else
            $this->g->cbz(Register::X0, $elseLabel);

            $this->g->Comment("Then block");
            $this->visit($ctx->stmt(0));
            $this->g->b($endLabel); // saltar al final del if

            // bloque else
            $this->g->setLabel($elseLabel);
            $this->g->Comment("Else block");
            $this->visit($hasElseStmt);

            $this->g->setLabel($endLabel);
        } else {
            $endLabel = $this->g->getLabel();
            $this->g->cbz(Register::X0, $endLabel);

            $this->g->Comment("Then block");
            $this->visit($ctx->stmt(0));

            $this->g->setLabel($endLabel);
        }
    }

    public function visitSwitchStmt(SwitchStmtContext $context): void
    {
        $this->g->Comment("Switch statement");
        $this->visit($context->expr());

        // $type = $this->g->topObject()->type;
        // $this->g->popObject($type === StackObject::TYPE_FLOAT ? Register::S0 : Register::X0); // valor a comparar
        $endLabel = $this->g->getLabel();

        foreach($context->case() as $case) {
            $this->g->Comment("Evaluating case");
            foreach($case->expr() as $caseExpr) {
                $this->visit($caseExpr);
                $type = $this->g->topObject()->type;
                $this->g->popObject($type === StackObject::TYPE_FLOAT ? Register::S1 : Register::X1); // valor del case

                $this->g->ldr(Register::X0, Register::SP); // valor del switch (siempre estará en la cima de la pila)

                $nextCaseLabel = $this->g->getLabel();
                $this->g->cmp(Register::X0, Register::X1);
                $this->g->bne($nextCaseLabel); // si no son iguales, evaluar siguiente case

                // caso coincidente
                $this->g->newScope();

                foreach($case->inst() as $inst) {
                    $this->visit($inst);
                }
                
                $bytesToRemove = $this->g->endScope();
        
                if ($bytesToRemove > 0) {
                    $this->g->mov(Register::X0, $bytesToRemove);
                    $this->g->add(Register::SP, Register::SP, Register::X0); // limpiar stack al salir del scope
                }        
                $this->g->b($endLabel); // saltar al final del switch

                $this->g->setLabel($nextCaseLabel); // etiqueta para siguiente case
            }
        }

        // caso default
        $this->g->newScope();

        foreach($context->inst() as $inst) {
            $this->visit($inst);
        }
        
        $bytesToRemove = $this->g->endScope();

        if ($bytesToRemove > 0) {
            $this->g->mov(Register::X0, $bytesToRemove);
            $this->g->add(Register::SP, Register::SP, Register::X0); // limpiar stack al salir del scope
        }

        // borrar valor del switch de la cima de la pila
        $this->g->popObject(Register::X0);

        $this->g->setLabel($endLabel); // etiqueta para el final del switch

        return;
    }

    public function visitWhileStmt(WhileStmtContext $context): void
    {
        $this->g->newScope();

        $this->g->Comment("While loop");
        $previousContinueLabel = $this->continueLabel;
        $previousBreakLabel = $this->breakLabel;

        $startLabel = $this->g->getLabel();
        $endLabel = $this->g->getLabel();

        $this->continueLabel = $startLabel;
        $this->breakLabel = $endLabel;

        $this->g->setLabel($startLabel); // Set the start label
        $this->g->Comment("Visiting while condition");
        $this->visit($context->expr()); // Visit the condition
        $this->g->popObject(Register::X0); // Pop the condition value
        $this->g->cbz(Register::X0, $endLabel); // If condition is false, jump to end
        $this->g->Comment("Visiting while block");
        // Visit the while block
        foreach($context->inst() as $inst){
            $this->visit($inst);
        }

        $this->g->b($startLabel); // Jump to start
        $this->g->setLabel($endLabel); // Set the end label

        $this->continueLabel = $previousContinueLabel;
        $this->breakLabel = $previousBreakLabel;

        // salir del entorno
        $bytesToRemove = $this->g->endScope();
        
        if ($bytesToRemove > 0) {
            $this->g->mov(Register::X0, $bytesToRemove);
            $this->g->add(Register::SP, Register::SP, Register::X0); // limpiar stack al salir del scope
        }

        $this->g->endInstruction();

        return;
    }

    public function visitInfiniteForStmt(InfiniteForStmtContext $context): void
    {
        $this->g->newScope();

        $this->g->Comment("Infinite for loop");
        $previousContinueLabel = $this->continueLabel;
        $previousBreakLabel = $this->breakLabel;

        $startLabel = $this->g->getLabel();
        $endLabel = $this->g->getLabel();

        $this->continueLabel = $startLabel;
        $this->breakLabel = $endLabel;

        $this->g->setLabel($startLabel); // Set the start label
        $this->g->Comment("Visiting infinite loop");
        // Visit block
        foreach($context->inst() as $inst){
            $this->visit($inst);
        }

        $this->g->b($startLabel); // Jump to start
        $this->g->setLabel($endLabel); // Set the end label

        $this->continueLabel = $previousContinueLabel;
        $this->breakLabel = $previousBreakLabel;

        // salir del entorno
        $bytesToRemove = $this->g->endScope();
        
        if ($bytesToRemove > 0) {
            $this->g->mov(Register::X0, $bytesToRemove);
            $this->g->add(Register::SP, Register::SP, Register::X0); // limpiar stack al salir del scope
        }

        $this->g->endInstruction();

        return;
    }

    public function visitForStmt(ForStmtContext $context): void
    {
        $this->g->newScope();

        $this->g->Comment("For loop");
        $previousContinueLabel = $this->continueLabel;
        $previousBreakLabel = $this->breakLabel;

        $startLabel = $this->g->getLabel();
        $endLabel = $this->g->getLabel();
        $incrementLabel = $this->g->getLabel();

        $this->continueLabel = $incrementLabel;
        $this->breakLabel = $endLabel;

        $this->g->Comment("Visiting for init");
        $forInit = $context->forInit();
        if ($forInit !== null) {
            $stackBeforeInit = $this->g->stackSize();
            $this->visit($forInit); 
            // Si la inicialización es una expresión (ej. i = 0) y dejó basura, la sacamos.
            if ($forInit->expr() !== null && $this->g->stackSize() > $stackBeforeInit) {
                $this->g->popObject(Register::X0);
            }
        }
        
        $this->g->setLabel($startLabel);        
        
        $this->visit($context->expr(0));      
        $this->g->popObject(Register::X0);      

        $this->g->cbz(Register::X0, $endLabel); 
        
        $this->g->Comment("Visiting for block");
        $this->g->newScope();
        foreach($context->inst() as $inst){
            $this->visit($inst);
        }
        $bytesToRemoveBlock = $this->g->endScope();
        
        if ($bytesToRemoveBlock > 0) {
            $this->g->Comment("Cleaning up stack for for block");
            $this->g->mov(Register::X0, $bytesToRemoveBlock);
            $this->g->add(Register::SP, Register::SP, Register::X0);
        }

        $this->g->setLabel($incrementLabel);   
        $this->g->Comment("Visiting for increment");
        
        // FIX: Evitar el Stack Leak del incremento
        $stackBeforeInc = $this->g->stackSize();
        $this->visit($context->expr(1));        

        if ($this->g->stackSize() > $stackBeforeInc) {
            $this->g->popObject(Register::X0);
        }

        $this->g->b($startLabel);               
        $this->g->setLabel($endLabel);          

        $this->continueLabel = $previousContinueLabel;
        $this->breakLabel = $previousBreakLabel;

        $bytesToRemove = $this->g->endScope();
        
        if ($bytesToRemove > 0) {
            $this->g->mov(Register::X0, $bytesToRemove);
            $this->g->add(Register::SP, Register::SP, Register::X0);
        }

        $this->g->endInstruction();
        return;
    }

    public function visitRangeForStmt(RangeForStmtContext $context): void
    {
        $this->g->newScope();

        $this->g->Comment("Range For loop");

        $varName = $context->ID()->getText();
        $startLabel = $this->g->getLabel();
        $endLabel = $this->g->getLabel();
        $incrementLabel = $this->g->getLabel();

        $previousContinueLabel = $this->continueLabel;
        $previousBreakLabel = $this->breakLabel;

        $this->continueLabel = $incrementLabel;
        $this->breakLabel = $endLabel;

        // inicializar la variable del rango
        $this->g->Comment("Inicializar variable de rango");
        $this->visit($context->expr(0));

        if ($this->insideFunction !== "") {
            [$_, $localObject] = $this->g->getObject($varName);
            $valueObject = $this->g->popObject(Register::X0);

            $this->g->mov(Register::X1, $localObject->offset * 16);
            $this->g->sub(Register::X1, Register::FP, Register::X1);
            $this->g->str(Register::X0, Register::X1);

            $localObject->type = $valueObject->type;
        }
        else
        {
            $this->g->tagObject($varName);
        }

        // comprobar condicion
        $this->g->setLabel($startLabel);
        $this->g->Comment("Condición de rango");

        $this->visit($context->expr(1));
        $this->g->popObject(Register::X1);

        [$offset, $varObject] = $this->g->getObject($varName);

        if ($this->insideFunction !== "") {
            $this->getFunctionValueAddress($varObject, Register::X2);
        } else {
            $this->getCallerValueAddressFromOffset($offset, Register::X2);
        }

        $this->g->ldr(Register::X0, Register::X2);

        // comparar si la condición se sigue cumpliendo
        $this->g->cmp(Register::X0, Register::X1);
        $this->g->bgt($endLabel);

        $this->g->Comment("Visiting range loop block");
        $this->g->newScope();

        foreach($context->inst() as $inst){
            $this->visit($inst);
        }

        // bytes a remover
        $bytesToRemoveBlock = $this->g->endScope();
        if ($bytesToRemoveBlock > 0) {
            $this->g->mov(Register::X0, $bytesToRemoveBlock);
            $this->g->add(Register::SP, Register::SP, Register::X0);
        }

        // incremento
        $this->g->setLabel($incrementLabel);
        $this->g->Comment("Increment range variable");
        
        if ($this->insideFunction !== "") {
            $this->getFunctionValueAddress($varObject, Register::X1);
        } else {
            $this->getCallerValueAddressFromOffset($offset, Register::X1);
        }

        // se hace el i++ y se vuelve a evaluar la condición
        $this->g->ldr(Register::X0, Register::X1);
        $this->g->addi(Register::X0, Register::X0, 1);
        $this->g->str(Register::X0, Register::X1);

        $this->g->b($startLabel);

        $this->g->setLabel($endLabel);

        $this->continueLabel = $previousContinueLabel;
        $this->breakLabel = $previousBreakLabel;

        $bytesToRemove = $this->g->endScope();
        if ($bytesToRemove > 0)
        {
            $this->g->mov(Register::X0, $bytesToRemove);
            $this->g->add(Register::SP, Register::SP, Register::X0);
        }

        $this->g->endInstruction();
        return;
    }

    public function visitFuncDcl(FuncDclContext $context): void
    {
        $baseOffset = 2; // FP (Frame Pointer) y LR (Link Register)
        $paramsOffset = 0;

        $params = [];
        if ($context->paramList() !== null) {
            $params = $context->paramList()->param();
            $params = is_array($params) ? $params : [$params];
            $paramsOffset = count($params);
        }

        $frameVisitor = new FrameVisitor($baseOffset + $paramsOffset);

        foreach ($context->inst() as $dcl) {
            $frameVisitor->visit($dcl);
        }

        $frame = $frameVisitor->frame;
        $localOffset = $frameVisitor->localOffset;

        $returnTypes = [];
        if ($context->returnTypeList() !== null) {
            $typeNodes = $context->returnTypeList()->type();
            $typeNodes = is_array($typeNodes) ? $typeNodes : [$typeNodes];

            foreach ($typeNodes as $typeNode) {
                $typeText = $typeNode->getText();
                if ($typeText === 'float') {
                    $returnTypes[] = StackObject::TYPE_FLOAT;
                } else if ($typeText === 'int') {
                    $returnTypes[] = StackObject::TYPE_INT;
                } else if ($typeText === 'string') {
                    $returnTypes[] = StackObject::TYPE_STRING;
                } else if ($typeText === 'bool') {
                    $returnTypes[] = StackObject::TYPE_BOOL;
                } else if ($typeText === 'rune') {
                    $returnTypes[] = StackObject::TYPE_RUNE;
                } else if (str_contains($typeText, '[')) {
                    $returnTypes[] = StackObject::TYPE_ARRAY;
                }
            }
        }
        $numReturns = count($returnTypes);

        // Frame Size = Control(2) + Parámetros + Locales + Retornos
        $totalFrameSize = $baseOffset + $paramsOffset + $localOffset + $numReturns;

        $funcName = $context->ID()?->getText() ?? "";
        
        $this->declaredFunctions[$funcName] = new FunctionMetadata($totalFrameSize, $returnTypes, []);

        $prevInstrucions = $this->g->getInstructions();
        $this->g->setInstructions([]);

        $paramCounter = 0;
        $paramByReference = [];
        foreach ($params as $param) {
            $paramCounter = 0;
            $paramByReference = [];
            
            foreach ($params as $param) {
                // Extraer dimensiones si es un arreglo
                $dimensions = null;
                $paramTypeCtx = $param->type();
                $paramTypeText = $paramTypeCtx?->getText() ?? '';
                $paramType = StackObject::TYPE_INT;

                if ($paramTypeText === 'float') {
                    $paramType = StackObject::TYPE_FLOAT;
                } else if ($paramTypeText === 'string') {
                    $paramType = StackObject::TYPE_STRING;
                } else if ($paramTypeText === 'bool') {
                    $paramType = StackObject::TYPE_BOOL;
                } else if ($paramTypeText === 'rune') {
                    $paramType = StackObject::TYPE_RUNE;
                } else if (str_contains($paramTypeText, '[')) {
                    $paramType = StackObject::TYPE_ARRAY;
                    if ($paramTypeCtx instanceof ArrayTypeAltContext) {
                        $dimensions = $this->extractArrayDimensions($paramTypeCtx);
                    }
                }

                $isReference = ($param instanceof RefParamContext) || ($paramType === StackObject::TYPE_ARRAY);
                $paramByReference[] = $isReference;

                // Construir el objeto final consolidado
                $newParamObj = new StackObject(
                    $paramType,
                    16,
                    $this->g->currentDepth(),
                    $param->ID()?->getText() ?? null,
                    $dimensions,
                    offset: $baseOffset + $paramCounter,
                    isReference: $isReference
                );

                if ($paramType === StackObject::TYPE_ARRAY) {
                    $primitiveStr = $this->getPrimitiveTypeName($paramTypeCtx);
                    $newParamObj->innerType = $primitiveStr !== null ? match ($primitiveStr) {
                        'int' => StackObject::TYPE_INT,
                        'float' => StackObject::TYPE_FLOAT,
                        'bool' => StackObject::TYPE_BOOL,
                        'string' => StackObject::TYPE_STRING,
                        'rune' => StackObject::TYPE_RUNE,
                        default => StackObject::TYPE_UNDEFINED,
                    } : StackObject::TYPE_UNDEFINED;
                }

                $this->g->pushObject($newParamObj);
                $paramCounter++;
            }
        }

        $this->declaredFunctions[$funcName]->ParamByReference = $paramByReference;

        foreach ($frame as $element) {
            $this->g->pushObject(new StackObject(
                StackObject::TYPE_UNDEFINED,
                16,
                $this->g->currentDepth(),
                $element->name,
                offset: $element->offset
            ));
        }

        $this->insideFunction = $funcName;
        $this->framePointerOffset = 0;

        $this->returnLabel = $this->g->getLabel();

        $this->g->Comment("Function declaration: " . $funcName);
        $this->g->setLabel($funcName);

        foreach ($context->inst() as $dcl) {
            $this->visit($dcl);
        }

        $this->g->setLabel($this->returnLabel);

        $this->g->add(Register::X0, Register::FP, Register::XZR);
        $this->g->ldr(Register::LR, Register::X0);
        $this->g->br(Register::LR);

        $this->g->Comment("End of function: " . $funcName);

        for ($i = 0; $i < $paramsOffset + $localOffset; $i++) {
            $this->g->popVirtualObject();
        }

        foreach ($this->g->getInstructions() as $instrucion) {
            $this->g->addFunctionInstructions($instrucion);
        }
        $this->g->setInstructions($prevInstrucions);

        $this->insideFunction = "";

        return;
    }

    public function visitReturnStmt(ReturnStmtContext $context): void
    {
        $this->g->Comment("Return statement");
        if ($context->expList() === null) {
            $this->g->b($this->returnLabel);
            $this->g->endInstruction();
            return;
        }

        if ($this->insideFunction === "") {
            throw new Exception("Return statement outside of function");
        }

        $exprs = $context->expList()->expr();
        $exprs = is_array($exprs) ? $exprs : [$exprs];
        $numReturns = count($exprs);

        // 1. Evaluar todas las expresiones de izquierda a derecha (hacen push a la pila)
        foreach ($exprs as $expr) {
            $this->visit($expr);
        }

        $funcMeta = $this->declaredFunctions[$this->insideFunction];
        $frameSize = $funcMeta->FrameSize;
        
        // Las ranuras de retorno están al final del frame. 
        $baseReturnOffset = $frameSize - $numReturns;

        // 2. Extraer de la pila (en orden inverso) y guardar en el Frame Pointer
        for ($i = $numReturns - 1; $i >= 0; $i--) {
            $type = $funcMeta->ReturnTypes[$i];
            
            // Elegir registro basado en tipo de dato
            $reg = ($type === StackObject::TYPE_FLOAT) ? Register::S0 : Register::X0;
            $this->g->popObject($reg); 

            // Calcular dirección de memoria: FP - (offset * 16)
            $offset = $baseReturnOffset + $i;
            $this->g->mov(Register::X1, $offset * 16);
            $this->g->sub(Register::X1, Register::FP, Register::X1);
            
            // Guardar el valor en el frame de la función
            $this->g->str($reg, Register::X1);
        }

        $this->g->b($this->returnLabel);
        $this->g->endInstruction();
        return;
    }

    public function visitCallee(CalleeContext $context): void
    {
        // si es una función:
        $idContext = $context->expr();
        $callsContext = $context->call();
        $callsContext = is_array($callsContext) ? $callsContext : [$callsContext];

        $allFuncCalls = true;
        foreach ($callsContext as $callNode) {
            if (!($callNode instanceof FuncCallContext)) {
                $allFuncCalls = false;
                break;
            }
        }

        if ($idContext instanceof IdContext && $allFuncCalls) {
            $funcName = $idContext->ID()?->getText() ?? "";
            /** @var FuncCallContext $callContext */
            $callContext = $callsContext[0];

            if ($funcName === 'typeOf') {
                $arg = $callContext->argList()->arg(0);
                $this->visit($arg); // Evaluamos el argumento
                
                // Sacamos el valor evaluado de la pila física y virtual
                $obj = $this->g->popObject(Register::X0); 
                
                $typeName = $obj->type;
                $label = "type_{$typeName}_str"; 
                
                // Inyectamos el símbolo en el ensamblador
                $this->g->useFunction('typeOf');
                $this->g->useFunction('print_string');
                
                $this->g->Comment("Built-in: typeOf");
                
                $this->g->adr(Register::X0, $label); // X0 = puntero al texto "int"
                $this->g->push(Register::X0);        // Lo guardamos en el stack físico
                
                // Lo registramos en el stack virtual como un String
                $this->g->pushObject($this->g->stringObject());
                
                return;
            }

            // 2. len() - Mixto (Tiempo de Compilación para Arrays, Runtime para Strings)
            if ($funcName === 'len') {
                $arg = $callContext->argList()->arg(0);
                $this->visit($arg);
                $obj = $this->g->popObject(Register::X0);
                
                $this->g->Comment("Built-in: len()");
                
                if ($obj->type === StackObject::TYPE_ARRAY) {
                    // Resolución estática (Tiempo de Compilación)
                    $elements = $obj->length / 16;
                    $this->g->mov(Register::X0, $elements);
                } else if ($obj->type === StackObject::TYPE_STRING) {
                    // Llamada a la rutina ensamblador (Tiempo de Ejecución)
                    $this->g->useFunction('string_len');
                    //$this->g->
                    $this->g->bl('string_len');
                } else {
                    throw new \Exception("len() is not supported for type: {$obj->type}");
                }
                
                // Ambas ramas dejan el resultado en X0. Lo guardamos en el stack.
                $this->g->push(Register::X0);
                $this->g->pushObject($this->g->intObject());
                return;
            }

            // 3. substr() - Runtime completo
            if ($funcName === 'substr') {
                $args = $callContext->argList()->arg();
                
                // Evaluamos los argumentos (se apilan de izquierda a derecha)
                $this->visit($args[0]); // String
                $this->visit($args[1]); // Start
                $this->visit($args[2]); // Length
                
                $this->g->Comment("Built-in: substr()");
                
                // Extraemos en orden inverso (LIFO)
                $this->g->popObject(Register::X2); // Length
                $this->g->popObject(Register::X1); // Start
                $this->g->popObject(Register::X0); // Puntero al string

                $this->g->useFunction('substr');
                $this->g->bl('substr');
                
                $this->g->push(Register::X0); // El puntero del nuevo string en X0
                $this->g->pushObject($this->g->stringObject());
                return;
            }

            // 4. now() - Runtime completo sin parámetros
            if ($funcName === 'now') {
                $this->g->Comment("Built-in: now()");
                $this->g->useFunction('now');
                // Asegurarnos de que dependencias gráficas de now() estén inyectadas
                $this->g->useFunction('print_integer'); 
                
                $this->g->bl('now');
                return; // Imprime directo, no retorna
            }

            // si no existe la función en el mapa de funciones declaradas
            if (!isset($this->declaredFunctions[$funcName])) {
                throw new Exception("Function {$funcName} not declared");
            }


            $postFuncCallLabel = $this->g->getLabel();

            $baseOffset = 2;
            $stackElementSize = 16;
            $this->g->mov(Register::X0, $baseOffset * $stackElementSize);
            $this->g->sub(Register::SP, Register::SP, Register::X0);

            $argModes = $this->declaredFunctions[$funcName]->ParamByReference;
            $args = [];
            if ($callContext->argList() !== null) {
                $args = $callContext->argList()->arg();
                $args = is_array($args) ? $args : [$args];
            }

            $argCount = count($args);
            if ($argCount !== count($argModes)) {
                throw new Exception("Function {$funcName} expects " . count($argModes) . " arguments, got {$argCount}");
            }

            $previousCallerAdjustment = $this->callerAddressAdjustmentBytes;
            $this->callerAddressAdjustmentBytes = $baseOffset * $stackElementSize;

            try {
                if ($argCount > 0) {
                    $this->g->Comment("Visiting function parameters");
                    foreach ($args as $index => $param) {
                        $expectsReference = $argModes[$index] ?? false;

                        if ($expectsReference && !($param instanceof RefArgContext)) {
                            throw new Exception("Parameter " . ($index + 1) . " of {$funcName} must be passed by reference");
                        }

                        if (!$expectsReference && $param instanceof RefArgContext) {
                            throw new Exception("Parameter " . ($index + 1) . " of {$funcName} must be passed by value");
                        }

                        $this->visit($param);
                    }
                }
            } finally {
                $this->callerAddressAdjustmentBytes = $previousCallerAdjustment;
            }

            $offsetToOldFP = $argCount * $stackElementSize;       // Offset 1 (FP anterior)
            $offsetToLR = ($argCount + 1) * $stackElementSize;    // Offset 0 (LR)

            // Guardar LR en Offset 0 (para que el callee lo recupere con LDR LR, [FP])
            $this->g->adr(Register::X1, $postFuncCallLabel);
            $this->g->mov(Register::X0, $offsetToLR);
            $this->g->add(Register::X0, Register::SP, Register::X0); // X0 apunta a la ranura del LR
            $this->g->str(Register::X1, Register::X0);               // str x1, [x0]

            // Guardar FP anterior en Offset 1 (para que tú lo recuperes con LDR FP, [FP - 16])
            $this->g->mov(Register::X0, $offsetToOldFP);
            $this->g->add(Register::X0, Register::SP, Register::X0); // X0 apunta a la ranura del FP
            $this->g->str(Register::FP, Register::X0);               // str fp, [x0]

            // El nuevo FP debe apuntar al Offset 0 (donde guardamos el LR)
            $this->g->mov(Register::X0, $offsetToLR);
            $this->g->add(Register::FP, Register::SP, Register::X0);

            // 4. Alinear el SP al final del frame
            // Ya tenemos en la pila: baseOffset + argCount
            $frameSize = $this->declaredFunctions[$funcName]->FrameSize;
            $currentAllocated = $baseOffset + $argCount;
            $remainingElements = $frameSize - $currentAllocated;

            if ($remainingElements > 0) {
                $this->g->mov(Register::X0, $remainingElements * $stackElementSize);
                $this->g->sub(Register::SP, Register::SP, Register::X0);
            }

            $this->g->Comment("Calling function: " . $funcName);
            $this->g->bl($funcName);
            
            $this->g->Comment("Function call complete");
            $this->g->setLabel($postFuncCallLabel);

            $funcMeta = $this->declaredFunctions[$funcName];
            $frameSize = $funcMeta->FrameSize;
            $returnTypes = $funcMeta->ReturnTypes;
            $numReturns = count($returnTypes);

            if ($numReturns > 8) {
                throw new Exception("Hardware constraint: Maximum of 8 return values supported via registers.");
            }

            $baseReturnOffset = $frameSize - $numReturns;

            // 1. Cargar retornos a registros temporales (X4-X11 / S4-S11) ANTES de destruir el frame
            for ($i = 0; $i < $numReturns; $i++) {
                $type = $returnTypes[$i];
                $regNum = 4 + $i; // Buffer seguro en ARM64
                $targetReg = ($type === StackObject::TYPE_FLOAT) ? "s{$regNum}" : "x{$regNum}";
                
                $offset = $baseReturnOffset + $i;
                $this->g->mov(Register::X3, $offset * $stackElementSize);
                $this->g->sub(Register::X3, Register::FP, Register::X3);
                $this->g->ldr($targetReg, Register::X3);
            }

            // 2. Regresar el FP al contexto de ejecución anterior
            $this->g->mov(Register::X1, $stackElementSize);
            $this->g->sub(Register::X1, Register::FP, Register::X1);
            $this->g->ldr(Register::FP, Register::X1);

            // 3. Regresar el SP al contexto de ejecución anterior
            $this->g->mov(Register::X0, $stackElementSize * $frameSize);
            $this->g->add(Register::SP, Register::SP, Register::X0);

            // Limpiar los argumentos del stack virtual del compilador
            for ($i = 0; $i < $argCount; $i++) {
                $this->g->popVirtualObject();
            }

            // 4. Volcar los valores de los registros a la pila (virtual y física) de izquierda a derecha
            for ($i = 0; $i < $numReturns; $i++) {
                $type = $returnTypes[$i];
                $regNum = 4 + $i;
                $targetReg = ($type === StackObject::TYPE_FLOAT) ? "s{$regNum}" : "x{$regNum}";
                
                $this->g->push($targetReg);
                $this->g->pushObject(new StackObject(
                    $type,
                    16,
                    $this->g->currentDepth(),
                    null
                ));                
            }

            $this->g->Comment("End of function call: " . $funcName);
            return;
        }
        
        // Nombre del arreglo base (ej: a en a[1][1]).
        $arrayName = $context->expr()->getText();

        // Offset y objeto base del arreglo en el stack virtual.
        [$baseOffset, $baseObject] = $this->g->getObject($arrayName);

        // Dimensiones declaradas del arreglo.
        $dimensions = $baseObject->dimensions;

        // Traza de depuración en ensamblador.
        $this->g->Comment("Array access (row-major): {$arrayName}");
        $this->g->mov(Register::X2, 0); // acumulador de índice lineal

        // Recorre cada acceso [] del callee.
        foreach ($context->call() as $i => $call) {
            /** @var ArrayAccessContext $call */

            // Evalúa el índice i-ésimo.
            $this->visit($call->expr());

            // Extrae el índice evaluado en x3.
            $this->g->popObject(Register::X3);

            // Si no es la última dimensión, aplica stride row-major.
            if ($dimensions !== null && count($dimensions) > 1 && $i < count($dimensions) - 1) {
                // stride = producto de dimensiones a la derecha.
                $stride = $this->rowMajorStride($dimensions, $i);

                // Carga stride en x4.
                $this->g->mov(Register::X4, $stride);

                // x3 = índice actual * stride.
                $this->g->mul(Register::X3, Register::X3, Register::X4);
            }

            // Acumula aporte al índice lineal final.
            $this->g->add(Register::X2, Register::X2, Register::X3);
        }

        // x1 = dirección base del arreglo en memoria.
        if ($this->insideFunction !== "") {
            $this->getFunctionValueAddress($baseObject, Register::X1);
        } else {
            $this->getCallerValueAddressFromOffset($baseOffset, Register::X1);
        }

        // Convierte índice lineal a desplazamiento en bytes (16 por elemento).
        $this->g->mov(Register::X4, 16);
        $this->g->mul(Register::X2, Register::X2, Register::X4);

        // Dirección final = base - desplazamiento (stack decrece).
        $this->g->sub(Register::X1, Register::X1, Register::X2);

        // Selecciona registro según tipo del elemento.
        $targetRegister = $baseObject->innerType === StackObject::TYPE_FLOAT ? Register::S0 : Register::X0;

        // Carga el elemento desde memoria.
        $this->g->ldr($targetRegister, Register::X1);

        // Vuelve a apilar el valor cargado.
        $this->g->push($targetRegister);

        // Clona metadata para el valor resultante.
        $resultObject = $this->g->cloneObject($baseObject);

        $resultObject->id = null;
        $resultObject->depth = $this->g->currentDepth();
        $resultObject->dimensions = null;

        $resultObject->type = $baseObject->innerType; 

        // Registra el resultado en el stack virtual.
        $this->g->pushObject($resultObject);

        return;
    }

    public function visitAddSub(AddSubContext $context): void
    {
        // left operand
        $this->visit($context->expr(0));
        // right operand
        $this->visit($context->expr(1));

        // pop operands from stack
        $rightType = $this->g->topObject()->type;   // tipo del operando derecho
        $right = $this->g->popObject($rightType === StackObject::TYPE_FLOAT ? Register::S1 : Register::X1); // right operand

        $leftType = $this->g->topObject()->type;    // tipo del operando izquierdo
        $left = $this->g->popObject($leftType === StackObject::TYPE_FLOAT ? Register::S0 : Register::X0);  // left operand

        // operation
        $op = $context->op->getText();
        if ($op === '+') {
            // int + int → int
            if ($left->type === StackObject::TYPE_INT && $right->type === StackObject::TYPE_INT) {
                $this->g->comment("Perform integer addition");
                $this->g->add(Register::X0, Register::X0, Register::X1);
                
                // push del resultado al stack
                $this->g->push(Register::X0);
                $intObject = $this->g->intObject();
                $this->g->pushObject($intObject);
                return;
            }
            // float + float → float
            else if ($left->type === StackObject::TYPE_FLOAT && $right->type === StackObject::TYPE_FLOAT) {
                $this->g->comment("Perform float addition");
                $this->g->fadd(Register::S0, Register::S0, Register::S1);

                // push del resultado al stack
                $this->g->push(Register::S0);
                $floatObject = $this->g->floatObject();
                $this->g->pushObject($floatObject);
                return;
            }
            // int + float → float  (promoción)
            else if ($left->type === StackObject::TYPE_INT && $right->type === StackObject::TYPE_FLOAT) {
                $this->g->comment("Promote integer to float and perform addition");
                $this->g->scvtf(Register::S0, Register::X0);                        // promover operando izquierdo a float
                $this->g->fadd(Register::S0, Register::S0, Register::S1);

                // push del resultado al stack
                $this->g->push(Register::S0);
                $floatObject = $this->g->floatObject();
                $this->g->pushObject($floatObject);
                return;
            }
            // float + int → float  (promoción)
            else if ($left->type === StackObject::TYPE_FLOAT && $right->type === StackObject::TYPE_INT) {
                $this->g->comment("Promote integer to float and perform addition");
                $this->g->scvtf(Register::S1, Register::X1);                        // promover operando derecho a float
                $this->g->fadd(Register::S0, Register::S0, Register::S1);

                // push del resultado al stack
                $this->g->push(Register::S0);
                $floatObject = $this->g->floatObject();
                $this->g->pushObject($floatObject);
                return;
            }
            // string + string → string  (concatenación)
            else if ($left->type === StackObject::TYPE_STRING && $right->type === StackObject::TYPE_STRING) {
                $this->g->comment("Perform string concatenation");
                $this->g->push(Register::HP);

                $this->g->useFunction("concat_string");
                $this->g->bl("concat_string");
                // push del resultado al stack
                $stringObject = $this->g->stringObject();
                $this->g->pushObject($stringObject);
                return;
            }
            // int + rune → int || rune + int → int
            else if (($left->type === StackObject::TYPE_INT && $right->type === StackObject::TYPE_RUNE) ||
                     ($left->type === StackObject::TYPE_RUNE && $right->type === StackObject::TYPE_INT)) {
                $this->g->comment("Perform addition between int and rune");
                $this->g->add(Register::X0, Register::X0, Register::X1);

                // push del resultado al stack
                $this->g->push(Register::X0);
                $intObject = $this->g->intObject();
                $this->g->pushObject($intObject);
                return;
            }
            // float ± rune → float
            else if ($left->type === StackObject::TYPE_FLOAT && $right->type === StackObject::TYPE_RUNE) {
                $this->g->comment("Promote rune to float and perform addition");
                $this->g->scvtf(Register::S1, Register::X1);                        // promover operando derecho a float
                $this->g->fadd(Register::S0, Register::S0, Register::S1);

                // push del resultado al stack
                $this->g->push(Register::S0);
                $floatObject = $this->g->floatObject();
                $this->g->pushObject($floatObject);
                return;
            }
            // rune ± float → float
            else if ($left->type === StackObject::TYPE_RUNE && $right->type === StackObject::TYPE_FLOAT) {
                $this->g->comment("Promote rune to float and perform addition");
                $this->g->scvtf(Register::S0, Register::X0);                        // promover operando izquierdo a float
                $this->g->fadd(Register::S0, Register::S0, Register::S1);

                // push del resultado al stack
                $this->g->push(Register::S0);
                $floatObject = $this->g->floatObject();
                $this->g->pushObject($floatObject);
                return;
            }
            // rune ± rune → int
            else if ($left->type === StackObject::TYPE_RUNE && $right->type === StackObject::TYPE_RUNE) {
                $this->g->comment("Perform addition between runes (result is int)");
                $this->g->add(Register::X0, Register::X0, Register::X1);

                // push del resultado al stack
                $this->g->push(Register::X0);
                $intObject = $this->g->intObject();
                $this->g->pushObject($intObject);
                return;
            }
            else {
                $this->g->Comment("Unsupported operand types for addition: " . $left->type . " and " . $right->type);
                return;
            }
        } else {
            // int - int → int
            if ($left->type === StackObject::TYPE_INT && $right->type === StackObject::TYPE_INT) {
                $this->g->comment("Perform integer subtraction");
                $this->g->sub(Register::X0, Register::X0, Register::X1);
                
                // push del resultado al stack
                $this->g->push(Register::X0);
                $intObject = $this->g->intObject();
                $this->g->pushObject($intObject);
                return;
            }
            // float - float → float
            else if ($left->type === StackObject::TYPE_FLOAT && $right->type === StackObject::TYPE_FLOAT) {
                $this->g->comment("Perform float subtraction");
                $this->g->fsub(Register::S0, Register::S0, Register::S1);

                // push del resultado al stack
                $this->g->push(Register::S0);
                $floatObject = $this->g->floatObject();
                $this->g->pushObject($floatObject);
                return;
            }
            // int - float → float  (promoción)
            else if ($left->type === StackObject::TYPE_INT && $right->type === StackObject::TYPE_FLOAT) {
                $this->g->comment("Promote integer to float and perform subtraction");
                $this->g->scvtf(Register::S0, Register::X0);                        // promover operando izquierdo a float
                $this->g->fsub(Register::S0, Register::S0, Register::S1);

                // push del resultado al stack
                $this->g->push(Register::S0);
                $floatObject = $this->g->floatObject();
                $this->g->pushObject($floatObject);
                return;
            }
            // float - int → float  (promoción)
            else if ($left->type === StackObject::TYPE_FLOAT && $right->type === StackObject::TYPE_INT) {
                $this->g->comment("Promote integer to float and perform subtraction");
                $this->g->scvtf(Register::S1, Register::X1);                        // promover operando derecho a float
                $this->g->fsub(Register::S0, Register::S0, Register::S1);

                // push del resultado al stack
                $this->g->push(Register::S0);
                $floatObject = $this->g->floatObject();
                $this->g->pushObject($floatObject);
                return;
            }
            // int - rune → int || rune - int → int
            else if (($left->type === StackObject::TYPE_INT && $right->type === StackObject::TYPE_RUNE) ||
                     ($left->type === StackObject::TYPE_RUNE && $right->type === StackObject::TYPE_INT)) {
                $this->g->comment("Perform subtraction between int and rune");
                $this->g->sub(Register::X0, Register::X0, Register::X1);

                // push del resultado al stack
                $this->g->push(Register::X0);
                $intObject = $this->g->intObject();
                $this->g->pushObject($intObject);
                return;
            }             
            // float - rune → float
            else if ($left->type === StackObject::TYPE_FLOAT && $right->type === StackObject::TYPE_RUNE) {
                $this->g->comment("Promote rune to float and perform subtraction");
                $this->g->scvtf(Register::S1, Register::X1);                        // promover operando derecho a float
                $this->g->fsub(Register::S0, Register::S0, Register::S1);

                // push del resultado al stack
                $this->g->push(Register::S0);
                $floatObject = $this->g->floatObject();
                $this->g->pushObject($floatObject);
                return;
            }
            // rune - float → float
            else if ($left->type === StackObject::TYPE_RUNE && $right->type === StackObject::TYPE_FLOAT) {
                $this->g->comment("Promote rune to float and perform subtraction");
                $this->g->scvtf(Register::S0, Register::X0);                        // promover operando izquierdo a float
                $this->g->fsub(Register::S0, Register::S0, Register::S1);

                // push del resultado al stack
                $this->g->push(Register::S0);
                $floatObject = $this->g->floatObject();
                $this->g->pushObject($floatObject);
                return;
            }
            // rune - rune → int
            else if ($left->type === StackObject::TYPE_RUNE && $right->type === StackObject::TYPE_RUNE) {
                $this->g->comment("Perform subtraction between runes (result is int)");
                $this->g->sub(Register::X0, Register::X0, Register::X1);

                // push del resultado al stack
                $this->g->push(Register::X0);
                $intObject = $this->g->intObject();
                $this->g->pushObject($intObject);
                return;
            }
            else {
                $this->g->Comment("Unsupported operand types for subtraction: " . $left->type . " and " . $right->type);
                return;
            }
        }
    }

    public function visitMulDivMod(MulDivModContext $context): void
    {
        // left operand
        $this->visit($context->expr(0));
        // right operand
        $this->visit($context->expr(1));

        // pop operands from stack
        $rightType = $this->g->topObject()->type;   // tipo del operando derecho
        $right = $this->g->popObject($rightType === StackObject::TYPE_FLOAT ? Register::S1 : Register::X1); // right operand

        $leftType = $this->g->topObject()->type;    // tipo del operando izquierdo
        $left = $this->g->popObject($leftType === StackObject::TYPE_FLOAT ? Register::S0 : Register::X0);  // left operand

        // operation
        $op = $context->op->getText();
        if ($op === '*') {
            // int op int → int
            if ($left->type === StackObject::TYPE_INT && $right->type === StackObject::TYPE_INT) {
                $this->g->comment("Perform integer multiplication");
                $this->g->mul(Register::X0, Register::X0, Register::X1);

                // push del resultado al stack
                $this->g->push(Register::X0);
                $intObject = $this->g->intObject();
                $this->g->pushObject($intObject);
                return;
            }
            // float op float → float
            else if ($left->type === StackObject::TYPE_FLOAT && $right->type === StackObject::TYPE_FLOAT) {
                $this->g->comment("Perform float multiplication");
                $this->g->fmul(Register::S0, Register::S0, Register::S1);

                // push del resultado al stack
                $this->g->push(Register::S0);
                $floatObject = $this->g->floatObject();
                $this->g->pushObject($floatObject);
                return;
            }
            // int op float → float  (promoción)
            else if ($left->type === StackObject::TYPE_INT && $right->type === StackObject::TYPE_FLOAT) {
                $this->g->comment("Promote integer to float and perform multiplication");
                $this->g->scvtf(Register::S0, Register::X0);                        // promover operando izquierdo a float
                $this->g->fmul(Register::S0, Register::S0, Register::S1);

                // push del resultado al stack
                $this->g->push(Register::S0);
                $floatObject = $this->g->floatObject();
                $this->g->pushObject($floatObject);
                return;
            }
            // float op int → float  (promoción)
            else if ($left->type === StackObject::TYPE_FLOAT && $right->type === StackObject::TYPE_INT) {
                $this->g->comment("Promote integer to float and perform multiplication");
                $this->g->scvtf(Register::S1, Register::X1);                        // promover operando derecho a float
                $this->g->fmul(Register::S0, Register::S0, Register::S1);

                // push del resultado al stack
                $this->g->push(Register::S0);
                $floatObject = $this->g->floatObject();
                $this->g->pushObject($floatObject);
                return;
            }
            // int op rune → int || rune op int → int
            else if (($left->type === StackObject::TYPE_INT && $right->type === StackObject::TYPE_RUNE) ||
                     ($left->type === StackObject::TYPE_RUNE && $right->type === StackObject::TYPE_INT)) {
                $this->g->comment("Perform multiplication between int and rune");
                $this->g->mul(Register::X0, Register::X0, Register::X1);

                // push del resultado al stack
                $this->g->push(Register::X0);
                $intObject = $this->g->intObject();
                $this->g->pushObject($intObject);
                return;
            }
            // float op rune → float
            else if ($left->type === StackObject::TYPE_FLOAT && $right->type === StackObject::TYPE_RUNE) {
                $this->g->comment("Promote rune to float and perform multiplication");
                $this->g->scvtf(Register::S1, Register::X1);                        // promover operando derecho a float
                $this->g->fmul(Register::S0, Register::S0, Register::S1);

                // push del resultado al stack
                $this->g->push(Register::S0);
                $floatObject = $this->g->floatObject();
                $this->g->pushObject($floatObject);
                return;
            }
            // rune op float → float
            else if ($left->type === StackObject::TYPE_RUNE && $right->type === StackObject::TYPE_FLOAT) {
                $this->g->comment("Promote rune to float and perform multiplication");
                $this->g->scvtf(Register::S0, Register::X0);                        // promover operando izquierdo a float
                $this->g->fmul(Register::S0, Register::S0, Register::S1);

                // push del resultado al stack
                $this->g->push(Register::S0);
                $floatObject = $this->g->floatObject();
                $this->g->pushObject($floatObject);
                return;
            }
            // rune op rune → int
            else if ($left->type === StackObject::TYPE_RUNE && $right->type === StackObject::TYPE_RUNE) {
                $this->g->comment("Perform multiplication between runes (result is int)");
                $this->g->mul(Register::X0, Register::X0, Register::X1);

                // push del resultado al stack
                $this->g->push(Register::X0);
                $intObject = $this->g->intObject();
                $this->g->pushObject($intObject);
                return;
            }
            // string * int → string || int * string → string (repetición)
            else if (($left->type === StackObject::TYPE_STRING && $right->type === StackObject::TYPE_INT) ||
                     ($left->type === StackObject::TYPE_INT && $right->type === StackObject::TYPE_STRING)) {
                $this->g->comment("Perform string repetition");
                $this->g->push(Register::HP);

                $this->g->useFunction("repeat_string");
                $this->g->bl("repeat_string");
                // push del resultado al stack
                $stringObject = $this->g->stringObject();
                $this->g->pushObject($stringObject);
                return;
            }
        } else if ($op === '/') {
            // int op int → int
            if ($left->type === StackObject::TYPE_INT && $right->type === StackObject::TYPE_INT) {
                $this->g->comment("Perform integer division");
                $this->g->sdiv(Register::X0, Register::X0, Register::X1);

                // push del resultado al stack
                $this->g->push(Register::X0);
                $intObject = $this->g->intObject();
                $this->g->pushObject($intObject);
                return;
            }
            // float op float → float
            else if ($left->type === StackObject::TYPE_FLOAT && $right->type === StackObject::TYPE_FLOAT) {
                $this->g->comment("Perform float division");
                $this->g->fdiv(Register::S0, Register::S0, Register::S1);

                // push del resultado al stack
                $this->g->push(Register::S0);
                $floatObject = $this->g->floatObject();
                $this->g->pushObject($floatObject);
                return;
            }
            // int op float → float  (promoción)
            else if ($left->type === StackObject::TYPE_INT && $right->type === StackObject::TYPE_FLOAT) {
                $this->g->comment("Promote integer to float and perform division");
                $this->g->scvtf(Register::S0, Register::X0);                        // promover operando izquierdo a float
                $this->g->fdiv(Register::S0, Register::S0, Register::S1);

                // push del resultado al stack
                $this->g->push(Register::S0);
                $floatObject = $this->g->floatObject();
                $this->g->pushObject($floatObject);
                return;
            }
            // float op int → float  (promoción)
            else if ($left->type === StackObject::TYPE_FLOAT && $right->type === StackObject::TYPE_INT) {
                $this->g->comment("Promote integer to float and perform division");
                $this->g->scvtf(Register::S1, Register::X1);                        // promover operando derecho a float
                $this->g->fdiv(Register::S0, Register::S0, Register::S1);

                // push del resultado al stack
                $this->g->push(Register::S0);
                $floatObject = $this->g->floatObject();
                $this->g->pushObject($floatObject);
                return;
            }
            // int op rune → int || rune op int → int
            else if (($left->type === StackObject::TYPE_INT && $right->type === StackObject::TYPE_RUNE) ||
                     ($left->type === StackObject::TYPE_RUNE && $right->type === StackObject::TYPE_INT)) {
                $this->g->comment("Perform division between int and rune");
                $this->g->sdiv(Register::X0, Register::X0, Register::X1);

                // push del resultado al stack
                $this->g->push(Register::X0);
                $intObject = $this->g->intObject();
                $this->g->pushObject($intObject);
                return;
            }
            // float op rune → float
            else if ($left->type === StackObject::TYPE_FLOAT && $right->type === StackObject::TYPE_RUNE) {
                $this->g->comment("Promote rune to float and perform division");
                $this->g->scvtf(Register::S1, Register::X1);                        // promover operando derecho a float
                $this->g->fdiv(Register::S0, Register::S0, Register::S1);

                // push del resultado al stack
                $this->g->push(Register::S0);
                $floatObject = $this->g->floatObject();
                $this->g->pushObject($floatObject);
                return;
            }
            // rune op float → float
            else if ($left->type === StackObject::TYPE_RUNE && $right->type === StackObject::TYPE_FLOAT) {
                $this->g->comment("Promote rune to float and perform division");
                $this->g->scvtf(Register::S0, Register::X0);                        // promover operando izquierdo a float
                $this->g->fdiv(Register::S0, Register::S0, Register::S1);

                // push del resultado al stack
                $this->g->push(Register::S0);
                $floatObject = $this->g->floatObject();
                $this->g->pushObject($floatObject);
                return;
            }
            // rune op rune → int
            else if ($left->type === StackObject::TYPE_RUNE && $right->type === StackObject::TYPE_RUNE) {
                $this->g->comment("Perform division between runes (result is int)");
                $this->g->sdiv(Register::X0, Register::X0, Register::X1);

                // push del resultado al stack
                $this->g->push(Register::X0);
                $intObject = $this->g->intObject();
                $this->g->pushObject($intObject);
                return;
            }
        } else {
            // int op int → int || rune op int → int || int op rune → int || rune op rune → int
            $this->g->comment("Perform modulus");
            $this->g->mod(Register::X0, Register::X0, Register::X1);

            $this->g->push(Register::X0);
            $intObject = $this->g->intObject();
            $this->g->pushObject($intObject);
            return;
        }
    }

    public function visitRelational(RelationalContext $context): void
    {
        $this->g->Comment("Relational expression");
        $op = $context->op->getText();

        $this->visit($context->expr(0)); // left operand
        $this->visit($context->expr(1)); // right operand

        // pop operands from stack
        $rightType = $this->g->topObject()->type;   // tipo del operando derecho
        $right = $this->g->popObject($rightType === StackObject::TYPE_FLOAT ? Register::S1 : Register::X1); // right operand

        $leftType = $this->g->topObject()->type;    // tipo del operando izquierdo
        $left = $this->g->popObject($leftType === StackObject::TYPE_FLOAT ? Register::S0 : Register::X0);  // left operand

        // int op int
        if ($left->type === StackObject::TYPE_INT && $right->type === StackObject::TYPE_INT) {
            $this->g->comment("Perform integer comparison");
            $this->g->cmp(Register::X0, Register::X1);   
        }
        // float op float
        else if ($left->type === StackObject::TYPE_FLOAT && $right->type === StackObject::TYPE_FLOAT) {
            $this->g->comment("Perform float comparison");
            $this->g->fcmp(Register::S0, Register::S1);
        }
        // int op float  (promoción)
        else if ($left->type === StackObject::TYPE_INT && $right->type === StackObject::TYPE_FLOAT) {
            $this->g->comment("Promote integer to float and perform comparison");
            $this->g->scvtf(Register::S0, Register::X0);                        // promover operando izquierdo a float
            $this->g->fcmp(Register::S0, Register::S1);
        }
        // float op int  (promoción)
        else if ($left->type === StackObject::TYPE_FLOAT && $right->type === StackObject::TYPE_INT) {
            $this->g->comment("Promote integer to float and perform comparison");
            $this->g->scvtf(Register::S1, Register::X1);                        // promover operando derecho a float
            $this->g->fcmp(Register::S0, Register::S1);
        }
        // string op string
        // int op rune
        else if (($left->type === StackObject::TYPE_INT && $right->type === StackObject::TYPE_RUNE) ||
                 ($left->type === StackObject::TYPE_RUNE && $right->type === StackObject::TYPE_INT))
        {
            $this->g->comment("Perform comparison between int and rune");
            $this->g->cmp(Register::X0, Register::X1);
        }
        // float op rune
        else if ($left->type === StackObject::TYPE_FLOAT && $right->type === StackObject::TYPE_RUNE) {
            $this->g->comment("Promote rune to float and perform comparison");
            $this->g->scvtf(Register::S1, Register::X1);                        // promover operando derecho a float
            $this->g->fcmp(Register::S0, Register::S1);
        }
        // rune op float
        else if ($left->type === StackObject::TYPE_RUNE && $right->type === StackObject::TYPE_FLOAT) {
            $this->g->comment("Promote rune to float and perform comparison");
            $this->g->scvtf(Register::S0, Register::X0);                        // promover operando izquierdo a float
            $this->g->fcmp(Register::S0, Register::S1);
        }
        // rune op rune
        else if ($left->type === StackObject::TYPE_RUNE && $right->type === StackObject::TYPE_RUNE) {
            $this->g->comment("Perform comparison between runes");
            $this->g->cmp(Register::X0, Register::X1);
        }

        $trueLabel = $this->g->getLabel();
        $endLabel = $this->g->getLabel();

        switch ($op) {
            case '<':
                $this->g->bLt($trueLabel);
                $this->g->endInstruction();
                break;
            case '<=':
                $this->g->bLe($trueLabel);
                $this->g->endInstruction();
                break;
            case '>':
                $this->g->bGt($trueLabel);
                $this->g->endInstruction();
                break;
            case '>=':
                $this->g->bGe($trueLabel);
                $this->g->endInstruction();
                break;
        }

        // si no se salta a trueLabel, el resultado es false:
        $this->g->mov((Register::X0), 0);
        $this->g->push(Register::X0);
        $this->g->b($endLabel);
        $this->g->endInstruction();

        // definicion de trueLabel
        $this->g->setLabel($trueLabel);
        $this->g->mov((Register::X0), 1); // resultado para comparación verdadera: true
        $this->g->push(Register::X0);
        $this->g->endInstruction();

        // definicion de endLabel, no tiene código específico, solo sirve como punto de salto para finalizar la comparación
        $this->g->setLabel($endLabel);

        $boolObject = $this->g->boolObject();
        $this->g->pushObject($boolObject);
        return;
    }

    public function visitEquality(EqualityContext $context)
    {
        $this->g->Comment("Equality expression");
        $op = $context->op->getText();

        $this->visit($context->expr(0)); // left operand
        $this->visit($context->expr(1)); // right operand

        // pop operands from stack
        $rightType = $this->g->topObject()->type;   // tipo del operando derecho
        $right = $this->g->popObject($rightType === StackObject::TYPE_FLOAT ? Register::S1 : Register::X1); // right operand

        $leftType = $this->g->topObject()->type;    // tipo del operando izquierdo
        $left = $this->g->popObject($leftType === StackObject::TYPE_FLOAT ? Register::S0 : Register::X0);  // left operand

        // int op int
        if ($left->type === StackObject::TYPE_INT && $right->type === StackObject::TYPE_INT) {
            $this->g->comment("Perform integer comparison");
            $this->g->cmp(Register::X0, Register::X1);   
        }
        // float op float
        else if ($left->type === StackObject::TYPE_FLOAT && $right->type === StackObject::TYPE_FLOAT) {
            $this->g->comment("Perform float comparison");
            $this->g->fcmp(Register::S0, Register::S1);
        }
        // int op float  (promoción)
        else if ($left->type === StackObject::TYPE_INT && $right->type === StackObject::TYPE_FLOAT) {
            $this->g->comment("Promote integer to float and perform comparison");
            $this->g->scvtf(Register::S0, Register::X0);                        // promover operando izquierdo a float
            $this->g->fcmp(Register::S0, Register::S1);
        }
        // float op int  (promoción)
        else if ($left->type === StackObject::TYPE_FLOAT && $right->type === StackObject::TYPE_INT) {
            $this->g->comment("Promote integer to float and perform comparison");
            $this->g->scvtf(Register::S1, Register::X1);                        // promover operando derecho a float
            $this->g->fcmp(Register::S0, Register::S1);
        }
        // string op string
        // int op rune
        else if (($left->type === StackObject::TYPE_INT && $right->type === StackObject::TYPE_RUNE) ||
                 ($left->type === StackObject::TYPE_RUNE && $right->type === StackObject::TYPE_INT))
        {
            $this->g->comment("Perform comparison between int and rune");
            $this->g->cmp(Register::X0, Register::X1);
        }
        // float op rune
        else if ($left->type === StackObject::TYPE_FLOAT && $right->type === StackObject::TYPE_RUNE) {
            $this->g->comment("Promote rune to float and perform comparison");
            $this->g->scvtf(Register::S1, Register::X1);                        // promover operando derecho a float
            $this->g->fcmp(Register::S0, Register::S1);
        }
        // rune op float
        else if ($left->type === StackObject::TYPE_RUNE && $right->type === StackObject::TYPE_FLOAT) {
            $this->g->comment("Promote rune to float and perform comparison");
            $this->g->scvtf(Register::S0, Register::X0);                        // promover operando izquierdo a float
            $this->g->fcmp(Register::S0, Register::S1);
        }
        // rune op rune
        else if ($left->type === StackObject::TYPE_RUNE && $right->type === StackObject::TYPE_RUNE) {
            $this->g->comment("Perform comparison between runes");
            $this->g->cmp(Register::X0, Register::X1);
        }

        $trueLabel = $this->g->getLabel();
        $endLabel = $this->g->getLabel();

        switch ($op) {
            case '==':
                $this->g->bEq($trueLabel);
                $this->g->endInstruction();
                break;
            case '!=':
                $this->g->bNe($trueLabel);
                $this->g->endInstruction();
                break;
        }

        // si no se salta a trueLabel, el resultado es false:
        $this->g->mov((Register::X0), 0);
        $this->g->push(Register::X0);
        $this->g->b($endLabel);
        $this->g->endInstruction();

        // definicion de trueLabel
        $this->g->setLabel($trueLabel);
        $this->g->mov((Register::X0), 1); // resultado para comparación verdadera: true
        $this->g->push(Register::X0);
        $this->g->endInstruction();

        // definicion de endLabel, no tiene código específico, solo sirve como punto de salto para finalizar la comparación
        $this->g->setLabel($endLabel);

        $boolObject = $this->g->boolObject();
        $this->g->pushObject($boolObject);
        return;
    }
}