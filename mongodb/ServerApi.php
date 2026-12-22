<?php

namespace MongoDB\Driver;

use MongoDB\BSON\Serializable;
use stdClass;

final class ServerApi implements Serializable
{
    public const V1 = '1';

    final public function __construct(string $version, ?bool $strict = null, ?bool $deprecationErrors = null) {}

    final public static function __set_state(array $properties): ServerApi {}

    final public function bsonSerialize(): stdClass {}

    final public function __unserialize(array $data): void {}

    final public function __serialize(): array {}
}
