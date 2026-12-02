<?php

namespace StubTests\Framework\Validator\Enums;

use StubTests\Framework\Storage\StubDataQueryInterface;
use StubTests\Framework\Validator\AbstractClassCheck;
use StubTests\Framework\Validator\Contracts\CheckResultSet;
use StubTests\Framework\Validator\KnownProblems\CheckType;
use StubTests\Framework\Validator\KnownProblems\EntityType;

/**
 * Validates that an enum's backing in stubs matches reflection: pure, `int` or `string`.
 *
 * Stubs mark a backed enum by implementing \BackedEnum rather than declaring `enum E: string`, and
 * leave the type to the case values (see StubEnumParser). So the check compares two things:
 * - backed or pure: reflection's backing type against the stub implementing \BackedEnum;
 * - the type, when the stub settles it (a declared type, or case values that all share one).
 *   When it does not, the type is left to EnumCaseValuesCheck, which reports the missing values.
 *
 * Known problems are supported at enum level:
 *  - EntityType::ENUM_TYPE + enumId + 'EnumBackingTypeCheck' → skips the enum.
 */
class EnumBackingTypeCheck extends AbstractClassCheck
{
    public function supports(string $phpVersion): bool
    {
        return true;
    }

    public function run(StubDataQueryInterface $stubs, string $entityId, string $phpVersion): CheckResultSet
    {
        $results = new CheckResultSet();

        if ($this->skipWithKnownProblem($results, EntityType::ENUM_TYPE->value, $entityId, CheckType::ENUM_BACKING_TYPE, $phpVersion)) {
            return $results;
        }

        $reflEnum = $this->findEnumById($this->reflectionProvider->getReflection($phpVersion), $entityId);
        if ($reflEnum === null) {
            $results->addFailure($entityId, "Enum {$entityId} not found in reflection data");
            return $results;
        }

        $stubEnum = $this->findEnumById($stubs, $entityId);
        if ($stubEnum === null) {
            $results->addFailure($entityId, "Enum {$entityId} not found in stubs");
            return $results;
        }

        $reflType = $reflEnum->getBackingType();
        $stubType = $stubEnum->getBackingType();
        if ($stubEnum->isBacked() && $reflType === null) {
            $message = "Enum {$entityId} is pure in PHP {$phpVersion} but backed in stubs (it implements \\BackedEnum)";
        } elseif (!$stubEnum->isBacked() && $reflType !== null) {
            $message = "Enum {$entityId} is {$reflType}-backed in PHP {$phpVersion} but pure in stubs (it does not implement \\BackedEnum)";
        } elseif ($stubType !== null && $stubType !== $reflType) {
            $message = "Enum {$entityId} is {$reflType}-backed in PHP {$phpVersion} but {$stubType}-backed in stubs";
        } else {
            $results->addSuccess($entityId);
            return $results;
        }

        $results->addFailure($entityId, $message);
        return $results;
    }
}
