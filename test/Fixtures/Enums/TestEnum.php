<?php

namespace Damirco\Attr\Tests\Fixtures\Enums;

use Damirco\Attr\Tests\Fixtures\Attributes\TestAttribute;

enum TestEnum
{
    #[TestAttribute]
    case ANNOTATED_CASE;

    case UNANNOTATED_CASE;
}