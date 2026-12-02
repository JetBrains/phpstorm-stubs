<?php

namespace StubTests\Unit\Parsers\Reflection\fixtures;

/**
 * Typed class constants (PHP 8.3+) of every shape ClassConstantsTypeCheck compares, next to an
 * untyped one, read through real reflection by ReflectionConstantTypeTest.
 */
class TypedConstantsFixture
{
    public const int SCALAR = 1;
    public const ?string NULLABLE = null;
    public const int|string UNION = 'a';
    public const \ArrayObject|null OBJECT = null;
    public const UNTYPED = 2;
}
