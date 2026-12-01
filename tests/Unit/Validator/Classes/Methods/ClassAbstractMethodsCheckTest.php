<?php

namespace StubTests\Unit\Validator\Classes\Methods;

use PHPUnit\Framework\Attributes\DataProvider;
use StubTests\Framework\Model\PHPClass;
use StubTests\Framework\Runner\PhpVersionRange;
use StubTests\Framework\Runner\PhpVersions;
use StubTests\Framework\Validator\Classes\Methods\ClassAbstractMethodsCheck;
use StubTests\Framework\Validator\Contracts\CheckResultSet;
use StubTests\Framework\Validator\KnownProblems\CheckType;
use StubTests\Framework\Validator\KnownProblems\EntityType;
use StubTests\Framework\Validator\KnownProblems\InMemoryKnownProblemsProvider;
use StubTests\Framework\Validator\KnownProblems\ProblemDefinition;
use StubTests\Framework\Validator\KnownProblems\ProblemType;
use StubTests\Framework\Validator\KnownProblemsRegistry;
use StubTests\Unit\Validator\CheckTestCase;

class ClassAbstractMethodsCheckTest extends CheckTestCase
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

    public function testSupportsAllPhpVersions(): void
    {
        $check = new ClassAbstractMethodsCheck();
        $this->assertTrue($check->supports(PhpVersions::EARLIEST->value));
        $this->assertTrue($check->supports(PhpVersions::LATEST->value));
    }

    public static function matchingFlags(): array
    {
        return ['both abstract' => [true], 'both concrete' => [false]];
    }

    #[DataProvider('matchingFlags')]
    public function testMatchingFlagPasses(bool $isAbstract): void
    {
        $result = $this->runCheck(
            [$this->makeMethod('__toString', isAbstract: $isAbstract)],
            $this->makeStubClass([$this->makeMethod('__toString', isAbstract: $isAbstract)])
        );

        $this->assertFalse($result->hasFailures());
        $this->assertSame(1, $result->getSuccessCount());
    }

    public function testAbstractInReflectionButConcreteInStubsFails(): void
    {
        $result = $this->runCheck(
            [$this->makeMethod('__toString', isAbstract: true)],
            $this->makeStubClass([$this->makeMethod('__toString')])
        );

        $this->assertSame(
            ['\\ReflectionFunctionAbstract::__toString' => 'Method \\ReflectionFunctionAbstract::__toString is abstract in PHP 8.4 but non-abstract in stubs'],
            $result->getFailures()
        );
    }

    public function testConcreteInReflectionButAbstractInStubsFails(): void
    {
        $result = $this->runCheck(
            [$this->makeMethod('getName')],
            $this->makeStubClass([$this->makeMethod('getName', isAbstract: true)])
        );

        $this->assertSame(
            ['\\ReflectionFunctionAbstract::getName' => 'Method \\ReflectionFunctionAbstract::getName is non-abstract in PHP 8.4 but abstract in stubs'],
            $result->getFailures()
        );
    }

    public function testInterfaceMethodNoClassImplementsStaysAbstract(): void
    {
        // An abstract class that leaves an interface method unimplemented: PHP reports it abstract.
        $interface = $this->makeInterface('\\Reflector', [$this->makeMethod('__toString', isAbstract: true)]);

        $result = $this->runCheck(
            [$this->makeMethod('__toString', isAbstract: true)],
            $this->makeStubClass([], interfaces: [$interface])
        );

        $this->assertFalse($result->hasFailures());
    }

    public function testConcreteMethodThatStubsOnlyInheritFromAnInterfaceFails(): void
    {
        // PHP implements the method in the class, but the stubs only have the interface's declaration.
        $interface = $this->makeInterface('\\Reflector', [$this->makeMethod('__toString', isAbstract: true)]);

        $result = $this->runCheck(
            [$this->makeMethod('__toString')],
            $this->makeStubClass([], interfaces: [$interface])
        );

        $this->assertSame(
            'Method \\ReflectionFunctionAbstract::__toString is non-abstract in PHP 8.4 but abstract in stubs',
            $result->getFailures()['\\ReflectionFunctionAbstract::__toString']
        );
    }

    public function testParentImplementationWinsOverTheInterfaceDeclaration(): void
    {
        $interface = $this->makeInterface('\\Reflector', [$this->makeMethod('__toString', isAbstract: true)]);
        $parent = new PHPClass();
        $parent->setId('\\Base');
        $parent->setMethods([$this->makeMethod('__toString')]);

        $result = $this->runCheck(
            [$this->makeMethod('__toString')],
            $this->makeStubClass([], parentClass: $parent, interfaces: [$interface])
        );

        $this->assertFalse($result->hasFailures());
    }

    public function testMethodMissingFromStubsIsLeftToTheExistsCheck(): void
    {
        $result = $this->runCheck([$this->makeMethod('__toString', isAbstract: true)], $this->makeStubClass([]));

        $this->assertFalse($result->hasFailures());
    }

    public function testMethodLevelKnownProblemSkipsTheMismatch(): void
    {
        KnownProblemsRegistry::reset();
        $registry = KnownProblemsRegistry::getInstance(new InMemoryKnownProblemsProvider([
            new ProblemDefinition(
                entityType: EntityType::METHOD,
                entityId: '\\ReflectionFunctionAbstract::__toString',
                type: ProblemType::INTERNAL_IMPLEMENTATION,
                affectedChecks: [CheckType::CLASS_ABSTRACT_METHODS],
                versionRange: new PhpVersionRange(PhpVersions::EARLIEST, PhpVersions::LATEST),
                reason: 'Method-level skip'
            ),
        ]));

        $result = $this->runCheck(
            [$this->makeMethod('__toString', isAbstract: true)],
            $this->makeStubClass([$this->makeMethod('__toString')]),
            $registry
        );

        $this->assertFalse($result->hasFailures());
        $this->assertStringContainsString('Method-level skip', implode("\n", $result->getSuccesses()));
    }

    public function testClassMissingFromReflectionFails(): void
    {
        $stubs = $this->createMockStorageManager();
        $stubs->method('getClasses')->willReturn([$this->makeStubClass([])]);

        $result = (new ClassAbstractMethodsCheck($this->createMockReflectionProvider()))
            ->run($stubs, '\\ReflectionFunctionAbstract', '8.4');

        $this->assertStringContainsString('not found in reflection', $result->getFailures()['\\ReflectionFunctionAbstract']);
    }

    private function makeStubClass(array $methods, ?PHPClass $parentClass = null, array $interfaces = []): PHPClass
    {
        return $this->makeClass('\\ReflectionFunctionAbstract', $methods, interfaces: $interfaces, parentClass: $parentClass);
    }

    private function runCheck(array $reflMethods, PHPClass $stubClass, ?KnownProblemsRegistry $registry = null): CheckResultSet
    {
        $reflClass = $this->makeClass('\\ReflectionFunctionAbstract', $reflMethods);
        $stubs = $this->createMockStorageManager();
        $stubs->method('getClasses')->willReturn([$stubClass]);

        return (new ClassAbstractMethodsCheck($this->createMockReflectionProvider([], [$reflClass]), $registry))
            ->run($stubs, '\\ReflectionFunctionAbstract', '8.4');
    }
}
