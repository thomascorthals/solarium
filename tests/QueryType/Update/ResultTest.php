<?php

namespace Solarium\Tests\QueryType\Update;

use Solarium\QueryType\Update\Result as UpdateResult;

class ResultTest extends AbstractResultTestCase
{
    public function setUp(): void
    {
        $this->result = new UpdateDummy();
    }

    public function testGetReplicationFactorNotPresent(): void
    {
        $result = new class() extends UpdateResult {
            protected bool $parsed = true;

            public function __construct()
            {
                $this->responseHeader = ['status' => 1, 'QTime' => 12];
            }
        };

        $this->assertNull(
            $result->getReplicationFactor()
        );
    }
}

class UpdateDummy extends UpdateResult
{
    protected bool $parsed = true;

    public function __construct()
    {
        $this->responseHeader = ['rf' => 2, 'status' => 1, 'QTime' => 12];
    }
}
