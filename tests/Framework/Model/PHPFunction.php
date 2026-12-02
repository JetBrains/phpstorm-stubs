<?php

namespace StubTests\Framework\Model;

use StubTests\Framework\Model\Types\PhpType;

class PHPFunction extends PHPNamespacedElement
{
    protected ?PhpType $returnTypesFromSignature = null;
    protected bool $isDeprecated = false;
    protected array $parameters = [];
    protected bool $hasTentativeReturnType = false;

    public function getReturnTypeFromSignature(): ?PhpType
    {
        return $this->returnTypesFromSignature;
    }

    public function setReturnTypeFromSignature(PhpType $returnTypesFromSignature): void
    {
        $this->returnTypesFromSignature = $returnTypesFromSignature;
    }

    public function isDeprecated(): bool
    {
        return $this->isDeprecated;
    }

    public function setDeprecated(bool $isDeprecated): void
    {
        $this->isDeprecated = $isDeprecated;
    }

    public function getParameters(): array
    {
        return $this->parameters;
    }

    public function setParameters(array $parameters): void
    {
        $this->parameters = $parameters;
    }

    public function setHasTentativeReturnType(bool $hasTentativeReturnType): void
    {
        $this->hasTentativeReturnType = $hasTentativeReturnType;
    }

    public function hasTentativeReturnType(): bool
    {
        return $this->hasTentativeReturnType;
    }
}
