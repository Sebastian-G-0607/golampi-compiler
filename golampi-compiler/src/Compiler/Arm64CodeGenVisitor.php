<?php

use Context\ArrayAccessContext;
use Context\ArrayTypeAltContext;
use Context\AssignContext;
use Context\DeclContext;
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
use Dom\Comment;
use Slim\Psr7\Message;
use Context\AddSubContext;
use Context\MulDivModContext;
use Context\ExprStmtContext;
use Context\NegateContext;
use Context\RelationalContext;
use Context\EqualityContext;
use Context\AndContext;
use Context\OrContext;
use Context\ParensContext;
use Context\FloatContext;
use Context\BoolContext;
use Context\NilContext;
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
use Context\NotContext;
use Context\PostIncContext;
use Context\PostDecContext;

class Arm64CodeGenVisitor extends GolampiBaseVisitor
{
    public string $output;
    public array $functions = [];
    public ArmGenerator $g;

    public function __construct(array $functions, public ErrorsTable $errorRepo, string $output = ""){
        $this->functions = $functions;
        $this->output = $output;
        $this->g = new ArmGenerator();
    }
    
    public function executeMain(): void
    {
        if (!isset($this->functions['main'])) {
            $this->output .= $this->errorRepo->addSemantic("Function 'main' not found", 0, 0);
            return;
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
        return;
    }

    public function visitRune(RuneContext $ctx): void
    {
        return;
    }

    public function visitBool(BoolContext $ctx): void
    {
        return;
    }

    public function visitFloat(FloatContext $ctx): void
    {
        return;
    }

    public function visitAddSub(AddSubContext $context): void
    {
        // left operand
        $this->visit($context->expr(0));
        // right operand
        $this->visit($context->expr(1));

        // pop operands from stack
        $this->g->popObject(Register::X1); // right operand
        $this->g->popObject(Register::X0); // left operand

        // operation
        $op = $context->op->getText();
        if ($op === '+') {
            $this->g->comment("Perform addition");
            $this->g->add(Register::X0, Register::X0, Register::X1);
        } else {
            $this->g->comment("Perform subtraction");
            $this->g->sub(Register::X0, Register::X0, Register::X1);
        }

        // push result back to stack
        $this->g->push(Register::X0);
        $intObject = $this->g->intObject();
        $this->g->pushObject($this->g->cloneObject($intObject));

        return;
    }

    public function visitMulDivMod(MulDivModContext $context): void
    {
                // left operand
        $this->visit($context->expr(0));
        // right operand
        $this->visit($context->expr(1));

        // pop operands from stack
        $right = $this->g->popObject(Register::X1); // right operand
        $left = $this->g->popObject(Register::X0); // left operand

        // operation
        $op = $context->op->getText();
        if ($op === '*') {
            $this->g->comment("Perform multiplication");
            $this->g->mul(Register::X0, Register::X0, Register::X1);
        } else if ($op === '/') {
            $this->g->comment("Perform division");
            $this->g->div(Register::X0, Register::X0, Register::X1);
        } else {
            $this->g->comment("Perform modulus");
            // $this->g->mod(Register::X0, Register::X0, Register::X1);
        }

        // push result back to stack
        $this->g->push(Register::X0);
        $this->g->pushObject($this->g->cloneObject($left));

        return;
    }

    public function visitExprStmt(ExprStmtContext $context): void
    {
        $this->visit($context->expr());
        $this->g->popObject(Register::X0); // limpiar resultado de la expresión
        return;
    }

    public function visitPrintlnStmt(PrintlnStmtContext $ctx): void
    {
        // Evaluar argumentos
        $this->visit($ctx->argList(0));

        $var = $this->g->popObject(Register::X0);

        $this->g->printInteger(Register::X0);

        return;
    }

    public function visitVarDcl(VarDclContext $context): void
    {
        $varName = $context->ID(0)->getText();
        $this->g->Comment("Declare variable: {$varName}");

        $this->visit($context->expr(0));
        $this->g->tagObject($varName);      // nombrar el ultimo elemento de la pila
        return;
    }

    public function visitAssign(AssignContext $context): void
    {
        $varName = $context->expr(0);
        
        if ($varName instanceof IdContext) {
            $varName = $varName->getText();

            $this->g->Comment("Assign to variable: {$varName}");

            $this->visit($context->expr(1));
            $lastValue = $this->g->popObject(Register::X0); // obtener valor a asignar

            [$offset, $varObject] = $this->g->getObject($varName);

            $this->g->mov(Register::X1, $offset);
            $this->g->add(Register::X1, Register::SP, Register::X1);    // calcular dirección de la variable
            $this->g->str(Register::X0, Register::X1);                  // almacenar valor en la dirección de la variable

            $varObject->type = $lastValue->type; // actualizar tipo de la variable

            // en el lenguaje se define que una asignación retorna un valor
            $this->g->push(Register::X0);
            $this->g->pushObject($this->g->cloneObject($lastValue));
        }
        
        return;
    }

    public function visitId(IdContext $ctx): void
    {
        $varName = $ctx->getText();
        $this->g->Comment("Access variable: {$varName}");

        [$offset, $varObject] = $this->g->getObject($varName);

        $this->g->mov(Register::X1, $offset);
        $this->g->add(Register::X1, Register::SP, Register::X1);    // calcular dirección de la variable
        $this->g->ldr(Register::X0, Register::X1);                  // cargar valor de la variable

        // push del valor al stack
        $this->g->push(Register::X0);
        $this->g->pushObject($this->g->cloneObject($varObject));

        return;
    }
}