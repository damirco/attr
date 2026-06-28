<?php

namespace Damirco\Attr\Tests\Fixtures\Functions;

use Damirco\Attr\Tests\Fixtures\Attributes\TestAttribute;

function annotated_parameter_function(
    #[TestAttribute] string $annotatedParam,
    string $unannotatedParam
): void {
}