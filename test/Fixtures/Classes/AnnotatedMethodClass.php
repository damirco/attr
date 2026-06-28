<?php

namespace Damirco\Attr\Tests\Fixtures\Classes;

use Damirco\Attr\Tests\Fixtures\Attributes\TestAttribute;

class AnnotatedMethodClass
{
    #[TestAttribute]
    public function annotatedMethod(): void
    {
    }

    public function unannotatedMethod(): void
    {
    }
}