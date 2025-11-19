<?php

namespace ntentan\mvcdev;

use PHPUnit\Framework\MockObject\MockObject;

class MockModelBuilder
{

    private $mockObject;
    public function __construct(MockObject $mockObject)
    {
        $this->mockObject = $mockObject;
    }

    public function expects()
}
