<?php

namespace StubTests\Framework\Model\Types;

/**
 * A type in the framework's model: StandaloneType, NullableType, UnionType, IntersectionType,
 * or NoType for a declaration without a type.
 *
 * Only the string form is common to all of them. Code that needs the structure of a type (union
 * members, the type a nullable wraps) checks for the concrete class with instanceof.
 */
interface PhpType
{
    /**
     * The type as written in a signature, e.g. `int`, `string|null`, `A&B`; '' for NoType.
     */
    public function toString(): string;
}
