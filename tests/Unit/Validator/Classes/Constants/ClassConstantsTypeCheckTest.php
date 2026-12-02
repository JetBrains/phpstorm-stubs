<?php

namespace StubTests\Unit\Validator\Classes\Constants;

use PHPUnit\Framework\Attributes\DataProvider;
use StubTests\Framework\Model\PHPClassConstant;
use StubTests\Framework\Parsers\Types\TypeStringParser;
use StubTests\Framework\Runner\PhpVersionRange;
use StubTests\Framework\Runner\PhpVersions;
use StubTests\Framework\Validator\Classes\Constants\ClassConstantsTypeCheck;
use StubTests\Framework\Validator\Contracts\EntityTypeConfig;
use StubTests\Framework\Validator\KnownProblems\CheckType;
use StubTests\Framework\Validator\KnownProblems\EntityType;
use StubTests\Framework\Validator\KnownProblems\KnownProblemsProvider;
use StubTests\Framework\Validator\KnownProblems\ProblemDefinition;
use StubTests\Framework\Validator\KnownProblems\ProblemType;
use StubTests\Framework\Validator\KnownProblemsRegistry;
use StubTests\Unit\Validator\CheckTestCase;

class ClassConstantsTypeCheckTest extends CheckTestCase
{
    private const string CLASS_ID = '\\Attribute';

    protected function setUp(): void
    {
        parent::setUp();
        KnownProblemsRegistry::reset();
    }

    protected function tearDown(): void
    {
        KnownProblemsRegistry::reset();
        parent::tearDown();
    }

    public function testSupportsFromPhp83(): void
    {
        $check = new ClassConstantsTypeCheck();
        $this->assertFalse($check->supports(PhpVersions::PHP_8_2->value));
        $this->assertTrue($check->supports(PhpVersions::PHP_8_3->value));
        $this->assertTrue($check->supports(PhpVersions::LATEST->value));
    }

    /**
     * @return array<string, array{?string, ?string}>
     */
    public static function passingTypes(): array
    {
        return [
            'same scalar' => ['int', 'int'],
            'same nullable' => ['?string', '?string'],
            'union in another order' => ['int|string', 'string|int'],
            'class name with and without leading backslash' => ['\\Foo\\Bar', 'Foo\\Bar'],
            'untyped in stubs is not reported' => ['int', null],
            'untyped in reflection is not reported' => [null, 'int'],
            'untyped on both sides' => [null, null],
        ];
    }

    #[DataProvider('passingTypes')]
    public function testPasses(?string $reflType, ?string $stubType): void
    {
        $result = $this->runCheck($reflType, $stubType, '8.3');

        $this->assertFalse($result->hasFailures(), implode('; ', $result->getFailures()));
    }

    /**
     * @return array<string, array{string, string, string}>
     */
    public static function mismatchedTypes(): array
    {
        return [
            'different scalar' => ['int', 'string', "Constant \\Attribute::TARGET_CLASS type is 'int' in PHP 8.4 but 'string' in stubs"],
            'nullable in stubs only' => ['string', '?string', "Constant \\Attribute::TARGET_CLASS type is 'string' in PHP 8.4 but 'string|null' in stubs"],
            'narrower union in stubs' => ['int|string', 'int', "Constant \\Attribute::TARGET_CLASS type is 'int|string' in PHP 8.4 but 'int' in stubs"],
        ];
    }

    #[DataProvider('mismatchedTypes')]
    public function testMismatchFails(string $reflType, string $stubType, string $expectedMessage): void
    {
        $result = $this->runCheck($reflType, $stubType, '8.4');

        $this->assertSame([self::CLASS_ID . '::TARGET_CLASS' => $expectedMessage], $result->getFailures());
    }

    public function testRunBelowPhp83ComparesNothing(): void
    {
        $result = $this->runCheck('int', 'string', '8.2');

        $this->assertFalse($result->hasFailures());
    }

    public function testConstantMissingFromReflectionIsLeftToTheConstantsCheck(): void
    {
        $reflClass = $this->makeClass(self::CLASS_ID);
        $stubClass = $this->makeClass(self::CLASS_ID, constants: [$this->typedConstant('TARGET_CLASS', 'string')]);

        $result = (new ClassConstantsTypeCheck($this->createMockReflectionProviderWithClasses([$reflClass])))
            ->run($this->stubsWithClasses([$stubClass]), self::CLASS_ID, '8.4');

        $this->assertFalse($result->hasFailures());
    }

