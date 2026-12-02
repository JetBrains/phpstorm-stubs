<?php

namespace StubTests\Framework\Validator\Classes\Constants;

use StubTests\Framework\Model\Access\AccessModifier;
use StubTests\Framework\Model\PHPClassConstant;
use StubTests\Framework\Model\PHPClassLikeObject;
use StubTests\Framework\Model\PHPEnum;
use StubTests\Framework\Model\PHPInterface;
use StubTests\Framework\Validator\AbstractConstantFlagCheck;
use StubTests\Framework\Validator\KnownProblems\CheckType;
use StubTests\Framework\Validator\Services\TypeResolver;

/**
 * Validates the type a stub declares on a class/interface/enum constant (typed class constants,
 * PHP 8.3+) against reflection, in every PHP version where the constant exists.
 *
 * A stub cannot make a constant's type depend on the PHP version, so a stub type applies to every
 * version. If a user overrides the constant without a type in a version where PHP itself has no
 * type on it (any version before 8.3, or a later one before the constant gained its type), the stub
 * type makes that legal override look incompatible. So:
 *
 * - stub typed, reflection typed: the types must match (normalized: union order, FQN prefixes);
 * - stub typed, reflection untyped: reported when the constant can be overridden in that version;
 * - stub untyped: never reported. Leaving the type out is always safe, so the check never asks
 *   for a type to be added.
 *
 * A constant cannot be overridden (so a stub type cannot break an override) when it is private or
 * final, when its class is final or an enum, or when it belongs to an interface before PHP 8.1
 * (interface constants became overridable in 8.1).
 *
 * Known problems are supported at two granularities:
 * - entity-level: EntityType::CLASS_TYPE + classId + 'ClassConstantsTypeCheck'
 *   → skips all type checks for the class.
 * - constant-level: EntityType::CLASS_CONSTANT + '\ClassName::CONST_NAME' + 'ClassConstantsTypeCheck'
 *   → skips only that specific mismatch.
 */
class ClassConstantsTypeCheck extends AbstractConstantFlagCheck
{
    protected function getCheckName(): CheckType
    {
        return CheckType::CLASS_CONSTANTS_TYPE;
    }

    protected function describeMismatchInEntity(
        PHPClassLikeObject $reflEntity,
        string $constantEntityId,
        PHPClassConstant $reflConstant,
        PHPClassConstant $stubConstant,
        string $phpVersion
    ): ?string {
        $stubType = self::typeString($stubConstant);
        if ($stubType !== null
            && self::typeString($reflConstant) === null
            && self::canBeOverridden($reflEntity, $reflConstant, $phpVersion)
        ) {
            return "Constant {$constantEntityId} has no type in PHP {$phpVersion} but '{$stubType}' in stubs;"
                . ' it can be overridden there, so an untyped override would look incompatible (remove the type from the stub)';
        }

        return $this->describeMismatch($constantEntityId, $reflConstant, $stubConstant, $phpVersion);
    }

    /**
     * Compares the two types when both sides declare one.
     */
    protected function describeMismatch(
        string $constantEntityId,
        PHPClassConstant $reflConstant,
        PHPClassConstant $stubConstant,
        string $phpVersion
    ): ?string {
        $stubType = self::typeString($stubConstant);
        $reflType = self::typeString($reflConstant);
        if ($stubType === null || $reflType === null) {
            return null;
        }

        if (TypeResolver::normalizeType($stubType) === TypeResolver::normalizeType($reflType)) {
            return null;
        }

        return "Constant {$constantEntityId} type is '{$reflType}' in PHP {$phpVersion} but '{$stubType}' in stubs";
    }

    private static function canBeOverridden(PHPClassLikeObject $reflEntity, PHPClassConstant $reflConstant, string $phpVersion): bool
    {
        if ($reflConstant->isFinal() || $reflConstant->getAccess() === AccessModifier::PRIVATE) {
            return false;
        }
        if ($reflEntity instanceof PHPEnum || $reflEntity->isFinal()) {
            return false;
        }
        if ($reflEntity instanceof PHPInterface && version_compare($phpVersion, '8.1', '<')) {
            return false;
        }
        return true;
    }

    private static function typeString(PHPClassConstant $constant): ?string
    {
        $type = $constant->getType()?->toString();
        return $type !== null && $type !== '' ? $type : null;
    }
}
