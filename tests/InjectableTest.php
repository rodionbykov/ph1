<?php

declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\TestCase;
use ReflectionObject;

abstract class InjectableTest extends TestCase
{
    protected function clearFrameworkFromRequest(): void
    {
        unset($GLOBALS['_fw1']);
        unset($_REQUEST['_fw1'], $_REQUEST['layout']);
    }

    protected function getVariablesScope(object $object): array
    {
        $scope = [];
        $reflection = new ReflectionObject($object);

        do {
            foreach ($reflection->getProperties() as $property) {
                if ($property->isStatic()) {
                    continue;
                }

                $property->setAccessible(true);
                if (!$property->isInitialized($object)) {
                    continue;
                }

                $scope[$property->getName()] = $property->getValue($object);
            }
            $reflection = $reflection->getParentClass();
        } while ($reflection !== false);

        return $scope;
    }
}
