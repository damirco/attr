<?php
namespace Damirco\Attr;

class PropertyAttribute extends AbstractAttribute
{

    protected function getReflection(...$target): ?\ReflectionProperty
    {
        try {
            return new \ReflectionProperty($target[0], $target[1]);
        } catch (\ReflectionException $e) {
            return null;
        }
    }

    public function isPresentOn(object|string $object_or_class, string $property): bool
    {
        return $this->isAttachedTo($object_or_class, $property);
    }
}
