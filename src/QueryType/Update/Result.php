<?php

/*
 * This file is part of the Solarium package.
 *
 * For the full copyright and license information, please view the COPYING
 * file that was distributed with this source code.
 */

namespace Solarium\QueryType\Update;

use Solarium\Core\Query\Result\QueryType as BaseResult;

/**
 * Update result.
 *
 * An update query always returns a query time and status. Both are accessible
 * using the methods provided by {@link Solarium\Core\Query\Result\QueryType}.
 *
 * In SolrCloud it can also return the achieved replication factor.
 */
class Result extends BaseResult
{
    /**
     * Return the achieved replication factor.
     *
     * @return int|null
     */
    public function getReplicationFactor(): ?int
    {
        $this->parseResponse();

        return $this->responseHeader['rf'] ?? null;
    }
}
