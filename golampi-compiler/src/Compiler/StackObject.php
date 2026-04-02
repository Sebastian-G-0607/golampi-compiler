<?php

class StackObject
{
    const TYPE_INT = 'Int';
    const TYPE_FLOAT = 'Float';
    const TYPE_STRING = 'String';
    const TYPE_BOOL = 'Bool';

    public string $type;
    public int $length;
    public int $depth;
    public ?string $id;

    public function __construct(string $type, int $length, int $depth, ?string $id = null)
    {
        $this->type = $type;
        $this->length = $length;
        $this->depth = $depth;
        $this->id = $id;
    }
}
