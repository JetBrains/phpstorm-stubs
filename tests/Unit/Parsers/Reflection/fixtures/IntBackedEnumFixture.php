<?php

namespace StubTests\Unit\Parsers\Reflection\fixtures;

/**
 * An int-backed enum, for ReflectionEnum::getBackingType() and getBackingValue(): no internal
 * enum is int-backed, so the pipeline test needs one of its own.
 */
enum IntBackedEnumFixture: int
{
    case Low = 1;
    case High = 10;
}
