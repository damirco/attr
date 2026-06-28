<?php

namespace Damirco\Attr\Tests\Unit;

use Damirco\Attr\EnumCaseAttribute;
use Damirco\Attr\AbstractAttribute;
use Damirco\Attr\Tests\Fixtures\Attributes\TestAttribute;
use Damirco\Attr\Tests\Fixtures\Attributes\AnotherTestAttribute;
use Damirco\Attr\Tests\Fixtures\Enums\TestEnum;

class EnumCaseAttributeTest extends AbstractAttributeTestCase
{
    protected function createAttribute(string $attributeClass = TestAttribute::class, int $flags = \ReflectionAttribute::IS_INSTANCEOF): AbstractAttribute
    {
        return new EnumCaseAttribute($attributeClass, $flags);
    }

    public function testIsPresentOnReturnsTrueForAnnotatedCase(): void
    {
        $attribute = new EnumCaseAttribute(TestAttribute::class);
        $this->assertTrue($attribute->isPresentOn(TestEnum::class, 'ANNOTATED_CASE'));
    }

    public function testIsPresentOnReturnsTrueForAnnotatedCaseInstance(): void
    {
        $attribute = new EnumCaseAttribute(TestAttribute::class);
        $enum = TestEnum::ANNOTATED_CASE;
        $this->assertTrue($attribute->isPresentOn($enum, 'ANNOTATED_CASE'));
    }

    public function testIsPresentOnReturnsFalseForUnannotatedCase(): void
    {
        $attribute = new EnumCaseAttribute(TestAttribute::class);
        $this->assertFalse($attribute->isPresentOn(TestEnum::class, 'UNANNOTATED_CASE'));
    }

    public function testIsPresentOnReturnsFalseForNonExistentCase(): void
    {
        $this->expectException(\ReflectionException::class);
        $attribute = new EnumCaseAttribute(TestAttribute::class);
        $attribute->isPresentOn(TestEnum::class, 'NON_EXISTENT_CASE');
    }

    public function testIsPresentOnReturnsFalseForInvalidClass(): void
    {
        $this->expectException(\ReflectionException::class);
        $attribute = new EnumCaseAttribute(TestAttribute::class);
        $attribute->isPresentOn('NonExistentEnum', 'CASE');
    }

    public function testIsPresentOnReturnsFalseForWrongAttribute(): void
    {
        $attribute = new EnumCaseAttribute(AnotherTestAttribute::class);
        $this->assertFalse($attribute->isPresentOn(TestEnum::class, 'ANNOTATED_CASE'));
    }

    public function testIsPresentOnWithExactMatchFlag(): void
    {
        $attribute = new EnumCaseAttribute(TestAttribute::class, 0);
        $this->assertTrue($attribute->isPresentOn(TestEnum::class, 'ANNOTATED_CASE'));
    }

    public function testIsPresentOnWithInstanceofFlag(): void
    {
        $attribute = new EnumCaseAttribute(TestAttribute::class, \ReflectionAttribute::IS_INSTANCEOF);
        $this->assertTrue($attribute->isPresentOn(TestEnum::class, 'ANNOTATED_CASE'));
    }
}