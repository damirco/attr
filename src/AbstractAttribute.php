<?php
namespace Damirco\Attr;

abstract class AbstractAttribute
{
    public function __construct(protected string $attribute_class,
                                protected int $flags = \ReflectionAttribute::IS_INSTANCEOF)
    {
    }

    public function getAttributeClass(): string
    {
        return $this->attribute_class;
    }

    public function setAttributeClass(string $attribute_class): static
    {
        $this->attribute_class = $attribute_class;
        return $this;
    }

    public function getFlags(): int
    {
        return $this->flags;
    }

    public function setFlags(int $flags): static
    {
        $this->flags = $flags;
        return $this;
    }

    abstract protected function getReflection(...$target):
    \ReflectionClass|\ReflectionClassConstant|\ReflectionProperty|\ReflectionMethod|
    \ReflectionFunction|\ReflectionParameter|\ReflectionEnumUnitCase|null;

    protected function isAttachedTo(...$target): bool
    {
        $reflection = $this->getReflection(...$target);
        if ( !$reflection ) {
            return false;
        }
        return !empty($reflection->getAttributes($this->attribute_class, $this->flags));
    }
}
