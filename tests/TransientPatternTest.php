<?php

declare(strict_types=1);

namespace Tests;

use Framework\Ioc;
use PHPUnit\Framework\TestCase;

final class TransientPatternTest extends TestCase
{
    private Ioc $factory;

    protected function setUp(): void
    {
        $this->factory = new Ioc(
            'tests/fixtures/transientPattern',
            ['transientPattern' => '.+(Foo)$']
        );
    }

    public function testForSingletons(): void
    {
        foreach (['Drinks', 'Tea', 'Burger', 'FoodFactory'] as $beanName) {
            $this->assertTrue($this->factory->containsBean($beanName));
            $this->assertTrue($this->factory->isSingleton($beanName));

            $instanceA = $this->factory->getBean($beanName);
            $instanceB = $this->factory->getBean($beanName);

            $this->assertSame($instanceA, $instanceB);
        }
    }

    public function testForTransients(): void
    {
        foreach (
            ['BarService', 'Beer', 'BeerFactory', 'Wine', 'CoffeeFoo', 'PizzaFoo']
            as $beanName
        ) {
            $this->assertFalse($this->factory->isSingleton($beanName));

            $instanceA = $this->factory->getBean($beanName);
            $instanceB = $this->factory->getBean($beanName);

            $this->assertNotSame($instanceA, $instanceB);
        }
    }
}
