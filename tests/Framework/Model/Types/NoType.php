<?php

namespace StubTests\Framework\Model\Types;

class NoType implements PhpType
{
    public function toString(): string
    {
        return '';
    }
}
