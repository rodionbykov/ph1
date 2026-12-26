<?php

declare(strict_types=1);

namespace TestFixtures\Issue408;

final class SetterDependency
{
    private mixed $setterInjectedBean = null;

    public function setSetterInjectedBean(mixed $setterInjectedBean): void
    {
        $this->setterInjectedBean = $setterInjectedBean;
    }

    public function isInjected(): bool
    {
        return $this->setterInjectedBean !== null;
    }
}
