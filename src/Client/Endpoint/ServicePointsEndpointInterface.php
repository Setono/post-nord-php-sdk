<?php

declare(strict_types=1);

namespace Setono\PostNord\Client\Endpoint;

use Setono\PostNord\Request\Query\Query;
use Setono\PostNord\Response\ServicePoints\ServicePointInformationResponse;

interface ServicePointsEndpointInterface extends EndpointInterface
{
    public function getNearestByAddress(Query $query): ServicePointInformationResponse;

    public function getByIds(Query $query): ServicePointInformationResponse;
}
