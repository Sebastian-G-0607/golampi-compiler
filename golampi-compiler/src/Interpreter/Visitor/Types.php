<?php

abstract class ValueWrapper {}
interface ConstWrapper {}

class IntValue extends ValueWrapper {
    public function __construct(public int $value) {}
}

class IntConstValue extends IntValue implements ConstWrapper {
    public function __construct(int $value) {
        parent::__construct($value);
    }
}

class FloatValue extends ValueWrapper {
    public function __construct(public float $value) {}
}

class FloatConstValue extends FloatValue implements ConstWrapper {
    public function __construct(float $value) {
        parent::__construct($value);
    }
}

class StringValue extends ValueWrapper {
    public function __construct(public string $value) {}
}

class StringConstValue extends StringValue implements ConstWrapper {
    public function __construct(string $value) {
        parent::__construct($value);
    }
}

class BoolValue extends ValueWrapper {
    public function __construct(public bool $value) {}
}

class BoolConstValue extends BoolValue implements ConstWrapper {
    public function __construct(bool $value) {
        parent::__construct($value);
    }
}

class RuneValue extends ValueWrapper {
    public string $value;

    public function __construct(string $value) {
        if (mb_strlen($value) !== 1) {
            throw new \InvalidArgumentException("A Rune must be exactly one character.");
        }
        $this->value = $value;
    }
}

class RuneConstValue extends RuneValue implements ConstWrapper {
    public function __construct(string $value) {
        parent::__construct($value);
    }
}

class MultipleReturnValue extends ValueWrapper {
    public function __construct(public array $value) {}

    public function __clone(): void
    {
        // Hacer una copia profunda de todos los valores en el array
        foreach ($this->value as $key => $val) {
            if ($val instanceof ValueWrapper) {
                $this->value[$key] = clone $val;
            }
        }
    }
}

class NilValue extends ValueWrapper {
    public function __construct() {}
}

class VoidValue extends ValueWrapper {
    public function __construct() {}
}

class FunctionValue extends ValueWrapper {
    public function __construct(public Invocable $invocable, public string $name) {}
}

class InstanceValue extends ValueWrapper {
    public function __construct(public Instance $instance) {}

    public function __clone(): void
    {
        // Hacer una copia profunda del objeto Instance
        $this->instance = clone $this->instance;
    }
}

class ArrayValue extends ValueWrapper {
    public function __construct(public Instance $array, public string $type) {}

    public function isMultiDimensional(): bool
    {
        return preg_match('/^(?:\[\d+\]\s*){2,}\w+$/', $this->type) === 1;
    }

    public function __clone(): void
    {
        // Hacer una copia profunda del objeto Instance para evitar compartir referencias
        $this->array = clone $this->array;
    }
}