<?php

namespace Damirco\Attr\Tests\Fixtures\Classes;

use Damirco\Attr\Tests\Fixtures\Attributes\TestAttribute;

class AnnotatedConstantClass
{
    #[TestAttribute]
    public const ANNOTATED_CONSTANT = 'annotated';

    public const UNANNOTATED_CONSTANT = 'unannotated';
}