    public function testInterfaceConstantMismatchFails(): void
    {
        $interfaceId = '\\DateTimeInterface';
        $reflInterface = $this->makeInterface($interfaceId);
        $reflInterface->setConstants([$this->typedConstant('ATOM', 'string')]);
        $stubInterface = $this->makeInterface($interfaceId);
        $stubInterface->setConstants([$this->typedConstant('ATOM', 'int')]);

        $stubs = $this->createMockStorageManager();
        $stubs->method('getInterfaces')->willReturn([$stubInterface]);
        $check = new ClassConstantsTypeCheck(
            $this->createMockReflectionProviderWithInterfaces([$reflInterface]),
            entityTypeConfig: EntityTypeConfig::forInterface()
        );

        $result = $check->run($stubs, $interfaceId, '8.4');

        $this->assertSame(
            [$interfaceId . '::ATOM' => "Constant \\DateTimeInterface::ATOM type is 'string' in PHP 8.4 but 'int' in stubs"],
            $result->getFailures()
        );
    }

    public function testConstantLevelKnownProblemSkipsOnlyThatConstant(): void
    {
        $reflClass = $this->makeClass(self::CLASS_ID, constants: [
            $this->typedConstant('TARGET_CLASS', 'int'),
            $this->typedConstant('TARGET_METHOD', 'int'),
        ]);
        $stubClass = $this->makeClass(self::CLASS_ID, constants: [
            $this->typedConstant('TARGET_CLASS', 'string'),
            $this->typedConstant('TARGET_METHOD', 'string'),
        ]);
        $registry = $this->registryWith(EntityType::CLASS_CONSTANT, self::CLASS_ID . '::TARGET_CLASS');

        $result = (new ClassConstantsTypeCheck($this->createMockReflectionProviderWithClasses([$reflClass]), $registry))
            ->run($this->stubsWithClasses([$stubClass]), self::CLASS_ID, '8.4');

        $this->assertSame([self::CLASS_ID . '::TARGET_METHOD'], array_keys($result->getFailures()));
    }

    public function testClassLevelKnownProblemSkipsTheClass(): void
    {
        $registry = $this->registryWith(EntityType::CLASS_TYPE, self::CLASS_ID);

        $result = $this->runCheck('int', 'string', '8.4', $registry);

        $this->assertFalse($result->hasFailures());
    }

    private function runCheck(?string $reflType, ?string $stubType, string $phpVersion, ?KnownProblemsRegistry $registry = null)
    {
        $reflClass = $this->makeClass(self::CLASS_ID, constants: [$this->typedConstant('TARGET_CLASS', $reflType)]);
        $stubClass = $this->makeClass(self::CLASS_ID, constants: [$this->typedConstant('TARGET_CLASS', $stubType)]);

        return (new ClassConstantsTypeCheck($this->createMockReflectionProviderWithClasses([$reflClass]), $registry))
            ->run($this->stubsWithClasses([$stubClass]), self::CLASS_ID, $phpVersion);
    }

    private function typedConstant(string $name, ?string $type): PHPClassConstant
    {
        $constant = $this->makeClassConstant($name, 1);
        if ($type !== null) {
            $constant->setType((new TypeStringParser())->parse($type, static fn (string $typeName): string => $typeName));
        }
        return $constant;
    }

    private function stubsWithClasses(array $classes)
    {
        $stubs = $this->createMockStorageManager();
        $stubs->method('getClasses')->willReturn($classes);
        return $stubs;
    }

    private function registryWith(EntityType $entityType, string $entityId): KnownProblemsRegistry
    {
        $provider = $this->createStub(KnownProblemsProvider::class);
        $provider->method('getProblems')->willReturn([
            new ProblemDefinition(
                entityType: $entityType,
                entityId: $entityId,
                type: ProblemType::INTERNAL_IMPLEMENTATION,
                affectedChecks: [CheckType::CLASS_CONSTANTS_TYPE],
                versionRange: new PhpVersionRange(PhpVersions::EARLIEST, PhpVersions::LATEST),
                reason: 'Type skip'
            ),
        ]);
        KnownProblemsRegistry::reset();
        return KnownProblemsRegistry::getInstance($provider);
    }
}
