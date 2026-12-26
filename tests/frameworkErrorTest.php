<?php

declare(strict_types=1);

namespace Tests;

use Framework\One;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class frameworkErrorTest extends TestCase
{
    protected function setUp(): void
    {
        $_GET = [];
        $_POST = [];
        unset($GLOBALS['_fw1']);
    }

    protected function tearDown(): void
    {
        unset($GLOBALS['_fw1']);
        $_GET = [];
        $_POST = [];
    }

    public function testError(): void
    {
        $fw = new One();
        $fw->onApplicationStart();
        $fw->onError(new RuntimeException('Testing'), 'Test Event');

        $this->assertStringContainsString(':main.error', $fw->handleResponseBody());
        $this->assertStringNotContainsString("Unable to find a view for ':main.error' action.", $fw->handleResponseBody());
    }

    public function testEarlyError(): void
    {
        $fw = new One();
        $fw->onError(new RuntimeException('Testing'), '');

        $this->assertStringContainsString(
            'Exception occured before FW/1 was initialized',
            $fw->handleResponseBody()
        );
    }
}
