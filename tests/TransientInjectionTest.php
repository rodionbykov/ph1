<?php

declare(strict_types=1);

namespace Tests;

use Framework\Ioc;
use PHPUnit\Framework\TestCase;
use TestFixtures\Issue408\ConstructorDependency;
use TestFixtures\Issue408\NoDependencies;
use TestFixtures\Issue408\SetterDependency;
use TestFixtures\Issue420\Singleton as Issue420Singleton;
use TestFixtures\Issue420\Transient as Issue420Transient;

require_once __DIR__ . '/fixtures/issue420/Transient.php';
require_once __DIR__ . '/fixtures/issue420/Singleton.php';
require_once __DIR__ . '/fixtures/issue408/NoDependencies.php';
require_once __DIR__ . '/fixtures/issue408/ConstructorDependency.php';
require_once __DIR__ . '/fixtures/issue408/SetterDependency.php';

final class TransientInjectionTest extends TestCase
{
    private Ioc $bf;

    protected function setUp(): void
    {
        $this->bf = new Ioc('');
    }

    public function testReturnWiredTransient(): void
    {
        $this->bf->declareBean('transient', Issue420Transient::class, false);
        $this->bf->declareBean('singleton', Issue420Singleton::class, true);

        $this->assertTrue($this->bf->containsBean('transient'));
        $this->assertFalse($this->bf->isSingleton('transient'));

        $singleton = $this->bf->getBean('transient')->getSingleton();
        $this->assertInstanceOf(Issue420Singleton::class, $singleton);
        $this->assertInstanceOf(Ioc::class, $singleton->getBeanFactory());

        $singleton = $this->bf->getBean('transient')->getSingleton();
        $this->assertInstanceOf(Issue420Singleton::class, $singleton);
        $this->assertInstanceOf(Ioc::class, $singleton->getBeanFactory());
    }

    public function testTransientIsInjectedAsConstructorInjectionIntoTransient(): void
    {
        $this->bf->declare('ConstructorInjectedBean')->instanceOf(NoDependencies::class)->asTransient()->done();
        $this->bf->declare('ConstructorDependency')->instanceOf(ConstructorDependency::class)->asTransient()->done();

        $this->assertTrue($this->bf->getBean('ConstructorDependency')->isInjected());
    }

    public function testTransientIsNotInjectedAsSetterInjectionIntoTransient(): void
    {
        $this->bf->declare('SetterInjectedBean')->instanceOf(NoDependencies::class)->asTransient()->done();
        $this->bf->declare('SetterDependency')->instanceOf(SetterDependency::class)->asTransient()->done();

        $this->assertFalse($this->bf->getBean('SetterDependency')->isInjected());
    }

    public function testSingletonIsInjectedAsConstructorInjectionIntoTransient(): void
    {
        $this->bf->declare('ConstructorInjectedBean')->instanceOf(NoDependencies::class)->asSingleton()->done();
        $this->bf->declare('ConstructorDependency')->instanceOf(ConstructorDependency::class)->asTransient()->done();

        $this->assertTrue($this->bf->getBean('ConstructorDependency')->isInjected());
    }

    public function testSingletonIsInjectedAsSetterInjectionIntoTransient(): void
    {
        $this->bf->declare('SetterInjectedBean')->instanceOf(NoDependencies::class)->asSingleton()->done();
        $this->bf->declare('SetterDependency')->instanceOf(SetterDependency::class)->asTransient()->done();

        $this->assertTrue($this->bf->getBean('SetterDependency')->isInjected());
    }

    public function testTransientIsInjectedAsConstructorInjectionIntoSingleton(): void
    {
        $this->bf->declare('ConstructorInjectedBean')->instanceOf(NoDependencies::class)->asTransient()->done();
        $this->bf->declare('ConstructorDependency')->instanceOf(ConstructorDependency::class)->asSingleton()->done();

        $this->assertTrue($this->bf->getBean('ConstructorDependency')->isInjected());
    }

    public function testTransientIsNotInjectedAsSetterInjectionIntoSingleton(): void
    {
        $this->bf->declare('ConstructorInjectedBean')->instanceOf(NoDependencies::class)->asTransient()->done();
        $this->bf->declare('SetterDependency')->instanceOf(SetterDependency::class)->asSingleton()->done();

        $this->assertFalse($this->bf->getBean('SetterDependency')->isInjected());
    }

    public function testSingletonIsInjectedAsSetterInjectionIntoSingleton(): void
    {
        $this->bf->declare('SetterInjectedBean')->instanceOf(NoDependencies::class)->asSingleton()->done();
        $this->bf->declare('SetterDependency')->instanceOf(SetterDependency::class)->asSingleton()->done();

        $this->assertTrue($this->bf->getBean('SetterDependency')->isInjected());
    }

    public function testSingletonIsInjectedAsConstructorInjectionIntoSingleton(): void
    {
        $this->bf->declare('ConstructorInjectedBean')->instanceOf(NoDependencies::class)->asSingleton()->done();
        $this->bf->declare('ConstructorDependency')->instanceOf(ConstructorDependency::class)->asSingleton()->done();

        $this->assertTrue($this->bf->getBean('ConstructorDependency')->isInjected());
    }
}
