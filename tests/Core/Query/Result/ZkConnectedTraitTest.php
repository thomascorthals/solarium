<?php

namespace Solarium\Tests\Core\Query\Result;

use PHPUnit\Framework\TestCase;
use Solarium\Core\Query\Result\QueryType as BaseResult;
use Solarium\Core\Query\Result\ZkConnectedTrait;

class ZkConnectedTraitTest extends TestCase
{
    /**
     * @testWith [true]
     *           [false]
     */
    public function testGetZkConnected(bool $zkConnected): void
    {
        $result = new DummyResult(['zkConnected' => $zkConnected, 'status' => 0, 'QTime' => 12]);

        $this->assertSame($zkConnected, $result->getZkConnected());
    }

    public function testGetZkConnectedNotPresent(): void
    {
        $result = new DummyResult(['status' => 0, 'QTime' => 12]);

        $this->assertNull($result->getZkConnected());
    }
}

class DummyResult extends BaseResult
{
    use ZkConnectedTrait;

    protected bool $parsed = true;

    public function __construct(array $responseHeader)
    {
        $this->responseHeader = $responseHeader;
    }
}
