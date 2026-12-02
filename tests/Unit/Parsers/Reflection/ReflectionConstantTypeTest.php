<?php

namespace StubTests\Unit\Parsers\Reflection;

use PHPUnit\Framework\Attributes\IgnoreDeprecations;
use PHPUnit\Framework\Attributes\RequiresPhp;
use PHPUnit\Framework\TestCase;
use StubTests\Framework\Model\PHPClassConstant;
use StubTests\Framework\Parsers\Reflection\ReflectionClassParser;
use StubTests\Framework\Parsers\Reflection\Wrappers\AdaptedReflectionClass;
use StubTests\Framework\Validator\Services\TypeResolver;
use StubTests\Unit\Parsers\Reflection\fixtures\TypedConstantsFixture;

/**
 * Runs real reflection through the Stage 1 adapter and the Stage 2 class parser for class constant
 * types, the data ClassConstantsTypeCheck compares.
 * Deprecations are ignored because Stage 1 calls every getter, deprecated ones included.
 */
#[IgnoreDeprecations]
#[RequiresPhp('>= 8.3.0')]
class ReflectionConstantTypeTest extends TestCase
{
    public function testDeclaredTypesAreRead(): void
    {
        $types = $this->constantTypes(TypedConstantsFixture::class);

        self::assertSame('int', $types['SCALAR']);
        self::assertSame('string|null', $types['NULLABLE']);
        // PHP orders union members itself (it prints this one as string|int).
        self::assertSame(TypeResolver::normalizeType('int|string'), TypeResolver::normalizeType($types['UNION']));
        // Reflection names classes without the leading backslash; the check normalizes that away.
        self::assertSame('ArrayObject|null', $types['OBJECT']);
    }

    public function testUntypedConstantHasNoType(): void
    {
        self::assertNull($this->constantTypes(TypedConstantsFixture::class)['UNTYPED']);
    }

    public function testInternalConstantType(): void
    {
        self::assertSame('int', $this->constantTypes(\Attribute::class)['TARGET_CLASS']);
    }

    /**
     * @return array<string, ?string> constant name => type string, or null when untyped
     */
    private function constantTypes(string $className): array
    {
        $class = (new ReflectionClassParser())->parse(new AdaptedReflectionClass(new \ReflectionClass($className)));
        $types = [];
        foreach ($class->getConstants() as $constant) {
            /** @var PHPClassConstant $constant */
            $types[$constant->getName()] = $constant->getType()?->toString();
        }
        return $types;
    }
}
