<?php

namespace Damirco\Attr\Tests\Unit;

use Damirco\Attr\ParameterAttribute;
use Damirco\Attr\AbstractAttribute;
use Damirco\Attr\Tests\Fixtures\Attributes\TestAttribute;
use Damirco\Attr\Tests\Fixtures\Attributes\AnotherTestAttribute;

class ParameterAttributeTest extends AbstractAttributeTestCase
{
    protected function createAttribute(string $attributeClass = TestAttribute::class, int $flags = \ReflectionAttribute::IS_INSTANCEOF): AbstractAttribute
    {
        return new ParameterAttribute($attributeClass, $flags);
    }

    public function testIsPresentOnReturnsTrueForAnnotatedParameter(): void
    {
        $attribute = new ParameterAttribute(TestAttribute::class);
        $function = function (#[TestAttribute] string $annotatedParam, string $unannotatedParam) {};
        $this->assertTrue($attribute->isPresentOn($function, 'annotatedParam'));
    }

    public function testIsPresentOnReturnsFalseForUnannotatedParameter(): void
    {
        $attribute = new ParameterAttribute(TestAttribute::class);
        $function = function (#[TestAttribute] string $annotatedParam, string $unannotatedParam) {};
        $this->assertFalse($attribute->isPresentOn($function, 'unannotatedParam'));
    }

    public function testIsPresentOnReturnsFalseForNonExistentParameter(): void
    {
        $attribute = new ParameterAttribute(TestAttribute::class);
        $function = function (string $param) {};
        $this->assertFalse($attribute->isPresentOn($function, 'nonExistentParam'));
    }

    public function testIsPresentOnReturnsFalseForWrongAttribute(): void
    {
        $attribute = new ParameterAttribute(AnotherTestAttribute::class);
        $function = function (#[TestAttribute] string $param) {};
        $this->assertFalse($attribute->isPresentOn($function, 'param'));
    }

    public function testIsPresentOnWithExactMatchFlag(): void
    {
        $attribute = new ParameterAttribute(TestAttribute::class, 0);
        $function = function (#[TestAttribute] string $param) {};
        $this->assertTrue($attribute->isPresentOn($function, 'param'));
    }

    public function testIsPresentOnWithInstanceofFlag(): void
    {
        $attribute = new ParameterAttribute(TestAttribute::class, \ReflectionAttribute::IS_INSTANCEOF);
        $function = function (#[TestAttribute] string $param) {};
        $this->assertTrue($attribute->isPresentOn($function, 'param'));
    }

    public function testIsPresentOnWithClosure(): void
    {
        $attribute = new ParameterAttribute(TestAttribute::class);
        $closure = function (#[TestAttribute] string $param) {};
        $this->assertTrue($attribute->isPresentOn($closure, 'param'));
    }

    public function testIsPresentOnWithClosureUnannotated(): void
    {
        $attribute = new ParameterAttribute(TestAttribute::class);
        $closure = function (string $param) {};
        $this->assertFalse($attribute->isPresentOn($closure, 'param'));
    }
}