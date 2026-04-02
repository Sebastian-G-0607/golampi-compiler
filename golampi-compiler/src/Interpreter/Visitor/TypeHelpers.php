<?php

trait TypeHelpers
{
    public function getType(string $type): string
    {
        if (preg_match('/^(?:\[\d+\]\s*)+(\w+)$/', $type, $m)) {
            return ArrayValue::class;
        }

        return match ($type) {
            "int" => IntValue::class,
            "float" => FloatValue::class,
            "string" => StringValue::class,
            "bool" => BoolValue::class,
            "rune" => RuneValue::class,
            "nil" => NilValue::class,
            default => "Unknown type"
        };
    }

    public function defaultValue(string $type): ValueWrapper
    {
        if (preg_match('/^(?:\[\d+\]\s*)+(\w+)$/', $type, $m)) {
            return $this->buildDefaultArray($type);
        }

        return match ($type) {
            "int" => new IntValue(0),
            "float" => new FloatValue(0.0),
            "string" => new StringValue(""),
            "bool" => new BoolValue(false),
            "rune" => new RuneValue("\0"),
            "nil" => new NilValue(),
            default => "Unknown type "
        };
    }

    public function constValue(string $type, $value): ValueWrapper
    {
        return match ($type) {
            "int" => new IntConstValue($value),
            "float" => new FloatConstValue($value),
            "string" => new StringConstValue($value),
            "bool" => new BoolConstValue($value),
            "rune" => new RuneConstValue($value),
            "nil" => new NilValue(),
            default => "Unknown type "
        };
    }

    public function buildDefaultArray(string $type): ArrayValue
    {
        preg_match('/^\[(\d+)\]\s*(.+)$/', $type, $m);
        $size      = (int) $m[1];
        $innerType = trim($m[2]);

        $args = [];

        if (preg_match('/^(?:\[\d+\]\s*)+\w+$/', $innerType)) {
            for ($i = 0; $i < $size; $i++) {
                $args[] = $this->buildDefaultArray($innerType);
            }
        } else {
            for ($i = 0; $i < $size; $i++) {
                $args[] = $this->defaultValue($innerType);
            }
        }

        $arrayClass = new LanguageArray();
        $arrayClass->SetType($type);
        return $arrayClass->invoke($args, $this);
    }

    private function resolveType(string $type): string
    {
        return match ($type) {
            "IntValue" => "int",
            "FloatValue" => "float",
            "StringValue" => "string",
            "BoolValue" => "bool",
            "RuneValue" => "rune",
            "NilValue" => "nil",
            "ArrayValue" => "array",
            default => "Unknown type "
        };
    }
}