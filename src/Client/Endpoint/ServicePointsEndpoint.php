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
        return $this
            ->mapperBuilder
            ->mapper()
            ->map(
                ServicePointInformationResponse::class,
                Source::iterable(new JsonSource($this->client->get(sprintf('%s/nearest/byaddress', $this->endpoint), $query))),
            );
    }

    public function getByIds(Query $query): ServicePointInformationResponse
    {
        return $this
            ->mapperBuilder
            ->mapper()
            ->map(
                ServicePointInformationResponse::class,
                Source::iterable(new JsonSource($this->client->get(sprintf('%s/ids', $this->endpoint), $query))),
            );
    }
}
