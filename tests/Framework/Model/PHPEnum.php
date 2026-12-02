<?php

namespace StubTests\Framework\Model;

class PHPEnum extends PHPClassLikeObject
{
    /** @var string[] */
    private array $cases = [];
    private bool $isBacked = false;
    private ?string $backingType = null;

    /** @var array<string, int|string> */
    private array $caseValues = [];

    /** @return string[] */
    public function getCaseNames(): array
    {
        return $this->cases;
    }

    public function setCases(array $cases): void
    {
        $this->cases = $cases;
    }

    public function addCase(string $case): void
    {
        $this->cases[] = $case;
    }

    public function isBacked(): bool
    {
        return $this->isBacked;
    }

    public function setIsBacked(bool $isBacked): void
    {
        $this->isBacked = $isBacked;
    }

    /**
     * 'int' or 'string' for a backed enum. Null for a pure enum, and also for a stub enum that is
     * backed but whose type its stub does not settle (see StubEnumParser).
     */
    public function getBackingType(): ?string
    {
        return $this->backingType;
    }

    public function setBackingType(?string $backingType): void
    {
        $this->backingType = $backingType;
    }

    /**
     * Backing value per case name. Only cases that have a value appear.
     *
     * @return array<string, int|string>
     */
    public function getCaseValues(): array
    {
        return $this->caseValues;
    }

    /** @param array<string, int|string> $caseValues */
    public function setCaseValues(array $caseValues): void
    {
        $this->caseValues = $caseValues;
    }
}
