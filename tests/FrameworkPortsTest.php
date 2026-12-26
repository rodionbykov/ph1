<?php

declare(strict_types=1);

namespace Tests;

use Framework\Facade;
use Framework\One;
use PHPUnit\Framework\TestCase;
use RuntimeException;
use TestFixtures\Stubs\UserOneLevel;
use TestFixtures\Stubs\UserThreeLevel;
use TestFixtures\Stubs\UserTwoLevel;

require_once __DIR__ . '/fixtures/stubs/Address.php';
require_once __DIR__ . '/fixtures/stubs/Contact.php';
require_once __DIR__ . '/fixtures/stubs/UserOneLevel.php';
require_once __DIR__ . '/fixtures/stubs/UserTwoLevel.php';
require_once __DIR__ . '/fixtures/stubs/UserThreeLevel.php';

final class FrameworkEnvOne extends One
{
    public int $environmentCalls = 0;
    public int $setupEnvironmentCalls = 0;
    public array $setupEnvironmentArgs = [];
    public string $environment = '';

    public function getEnvironment(): string
    {
        ++$this->environmentCalls;
        return $this->environment;
    }

    public function setupEnvironment(string $env): void
    {
        ++$this->setupEnvironmentCalls;
        $this->setupEnvironmentArgs[] = $env;
    }
}

final class FrameworkPortsTest extends TestCase
{
    protected function setUp(): void
    {
        $_GET = [];
        $_POST = [];
    }

    protected function tearDown(): void
    {
        unset($GLOBALS['_fw1']);
        $_GET = [];
        $_POST = [];
    }

    public function testFrameworkFacade(): void
    {
        unset($GLOBALS['_fw1']);
        try {
            new Facade();
            $this->fail('facade creation did not fail');
        } catch (RuntimeException $exception) {
            $this->assertSame('Unable to locate FW/1 for this request', $exception->getMessage());
        }

        $fw = new One();
        $fw->onRequestStart('');
        $facade = new Facade();
        $this->assertInstanceOf(\Framework\Ioc::class, $facade->getBeanFactory());
    }

    public function testEnvironmentLifecycleAndTiers(): void
    {
        $_GET = $_POST = [];
        $fw = new FrameworkEnvOne([
            'diConfig' => ['constants' => ['one' => 1], 'exclude' => ['A']],
            'environments' => [
                'dev' => ['reloadApplicationOnEveryRequest' => true, 'diConfig' => ['constants' => ['two' => 2], 'exclude' => ['B']]],
                'dev-two' => ['reloadApplicationOnEveryRequest' => false],
                'prod' => ['useSSL' => true],
            ],
        ]);

        $fw->onRequestStart('');
        $this->assertSame(1, $fw->environmentCalls);
        $this->assertSame(1, $fw->setupEnvironmentCalls);
        $this->assertSame([''], $fw->setupEnvironmentArgs);

        $fw->environment = 'dev-two';
        $fw->onRequestStart('');
        $this->assertFalse($fw->getFramework()['reloadApplicationOnEveryRequest']);
        $fw->environment = 'prod';
        $fw->onRequestStart('');
        $this->assertTrue($fw->getFramework()['useSSL']);
    }

    public function testPopulateFlatAndKeys(): void
    {
        $fw = new One();
        $user = new UserOneLevel();
        $fw->populate($user, properties: [
            'username' => 'foobar', 'firstName' => 'Homer',
            'lastName' => 'Simpson', 'isActive' => true,
        ]);
        $this->assertSame('foobar', $user->getUserName());
        $this->assertSame('Homer', $user->getFirstName());

        $user = new UserOneLevel();
        $fw->populate($user, 'username,firstname', true, false, false, [
            'username' => 'foobar', 'firstname' => 'Homer',
        ]);
        $this->assertSame('foobar', $user->getUserName());
    }

    public function testPopulateDeepComponents(): void
    {
        $fw = new One();
        $user = new UserThreeLevel();
        $properties = [
            'username' => 'foobar',
            'isActive' => true,
            'contact.firstName' => 'Homer',
            'contact.lastName' => 'Simpson',
            'contact.address.line1' => '123 Fake Street',
            'contact.address.line2' => 'Apt 12',
            'contact.address.zipCode' => '54232',
        ];
        $fw->populate($user, deep: true, properties: $properties);

        $this->assertSame('foobar', $user->getUserName());
        $this->assertSame('Homer', $user->getContact()->getFirstName());
        $this->assertSame('123 Fake Street', $user->getContact()->getAddress()->getLine1());
    }

    public function testResourceRoutesBasics(): void
    {
        $fw = new One(['resourceRouteTemplates' => [
            ['method' => 'default', 'httpMethods' => ['$GET']],
            ['method' => 'new', 'httpMethods' => ['$GET'], 'routeSuffix' => '/new'],
            ['method' => 'create', 'httpMethods' => ['$POST']],
            ['method' => 'show', 'httpMethods' => ['$GET'], 'includeId' => true],
            ['method' => 'update', 'httpMethods' => ['$PUT', '$PATCH'], 'includeId' => true],
            ['method' => 'destroy', 'httpMethods' => ['$DELETE'], 'includeId' => true],
        ]]);

        $routes = $fw->getResourceRoutes('dogs,cats');
        $this->assertCount(12, $routes);
        $this->assertArrayHasKey('$GET/dogs/$', $routes[0]);
        $this->assertSame('/dogs/default', $routes[0]['$GET/dogs/$']);
        $this->assertArrayHasKey('$GET/cats/$', $routes[6]);
    }

    public function testProcessRouteMatchBasics(): void
    {
        $fw = new One();
        $match = $fw->processRouteMatch('/test', 'routed', '/test', 'GET');
        $this->assertTrue($match['matched']);

        $match = $fw->processRouteMatch('/test2/:id', 'default.main?id=:id', '/test2/5', 'GET');
        $this->assertTrue($match['matched']);

        $match = $fw->processRouteMatch('$POST/test/:id', 'default.main?id=:id', '/test/5', 'GET');
        $this->assertFalse($match['matched']);

        $match = $fw->processRouteMatch('/test/:id', '302:default.main?id=:id', '/test/5', 'GET');
        $this->assertTrue($match['redirect']);
        $this->assertSame(302, $match['statusCode']);
    }

    public function testRenderDataTextAndHtml(): void
    {
        $fw = new One();
        $fw->onApplicationStart();
        $fw->renderData('text', 'test');
        $fw->onRequest('/index.php');
        $fw->onRequestEnd();
        $this->assertSame('test', $fw->handleResponseBody());
    }
}
