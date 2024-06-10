<?php

declare(strict_types=1);

namespace Setono\PostNord\Client;

use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Setono\PostNord\Client\Endpoint\ServicePointsEndpointInterface;
use Setono\PostNord\Exception\InternalServerErrorException;
use Setono\PostNord\Exception\NotFoundException;
use Setono\PostNord\Exception\UnexpectedStatusCodeException;
use Setono\PostNord\Request\Query\Query;

interface ClientInterface
{
    /**
     * Returns the last request sent to the API if any requests has been sent
     */
    public function getLastRequest(): ?RequestInterface;

    /**
     * Returns the last response from the API, if any responses has been received
     */
    public function getLastResponse(): ?ResponseInterface;

    /**
     * @param Query|array<string, \Stringable|string|int|float|bool|null> $query
     *
     * @throws ClientExceptionInterface if an error happens while processing the request
     * @throws InternalServerErrorException if the server reports an internal server error
     * @throws NotFoundException if the request results in a 404
     * @throws UnexpectedStatusCodeException if the status code is not between 200 and 299, and it's not any of the above
     */
    public function get(string $uri, Query|array $query = []): ResponseInterface;

    public function servicePoints(): ServicePointsEndpointInterface;
}
