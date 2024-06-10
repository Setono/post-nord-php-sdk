<?php

declare(strict_types=1);

namespace Setono\PostNord\Response\ServicePoints;

final class ServicePointInformationResponse
{
    public function __construct(
        /** @var list<ServicePoint> $servicePoints */
        public readonly array $servicePoints,
    ) {
    }
}
