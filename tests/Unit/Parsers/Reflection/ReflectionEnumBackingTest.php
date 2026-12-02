<?php

namespace StubTests\Unit\Parsers\Reflection;

use PHPUnit\Framework\Attributes\IgnoreDeprecations;
use PHPUnit\Framework\Attributes\RequiresPhp;
use PHPUnit\Framework\TestCase;
use StubTests\Framework\Model\PHPEnum;
use StubTests\Framework\Parsers\Reflection\ReflectionEnumParser;
use StubTests\Framework\Parsers\Reflection\Wrappers\AdaptedReflectionClass;
use StubTests\Unit\Parsers\Reflection\fixtures\IntBackedEnumFixture;

/**
 * Runs real reflection through the Stage 1 adapter and the Stage 2 enum parser for the backing
 * type and case values, the data EnumBackingTypeCheck and EnumCaseValuesCheck compare.
 * Deprecations are ignored because Stage 1 calls every getter, deprecated ones included.
 */
#[IgnoreDeprecations]
class ReflectionEnumBackingTest extends TestCase
{
    public function testIntBackedEnumKeepsIntegerValues(): void
    {
        $enum = $this->parse(IntBackedEnumFixture::class);

        self::assertTrue($enum->isBacked());
        self::assertSame('int', $enum->getBackingType());
        self::assertSame(['Low' => 1, 'High' => 10], $enum->getCaseValues());
    }

    #[RequiresPhp('>= 8.4.0')]
    public function testInternalStringBackedEnum(): void
    {
        $enum = $this->parse(\PropertyHookType::class);

        self::assertTrue($enum->isBacked());
        self::assertSame('string', $enum->getBackingType());
        self::assertSame(['Get' => 'get', 'Set' => 'set'], $enum->getCaseValues());
    }

    #[RequiresPhp('>= 8.4.0')]
    public function testPureEnumHasNoBackingTypeOrValues(): void
    {
        $enum = $this->parse(\RoundingMode::class);

        self::assertFalse($enum->isBacked());
        self::assertNull($enum->getBackingType());
        self::assertSame([], $enum->getCaseValues());
    }

    public function testNonEnumClassRecordsNoBacking(): void
    {
        $adapted = new AdaptedReflectionClass(new \ReflectionClass(\ArrayObject::class));

        self::assertNull($adapted->getBackingType());
        self::assertSame([], $adapted->getCaseBackingValues());
    }

    private function parse(string $enumName): PHPEnum
    {
        return (new ReflectionEnumParser())->parse(new AdaptedReflectionClass(new \ReflectionClass($enumName)));
    }
}
