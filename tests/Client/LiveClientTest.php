<?php

declare(strict_types=1);

namespace Setono\PostNord\Client;

use PHPUnit\Framework\TestCase;
use Setono\PostNord\Request\Query\ServicePoints\NearestByAddressQuery;
use Webmozart\Assert\Assert;

/**
 * @covers \Setono\PostNord\Client\Client
 */
final class LiveClientTest extends TestCase
{
    private ?string $apiKey = null;

    private ?ClientInterface $client = null;

    protected function setUp(): void
    {
        if ((bool) getenv('POSTNORD_LIVE') !== true) {
            self::markTestSkipped('The POSTNORD_LIVE environment variable is not set to true.');
        }

        $this->apiKey = (string) getenv('POSTNORD_API_KEY');
    }

    /**
     * @test
     */
    public function it_fetches_nearest_service_points_by_address(): void
    {
        $response = $this->getClient()->servicePoints()->getNearestByAddress(NearestByAddressQuery::create('Firskovvej', '33', '2800', 'Kongens Lyngby', 'DK'));
        self::assertGreaterThan(0, count($response->servicePoints));
    }

    private function getClient(): ClientInterface
    {
        if (null === $this->client) {
            Assert::notNull($this->apiKey);

            $this->client = new Client($this->apiKey);
        }

        return $this->client;
    }
}
