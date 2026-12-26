<?php

declare(strict_types=1);

namespace TestFixtures\ExtraBeans\Sheep;

final class Construct
{
    private mixed $one = null;
    public mixed $two;
    public mixed $item;

    public function __construct(mixed $two = null, mixed $item = null)
    {
        $this->two = $two;
        $this->item = $item;
    }

    public function getOne(): mixed
    {
        return $this->one;
    }

    public function setOne(mixed $one): void
    {
        $this->one = $one;
    }
}
