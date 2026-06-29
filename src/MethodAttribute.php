<?php
namespace Damirco\Attr;

class MethodAttribute extends AbstractAttribute
{

    protected function getReflection(...$target): ?\ReflectionMethod
    {
        try {
            return new \ReflectionMethod($target[0], $target[1]);
        } catch (\ReflectionException $e) {
            return null;
        }
    }

    public function isPresentOn(object|string $object_or_method, ?string $method = null): bool
    {
        return $this->isAttachedTo($object_or_method, $method);
    }
}
