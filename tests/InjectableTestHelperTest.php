<?php

declare(strict_types=1);

namespace Tests;

final class InjectableTestHelperTest extends InjectableTest
{
    public function testClearFrameworkFromRequestRemovesFrameworkState(): void
    {
        $GLOBALS['_fw1'] = ['theFramework' => new \stdClass()];
        $_REQUEST['_fw1'] = 'request framework';
        $_REQUEST['layout'] = 'main';

        $this->clearFrameworkFromRequest();

        $this->assertArrayNotHasKey('_fw1', $GLOBALS);
        $this->assertArrayNotHasKey('_fw1', $_REQUEST);
        $this->assertArrayNotHasKey('layout', $_REQUEST);
    }

    public function testGetVariablesScopeIncludesPrivateAndProtectedProperties(): void
    {
        $sample = new class {
            protected string $protectedValue = 'protected';
            private string $privateValue = 'private';
        };

        $scope = $this->getVariablesScope($sample);

        $this->assertSame('protected', $scope['protectedValue']);
        $this->assertSame('private', $scope['privateValue']);
    }
}
