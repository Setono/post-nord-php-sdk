<?php

declare(strict_types=1);

namespace Setono\PostNord\Request\Query\ServicePoints;

use Setono\PostNord\Request\Query\Query;

final class NearestByAddressQuery extends Query
{
    public static function create(
        string $streetName,
        string $streetNumber,
        string $postalCode,
        string $city,
        string $countryCode,
        ?string $agreementCountry = null,
        ?string $customerKey = null,
        ?string $srId = null,
        ?string $context = null,
        ?string $responseFilter = null,
        ?string $typeId = null,
        ?string $grouped = null,
        ?string $located = null,
        ?string $callback = null,
        ?string $whiteLabelName = null,
        string $returnType = 'json',
        int $numberOfServicePoints = 10,
    ): self {
        return new self([
            'streetName' => $streetName,
            'streetNumber' => $streetNumber,
            'postalCode' => $postalCode,
            'city' => $city,
            'countryCode' => $countryCode,
            'agreementCountry' => $agreementCountry,
            'customerKey' => $customerKey,
            'srId' => $srId,
            'context' => $context,
            'responseFilter' => $responseFilter,
            'typeId' => $typeId,
            'grouped' => $grouped,
            'located' => $located,
            'callback' => $callback,
            'whiteLabelName' => $whiteLabelName,
            'returnType' => $returnType,
            'numberOfServicePoints' => $numberOfServicePoints,
        ]);
    }
}
