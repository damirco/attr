<?php

namespace Damirco\Attr\Tests\Unit;

use Damirco\Attr\ClassAttribute;
use Damirco\Attr\AbstractAttribute;
use Damirco\Attr\Tests\Fixtures\Attributes\TestAttribute;
use Damirco\Attr\Tests\Fixtures\Attributes\AnotherTestAttribute;
use Damirco\Attr\Tests\Fixtures\Classes\AnnotatedClass;
use Damirco\Attr\Tests\Fixtures\Classes\UnannotatedClass;

class ClassAttributeTest extends AbstractAttributeTestCase
{
    protected function createAttribute(string $attributeClass = TestAttribute::class, int $flags = \ReflectionAttribute::IS_INSTANCEOF): AbstractAttribute
    {
        return new ClassAttribute($attributeClass, $flags);
    }

    public function testIsPresentOnReturnsTrueForAnnotatedClass(): void
    {
        $attribute = new ClassAttribute(TestAttribute::class);
        $this->assertTrue($attribute->isPresentOn(AnnotatedClass::class));
    }

    public function testIsPresentOnReturnsTrueForAnnotatedClassInstance(): void
    {
        $attribute = new ClassAttribute(TestAttribute::class);
        $object = new AnnotatedClass();
        $this->assertTrue($attribute->isPresentOn($object));
    }

    public function testIsPresentOnReturnsFalseForUnannotatedClass(): void
    {
        $attribute = new ClassAttribute(TestAttribute::class);
        $this->assertFalse($attribute->isPresentOn(UnannotatedClass::class));
    }

    public function testIsPresentOnReturnsFalseForInvalidClassName(): void
    {
        $attribute = new ClassAttribute(TestAttribute::class);
        $this->assertFalse($attribute->isPresentOn('NonExistentClass'));
    }

    public function testIsPresentOnReturnsFalseForWrongAttribute(): void
    {
        $attribute = new ClassAttribute(AnotherTestAttribute::class);
        $this->assertFalse($attribute->isPresentOn(AnnotatedClass::class));
    }

    public function testIsPresentOnWithExactMatchFlag(): void
    {
        $attribute = new ClassAttribute(TestAttribute::class, 0);
        $this->assertTrue($attribute->isPresentOn(AnnotatedClass::class));
    }

    public function testIsPresentOnWithInstanceofFlag(): void
    {
        $attribute = new ClassAttribute(TestAttribute::class, \ReflectionAttribute::IS_INSTANCEOF);
        $this->assertTrue($attribute->isPresentOn(AnnotatedClass::class));
    }
}