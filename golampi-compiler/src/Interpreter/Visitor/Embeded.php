<?php

use Context\ArgListContext;

class Embeded
{
    public static function Generate(Environment $env)
    {
        $env->declareVariable("fmtPrintln", new FunctionValue(new FmtPrint(), "fmtPrintln"));
        $env->declareVariable("len", new FunctionValue(new Len(), "len"));
        $env->declareVariable("now", new FunctionValue(new Now(), "now"));
        $env->declareVariable("substr", new FunctionValue(new Substr(),"substr"));
        $env->declareVariable("typeOf", new FunctionValue(new TypeOf(), "typeOf"));
    }
}

class FmtPrint implements Invocable
{
    public function arity(): int
    {
        return -1;
    }

    public function invoke(array $args, InterpreterVisitor $visitor, ?ArgListContext $context = null): ValueWrapper
    {
        if (sizeof($args) == 0) {
            throw new Exception("fmt.Println requires at least one argument");
        }

        $output = "";

        for ($i = 0; $i < count($args); $i++) {
            $arg = $args[$i];
            if ($arg instanceof IntValue) {
                $output .= (string)$arg->value;
            } elseif ($arg instanceof FloatValue) {
                $output .= (string)$arg->value;
            } elseif ($arg instanceof StringValue) {
                $output .= $arg->value;
            } elseif ($arg instanceof BoolValue) {
               $output .= $arg->value ? 'true' : 'false';
            } elseif ($arg instanceof RuneValue) {
                $output .= ord($arg->value);
            } elseif ($arg instanceof VoidValue) {
                $visitor->output .= $visitor->errorRepo->addSemantic("fmtPrintln: cannot print void value",
                    $context->arg($i)->expr()->start->getLine(), $context->arg($i)->expr()->start->getCharPositionInLine() + 1
                );
            } elseif ($arg instanceof FunctionValue) {
                $output .= $visitor->errorRepo->addSemantic("fmtPrintln: cannot print a function value '{$arg->name}'",
                    $context->arg($i)->expr()->start->getLine(), $context->arg($i)->expr()->start->getCharPositionInLine() + 1
                );
            } elseif ($arg instanceof NilValue) {
                $output .= "nil";
            } else {
                $visitor->output .= $visitor->errorRepo->addSemantic("fmtPrintln: unsupported value type " . get_class($arg),
                    $context->arg($i)->expr()->start->getLine(), $context->arg($i)->expr()->start->getCharPositionInLine() + 1
                );
            }
            $output .= " ";
        }

        $output .= "\n";

        // $visitor->output .= $output;

        return new VoidValue();
    }
}

class Len implements Invocable
{
    public function arity(): int
    {
        return 1;
    }

    public function invoke(array $args, InterpreterVisitor $visitor, ?ArgListContext $context = null): ValueWrapper
    {
        if (sizeof($args) == 0) {
            $line = 0; $col = 0;
            if ($context !== null) {
                $tok = $context->getStart();
                $line = $tok->getLine();
                $col  = $tok->getCharPositionInLine() + 1;
            }
            $visitor->output .= $visitor->errorRepo->addSemantic("len requires exactly one argument", $line, $col);
            return new NilValue();
        }

        $arg = $args[0];

        if ($arg instanceof StringValue) {
            return new IntValue(mb_strlen($arg->value));
        } else if ($arg instanceof ArrayValue) {
            if (!($arg->isMultiDimensional())) {
                return new IntValue(count($arg->array->Properties));
            } else {
                $line = 0; $col = 0;
                if ($context !== null) {
                    $tok = $context->getStart();
                    $line = $tok->getLine();
                    $col  = $tok->getCharPositionInLine() + 1;
                }
                $visitor->output .= $visitor->errorRepo->addSemantic("Cannot get length of multi-dimensional array", $line, $col);
                return new NilValue();
            }
        }
        else {
            $line = 0; $col = 0;
            if ($context !== null && method_exists($context, 'arg') && $context->arg() !== null && count($context->arg()) > 0) {
                $tok = $context->arg(0)->expr()->getStart();
                $line = $tok->getLine();
                $col  = $tok->getCharPositionInLine() + 1;
            } elseif ($context !== null) {
                $tok = $context->getStart();
                $line = $tok->getLine();
                $col  = $tok->getCharPositionInLine() + 1;
            }
            $visitor->output .= $visitor->errorRepo->addSemantic("len: unsupported value type " . get_class($arg), $line, $col);
            return new NilValue();
        }
    }
}

