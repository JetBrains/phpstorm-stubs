<?php

namespace StubTests\Framework\Validator\Classes\Constants;

use StubTests\Framework\Model\PHPClassConstant;
use StubTests\Framework\Validator\AbstractConstantFlagCheck;
use StubTests\Framework\Validator\KnownProblems\CheckType;
use StubTests\Framework\Validator\Services\TypeResolver;

/**
 * Validates that the type a stub declares on a class/interface/enum constant matches reflection
 * (typed class constants, PHP 8.3+).
 *
 * Only declared types are compared. Most internal constants are typed in reflection, but the stubs
 * type only some of them, so an untyped stub constant is not reported. When reflection has no type
 * but the stub declares one, that is not reported either: a constant can gain its type in a later
 * PHP version, and a constant declaration cannot carry a version-specific type.
 *
 * Types are normalized before comparison (union order, FQN prefixes), like property types.
 *
 * Known problems are supported at two granularities:
 * - entity-level: EntityType::CLASS_TYPE + classId + 'ClassConstantsTypeCheck'
 *   → skips all type checks for the class.
 * - constant-level: EntityType::CLASS_CONSTANT + '\ClassName::CONST_NAME' + 'ClassConstantsTypeCheck'
 *   → skips only that specific mismatch.
 */
class ClassConstantsTypeCheck extends AbstractConstantFlagCheck
{
    public function supports(string $phpVersion): bool
    {
        return version_compare($phpVersion, '8.3', '>=');
    }

    protected function getCheckName(): CheckType
    {
        return CheckType::CLASS_CONSTANTS_TYPE;
    }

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

    private static function typeString(PHPClassConstant $constant): ?string
    {
        $type = $constant->getType()?->toString();
        return $type !== null && $type !== '' ? $type : null;
    }
}
