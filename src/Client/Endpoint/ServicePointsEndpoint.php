<?php

declare(strict_types=1);

namespace Setono\PostNord\Client\Endpoint;

use CuyZ\Valinor\Mapper\Source\Source;
use Setono\PostNord\Mapping\JsonSource;
use Setono\PostNord\Request\Query\Query;
use Setono\PostNord\Response\ServicePoints\ServicePointInformationResponse;

final class ServicePointsEndpoint extends Endpoint implements ServicePointsEndpointInterface
{
    public function getNearestByAddress(Query $query): ServicePointInformationResponse
    {
        $source = new JsonSource($this->client->get(sprintf('%s/nearest/byaddress', $this->endpoint), $query));

        return $this->mapperBuilder->mapper()->map(ServicePointInformationResponse::class, Source::iterable($source));
    }
}
