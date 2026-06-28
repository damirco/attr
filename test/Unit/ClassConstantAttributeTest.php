<?php

namespace Damirco\Attr\Tests\Unit;

use Damirco\Attr\ClassConstantAttribute;
use Damirco\Attr\AbstractAttribute;
use Damirco\Attr\Tests\Fixtures\Attributes\TestAttribute;
use Damirco\Attr\Tests\Fixtures\Attributes\AnotherTestAttribute;
use Damirco\Attr\Tests\Fixtures\Classes\AnnotatedConstantClass;

class ClassConstantAttributeTest extends AbstractAttributeTestCase
{
    protected function createAttribute(string $attributeClass = TestAttribute::class, int $flags = \ReflectionAttribute::IS_INSTANCEOF): AbstractAttribute
    {
        return new ClassConstantAttribute($attributeClass, $flags);
    }

    public function testIsPresentOnReturnsTrueForAnnotatedConstant(): void
    {
        $attribute = new ClassConstantAttribute(TestAttribute::class);
        $this->assertTrue($attribute->isPresentOn(AnnotatedConstantClass::class, 'ANNOTATED_CONSTANT'));
    }

    public function testIsPresentOnReturnsTrueForAnnotatedConstantInstance(): void
    {
        $attribute = new ClassConstantAttribute(TestAttribute::class);
        $object = new AnnotatedConstantClass();
        $this->assertTrue($attribute->isPresentOn($object, 'ANNOTATED_CONSTANT'));
    }

    public function testIsPresentOnReturnsFalseForUnannotatedConstant(): void
    {
        $attribute = new ClassConstantAttribute(TestAttribute::class);
        $this->assertFalse($attribute->isPresentOn(AnnotatedConstantClass::class, 'UNANNOTATED_CONSTANT'));
    }

    public function testIsPresentOnReturnsFalseForNonExistentConstant(): void
    {
        $this->expectException(\ReflectionException::class);
        $attribute = new ClassConstantAttribute(TestAttribute::class);
        $attribute->isPresentOn(AnnotatedConstantClass::class, 'NON_EXISTENT_CONSTANT');
    }

    public function testIsPresentOnReturnsFalseForInvalidClass(): void
    {
        $this->expectException(\ReflectionException::class);
        $attribute = new ClassConstantAttribute(TestAttribute::class);
        $attribute->isPresentOn('NonExistentClass', 'CONSTANT');
    }

    public function testIsPresentOnReturnsFalseForWrongAttribute(): void
    {
        $attribute = new ClassConstantAttribute(AnotherTestAttribute::class);
        $this->assertFalse($attribute->isPresentOn(AnnotatedConstantClass::class, 'ANNOTATED_CONSTANT'));
    }

    public function testIsPresentOnWithExactMatchFlag(): void
    {
        $attribute = new ClassConstantAttribute(TestAttribute::class, 0);
        $this->assertTrue($attribute->isPresentOn(AnnotatedConstantClass::class, 'ANNOTATED_CONSTANT'));
    }

    public function testIsPresentOnWithInstanceofFlag(): void
    {
        $attribute = new ClassConstantAttribute(TestAttribute::class, \ReflectionAttribute::IS_INSTANCEOF);
        $this->assertTrue($attribute->isPresentOn(AnnotatedConstantClass::class, 'ANNOTATED_CONSTANT'));
    }
}