class Now implements Invocable
{
    public function arity(): int
    {
        return 0;
    }

    public function invoke(array $args, InterpreterVisitor $visitor, ?ArgListContext $context = null): ValueWrapper
    {
        if (sizeof($args) === 0 || $args === null) {
            return new StringValue(date('Y-m-d H:i:s'));
        }

        $line = 0; $col = 0;
        if ($context !== null) {
            $tok = $context->getStart();
            $line = $tok->getLine();
            $col  = $tok->getCharPositionInLine() + 1;
        }
        $visitor->output .= $visitor->errorRepo->addSemantic("now does not take any arguments", $line, $col);
        return new NilValue();
    }
}

class Substr implements Invocable
{
    public function arity(): int
    {
        return 3;
    }

    public function invoke(array $args, InterpreterVisitor $visitor, ?ArgListContext $context = null): ValueWrapper
    {
        if (sizeof($args) !== 3) {
            $line = 0; $col = 0;
            if ($context !== null) {
                $tok = $context->getStart();
                $line = $tok->getLine();
                $col  = $tok->getCharPositionInLine() + 1;
            }
            $visitor->output .= $visitor->errorRepo->addSemantic("substr requires exactly three arguments", $line, $col);
            return new NilValue();
        }

        $str = $args[0];
        $start = $args[1];
        $length = $args[2];

        if (!($str instanceof StringValue) || !($start instanceof IntValue) || !($length instanceof IntValue)) {
            $line = 0; $col = 0;
            if ($context !== null && method_exists($context, 'arg') && $context->arg() !== null && count($context->arg()) > 0) {
                $tok = $context->arg(0)->expr()->getStart();
                $line = $tok->getLine();
                $col  = $tok->getCharPositionInLine() + 1;
            } elseif ($context !== null) {
                $tok = $context->getStart();
                $line = $tok->getLine();
                $col  = $tok->getCharPositionInLine() + 1;
            }
            $visitor->output .= $visitor->errorRepo->addSemantic("substr: invalid argument types", $line, $col);
            return new NilValue();
        }

        return new StringValue(mb_substr($str->value, $start->value, $length->value));
    }
}

class TypeOf implements Invocable
{
    use TypeHelpers;
    public function arity(): int
    {
        return 1;
    }

    public function invoke(array $args, InterpreterVisitor $visitor, ?ArgListContext $context = null): ValueWrapper
    {
        if (sizeof($args) !== 1) {
            $line = 0; $col = 0;
            if ($context !== null) {
                $tok = $context->getStart();
                $line = $tok->getLine();
                $col  = $tok->getCharPositionInLine() + 1;
            }
            $visitor->output .= $visitor->errorRepo->addSemantic("typeOf requires exactly one argument", $line, $col);
            return new NilValue();
        }

        $arg = $args[0];

        if (!($arg instanceof ValueWrapper)) {
            $line = 0; $col = 0;
            if ($context !== null && method_exists($context, 'arg') && $context->arg() !== null && count($context->arg()) > 0) {
                $tok = $context->arg(0)->expr()->getStart();
                $line = $tok->getLine();
                $col  = $tok->getCharPositionInLine() + 1;
            } elseif ($context !== null) {
                $tok = $context->getStart();
                $line = $tok->getLine();
                $col  = $tok->getCharPositionInLine() + 1;
            }
            $visitor->output .= $visitor->errorRepo->addSemantic("typeOf: invalid argument type", $line, $col);
            return new NilValue();
        }

        return new StringValue($this->resolveType(get_class($arg)));
    }
}