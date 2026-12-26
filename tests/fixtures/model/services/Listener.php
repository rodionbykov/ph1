<?php

declare(strict_types=1);

namespace TestFixtures\Model\Services;

use Framework\Ioc;

final class Listener
{
    private bool $loaded = false;

    public function onLoad(Ioc $factory): void
    {
        $this->loaded = true;
    }

    public function isLoaded(): bool
    {
        return $this->loaded;
    }
}
