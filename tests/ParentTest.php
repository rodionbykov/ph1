<?php

declare(strict_types=1);

namespace Tests;

use Framework\Ioc;
use PHPUnit\Framework\TestCase;

/**
 * PHPUnit port of cfml_tests/ParentTest.cfc.
 */
final class ParentTest extends TestCase
{
    private Ioc $parent;
    private Ioc $factory;

    protected function setUp(): void
    {
        $this->parent = new Ioc('', [
            'constants' => ['one' => 1, 'two' => 2],
        ]);
        $this->factory = new Ioc('', [
            'constants' => ['one' => 'I', 'three' => 'III'],
        ]);
        $this->factory->setParent($this->parent);
    }

    public function testFindInParent(): void
    {
        $this->assertSame(2, $this->factory->getBean('two'));
    }

    public function testFindInChild(): void
    {
        $this->assertSame('I', $this->factory->getBean('one'));
        $this->assertSame('III', $this->factory->getBean('three'));
    }

    public function testContainViaParent(): void
    {
        $this->assertTrue($this->factory->containsBean('two'));
    }

    public function testGetMetadataViaParent(): void
    {
        $info = $this->factory->getBeanInfo('two');

        $this->assertSame(2, $info['value']);
        $this->assertTrue($info['isSingleton']);
    }

    public function testBeSingletonViaParent(): void
    {
        $this->assertTrue($this->factory->isSingleton('two'));
    }

    public function testHaveParentInMetadata(): void
    {
        $info = $this->factory->getBeanInfo();

        $this->assertArrayHasKey('parent', $info);
        $this->assertSame($this->parent->getBeanInfo(), $info['parent']);
    }

    public function testNotHaveParentWithRegex(): void
    {
        $info = $this->factory->getBeanInfo('', false, 'X');

        $this->assertArrayNotHasKey('parent', $info);
    }
}
