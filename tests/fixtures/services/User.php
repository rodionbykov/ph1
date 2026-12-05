<?php

declare(strict_types=1);

namespace TestFixtures\Services;

final class User
{
    private static int $count = 0;
    private int $id;

    public function __construct()
    {
        $this->id = ++self::$count;
    }

    public static function resetCount(): void
    {
        self::$count = 0;
    }

    public static function count(): int
    {
        return self::$count;
    }

    public function getId(): int
    {
        return $this->id;
    }
}
