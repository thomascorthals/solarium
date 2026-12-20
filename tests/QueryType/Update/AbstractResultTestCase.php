<?php

namespace Solarium\Tests\QueryType\Update;

use PHPUnit\Framework\TestCase;
use Solarium\QueryType\Update\Result;

abstract class AbstractResultTestCase extends TestCase
{
    protected Result $result;

    public function testGetReplicationFactor(): void
    {
        $this->assertSame(
            2,
            $this->result->getReplicationFactor()
        );
    }

    public function testGetStatus(): void
    {
        $this->assertSame(
            1,
            $this->result->getStatus()
        );
    }

    public function testGetQueryTime(): void
    {
        $this->assertSame(
            12,
            $this->result->getQueryTime()
        );
    }
}
