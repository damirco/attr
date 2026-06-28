<?php

namespace Damirco\Attr\Tests\Fixtures\Classes;

use Damirco\Attr\Tests\Fixtures\Attributes\TestAttribute;

class AnnotatedPropertyClass
{
    #[TestAttribute]
    public string $annotatedProperty = '';

    public string $unannotatedProperty = '';
}