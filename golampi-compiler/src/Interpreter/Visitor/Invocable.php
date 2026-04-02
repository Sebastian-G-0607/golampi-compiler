<?php

use Context\ArgListContext;

interface Invocable
{
    public function arity(): int;
    public function invoke(array $args, InterpreterVisitor $visitor, ?ArgListContext $context = null): ValueWrapper;
}