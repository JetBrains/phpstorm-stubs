<?php

namespace StubTests\Framework\Validator\Enums;

use StubTests\Framework\Storage\StubDataQueryInterface;
use StubTests\Framework\Validator\AbstractClassCheck;
use StubTests\Framework\Validator\Contracts\CheckResultSet;
use StubTests\Framework\Validator\KnownProblems\CheckType;
use StubTests\Framework\Validator\KnownProblems\EntityType;

/**
 * Validates that the backing value of each enum case in stubs matches reflection.
 *
 * Direction: reflection → stubs. Values are compared strictly, so `'1'` does not match `1`.
 * A case missing from stubs is EnumCasesCheck's responsibility and is skipped here; a case that
 * stubs declare without a resolvable literal value is reported as having no value. Values on a
 * pure enum in reflection have nothing to compare against: EnumBackingTypeCheck reports those.
 *
 * Known problems are supported at enum level:
 *  - EntityType::ENUM_TYPE + enumId + 'EnumCaseValuesCheck' → skips the enum.
 */
class EnumCaseValuesCheck extends AbstractClassCheck
{
    public function supports(string $phpVersion): bool
    {
        return true;
    }

    public function run(StubDataQueryInterface $stubs, string $entityId, string $phpVersion): CheckResultSet
    {
        $results = new CheckResultSet();

        if ($this->skipWithKnownProblem($results, EntityType::ENUM_TYPE->value, $entityId, CheckType::ENUM_CASE_VALUES, $phpVersion)) {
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

        $stubCaseNames = array_flip($stubEnum->getCaseNames());
        $stubValues = $stubEnum->getCaseValues();
        $mismatches = [];
        foreach ($reflEnum->getCaseValues() as $caseName => $reflValue) {
            if (!isset($stubCaseNames[$caseName])) {
                continue;
            }
            if (!array_key_exists($caseName, $stubValues)) {
                $mismatches[] = "{$caseName} has no value in stubs, expected " . var_export($reflValue, true);
            } elseif ($stubValues[$caseName] !== $reflValue) {
                $mismatches[] = "{$caseName} is " . var_export($stubValues[$caseName], true) . ' in stubs, expected ' . var_export($reflValue, true);
            }
        }

        if ($mismatches === []) {
            $results->addSuccess($entityId);
            return $results;
        }

        $results->addFailure($entityId, "Enum {$entityId} case values differ from PHP {$phpVersion}: " . implode('; ', $mismatches));
        return $results;
    }
}
