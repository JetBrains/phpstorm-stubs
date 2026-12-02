<?php

namespace StubTests\Unit\Model\Types;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use StubTests\Framework\Model\Types\IntersectionType;
use StubTests\Framework\Model\Types\NoType;
use StubTests\Framework\Model\Types\NullableType;
use StubTests\Framework\Model\Types\PhpType;
use StubTests\Framework\Model\Types\StandaloneType;
use StubTests\Framework\Model\Types\UnionType;

/**
 * PhpType replaced the explicit five-class union in type declarations, so a type class that stops
 * implementing it, or a new one added beside it, must not go unnoticed.
 */
class PhpTypeTest extends TestCase
{
    /**
     * @return array<string, array{PhpType, string}>
     */
    public static function types(): array
    {
        $union = new UnionType();
        $union->addType(new StandaloneType('int'));
        $union->addType(new StandaloneType('string'));
        $intersection = new IntersectionType();
        $intersection->addType(new StandaloneType('Countable'));
        $intersection->addType(new StandaloneType('Traversable'));

        return [
            'standalone' => [new StandaloneType('int'), 'int'],
            'nullable' => [new NullableType(new StandaloneType('string')), 'string|null'],
            'union' => [$union, 'int|string'],
            'intersection' => [$intersection, 'Countable&Traversable'],
            'no type' => [new NoType(), ''],
        ];
    }

    #[DataProvider('types')]
    public function testEveryTypeIsAPhpTypeWithItsSignatureString(PhpType $type, string $expected): void
    {
        self::assertSame($expected, $type->toString());
    }

    public function testTheTypeNamespaceHoldsExactlyTheFiveTypesAndTheInterface(): void
    {
        $classes = array_map(
            static fn (string $file): string => basename($file, '.php'),
            glob(dirname((new \ReflectionClass(PhpType::class))->getFileName()) . '/*.php')
        );
        sort($classes);

        self::assertSame(['IntersectionType', 'NoType', 'NullableType', 'PhpType', 'StandaloneType', 'UnionType'], $classes);
    }
}
