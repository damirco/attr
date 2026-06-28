<?php

namespace Damirco\Attr\Tests\Unit;

use Damirco\Attr\MethodAttribute;
use Damirco\Attr\AbstractAttribute;
use Damirco\Attr\Tests\Fixtures\Attributes\TestAttribute;
use Damirco\Attr\Tests\Fixtures\Attributes\AnotherTestAttribute;
use Damirco\Attr\Tests\Fixtures\Classes\AnnotatedMethodClass;

class MethodAttributeTest extends AbstractAttributeTestCase
{
    protected function createAttribute(string $attributeClass = TestAttribute::class, int $flags = \ReflectionAttribute::IS_INSTANCEOF): AbstractAttribute
    {
        return new MethodAttribute($attributeClass, $flags);
    }

    public function testIsPresentOnReturnsTrueForAnnotatedMethod(): void
    {
        $attribute = new MethodAttribute(TestAttribute::class);
        $this->assertTrue($attribute->isPresentOn(AnnotatedMethodClass::class, 'annotatedMethod'));
    }

    public function testIsPresentOnReturnsTrueForAnnotatedMethodInstance(): void
    {
        $attribute = new MethodAttribute(TestAttribute::class);
        $object = new AnnotatedMethodClass();
        $this->assertTrue($attribute->isPresentOn($object, 'annotatedMethod'));
    }

    public function testIsPresentOnReturnsFalseForUnannotatedMethod(): void
    {
        $attribute = new MethodAttribute(TestAttribute::class);
        $this->assertFalse($attribute->isPresentOn(AnnotatedMethodClass::class, 'unannotatedMethod'));
    }

    public function testIsPresentOnReturnsFalseForNonExistentMethod(): void
    {
        $attribute = new MethodAttribute(TestAttribute::class);
        $this->assertFalse($attribute->isPresentOn(AnnotatedMethodClass::class, 'nonExistentMethod'));
    }

    public function testIsPresentOnReturnsFalseForInvalidClass(): void
    {
        $attribute = new MethodAttribute(TestAttribute::class);
        $this->assertFalse($attribute->isPresentOn('NonExistentClass', 'method'));
    }

    public function testIsPresentOnReturnsFalseForWrongAttribute(): void
    {
        $attribute = new MethodAttribute(AnotherTestAttribute::class);
        $this->assertFalse($attribute->isPresentOn(AnnotatedMethodClass::class, 'annotatedMethod'));
    }

    public function testIsPresentOnWithExactMatchFlag(): void
    {
        $attribute = new MethodAttribute(TestAttribute::class, 0);
        $this->assertTrue($attribute->isPresentOn(AnnotatedMethodClass::class, 'annotatedMethod'));
    }

    public function testIsPresentOnWithInstanceofFlag(): void
    {
        $attribute = new MethodAttribute(TestAttribute::class, \ReflectionAttribute::IS_INSTANCEOF);
        $this->assertTrue($attribute->isPresentOn(AnnotatedMethodClass::class, 'annotatedMethod'));
    }
}