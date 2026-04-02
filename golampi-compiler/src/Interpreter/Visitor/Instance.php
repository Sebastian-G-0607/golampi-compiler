<?php

use Exception;

class Instance extends ValueWrapper
{
    public $LanguageClass;
    public array $Properties = [];

    public $ToString;

    public function __construct($languageClass, callable $toString)
    {
        $this->LanguageClass = $languageClass;
        $this->Properties = [];
        $this->ToString = function() use ($toString) {
            return $toString($this);
        };
    }

    public function Set(string $name, ValueWrapper $value): void
    {
        $this->Properties[$name] = $value;
    }

    public function Get(string $name): ValueWrapper
    {
        if (array_key_exists($name, $this->Properties)) {
            return $this->Properties[$name];
        }

        $method = $this->LanguageClass->GetMethod($name);
        if ($method !== null) {
            return new FunctionValue($method->Bind($this), $name);
        }

        throw new Exception("Property not found: {$name}");
    }

    public function __toString(): string
    {
        if ($this->ToString) {
            return ($this->ToString)();
        }
        return "Instance of " . get_class($this->LanguageClass);
    }

    public function __clone(): void
    {
        // Hacer una copia profunda de todas las propiedades
        foreach ($this->Properties as $key => $value) {
            if ($value instanceof ValueWrapper) {
                $this->Properties[$key] = clone $value;
            }
        }
    }
}
