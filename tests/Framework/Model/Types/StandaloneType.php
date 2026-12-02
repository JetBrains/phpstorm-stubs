<?php

namespace StubTests\Framework\Model\Types;

class StandaloneType implements PhpType
{
    private string $typeName;

    public function __construct(string $typeName)
    {
        $this->typeName = $typeName;
    }

    public function toString(): string
    {
        return $this->typeName;
    }
}
