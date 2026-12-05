<?php

declare(strict_types=1);

namespace TestFixtures\InitMethod;

final class Constant
{
    private bool $booleanValue;
    private bool $configureCalled;

    public function __construct()
    {
        $this->setBooleanValue(false);
        $this->configureCalled = false;
    }

    public function configure(): void
    {
        $this->configureCalled = true;
    }

    public function getBooleanValue(): bool
    {
        return $this->booleanValue;
    }

    public function setBooleanValue(bool $booleanValue): void
    {
        $this->booleanValue = $booleanValue;
    }

    public function hasConfigureBeenCalled(): bool
    {
        return $this->configureCalled;
    }
}

final class MyService
{
    private ?int $known = null;
    private ?int $result = null;

    public function configure(): void
    {
        $this->setResult($this->known);
    }

    public function getResult(): ?int
    {
        return $this->result;
    }

    public function setKnown(int $known): void
    {
        $this->known = $known;
    }

    public function setResult(?int $result): void
    {
        $this->result = $result;
    }
}
