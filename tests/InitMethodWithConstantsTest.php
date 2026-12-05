<?php

declare(strict_types=1);

namespace Tests;

use Framework\Ioc;
use PHPUnit\Framework\TestCase;
use TestFixtures\InitMethod\Constant;
use TestFixtures\InitMethod\MyService;

require_once __DIR__ . '/fixtures/InitMethodFixtures.php';

final class InitMethodWithConstantsTest extends TestCase
{
    private Ioc $beanFactory;

    protected function setUp(): void
    {
        $constObj = new Constant();
        $this->beanFactory = new Ioc([], [
            'constants' => [
                'known' => 42,
                'booleanValue' => true,
                'constObj' => $constObj,
            ],
            'initMethod' => 'configure',
        ]);
        $this->beanFactory->declareBean('myService', MyService::class);
    }

    public function testHaveCalledConfigure(): void
    {
        $myService = $this->beanFactory->getBean('myService');

        $this->assertSame(42, $myService->getResult());
    }

    public function testNotConfigureConstants(): void
    {
        $constObj = $this->beanFactory->getBean('constObj');

        $this->assertFalse($constObj->getBooleanValue());
        $this->assertFalse($constObj->hasConfigureBeenCalled());
    }
}
