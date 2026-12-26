<?php

declare(strict_types=1);

namespace Tests;

use Framework\One;
use PHPUnit\Framework\TestCase;

final class SessionBuildURLOne extends One
{
    public string $url = '';

    public function setupSession(): void
    {
        $this->url = $this->buildURL('foo.test', '', 'bar=1');
    }

    public function getTestBaseURL(): string
    {
        return $this->getBaseURL();
    }
}

final class onSessionStartBuildURLTest extends TestCase
{
    private array $server;

    protected function setUp(): void
    {
        $this->server = $_SERVER;
        unset($GLOBALS['_fw1']);
    }

    protected function tearDown(): void
    {
        $_SERVER = $this->server;
        unset($GLOBALS['_fw1']);
    }

    public function testBuildURL(): void
    {
        $_SERVER['SCRIPT_NAME'] = '/tests/index.php';
        $fw = new SessionBuildURLOne([
            'generateSES' => true,
            'SESOmitIndex' => true,
        ]);

        $fw->onSessionStart();

        $this->assertStringEndsWith('/foo/test/bar/1', $fw->url);
    }

    public function testURLandURI(): void
    {
        $_SERVER['SCRIPT_NAME'] = '/tests/index.php';
        $fw = new SessionBuildURLOne([
            'baseURL' => 'useCgiScriptName',
        ]);
        $fw->onRequestStart('/index.php');

        $this->assertSame('/tests/', $fw->getTestBaseURL());
        $this->assertStringEndsWith('/tests/', $fw->buildURL('main.default'));
        $this->assertStringEndsWith('/tests/main/default', $fw->buildCustomURL('/main/default'));
    }

    public function testURLandURIempty(): void
    {
        $_SERVER['SCRIPT_NAME'] = '/tests/index.php';
        $fw = new SessionBuildURLOne([
            'baseURL' => '/tests/ci/',
        ]);
        $fw->onRequestStart('/index.php');

        $this->assertSame('/tests/ci', $fw->getTestBaseURL());
        $this->assertSame('/tests/ci', $fw->buildURL('main.default'));
        $this->assertSame('/tests/ci/main/default', $fw->buildCustomURL('/main/default'));
    }
}
