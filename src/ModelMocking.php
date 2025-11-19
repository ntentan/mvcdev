<?php
namespace ntentan\mvcdev;

trait ModelMocking
{
    public function getModelBuilder(string $modelClass)
    {
        return new MockModelBuilder($this->createMock($modelClass));
    }
}