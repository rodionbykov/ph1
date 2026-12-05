<?php

declare(strict_types=1);

namespace Tests;

use Framework\Ioc;
use PHPUnit\Framework\TestCase;
use TestFixtures\Model\Fish\User as FishUser;
use TestFixtures\Services\User as UserService;

require_once __DIR__ . '/fixtures/model/fish/User.php';
require_once __DIR__ . '/fixtures/model/services/Product.php';
require_once __DIR__ . '/fixtures/services/User.php';

/**
 * PHPUnit port of cfml_tests/ModelServiceTest.cfc.
 */
final class ModelServiceTest extends TestCase
{
    private Ioc $factory;

    protected function setUp(): void
    {
        UserService::resetCount();
        $this->factory = new Ioc(
            'tests/fixtures/model, tests/fixtures/services',
            ['transients' => ['fish']]
        );
    }

    public function testHaveUserFishAndUserService(): void
    {
        $this->assertTrue($this->factory->containsBean('userFish'));
        $this->assertTrue($this->factory->containsBean('userService'));
        $this->assertFalse($this->factory->containsBean('user'));

        $user1 = $this->factory->getBean('userFish');
        $user2 = $this->factory->getBean('userFish');

        $this->assertInstanceOf(FishUser::class, $user1);
        $this->assertNotSame($user1, $user2);
    }

    public function testInjectUserServiceIntoProduct(): void
    {
        $this->assertSame(0, UserService::count());

        $service1 = $this->factory->getBean('userService');
        $this->assertSame(1, UserService::count());

        $service2 = $this->factory->getBean('userService');
        $product = $this->factory->getBean('product');

        $this->assertSame(1, UserService::count());
        $this->assertSame(1, $service1->getId());
        $this->assertSame(1, $service2->getId());
        $this->assertSame($service1, $service2);
        $this->assertSame(1, $product->getUserService()->getId());
        $this->assertSame($service1, $product->getUserService());
    }
}
