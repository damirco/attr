<?php

namespace Damirco\Attr\Tests\Unit;

use Damirco\Attr\AbstractAttribute;
use Damirco\Attr\Tests\Fixtures\Attributes\TestAttribute;
use PHPUnit\Framework\TestCase;

abstract class AbstractAttributeTestCase extends TestCase
{
    abstract protected function createAttribute(string $attributeClass = TestAttribute::class, int $flags = \ReflectionAttribute::IS_INSTANCEOF): AbstractAttribute;

    public function testGetAttributeClass(): void
    {
        $attribute = $this->createAttribute();
        $this->assertEquals(TestAttribute::class, $attribute->getAttributeClass());
    }

    public function testSetAttributeClass(): void
    {
        $attribute = $this->createAttribute();
        $attribute->setAttributeClass(\stdClass::class);
        $this->assertEquals(\stdClass::class, $attribute->getAttributeClass());
    }

    public function testSetAttributeClassReturnsStatic(): void
    {
        $attribute = $this->createAttribute();
        $result = $attribute->setAttributeClass(\stdClass::class);
        $this->assertSame($attribute, $result);
    }

    public function testGetFlags(): void
    {
        $attribute = $this->createAttribute();
        $this->assertEquals(\ReflectionAttribute::IS_INSTANCEOF, $attribute->getFlags());
    }

    public function testGetFlagsWithCustomValue(): void
    {
        $attribute = $this->createAttribute(TestAttribute::class, \ReflectionAttribute::IS_INSTANCEOF);
        $this->assertEquals(\ReflectionAttribute::IS_INSTANCEOF, $attribute->getFlags());
    }

    public function testSetFlags(): void
    {
        $attribute = $this->createAttribute();
        $attribute->setFlags(0);
        $this->assertEquals(0, $attribute->getFlags());
    }

    public function testSetFlagsReturnsStatic(): void
    {
        $attribute = $this->createAttribute();
        $result = $attribute->setFlags(0);
        $this->assertSame($attribute, $result);
    }

    public function testConstructorWithDefaultFlags(): void
    {
        $attribute = $this->createAttribute();
        $this->assertEquals(\ReflectionAttribute::IS_INSTANCEOF, $attribute->getFlags());
    }

    public function testConstructorWithCustomFlags(): void
    {
        $attribute = $this->createAttribute(TestAttribute::class, 0);
        $this->assertEquals(0, $attribute->getFlags());
    }
}