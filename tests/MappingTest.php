<?php

declare(strict_types=1);

namespace Tests;

use Framework\Ioc;
use PHPUnit\Framework\TestCase;
use TestFixtures\ExtraBeans\Sheep\Item;
use TestFixtures\Services\User;

require_once __DIR__ . '/fixtures/extrabeans/sheep/Item.php';
require_once __DIR__ . '/fixtures/services/User.php';

/**
 * PHPUnit port of cfml_tests/MappingTest.cfc.
 */
final class MappingTest extends TestCase
{
    protected function setUp(): void
    {
        Item::resetCount();
        User::resetCount();
    }

    public function testResolveMapping(): void
    {
        $factory = new Ioc('tests/fixtures/extrabeans');

        $this->assertTrue($factory->containsBean('item'));
        $this->assertTrue($factory->containsBean('itemSheep'));

        $item1 = $factory->getBean('item');
        $item2 = $factory->getBean('itemSheep');

        $this->assertSame($item1, $item2);
        $this->assertSame(1, Item::count());
    }

    public function testResolveMappingWithSingular(): void
    {
        $factory = new Ioc(
            'tests/fixtures/extrabeans',
            ['singulars' => ['sheep' => 'bean']]
        );

        $this->assertTrue($factory->containsBean('item'));
        $this->assertTrue($factory->containsBean('itemBean'));

        $item1 = $factory->getBean('item');
        $item2 = $factory->getBean('itemBean');

        $this->assertNotSame($item1, $item2);
        $this->assertSame(2, Item::count());
    }

    public function testAcceptRelativePath(): void
    {
        $factory = new Ioc('tests/fixtures/services');

        $this->assertTrue($factory->containsBean('user'));
        $this->assertTrue($factory->containsBean('userService'));

        $service1 = $factory->getBean('user');
        $service2 = $factory->getBean('userService');

        $this->assertSame($service1, $service2);
        $this->assertSame(1, User::count());
    }
}
