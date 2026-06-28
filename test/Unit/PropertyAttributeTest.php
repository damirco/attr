<?php

namespace Damirco\Attr\Tests\Unit;

use Damirco\Attr\PropertyAttribute;
use Damirco\Attr\AbstractAttribute;
use Damirco\Attr\Tests\Fixtures\Attributes\TestAttribute;
use Damirco\Attr\Tests\Fixtures\Attributes\AnotherTestAttribute;
use Damirco\Attr\Tests\Fixtures\Classes\AnnotatedPropertyClass;

class PropertyAttributeTest extends AbstractAttributeTestCase
{
    protected function createAttribute(string $attributeClass = TestAttribute::class, int $flags = \ReflectionAttribute::IS_INSTANCEOF): AbstractAttribute
    {
        return new PropertyAttribute($attributeClass, $flags);
    }

    public function testIsPresentOnReturnsTrueForAnnotatedProperty(): void
    {
        $attribute = new PropertyAttribute(TestAttribute::class);
        $this->assertTrue($attribute->isPresentOn(AnnotatedPropertyClass::class, 'annotatedProperty'));
    }

    public function testIsPresentOnReturnsTrueForAnnotatedPropertyInstance(): void
    {
        $attribute = new PropertyAttribute(TestAttribute::class);
        $object = new AnnotatedPropertyClass();
        $this->assertTrue($attribute->isPresentOn($object, 'annotatedProperty'));
    }

    public function testIsPresentOnReturnsFalseForUnannotatedProperty(): void
    {
        $attribute = new PropertyAttribute(TestAttribute::class);
        $this->assertFalse($attribute->isPresentOn(AnnotatedPropertyClass::class, 'unannotatedProperty'));
    }

    public function testIsPresentOnReturnsFalseForNonExistentProperty(): void
    {
        $attribute = new PropertyAttribute(TestAttribute::class);
        $this->assertFalse($attribute->isPresentOn(AnnotatedPropertyClass::class, 'nonExistentProperty'));
    }

    public function testIsPresentOnReturnsFalseForInvalidClass(): void
    {
        $attribute = new PropertyAttribute(TestAttribute::class);
        $this->assertFalse($attribute->isPresentOn('NonExistentClass', 'property'));
    }

    public function testIsPresentOnReturnsFalseForWrongAttribute(): void
    {
        $attribute = new PropertyAttribute(AnotherTestAttribute::class);
        $this->assertFalse($attribute->isPresentOn(AnnotatedPropertyClass::class, 'annotatedProperty'));
    }

    public function testIsPresentOnWithExactMatchFlag(): void
    {
        $attribute = new PropertyAttribute(TestAttribute::class, 0);
        $this->assertTrue($attribute->isPresentOn(AnnotatedPropertyClass::class, 'annotatedProperty'));
    }

    public function testIsPresentOnWithInstanceofFlag(): void
    {
        $attribute = new PropertyAttribute(TestAttribute::class, \ReflectionAttribute::IS_INSTANCEOF);
        $this->assertTrue($attribute->isPresentOn(AnnotatedPropertyClass::class, 'annotatedProperty'));
    }
}