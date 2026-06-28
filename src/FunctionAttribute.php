<?php
namespace Damirco\Attr;

class FunctionAttribute extends AbstractAttribute
{

    protected function getReflection(...$target): ?\ReflectionFunction
    {
        try {
            return new \ReflectionFunction($target[0]);
        } catch (\ReflectionException $e) {
            return null;
        }
    }

    public function isPresentOn(\Closure|string $function): bool
    {
        return $this->isAttachedTo($function);
    }
}
