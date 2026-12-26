<?php

declare(strict_types=1);

namespace Tests;

use Framework\Ioc;
use PHPUnit\Framework\TestCase;
use TestFixtures\Model\Beans\Pinto;
use TestFixtures\Model\Fish\User;
use TestFixtures\Model\Services\Fava;
use TestFixtures\Model\Services\Product;

require_once __DIR__ . '/fixtures/model/beans/Fava.php';
require_once __DIR__ . '/fixtures/model/beans/Pinto.php';
require_once __DIR__ . '/fixtures/model/fish/User.php';
require_once __DIR__ . '/fixtures/model/services/Fava.php';
require_once __DIR__ . '/fixtures/model/services/Product.php';

/**
 * PHPUnit port of cfml_tests/ModelTest.cfc.
 */
final class ModelTest extends TestCase
{
    private Ioc $factory;

    protected function setUp(): void
    {
        $this->factory = new Ioc(
            'tests/fixtures/model',
            ['transients' => ['fish']]
        );
    }

    public function testHaveBeanServiceButNoShortForm(): void
    {
        $this->assertTrue($this->factory->containsBean('favaBean'));
        $this->assertTrue($this->factory->containsBean('favaService'));
        $this->assertFalse($this->factory->containsBean('fava'));
    }

    public function testHaveProductAndProductService(): void
    {
        $this->assertTrue($this->factory->containsBean('productService'));
        $this->assertTrue($this->factory->containsBean('product'));

        $service = $this->factory->getBean('productService');
        $product = $this->factory->getBean('product');

        $this->assertInstanceOf(Product::class, $service);
        $this->assertSame($service, $product);
    }

    public function testHavePintoAndPintoBean(): void
    {
        $this->assertTrue($this->factory->containsBean('pintoBean'));
        $this->assertTrue($this->factory->containsBean('pinto'));

        $bean1 = $this->factory->getBean('pintoBean');
        $bean2 = $this->factory->getBean('pinto');

        $this->assertInstanceOf(Pinto::class, $bean1);
        $this->assertInstanceOf(Pinto::class, $bean2);
        $this->assertNotSame($bean1, $bean2);
    }

    public function testHaveUserAndUserFish(): void
    {
        $this->assertTrue($this->factory->containsBean('userFish'));
        $this->assertTrue($this->factory->containsBean('user'));

        $user1 = $this->factory->getBean('userFish');
        $user2 = $this->factory->getBean('user');

        $this->assertInstanceOf(User::class, $user1);
        $this->assertInstanceOf(User::class, $user2);
        $this->assertNotSame($user1, $user2);
        $this->assertSame($user1->getProduct(), $user2->getProduct());
    }
}
