<?php

namespace StubTests\Unit\Validator\Enums;

use PHPUnit\Framework\Attributes\DataProvider;
use StubTests\Framework\Model\PHPEnum;
use StubTests\Framework\Runner\PhpVersionRange;
use StubTests\Framework\Runner\PhpVersions;
use StubTests\Framework\Validator\Contracts\CheckResultSet;
use StubTests\Framework\Validator\Enums\EnumBackingTypeCheck;
use StubTests\Framework\Validator\KnownProblems\CheckType;
use StubTests\Framework\Validator\KnownProblems\EntityType;
use StubTests\Framework\Validator\KnownProblems\InMemoryKnownProblemsProvider;
use StubTests\Framework\Validator\KnownProblems\ProblemDefinition;
use StubTests\Framework\Validator\KnownProblems\ProblemType;
use StubTests\Framework\Validator\KnownProblemsRegistry;
use StubTests\Unit\Validator\CheckTestCase;

class EnumBackingTypeCheckTest extends CheckTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->useNoKnownProblems();
    }

    protected function tearDown(): void
    {
        KnownProblemsRegistry::reset();
        parent::tearDown();
    }

    public function testSupportsAllVersions(): void
    {
        $check = new EnumBackingTypeCheck();
        $this->assertTrue($check->supports(PhpVersions::PHP_8_1->value));
        $this->assertTrue($check->supports(PhpVersions::LATEST->value));
    }

    public static function matchingTypes(): array
    {
        return ['pure' => [null], 'int' => ['int'], 'string' => ['string']];
    }

    #[DataProvider('matchingTypes')]
    public function testMatchingBackingTypePasses(?string $backingType): void
    {
        $result = $this->runCheck(
            $this->makeEnum('\\Kind', backingType: $backingType),
            $this->makeEnum('\\Kind', backingType: $backingType)
        );

        $this->assertFalse($result->hasFailures());
        $this->assertSame(1, $result->getSuccessCount());
    }

    public static function mismatchedTypes(): array
    {
        return [
            'backed in PHP, pure in stubs' => ['string', false, null, 'Enum \\Kind is string-backed in PHP 8.4 but pure in stubs (it does not implement \\BackedEnum)'],
            'pure in PHP, backed in stubs' => [null, true, 'int', 'Enum \\Kind is pure in PHP 8.4 but backed in stubs (it implements \\BackedEnum)'],
            'different backing types' => ['int', true, 'string', 'Enum \\Kind is int-backed in PHP 8.4 but string-backed in stubs'],
        ];
    }

    #[DataProvider('mismatchedTypes')]
    public function testMismatchedBackingFails(?string $reflType, bool $stubIsBacked, ?string $stubType, string $message): void
    {
        $result = $this->runCheck(
            $this->makeEnum('\\Kind', backingType: $reflType),
            $this->makeEnum('\\Kind', backingType: $stubType, isBacked: $stubIsBacked)
        );

        $this->assertSame(['\\Kind' => $message], $result->getFailures());
    }

    public function testBackedStubWhoseTypeIsNotSettledLeavesTheTypeToTheCaseValuesCheck(): void
    {
        // implements \BackedEnum, but no case values to take the type from
        $result = $this->runCheck(
            $this->makeEnum('\\Kind', backingType: 'string'),
            $this->makeEnum('\\Kind', isBacked: true)
        );

        $this->assertFalse($result->hasFailures());
    }

    public function testEnumMissingFromStubsFails(): void
    {
        $result = $this->runCheck($this->makeEnum('\\Kind'), null);

        $this->assertStringContainsString('not found in stubs', $result->getFailures()['\\Kind']);
    }

    public function testEnumMissingFromReflectionFails(): void
    {
        $stubs = $this->createMockStorageManager();
        $stubs->method('getEnums')->willReturn([$this->makeEnum('\\Kind')]);

        $result = (new EnumBackingTypeCheck($this->createMockReflectionProviderWithEnums()))->run($stubs, '\\Kind', '8.4');

        $this->assertStringContainsString('not found in reflection', $result->getFailures()['\\Kind']);
    }

    public function testKnownProblemSkipsTheEnum(): void
    {
        KnownProblemsRegistry::reset();
        $registry = KnownProblemsRegistry::getInstance(new InMemoryKnownProblemsProvider([
            new ProblemDefinition(
                entityType: EntityType::ENUM_TYPE,
                entityId: '\\Kind',
                type: ProblemType::INTERNAL_IMPLEMENTATION,
                affectedChecks: [CheckType::ENUM_BACKING_TYPE],
                versionRange: new PhpVersionRange(PhpVersions::PHP_8_1, PhpVersions::LATEST),
                reason: 'Enum-level skip'
            ),
        ]));

        $result = $this->runCheck(
            $this->makeEnum('\\Kind', backingType: 'string'),
            $this->makeEnum('\\Kind'),
            $registry
        );

        $this->assertFalse($result->hasFailures());
        $this->assertStringContainsString('Enum-level skip', implode("\n", $result->getSuccesses()));
    }

    private function runCheck(PHPEnum $reflEnum, ?PHPEnum $stubEnum, ?KnownProblemsRegistry $registry = null): CheckResultSet
    {
        $stubs = $this->createMockStorageManager();
        $stubs->method('getEnums')->willReturn($stubEnum === null ? [] : [$stubEnum]);

        return (new EnumBackingTypeCheck($this->createMockReflectionProviderWithEnums([$reflEnum]), $registry))
            ->run($stubs, $reflEnum->getId(), '8.4');
    }
}
