<?php

declare(strict_types=1);

namespace Tests;

use Framework\One;
use PHPUnit\Framework\TestCase;

final class MissingViewLayoutOne extends One
{
    public function responseBody(): string
    {
        return $this->response->getBody();
    }

    public function selectLayoutTwo(): mixed
    {
        $this->setLayout('main.two');
        return $this->view('main/test');
    }

    public function selectLayoutTwoNoCascade(): mixed
    {
        $this->setLayout('main.two', true);
        return $this->view('main/test');
    }

    public function customRenderer(): array
    {
        $this->disableLayout();
        return [
            'contentType' => 'text/html; charset=utf-8',
            'output' => 'custom output',
        ];
    }

    public function setMissingViewHandler(callable $handler): void
    {
        $this->missingViewHandler = $handler;
    }

    private mixed $missingViewHandler = null;

    public function onMissingView(array $rc, array $prc): mixed
    {
        if ($this->missingViewHandler !== null) {
            return ($this->missingViewHandler)($rc);
        }

        throw new \RuntimeException('FW1.viewNotFound');
    }
}

final class onMissingViewLayoutTest extends TestCase
{
    private array $get;
    private array $post;
    private array $server;
    private mixed $previousFramework;
    private bool $hadFramework;
    private MissingViewLayoutOne $fw;

    protected function setUp(): void
    {
        $this->get = $_GET;
        $this->post = $_POST;
        $this->server = $_SERVER;
        $this->hadFramework = array_key_exists('_fw1', $GLOBALS);
        $this->previousFramework = $GLOBALS['_fw1'] ?? null;
        $_GET = [];
        $_POST = [];
        unset($GLOBALS['_fw1']);

        $this->fw = new MissingViewLayoutOne([
            'base' => '/tests/omv',
            'viewsFolder' => 'tests/fixtures/omv/views',
            'layoutsFolder' => 'tests/fixtures/omv/layouts',
        ]);
    }

    protected function tearDown(): void
    {
        $_GET = $this->get;
        $_POST = $this->post;
        $_SERVER = $this->server;
        if ($this->hadFramework) {
            $GLOBALS['_fw1'] = $this->previousFramework;
        } else {
            unset($GLOBALS['_fw1']);
        }
    }

    public function testSetLayout(): void
    {
        $this->fw->setMissingViewHandler(fn (): mixed => $this->fw->selectLayoutTwo());
        $this->render();

        $this->assertSame('[TWOTEST]', trim($this->fw->responseBody()));
    }

    public function testSetLayoutNoCascade(): void
    {
        $this->fw->setMissingViewHandler(fn (): mixed => $this->fw->selectLayoutTwoNoCascade());
        $this->render();

        $this->assertSame('TWOTEST', trim($this->fw->responseBody()));
    }

    public function testCustomRenderer(): void
    {
        $this->fw->setMissingViewHandler(fn (): mixed => $this->fw->customRenderer());
        $this->render();

        $this->assertSame('custom output', trim($this->fw->responseBody()));
    }

    private function render(): void
    {
        $this->fw->onRequestStart('');
        $this->fw->onRequest('');
    }
}
