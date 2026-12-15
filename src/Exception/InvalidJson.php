<?php

declare(strict_types=1);

namespace Setono\PostNord\Exception;

use CuyZ\Valinor\Mapper\Source\Exception\InvalidSource;

final class InvalidJson extends \RuntimeException implements InvalidSource
{
    public function __construct(string $message, private readonly string $source, ?\Throwable $previous = null)
    {
        parent::__construct(
            message: $message,
            previous: $previous,
        );
    }

    public function source(): string
    {
        return $this->source;
    }
}
