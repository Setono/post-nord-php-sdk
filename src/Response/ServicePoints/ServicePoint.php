<?php

declare(strict_types=1);

namespace Setono\PostNord\Response\ServicePoints;

final class ServicePoint
{
    public function __construct(
        public readonly string $name,
        public readonly string $servicePointId,
        public readonly ?int $routeDistance,
        public readonly Address $visitingAddress,
    ) {
    }
}
