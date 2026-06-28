<?php
namespace Damirco\Attr;

class ClassAttribute extends AbstractAttribute
{

    protected function getReflection(...$target): ?\ReflectionClass
    {
        try {
            return new \ReflectionClass($target[0]);
        } catch (\ReflectionException $e) {
            return null;
        }
    }

    public function isPresentOn(object|string $object_or_class): bool
    {
        return $this->isAttachedTo($object_or_class);
    }
}
