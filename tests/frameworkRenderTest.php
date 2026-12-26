<?php

declare(strict_types=1);

namespace Tests;

use Framework\One;
use PHPUnit\Framework\TestCase;

final class frameworkRenderTest extends TestCase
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

    public function testTraceOutputVar(): void
    {
        $fw = new One(['trace' => true]);
        $fw->onApplicationStart();
        $fw->onRequestEnd();

        $this->assertStringContainsString('framework lifecycle trace', $fw->handleResponseBody());
    }

    public function testTraceDisabled(): void
    {
        $fw = new One(['trace' => true]);
        $fw->onApplicationStart();
        $fw->disableFrameworkTrace();
        $fw->onRequestEnd();

        $this->assertStringNotContainsString('framework lifecycle trace', $fw->handleResponseBody());
    }

    public function testTextRenderDoesNotAddTrace(): void
    {
        $fw = new One(['trace' => true]);
        $fw->onApplicationStart();
        $fw->renderData('text', 'test');
        $fw->onRequest('/index.php');
        $fw->onRequestEnd();

        $this->assertSame('test', $fw->handleResponseBody());
    }

    public function testHtmlRenderAddsTrace(): void
    {
        $fw = new One(['trace' => true]);
        $fw->onApplicationStart();
        $fw->renderData('html', '<p>myteststring</p>');
        $fw->onRequest('/index.php');
        $fw->onRequestEnd();

        $this->assertStringContainsString('myteststring', $fw->handleResponseBody());
        $this->assertStringContainsString('framework lifecycle trace', $fw->handleResponseBody());
    }

    public function testCustomRenderFunctionWriter(): void
    {
        $fw = new One();
        $fw->onApplicationStart();
        $fw->renderData()
            ->type(static fn (array $renderData): array => [
                'contentType' => 'text/html; charset=utf-8',
                'output' => 'string',
                'writer' => static fn (string $output): mixed => print('my written ' . $output),
            ])
            ->data('myteststring');
        $fw->onRequest('/index.php');

        $this->assertSame('my written string', $fw->handleResponseBody());
    }
}
