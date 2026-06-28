<?php
namespace Damirco\Attr;

class EnumCaseAttribute extends AbstractAttribute
{

    protected function getReflection(...$target): \ReflectionEnumUnitCase
    {
        return new \ReflectionEnumUnitCase($target[0], $target[1]);
    }

    public function isPresentOn(object|string $object_or_class, string $constant): bool
    {
        return $this->isAttachedTo($object_or_class, $constant);
    }
}
