<?php

declare(strict_types=1);

namespace TestFixtures\Issue420;

use Framework\Ioc;

final class Singleton
{
    private mixed $beanFactory = null;

    public function setBeanFactory(mixed $beanFactory): void
    {
        $this->beanFactory = $beanFactory;
    }

    public function getBeanFactory(): mixed
    {
        return $this->beanFactory;
    }
}
