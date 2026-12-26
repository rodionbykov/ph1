<?php

declare(strict_types=1);

namespace Tests;

use Framework\Ioc;
use PHPUnit\Framework\TestCase;
use TestFixtures\ExtraBeans\Sheep\Construct;
use TestFixtures\ExtraBeans\Sheep\Item;
use TestFixtures\Model\Fish\User;

require_once __DIR__ . '/fixtures/extrabeans/sheep/Item.php';
require_once __DIR__ . '/fixtures/extrabeans/sheep/Construct.php';
require_once __DIR__ . '/fixtures/model/fish/User.php';

final class TransientTest extends TestCase
{
    protected function setUp(): void
    {
        Item::resetCount();
    }

    public function testNotInjectTransient(): void
    {
        $factory = new Ioc(
            'tests/fixtures/model, tests/fixtures/extrabeans',
            ['transients' => ['fish'], 'singulars' => ['sheep' => 'bean']]
        );

        $this->assertTrue($factory->containsBean('item'));
        $this->assertFalse($factory->isSingleton('item'));

        $user = $factory->getBean('user');
        $this->assertNull($user->itemTest());
    }

    public function testConstructWithTransient(): void
    {
        $factory = new Ioc(
            'tests/fixtures/model',
            ['transients' => ['fish', 'services']]
        );

        $this->assertTrue($factory->containsBean('product'));
        $this->assertFalse($factory->isSingleton('product'));

        $user = $factory->getBean('userFish');
        $this->assertNotNull($user->getProduct());
    }

    public function testInitializeWithBeans(): void
    {
        $factory = new Ioc(
            'tests/fixtures/model, tests/fixtures/extrabeans',
            ['transients' => ['fish'], 'singulars' => ['sheep' => 'bean']]
        );
        $factory->addBean('one', 1)->addBean('two', 'two');

        $factory->getBean('item');
        $countBefore = Item::count();
        $construct = $factory->getBean('construct');

        $this->assertSame(1, $construct->getOne());
        $this->assertSame('two', $construct->two);
        $this->assertSame($countBefore + 1, Item::count());
    }

    public function testInitializeWithConstructorArgs(): void
    {
        $factory = new Ioc(
            'tests/fixtures/model, tests/fixtures/extrabeans',
            ['transients' => ['fish'], 'singulars' => ['sheep' => 'bean']]
        );
        $factory->addBean('one', 1)->addBean('two', 'two');

        $factory->getBean('item');
        $countBefore = Item::count();
        $construct = $factory->getBean('construct', [
            'one' => 'one',
            'two' => 2,
            'item' => 'no-op',
        ]);

        $this->assertSame('one', $construct->getOne());
        $this->assertSame(2, $construct->two);
        $this->assertSame($countBefore, Item::count());
    }

    public function testInitializeWithOnlyConstructorArgs(): void
    {
        $factory = new Ioc(
            'tests/fixtures/extrabeans',
            ['singulars' => ['sheep' => 'bean']]
        );

        $factory->getBean('item');
        $countBefore = Item::count();

        $construct1 = $factory->getBean('construct', [
            'one' => 'one',
            'two' => 2,
            'item' => 'no-op',
        ]);
        $this->assertNull($construct1->getOne());
        $this->assertSame(2, $construct1->two);
        $this->assertSame($countBefore, Item::count());

        $construct2 = $factory->getBean('construct', [
            'one' => 1,
            'two' => 'two',
            'item' => 'something',
        ]);
        $this->assertNull($construct2->getOne());
        $this->assertSame('two', $construct2->two);
    }
}
