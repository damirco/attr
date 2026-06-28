<?php
namespace Damirco\Attr;

class ParameterAttribute extends AbstractAttribute
{

    protected function getReflection(...$target): ?\ReflectionParameter
    {
        try {
            return new \ReflectionParameter($target[0], $target[1]);
        } catch (\ReflectionException $e) {
            return null;
        }
    }

    public function isPresentOn(callable $function, string|int $param): bool
    {
        return $this->isAttachedTo($function, $param);
    }
}
