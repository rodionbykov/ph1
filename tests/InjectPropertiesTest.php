<?php

declare(strict_types=1);

namespace Tests;

use Error;
use Framework\Ioc;
use PHPUnit\Framework\TestCase;
use RuntimeException;
use TestFixtures\InjectProperties\ConfigBean;
use TestFixtures\InjectProperties\Person;
use TestFixtures\InjectProperties\UserBean;

require_once __DIR__ . '/fixtures/InjectPropertiesFixtures.php';

/**
 * PHPUnit port of cfml_tests/InjectPropertiesTest.cfc and
 * cfml_tests/specs/injectPropertiesTest.cfc.
 */
final class InjectPropertiesTest extends TestCase
{
    private Ioc $ioc;

    protected function setUp(): void
    {
        $this->ioc = new Ioc('');
    }

    public function testInjectsPropertiesIntoClassWithoutCallingItsConstructor(): void
    {
        $bean = $this->ioc->injectProperties(ConfigBean::class, ['name' => 'ByType']);

        $this->assertSame('ByType', $bean->getName());
        $this->expectException(Error::class);
        $bean->getConfig();
    }

    public function testInjectsPropertiesIntoAnExistingObject(): void
    {
        $bean = $this->ioc->injectProperties(new ConfigBean('object'), ['name' => 'ByObject']);

        $this->assertSame('ByObject', $bean->getName());
        $this->assertSame('object', $bean->getConfig());
    }

    public function testInjectsPropertiesIntoANamedBean(): void
    {
        $this->ioc
            ->addBean('data', 'data')
            ->declareBean('configObject', ConfigBean::class);

        $bean = $this->ioc->injectProperties('configObject', ['name' => 'ByName']);

        $this->assertSame('ByName', $bean->getName());
        $this->assertSame('data', $bean->getConfig());
    }

    public function testNullPropertiesDoNotReplaceConstructorDefaults(): void
    {
        $this->ioc->declareBean('userBean', UserBean::class);

        $bean = $this->ioc->injectProperties('userBean', [
            'userid' => null,
            'username' => null,
        ]);

        $this->assertSame(0, $bean->getUserid());
        $this->assertSame('defaultuser', $bean->getUsername());
    }

    public function testErrorsOnUndefinedProperties(): void
    {
        $this->expectException(RuntimeException::class);

        $this->ioc->injectProperties(new Person(), [
            'firstName' => 'steven',
            'thirdName' => 'fail',
        ]);
    }

    public function testCanIgnoreUndefinedProperties(): void
    {
        $bean = $this->ioc->injectProperties(
            new Person(),
            ['firstName' => 'steven', 'thirdName' => 'fail'],
            true
        );

        $this->assertSame('steven', $bean->getFirstName());
    }
}
