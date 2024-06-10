<?php

declare(strict_types=1);

namespace Setono\PostNord\Client;

use CuyZ\Valinor\MapperBuilder;
use Nyholm\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface as HttpClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Setono\PostNord\Client\Endpoint\EndpointInterface;

/**
 * @covers \Setono\PostNord\Client\Client
 */
final class ClientTest extends TestCase
{
    /**
     * @test
     */
    public function it_sends_expected_request(): void
    {
        $apiKey = 'api_key';
        $httpClient = new MockHttpClient();

        $client = new Client($apiKey);
        $client->setHttpClient($httpClient);

        /** @psalm-suppress PossiblyFalseReference */
        $client->get('/endpoint/sub', [
            'param1' => 'value 1',
            'param2' => 'value 2',
            'float1' => 1.1,
            'bool1' => false,
            'bool2' => true,
        ]);

        self::assertNotNull($httpClient->lastRequest);
        self::assertNotNull($client->getLastResponse());
        self::assertNotNull($client->getLastRequest());
        self::assertSame('GET', $httpClient->lastRequest->getMethod());
        self::assertSame(
            'https://api2.postnord.com/rest/businesslocation/v5/endpoint/sub?param1=value%201&param2=value%202&float1=1.1&bool1=0&bool2=1&apikey=api_key',
            (string) $httpClient->lastRequest->getUri(),
        );
    }

    /**
     * @test
     */
    public function it_returns_same_endpoints(): void
    {
        $client = new Client('apiKey');
        $endpoints = ['servicePoints'];
        foreach ($endpoints as $endpoint) {
            /** @var EndpointInterface $endpointObject */
            $endpointObject = $client->{$endpoint}();

            // this checks that we get the same instance for each call
            self::assertSame($endpointObject, $client->{$endpoint}());
        }
    }

    /**
     * @test
     */
    public function it_returns_same_mapper_builder(): void
    {
        $client = new Client('apiKey');

        $mapperBuilder = $client->getMapperBuilder();

        self::assertSame($mapperBuilder, $client->getMapperBuilder());
    }

    /**
     * @test
     */
    public function it_allows_to_set_the_mapper_builder(): void
    {
        $client = new Client('apiKey');

        $mapperBuilder = $client->getMapperBuilder();
        $client->setMapperBuilder(new MapperBuilder());

        self::assertNotSame($mapperBuilder, $client->getMapperBuilder());
    }
}

final class MockHttpClient implements HttpClientInterface
{
    public ?RequestInterface $lastRequest = null;

    public function sendRequest(RequestInterface $request): ResponseInterface
    {
        $this->lastRequest = $request;

        return new Response();
    }
}
