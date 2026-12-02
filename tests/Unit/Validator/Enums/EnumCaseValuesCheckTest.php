<?php

namespace StubTests\Unit\Validator\Enums;

use StubTests\Framework\Model\PHPEnum;
use StubTests\Framework\Runner\PhpVersionRange;
use StubTests\Framework\Runner\PhpVersions;
use StubTests\Framework\Validator\Contracts\CheckResultSet;
use StubTests\Framework\Validator\Enums\EnumCaseValuesCheck;
use StubTests\Framework\Validator\KnownProblems\CheckType;
use StubTests\Framework\Validator\KnownProblems\EntityType;
use StubTests\Framework\Validator\KnownProblems\InMemoryKnownProblemsProvider;
use StubTests\Framework\Validator\KnownProblems\ProblemDefinition;
use StubTests\Framework\Validator\KnownProblems\ProblemType;
use StubTests\Framework\Validator\KnownProblemsRegistry;
use StubTests\Unit\Validator\CheckTestCase;

class EnumCaseValuesCheckTest extends CheckTestCase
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
        $check = new EnumCaseValuesCheck();
        $this->assertTrue($check->supports(PhpVersions::PHP_8_1->value));
        $this->assertTrue($check->supports(PhpVersions::LATEST->value));
    }

    public function testMatchingValuesPass(): void
    {
        $result = $this->runCheck(
            $this->backed(['Get' => 'get', 'Set' => 'set']),
            $this->backed(['Get' => 'get', 'Set' => 'set'])
        );

        $this->assertFalse($result->hasFailures());
        $this->assertSame(1, $result->getSuccessCount());
    }

    public function testPureEnumPasses(): void
    {
        $result = $this->runCheck(
            $this->makeEnum('\\PropertyHookType', cases: ['Get']),
            $this->makeEnum('\\PropertyHookType', cases: ['Get'])
        );

        $this->assertFalse($result->hasFailures());
    }

    public function testDifferentValueFails(): void
    {
        $result = $this->runCheck(
            $this->backed(['Get' => 'get', 'Set' => 'set']),
            $this->backed(['Get' => 'get', 'Set' => 'write'])
        );

        $this->assertSame(
            ['\\PropertyHookType' => "Enum \\PropertyHookType case values differ from PHP 8.4: Set is 'write' in stubs, expected 'set'"],
            $result->getFailures()
        );
    }

    public function testValuesAreComparedStrictly(): void
    {
        $result = $this->runCheck($this->backed(['Get' => 1]), $this->backed(['Get' => '1']));

        $this->assertSame(
            "Enum \\PropertyHookType case values differ from PHP 8.4: Get is '1' in stubs, expected 1",
            $result->getFailures()['\\PropertyHookType']
        );
    }

    public function testCaseWithoutAValueInStubsFails(): void
    {
        $result = $this->runCheck(
            $this->backed(['Get' => 'get', 'Set' => 'set']),
            $this->makeEnum('\\PropertyHookType', cases: ['Get', 'Set'], backingType: 'string', caseValues: ['Get' => 'get'])
        );

        $this->assertSame(
            "Enum \\PropertyHookType case values differ from PHP 8.4: Set has no value in stubs, expected 'set'",
            $result->getFailures()['\\PropertyHookType']
        );
    }

    public function testCaseMissingFromStubsIsLeftToTheCasesCheck(): void
    {
        $result = $this->runCheck(
            $this->backed(['Get' => 'get', 'Set' => 'set']),
            $this->backed(['Get' => 'get'])
        );

        $this->assertFalse($result->hasFailures());
    }

    public function testAllMismatchesAreListed(): void
    {
        $result = $this->runCheck(
            $this->backed(['Get' => 'get', 'Set' => 'set']),
            $this->backed(['Get' => 'GET', 'Set' => 'SET'])
        );

        $this->assertSame(
            "Enum \\PropertyHookType case values differ from PHP 8.4: Get is 'GET' in stubs, expected 'get'; Set is 'SET' in stubs, expected 'set'",
            $result->getFailures()['\\PropertyHookType']
        );
    }

    public function testEnumMissingFromStubsFails(): void
    {
        $result = $this->runCheck($this->backed(['Get' => 'get']), null);

        $this->assertStringContainsString('not found in stubs', $result->getFailures()['\\PropertyHookType']);
    }

    public function testKnownProblemSkipsTheEnum(): void
    {
        KnownProblemsRegistry::reset();
        $registry = KnownProblemsRegistry::getInstance(new InMemoryKnownProblemsProvider([
            new ProblemDefinition(
                entityType: EntityType::ENUM_TYPE,
                entityId: '\\PropertyHookType',
                type: ProblemType::INTERNAL_IMPLEMENTATION,
                affectedChecks: [CheckType::ENUM_CASE_VALUES],
                versionRange: new PhpVersionRange(PhpVersions::PHP_8_1, PhpVersions::LATEST),
                reason: 'Enum-level skip'
            ),
        ]));

        $result = $this->runCheck($this->backed(['Get' => 'get']), $this->backed(['Get' => 'GET']), $registry);

        $this->assertFalse($result->hasFailures());
        $this->assertStringContainsString('Enum-level skip', implode("\n", $result->getSuccesses()));
    }

    /** @param array<string, int|string> $caseValues */
    private function backed(array $caseValues): PHPEnum
    {
        return $this->makeEnum('\\PropertyHookType', cases: array_keys($caseValues), backingType: 'string', caseValues: $caseValues);
    }

    private function runCheck(PHPEnum $reflEnum, ?PHPEnum $stubEnum, ?KnownProblemsRegistry $registry = null): CheckResultSet
    {
        $stubs = $this->createMockStorageManager();
        $stubs->method('getEnums')->willReturn($stubEnum === null ? [] : [$stubEnum]);

        return (new EnumCaseValuesCheck($this->createMockReflectionProviderWithEnums([$reflEnum]), $registry))
            ->run($stubs, $reflEnum->getId(), '8.4');
    }
}
