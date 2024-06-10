<?php

declare(strict_types=1);

namespace Setono\PostNord\Mapping;

use Psr\Http\Message\ResponseInterface;
use Setono\PostNord\Exception\InvalidJson;
use Setono\PostNord\Exception\SourceNotArray;

/**
 * @implements \IteratorAggregate<array-key, mixed>
 */
final class JsonSource implements \IteratorAggregate
{
    private array $source;

    public function __construct(ResponseInterface|string $json, bool $skipRootElement = true)
    {
        if ($json instanceof ResponseInterface) {
            $json = (string) $json->getBody();
        }

        try {
            /** @var mixed $source */
            $source = json_decode(
                json: $json,
                associative: true,
                flags: \JSON_THROW_ON_ERROR,
            );
        } catch (\JsonException $e) {
            throw new InvalidJson('Invalid JSON', $json, $e);
        }

        if (!is_array($source)) {
            throw new SourceNotArray($json);
        }

        if ($skipRootElement) {
            $keys = array_keys($source);
            if (count($keys) !== 1) {
                throw new InvalidJson('The JSON must have exactly one root key', $json);
            }

            $rootKey = $keys[0];

            if (!is_array($source[$rootKey])) {
                throw new SourceNotArray($json);
            }

            $source = $source[$rootKey];
        }

        $this->source = $source;
    }

    public function getIterator(): \ArrayIterator
    {
        return new \ArrayIterator($this->source);
    }
}
