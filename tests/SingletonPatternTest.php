<?php

declare(strict_types=1);

namespace Tests;

use Framework\Ioc;
use PHPUnit\Framework\TestCase;
use RuntimeException;

/**
 * PHPUnit port of cfml_tests/singletonPatternTest.cfc.
 */
final class SingletonPatternTest extends TestCase
{
    private Ioc $factory;

    protected function setUp(): void
    {
        $this->factory = new Ioc(
            'tests/fixtures/singletonPattern',
            ['singletonPattern' => '.+(Service|Factory)$']
        );
    }

    public function testForSingletons(): void
    {
        foreach (['DrinksService', 'FoodFactory'] as $beanName) {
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
            ['BarService', 'Beer', 'BeerFactory', 'Wine', 'Coffee', 'Tea', 'Burger', 'Pizza']
            as $beanName
        ) {
            $this->assertFalse($this->factory->isSingleton($beanName));

            $instanceA = $this->factory->getBean($beanName);
            $instanceB = $this->factory->getBean($beanName);

            $this->assertNotSame($instanceA, $instanceB);
        }
    }

    public function testPatternsAreExclusive(): void
    {
        try {
            new Ioc('', [
                'singletonPattern' => '',
                'transientPattern' => '',
            ]);
            $this->fail('Both arguments were allowed');
        } catch (RuntimeException $exception) {
            $this->assertSame(
                'singletonPattern and transientPattern are mutually exclusive',
                $exception->getMessage()
            );
        }
    }
}
