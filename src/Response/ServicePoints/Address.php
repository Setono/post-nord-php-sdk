<?php

declare(strict_types=1);

namespace Setono\PostNord\Response\ServicePoints;

final class Address
{
    public function __construct(
        public readonly string $streetName,
        public readonly string $streetNumber,
        public readonly string $postalCode,
        public readonly string $city,
        public readonly string $countryCode,
        public readonly ?string $additionalDescription,
    ) {
    }
}
