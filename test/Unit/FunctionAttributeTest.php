<?php

namespace Damirco\Attr\Tests\Unit;

use Damirco\Attr\FunctionAttribute;
use Damirco\Attr\AbstractAttribute;
use Damirco\Attr\Tests\Fixtures\Attributes\TestAttribute;
use Damirco\Attr\Tests\Fixtures\Attributes\AnotherTestAttribute;

class FunctionAttributeTest extends AbstractAttributeTestCase
{
    protected function createAttribute(string $attributeClass = TestAttribute::class, int $flags = \ReflectionAttribute::IS_INSTANCEOF): AbstractAttribute
    {
        return new FunctionAttribute($attributeClass, $flags);
    }

    public function testIsPresentOnReturnsTrueForAnnotatedFunction(): void
    {
        $attribute = new FunctionAttribute(TestAttribute::class);
        $closure = #[TestAttribute]
        function () {};
        $this->assertTrue($attribute->isPresentOn($closure));
    }

    public function testIsPresentOnReturnsFalseForUnannotatedFunction(): void
    {
        $attribute = new FunctionAttribute(TestAttribute::class);
        $closure = function () {};
        $this->assertFalse($attribute->isPresentOn($closure));
    }

    public function testIsPresentOnReturnsFalseForWrongAttribute(): void
    {
        $attribute = new FunctionAttribute(AnotherTestAttribute::class);
        $closure = #[TestAttribute]
        function () {};
        $this->assertFalse($attribute->isPresentOn($closure));
    }

    public function testIsPresentOnWithExactMatchFlag(): void
    {
        $attribute = new FunctionAttribute(TestAttribute::class, 0);
        $closure = #[TestAttribute]
        function () {};
        $this->assertTrue($attribute->isPresentOn($closure));
    }

    public function testIsPresentOnWithInstanceofFlag(): void
    {
        $attribute = new FunctionAttribute(TestAttribute::class, \ReflectionAttribute::IS_INSTANCEOF);
        $closure = #[TestAttribute]
        function () {};
        $this->assertTrue($attribute->isPresentOn($closure));
    }

    public function testIsPresentOnWithClosure(): void
    {
        $attribute = new FunctionAttribute(TestAttribute::class);
        $closure = function () {};
        $this->assertFalse($attribute->isPresentOn($closure));
    }

    public function testIsPresentOnWithClosureUnannotated(): void
    {
        $attribute = new FunctionAttribute(TestAttribute::class);
        $closure = function () {};
        $this->assertFalse($attribute->isPresentOn($closure));
    }
}