<?php

namespace StubTests\Framework\Model;

use StubTests\Framework\Model\Access\AccessModifier;
use StubTests\Framework\Model\Types\PhpType;

class PHPClassConstant extends BasePHPElement
{
    private mixed $value = null;
    private bool $isDeprecated = false;
    private ?string $parentId = null;
    private AccessModifier $accessModifier = AccessModifier::PUBLIC;
    private bool $isFinal = false;
    private ?PhpType $type = null;

    public function getValue(): mixed
    {
        return $this->value;
    }

    public function setValue(mixed $value): void
    {
        $this->value = $value;
    }

    public function isDeprecated(): bool
    {
        return $this->isDeprecated;
    }

    public function setDeprecated(bool $isDeprecated): void
    {
        $this->isDeprecated = $isDeprecated;
    }

    public function getParentId(): ?string
    {
        return $this->parentId;
    }

    public function setParentId(?string $parentId): void
    {
        $this->parentId = $parentId;
    }

    public function getAccess(): AccessModifier
    {
        return $this->accessModifier;
    }

    public function setAccess(AccessModifier $accessModifier): void
    {
        $this->accessModifier = $accessModifier;
    }

    public function isFinal(): bool
    {
        return $this->isFinal;
    }

    public function setIsFinal(bool $isFinal): void
    {
        $this->isFinal = $isFinal;
    }

    /**
     * The declared type (PHP 8.3+), or null when the constant has none.
     */
    public function getType(): ?PhpType
    {
        return $this->type;
    }

    public function setType(?PhpType $type): void
    {
        $this->type = $type;
    }
}
