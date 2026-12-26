<?php

declare(strict_types=1);

namespace Tests;

use Framework\Ioc;
use PHPUnit\Framework\TestCase;
use TestFixtures\Model\Services\Listener;

require_once __DIR__ . '/fixtures/model/services/Listener.php';

final class OnLoadTest extends TestCase
{
    private static int $loadCount = 0;

    protected function setUp(): void
    {
        self::$loadCount = 0;
    }

    public function testCallOnLoadListener(): void
    {
        $factory = (new Ioc(''))->onLoad($this->loader(...));

        $this->assertSame(0, self::$loadCount);
        $this->assertFalse($factory->containsBean('foo'));
        $this->assertSame(1, self::$loadCount);
    }

    public function testNotCallListenerWhenReloaded(): void
    {
        $factory = (new Ioc(''))->onLoad($this->loader(...));

        $this->assertFalse($factory->containsBean('foo'));
        $factory->load();

        $this->assertSame(1, self::$loadCount);
    }

    public function testCallMultipleOnLoadListeners(): void
    {
        $factory = (new Ioc(''))
            ->onLoad($this->loader(...))
            ->onLoad($this->loader(...));

        $this->assertFalse($factory->containsBean('foo'));
        $this->assertSame(2, self::$loadCount);
    }

    public function testBeAbleToUseObjectListener(): void
    {
        $listener = new Listener();
        $factory = (new Ioc(''))->onLoad($listener);

        $this->assertFalse($listener->isLoaded());
        $this->assertFalse($factory->containsBean('foo'));
        $this->assertTrue($listener->isLoaded());
    }

    public function testBeAbleToUseBeanListener(): void
    {
        $factory = (new Ioc('tests/fixtures/model'))->onLoad('listenerService');

        $this->assertFalse($factory->containsBean('foo'));
        $this->assertTrue($factory->getBean('listener')->isLoaded());
    }

    public function testBeAbleToUseFunctionExpressionListener(): void
    {
        $fired = false;
        $factory = (new Ioc('tests/fixtures/model'))->onLoad(
            static function (Ioc $factory) use (&$fired): void {
                $fired = true;
            }
        );

        $this->assertFalse($factory->containsBean('foo'));
        $this->assertTrue($fired);
    }

    public function testBeAbleToListenViaConfig(): void
    {
        $listener = new Listener();
        $factory = new Ioc('', ['loadListener' => $listener]);

        $this->assertFalse($listener->isLoaded());
        $this->assertFalse($factory->containsBean('foo'));
        $this->assertTrue($listener->isLoaded());
    }

    private function loader(Ioc $factory): void
    {
        ++self::$loadCount;
    }
}
