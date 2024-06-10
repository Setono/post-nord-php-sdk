<?php

declare(strict_types=1);

namespace Setono\PostNord\Request\Query;

class Query implements \Stringable
{
    /** @var array<string, \Stringable|string|int|float|bool> */
    protected array $parameters = [];

    /**
     * @param array<string, \Stringable|string|int|float|bool|null> $parameters
     */
    public function __construct(array $parameters = [])
    {
        foreach ($parameters as $key => $value) {
            $this->set($key, $value);
        }
    }

    /**
     * NOTICE that null values are not set
     */
    public function set(string $key, \Stringable|string|int|float|bool|null $value): void
    {
        if (null === $value) {
            return;
        }

        if (false === $value) {
            $value = '0';
        }

        $this->parameters[$key] = (string) $value;
    }

    public function isEmpty(): bool
    {
        return [] === $this->parameters;
    }

    public function toString(): string
    {
        return http_build_query($this->parameters, '', '&', \PHP_QUERY_RFC3986);
    }

    public function __toString(): string
    {
        return $this->toString();
    }
}
