<?php

declare(strict_types=1);

namespace Setono\PostNord\Exception;

use CuyZ\Valinor\Mapper\Source\Exception\InvalidSource;

final class SourceNotArray extends \RuntimeException implements InvalidSource
{
    public function __construct(private readonly string $source)
    {
        parent::__construct('Invalid source, expected an array.');
    }

    public function source(): string
    {
        return $this->source;
    }
}
