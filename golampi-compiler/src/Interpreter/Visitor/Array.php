<?php

use Context\ArgListContext;

class LanguageArray implements Invocable
{
    public array $Props;
    public array $Methods;
    public string $Type;
    private LanguageClass $equivalentClass;

    public function __construct()
    {
        $this->Props = [];
        $this->equivalentClass = new LanguageClass("[]", $this->Props, null);
    }

    public function arity(): int
    {
        return -1;
    }

    public function invoke(array $args, InterpreterVisitor $visitor, ?ArgListContext $context = null): ValueWrapper
    {
        $newInstance = new Instance($this->equivalentClass, function(Instance $instance) {
            $output = "[";
            $first = true;
            foreach ($instance->Properties as $value) {
                if (!$first) {
                    $output .= ",";
                }
                $output .= (string)$value;
                $first = false;
            }
            return $output . "]";
        });

        foreach ($args as $i => $value) {
            $name = (string)$i;
            $newInstance->Set($name, $value);
        }

        return new ArrayValue($newInstance, $this->Type);
    }

    public function SetType(string $type): void
    {
        $this->Type = $type;
    }
}
