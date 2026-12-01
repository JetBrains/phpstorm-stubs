<?php

namespace StubTests\Framework\Validator\Classes\Methods;

use StubTests\Framework\Model\PHPMethod;
use StubTests\Framework\Validator\AbstractMemberFlagCheck;
use StubTests\Framework\Validator\Contracts\DescribesMethodMismatch;
use StubTests\Framework\Validator\Contracts\MemberKind;
use StubTests\Framework\Validator\KnownProblems\CheckType;

/**
 * Validates that the `abstract` modifier on methods in stubs matches reflection.
 *
 * For each class identified by $entityId the validator:
 * 1. Iterates all methods reported by reflection for the class, inherited ones included.
 * 2. Looks up each method in the version-filtered stub hierarchy (parent classes
 *    and interfaces), stripping PS_UNRESERVE_PREFIX_ where needed.
 * 3. If the stub method is not found it is silently skipped — existence is
 *    ClassMethodsExistCheck's responsibility.
 * 4. When both sides are found, their isAbstract flags are compared and any
 *    mismatch is reported as a failure.
 *
 * Interface methods are abstract on both sides: reflection reports them so, and the stubs
 * parser marks them so. A method that a class takes only from an interface therefore stays
 * abstract unless some class in the stub hierarchy implements it — which is what PHP says too.
 *
 * Registered for classes only. Every interface method is abstract on both sides, and an enum
 * cannot have abstract methods, so on an enum the check could only report the methods the engine
 * supplies itself (cases(), from(), tryFrom()) that an enum stub leaves to UnitEnum/BackedEnum.
 *
 * Known problems are supported at two granularities:
 * - class-level: EntityType::CLASS_TYPE + classId + 'ClassAbstractMethodsCheck'
 *   → skips all abstract-method checks for the class.
 * - method-level: EntityType::METHOD + '\ClassName::methodName' + 'ClassAbstractMethodsCheck'
 *   → skips only that specific mismatch.
 */
class ClassAbstractMethodsCheck extends AbstractMemberFlagCheck implements DescribesMethodMismatch
{
    protected function memberKind(): MemberKind
    {
        return MemberKind::METHOD;
    }

    protected function getCheckName(): CheckType
    {
        return CheckType::CLASS_ABSTRACT_METHODS;
    }

    public function describeMethodMismatch(string $methodEntityId, PHPMethod $reflMethod, PHPMethod $stubMethod, string $phpVersion): ?string
    {
        $reflIsAbstract = $reflMethod->isAbstract();
        $stubIsAbstract = $stubMethod->isAbstract();

        if ($reflIsAbstract === $stubIsAbstract) {
            return null;
        }

        $expected = $reflIsAbstract ? 'abstract' : 'non-abstract';
        $actual = $stubIsAbstract ? 'abstract' : 'non-abstract';

        return "Method {$methodEntityId} is {$expected} in PHP {$phpVersion} but {$actual} in stubs";
    }
}
