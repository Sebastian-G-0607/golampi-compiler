<?php

use Context\ArgListContext;

class LanguageClass implements Invocable
{
    public string $Nombre;
    public array $Props;
    public array $Methods;

    public function __construct(string $nombre, array $props, ?array $methods)
    {
        $this->Nombre = $nombre;
        $this->Props = $props;
        $this->Methods = $methods ?? [];
    }

    public function GetMethod(string $name): ?ForeignFunction
    {
        return $this->Methods[$name] ?? null;
    }

    public function arity(): int
    {
        $constructor = $this->GetMethod("constructor");
        if ($constructor !== null) {
            return $constructor->arity();
        }
        return 0;
    }

    public function invoke(array $args, InterpreterVisitor $visitor, ?ArgListContext $context = null): ValueWrapper
    {
        return new VoidValue();
    }
}
