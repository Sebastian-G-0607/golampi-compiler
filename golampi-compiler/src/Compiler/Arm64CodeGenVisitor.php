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
class FunctionMetadata
{
    public int $FrameSize;
    public string $ReturnType;

    public function __construct(int $frameSize, string $returnType)
    {
        $this->FrameSize = $frameSize;
        $this->ReturnType = $returnType;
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


    public function __construct(array $functions, public ErrorsTable $errorRepo, string $output = ""){
        $this->functions = $functions;
        $this->output = $output;
        $this->g = new ArmGenerator();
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
        $this->visit($context->expr());
        $this->g->popObject(Register::X0);          // limpiar resultado de la expresión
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
        // Evaluar argumentos
        // $this->visit($ctx->argList(0));

        // $var = $this->g->popObject(Register::X0);

        // $this->g->printInteger(Register::X0);

        // $args = $ctx->argList();
        foreach ($ctx->argList()->arg() as $arg) {
            $this->visit($arg);

            $var = $this->g->popObject(Register::X0);

            $this->g->Comment("Print argument: " . ($var->id ?? 'literal') . " of type " . $var->type);
            
            // comprobacion de tipos
            if ($var->type === StackObject::TYPE_INT) {
                $this->g->printInteger(Register::X0);
            } else if ($var->type === StackObject::TYPE_STRING) {
                $this->g->printString(Register::X0);
            } else if ($var->type === StackObject::TYPE_FLOAT) {
                $this->g->printFloat();
            } else if ($var->type === StackObject::TYPE_BOOL) {
                $this->g->printBool(Register::X0);
            } else if ($var->type === StackObject::TYPE_RUNE) {
                $this->g->printInteger(Register::X0);
            } else {
                // para otros tipos, imprimir su representación entera (por ejemplo, la dirección en memoria)
                $this->g->printInteger(Register::X0);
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

                // si el tipo es string
                if ($type->primitive()->getText() === 'string')
                {
                    $array = $this->visit($context->expr(0));
                    $arrayObject = $this->g->arrayObject();
                    $arrayObject->id = $context->ID(0)->getText();
                    $arrayObject->dimensions = $arrayDimensions;
                    $this->g->pushConstant($arrayObject, $array);
                    return;
                }
                // visitar el arreglo
                else
                {
                    $array = $this->visit($context->expr(0));
                    $arrayObject = $this->g->arrayObject();
                    $arrayObject->id = $context->ID(0)->getText();
                    $arrayObject->dimensions = $arrayDimensions;
                    $this->g->pushConstant($arrayObject, $array);
                    return;
                }
            }

            $varName = $context->ID(0)->getText();
            $this->g->Comment("Declare variable: {$varName}");

            if ($context->expr(0) === null) {
                // si no hay una expresión de inicialización, se asigna un valor por defecto
                $this->defaultValueForType($type, $varName);

                if ($this->insideFunction !== "") {
                    $localObject = $this->g->getFrameLocal($this->framePointerOffset);
                    $valueObject = $this->g->popObject(Register::X0);

                    $this->g->mov(Register::X1, $this->framePointerOffset * 16);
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
                $localObject = $this->g->getFrameLocal($this->framePointerOffset);
                $valueObject = $this->g->popObject(Register::X0);

                $this->g->mov(Register::X1, $this->framePointerOffset * 16);
                $this->g->sub(Register::X1, Register::FP, Register::X1);
                $this->g->str(Register::X0, Register::X1);

                $localObject->type = $valueObject->type;
                $this->framePointerOffset++;
                return;
            }

            $this->g->tagObject($varName);      // nombrar el ultimo elemento de la pila
            $this->g->endInstruction();
        }
        else
        {
            foreach ($context->expr() as $i => $expr) {
                $this->g->Comment("Declare variable: {$varName}");
                $this->visit($expr);

                if ($this->insideFunction !== "") {
                    $localObject = $this->g->getFrameLocal($this->framePointerOffset);
                    $valueObject = $this->g->popObject(Register::X0);

                    $this->g->mov(Register::X1, $this->framePointerOffset * 16);
                    $this->g->sub(Register::X1, Register::FP, Register::X1);
                    $this->g->str(Register::X0, Register::X1);

                    $localObject->type = $valueObject->type;
                    $this->framePointerOffset++;
                    return;
                }

                $varName = $context->ID($i)->getText();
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
            $localObject = $this->g->getFrameLocal($this->framePointerOffset);
            $valueObject = $this->g->popObject(Register::X0);

            $this->g->mov(Register::X1, $this->framePointerOffset * 16);
            $this->g->sub(Register::X1, Register::FP, Register::X1);
            $this->g->str(Register::X0, Register::X1);

            $localObject->type = $valueObject->type;
            $this->framePointerOffset++;
            return;
        }

        $this->g->tagObject($constName);      // nombrar el ultimo elemento de la pila
        $this->g->endInstruction();
        return;
    }

    public function visitShortVarDcl(ShortVarDclContext $context):void
    {
        if (count($context->ID()) === 1){
            $this->visit($context->expr(0));

            if ($this->insideFunction !== "") {
                $localObject = $this->g->getFrameLocal($this->framePointerOffset);
                $valueObject = $this->g->popObject(Register::X0);

                $this->g->mov(Register::X1, $this->framePointerOffset * 16);
                $this->g->sub(Register::X1, Register::FP, Register::X1);
                $this->g->str(Register::X0, Register::X1);

                $localObject->type = $valueObject->type;
                $this->framePointerOffset++;
                return;
            }

            $varName = $context->ID(0)->getText();
            $this->g->tagObject($varName);
        }
        else
        {
            foreach ($context->expr() as $i => $expr) {
                $this->visit($expr);

                if ($this->insideFunction !== "") {
                    $localObject = $this->g->getFrameLocal($this->framePointerOffset);
                    $valueObject = $this->g->popObject(Register::X0);

                    $this->g->mov(Register::X1, $this->framePointerOffset * 16);
                    $this->g->sub(Register::X1, Register::FP, Register::X1);
                    $this->g->str(Register::X0, Register::X1);

                    $localObject->type = $valueObject->type;
                    $this->framePointerOffset++;
                }

                $varName = $context->ID($i)->getText();
                $this->g->tagObject($varName);
            }
        }
        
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
        $varName = $context->expr(0);
        
        if ($varName instanceof IdContext) {
            $varName = $varName->getText();

            $this->g->Comment("Assign to variable: {$varName}");

            $this->visit($context->expr(1));
            $lastValue = $this->g->popObject(Register::X0);             // obtener valor a asignar

            [$offset, $varObject] = $this->g->getObject($varName);

            if ($this->insideFunction !== "") {
                $this->g->mov(Register::X1, $offset * 16);
                $this->g->sub(Register::X1, Register::FP, Register::X1);
                $this->g->str(Register::X0, Register::X1);
                return;
            }

            $this->g->mov(Register::X1, $offset);
            $this->g->add(Register::X1, Register::SP, Register::X1);    // calcular dirección de la variable

            // mover a x2 el valor actual de la variable para operaciones compuestas
            $this->g->ldr(Register::X2, Register::X1);

            switch ($context->asgnOp()->getText())
            {
                case '+=':
                    $this->g->add(Register::X0, Register::X2, Register::X0);
                    break;
                case '-=':
                    $this->g->sub(Register::X0, Register::X2, Register::X0);
                    break;
                case '*=':
                    $this->g->mul(Register::X0, Register::X2, Register::X0);
                    break;
                case '/=':
                    $this->g->sdiv(Register::X0, Register::X2, Register::X0);
                    break;
            }

            $this->g->str(Register::X0, Register::X1);                  // almacenar valor en la dirección de la variable

            $varObject->type = $lastValue->type;                        // actualizar tipo de la variable

            // en el lenguaje se define que una asignación retorna un valor
            $this->g->push(Register::X0);
            $this->g->pushObject($this->g->cloneObject($lastValue));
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
            $physicalOffset = $varObject->offset;

            $this->g->mov(Register::X1, $physicalOffset * 16);
            $this->g->sub(Register::X1, Register::FP, Register::X1);

            $register = $varObject->type === StackObject::TYPE_FLOAT ? Register::S0 : Register::X0;

            $this->g->ldr($register, Register::X1);
            $this->g->push($register);
        }
        else
        {
            $this->g->mov(Register::X1, $dynamicOffset);
            $this->g->add(Register::X1, Register::SP, Register::X1);
            
            $register = $varObject->type === StackObject::TYPE_FLOAT ? Register::S0 : Register::X0;
            
            $this->g->ldr($register, Register::X1);
            $this->g->push($register);
        }

        $newObject = $this->g->cloneObject($varObject);
        $newObject->id = null;
        $newObject->depth = $this->g->currentDepth();
        
        $this->g->pushObject($newObject);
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
            $this->g->mov(Register::X1, $offset * 16);
            $this->g->sub(Register::X1, Register::FP, Register::X1);
            $this->g->str(Register::X0, Register::X1);
            return;
        }

        $this->g->mov(Register::X1, $offset);
        $this->g->add(Register::X1, Register::SP, Register::X1);    // calcular dirección de la variable

        // mover a x2 el valor actual de la variable para operaciones compuestas
        $this->g->ldr(Register::X2, Register::X1);
        $this->g->add(Register::X0, Register::X2, Register::X0);    // realizar incremento
        $this->g->str(Register::X0, Register::X1);                  // almacenar valor en la dirección de la variable

        // en el lenguaje se define que una asignación retorna un valor
        $this->g->push(Register::X0);
        $this->g->pushObject($this->g->cloneObject($varObject));    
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
        $this->visit($context->forInit());      // Visit init statement
        $this->g->setLabel($startLabel);        // Set the start label
        
        $this->visit($context->expr(0));        // Visit condition 
        $this->g->popObject(Register::X0);      // Pop condition value

        $this->g->cbz(Register::X0, $endLabel); // If condition is false, jump to end
        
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

        $this->g->setLabel($incrementLabel);    // Set the increment label
        $this->g->Comment("Visiting for increment");
        $this->visit($context->expr(1));        // Visit increment statement

        $this->g->b($startLabel);               // Jump to start
        $this->g->setLabel($endLabel);          // Set the end label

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

    public function visitFuncDcl(FuncDclContext $context): void
    {

        $baseOffset = 2;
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
        $returnOffset = $frameVisitor->baseOffset;

        $totalFrameSize = $baseOffset + $paramsOffset + $localOffset + $returnOffset;

        $funcName = $context->ID()?->getText() ?? "";

        $funcType = StackObject::TYPE_VOID;
        if ($context->returnTypeList() !== null) {
            $typeNode = $context->returnTypeList()->type();
            $typeText = is_array($typeNode)
                ? (($typeNode[0] ?? null)?->getText() ?? '')
                : ($typeNode?->getText() ?? '');

            if ($typeText === 'float') {
                $funcType = StackObject::TYPE_FLOAT;
            } else if ($typeText === 'int') {
                $funcType = StackObject::TYPE_INT;
            } else if ($typeText === 'string') {
                $funcType = StackObject::TYPE_STRING;
            } else if ($typeText === 'bool') {
                $funcType = StackObject::TYPE_BOOL;
            } else if ($typeText === 'rune') {
                $funcType = StackObject::TYPE_RUNE;
            } else if (str_contains($typeText, '[')) {
                $funcType = StackObject::TYPE_ARRAY;
            }
        }

        $this->declaredFunctions[$funcName] = new FunctionMetadata($totalFrameSize, $funcType);

        $prevInstrucions = $this->g->getInstructions();
        $this->g->setInstructions([]);

        $paramCounter = 0;
        foreach ($params as $param) {
            if ($param instanceof ValueParamContext) {
                $paramTypeText = $param->type()?->getText() ?? '';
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
                }

                $this->g->pushObject(new StackObject(
                    $paramType,
                    16,
                    $this->g->currentDepth(),
                    $param->ID()?->getText() ?? null,
                    offset: $baseOffset + $paramCounter
                ));
                $paramCounter++;
            }
            else {

            }
        }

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
            return;
        }

        if ($this->insideFunction === "") {
            throw new Exception("Return statement outside of function");
        }

        if (count($context->expList()->expr()) === 1) {
            $this->visit($context->expList()->expr(0));
            $this->g->popObject(Register::X0); // valor de retorno

            $frameSize = $this->declaredFunctions[$this->insideFunction]->FrameSize;
            $returnOffset = $frameSize - 1;

            $this->g->mov(Register::X1, $returnOffset * 16);
            $this->g->sub(Register::X1, Register::FP, Register::X1); // calcular dirección de retorno
            $this->g->str(Register::X0, Register::X1);
            $this->g->b($this->returnLabel);

            $this->g->endInstruction();
            return;
        }
        // múltiples retornos
        else{

        }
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

            // si no existe la función en el mapa de funciones declaradas
            if (!isset($this->declaredFunctions[$funcName])) {
                throw new Exception("Function {$funcName} not declared");
            }

            // TODO: Embeded functions call

            $postFuncCallLabel = $this->g->getLabel();

            $baseOffset = 2;
            $stackElementSize = 16;
            $this->g->mov(Register::X0, $baseOffset * $stackElementSize);
            $this->g->sub(Register::SP, Register::SP, Register::X0);

            $argCount = 0;
            if ($callContext->argList() !== null) {
                $this->g->Comment("Visiting function parameters");
                $args = $callContext->argList()->arg();
                $args = is_array($args) ? $args : [$args];

                foreach ($args as $param) {
                    $this->visit($param);
                }

                $argCount = count($args);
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

            // obtener el valor de retorno
            $returnOffset = $frameSize - 1;
            $this->g->mov(Register::X4, $returnOffset * $stackElementSize);
            $this->g->sub(Register::X4, Register::FP, Register::X4);
            $this->g->ldr(Register::X4, Register::X4);

            // 4. Regresar el FP al contexto de ejecución anterior
            $this->g->mov(Register::X1, $stackElementSize);
            $this->g->sub(Register::X1, Register::FP, Register::X1);
            $this->g->ldr(Register::FP, Register::X1);

            // 5. Regresar el SP al contexto de ejecución anterior
            $this->g->mov(Register::X0, $stackElementSize * $frameSize);
            $this->g->add(Register::SP, Register::SP, Register::X0);

            // 6. Regresar el valor de retorno, si no es void
            if ($this->declaredFunctions[$funcName]->ReturnType !== StackObject::TYPE_VOID) {
                $this->g->push(Register::X4);
                $this->g->pushObject(new StackObject(
                    $this->declaredFunctions[$funcName]->ReturnType,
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
        $this->g->mov(Register::X1, $baseOffset);
        $this->g->add(Register::X1, Register::SP, Register::X1);

        // Convierte índice lineal a desplazamiento en bytes (16 por elemento).
        $this->g->mov(Register::X4, 16);
        $this->g->mul(Register::X2, Register::X2, Register::X4);

        // Dirección final = base - desplazamiento (stack decrece).
        $this->g->sub(Register::X1, Register::X1, Register::X2);

        // Selecciona registro según tipo del elemento.
        $targetRegister = $baseObject->type === StackObject::TYPE_FLOAT ? Register::S0 : Register::X0;

        // Carga el elemento desde memoria.
        $this->g->ldr($targetRegister, Register::X1);

        // Vuelve a apilar el valor cargado.
        $this->g->push($targetRegister);

        // Clona metadata para el valor resultante.
        $resultObject = $this->g->cloneObject($baseObject);

        // Ya no representa una variable con id.
        $resultObject->id = null;

        // Marca profundidad actual.
        $resultObject->depth = $this->g->currentDepth();

        // El resultado es un elemento, no un arreglo completo.
        $resultObject->dimensions = null;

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