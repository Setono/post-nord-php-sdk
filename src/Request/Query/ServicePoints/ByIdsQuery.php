<?php

declare(strict_types=1);

namespace Setono\PostNord\Request\Query\ServicePoints;

use Setono\PostNord\Request\Query\Query;

final class ByIdsQuery extends Query
{
    /**
     * @param list<string|int> $ids
     */
    public static function create(
        array $ids,
        string $countryCode,
        ?string $responseFilter = null,
        ?string $grouped = null,
        ?string $located = null,
        ?string $callback = null,
        ?string $whiteLabelName = null,
        string $returnType = 'json',
    ): self {
        return new self([
            'ids' => implode(',', $ids),
            'countryCode' => $countryCode,
            'responseFilter' => $responseFilter,
            'grouped' => $grouped,
            'located' => $located,
            'callback' => $callback,
            'whiteLabelName' => $whiteLabelName,
            'returnType' => $returnType,
        ]);
    }
}
