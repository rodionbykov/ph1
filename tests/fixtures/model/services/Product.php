<?php

declare(strict_types=1);

namespace TestFixtures\Model\Services;

use TestFixtures\Services\User;

final class Product
{
    private ?User $userService = null;

    public function setUserService(User $userService): void
    {
        $this->userService = $userService;
    }

    public function getUserService(): ?User
    {
        return $this->userService;
    }
}
