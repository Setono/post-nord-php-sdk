<?php

declare(strict_types=1);

namespace Setono\PostNord\Client;

use CuyZ\Valinor\MapperBuilder;
use Http\Discovery\Psr17FactoryDiscovery;
use Http\Discovery\Psr18ClientDiscovery;
use Psr\Http\Client\ClientInterface as HttpClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\Log\LoggerAwareInterface;
use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;
use Setono\PostNord\Client\Endpoint\ServicePointsEndpoint;
use Setono\PostNord\Client\Endpoint\ServicePointsEndpointInterface;
use Setono\PostNord\Exception\InternalServerErrorException;
use Setono\PostNord\Exception\NotAuthorizedException;
use Setono\PostNord\Exception\NotFoundException;
use Setono\PostNord\Exception\UnexpectedStatusCodeException;
use Setono\PostNord\Request\Query\Query;

final class Client implements ClientInterface, LoggerAwareInterface
{
    private ?RequestInterface $lastRequest = null;

    private ?ResponseInterface $lastResponse = null;

    private ?ServicePointsEndpointInterface $pickupPointsEndpoint = null;

    private ?HttpClientInterface $httpClient = null;

    private ?RequestFactoryInterface $requestFactory = null;

    private ?StreamFactoryInterface $streamFactory = null;

    private LoggerInterface $logger;

    private ?MapperBuilder $mapperBuilder = null;

    public function __construct(private readonly string $apiKey)
    {
        $this->logger = new NullLogger();
    }

    public function getLastRequest(): ?RequestInterface
    {
        return $this->lastRequest;
    }

    public function getLastResponse(): ?ResponseInterface
    {
        return $this->lastResponse;
    }

    /**
     * @param Query|array<string, \Stringable|string|int|float|bool|null> $query
     */
    public function get(string $uri, Query|array $query = []): ResponseInterface
    {
        if (is_array($query)) {
            $query = new Query($query);
        }

        $query->set('apikey', $this->apiKey);

        $url = sprintf(
            '%s/%s?%s',
            $this->getBaseUri(),
            ltrim($uri, '/'),
            $query->toString(),
        );

        $request = $this
            ->getRequestFactory()
            ->createRequest('GET', $url)
            ->withHeader('Accept', 'application/json')
        ;

        $this->lastRequest = $request;
        $this->lastResponse = $this->getHttpClient()->sendRequest($this->lastRequest);

        self::assertStatusCode($this->lastResponse);

        return $this->lastResponse;
    }

    public function servicePoints(): ServicePointsEndpointInterface
    {
        if (null === $this->pickupPointsEndpoint) {
            $this->pickupPointsEndpoint = new ServicePointsEndpoint($this, $this->getMapperBuilder(), 'servicepoints');
            $this->pickupPointsEndpoint->setLogger($this->logger);
        }

        return $this->pickupPointsEndpoint;
    }

    public function setMapperBuilder(MapperBuilder $mapperBuilder): void
    {
        $this->mapperBuilder = $mapperBuilder;
    }

    public function getMapperBuilder(): MapperBuilder
    {
        if (null === $this->mapperBuilder) {
            $this->mapperBuilder = (new MapperBuilder())
                ->allowSuperfluousKeys()
            ;
        }

        return $this->mapperBuilder;
    }

    public function setHttpClient(?HttpClientInterface $httpClient): void
    {
        $this->httpClient = $httpClient;
    }

    public function setRequestFactory(?RequestFactoryInterface $requestFactory): void
    {
        $this->requestFactory = $requestFactory;
    }

    public function setLogger(LoggerInterface $logger): void
    {
        $this->logger = $logger;
    }

    private function getBaseUri(): string
    {
        return 'https://api2.postnord.com/rest/businesslocation/v5';
    }

    private function getHttpClient(): HttpClientInterface
    {
        if (null === $this->httpClient) {
            $this->httpClient = Psr18ClientDiscovery::find();
        }

        return $this->httpClient;
    }

    private function getRequestFactory(): RequestFactoryInterface
    {
        if (null === $this->requestFactory) {
            $this->requestFactory = Psr17FactoryDiscovery::findRequestFactory();
        }

        return $this->requestFactory;
    }

    private static function assertStatusCode(ResponseInterface $response): void
    {
        $statusCode = $response->getStatusCode();

        if ($statusCode >= 200 && $statusCode < 300) {
            return;
        }

        NotAuthorizedException::assert($response);
        NotFoundException::assert($response);
        InternalServerErrorException::assert($response);

        throw new UnexpectedStatusCodeException($response);
    }
}
