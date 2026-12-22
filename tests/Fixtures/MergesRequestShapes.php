<?php

declare(strict_types=1);

namespace Zairakai\LaravelTwitch\Tests\Fixtures;

/**
 * For the doubles that record the calls of the wrappers in `makeRequest()`: the query and the body are merged there.
 * How they are split is asserted by RequestSplitTest.
 */
trait MergesRequestShapes
{
    /**
     * @param array<string, mixed> $queryParams
     * @param array<string, mixed> $bodyParams
     *
     * @return array<string, mixed>
     */
    protected function makeQueryAndBodyRequest(
        string $method,
        string $endpoint,
        array $queryParams,
        array $bodyParams = [],
    ): array {
        return $this->makeRequest($method, $endpoint, array_merge($queryParams, $bodyParams));
    }

    /**
     * @param array<string, mixed> $params
     *
     * @return array<string, mixed>
     */
    protected function makeQueryRequest(
        string $method,
        string $endpoint,
        array $params = [],
    ): array {
        return $this->makeRequest($method, $endpoint, $params);
    }
}
