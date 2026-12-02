<?php

namespace StubTests\Framework\Model;

use StubTests\Framework\Model\Access\AccessModifier;
use StubTests\Framework\Model\Types\PhpType;

class PHPProperty extends BasePHPElement
{
    private ?AccessModifier $accessModifier = null;
    private bool $isStatic = false;
    private bool $isReadonly = false;
    private ?PhpType $type = null;
    private mixed $defaultValue = null;
    private bool $hasDefaultValue = false;
    private bool $defaultValueResolved = true;

    public function getAccess(): ?AccessModifier
    {
        return $this->accessModifier;
    }

    public function setAccess(AccessModifier $accessModifier): void
    {
        $this->accessModifier = $accessModifier;
    }

    public function isStatic(): bool
    {
        return $this->isStatic;
    }

    public function setIsStatic(bool $isStatic): void
    {
        $this->isStatic = $isStatic;
    }

    public function isReadonly(): bool
    {
        return $this->isReadonly;
    }

    public function setIsReadonly(bool $isReadonly): void
    {
        $this->isReadonly = $isReadonly;
    }

    public function setTypeFromSignature(PhpType $type): void
    {
        $this->type = $type;
    }

    public function getType(): ?PhpType
    {
        return $this->type;
    }

    public function getDefaultValue(): mixed
    {
        return $this->defaultValue;
    }

    public function setDefaultValue(mixed $defaultValue): void
    {
        $this->defaultValue = $defaultValue;
        $this->hasDefaultValue = true;
    }

    public function hasDefaultValue(): bool
    {
        return $this->hasDefaultValue;
    }

    public function setHasDefaultValue(bool $hasDefaultValue): void
    {
        $this->hasDefaultValue = $hasDefaultValue;
    }

    /**
     * False when the property has a default that could not be evaluated, so the null
     * getDefaultValue() returns does not mean the default is null.
     */
    public function isDefaultValueResolved(): bool
    {
        return $this->defaultValueResolved;
    }

    public function setDefaultValueResolved(bool $defaultValueResolved): void
    {
        $this->defaultValueResolved = $defaultValueResolved;
    }
}
