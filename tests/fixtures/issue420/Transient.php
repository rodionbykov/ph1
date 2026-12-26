<?php

declare(strict_types=1);

namespace TestFixtures\Issue420;

final class Transient
{
    private mixed $singleton = null;
    private mixed $beanFactory = null;

    public function setSingleton(mixed $singleton): void
    {
        $this->singleton = $singleton;
    }

    public function getSingleton(): mixed
    {
        return $this->singleton;
    }

    public function setBeanFactory(mixed $beanFactory): void
    {
        $this->beanFactory = $beanFactory;
    }

    public function getBeanFactory(): mixed
    {
        return $this->beanFactory;
    }
}
