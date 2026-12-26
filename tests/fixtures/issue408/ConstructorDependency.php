<?php

declare(strict_types=1);

namespace TestFixtures\Issue408;

final class ConstructorDependency
{
    private mixed $constructorInjectedBean = null;

    public function __construct(mixed $constructorInjectedBean = null)
    {
        $this->constructorInjectedBean = $constructorInjectedBean;
    }

    public function isInjected(): bool
    {
        return $this->constructorInjectedBean !== null;
    }
}
