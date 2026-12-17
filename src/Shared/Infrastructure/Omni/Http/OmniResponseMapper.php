<?php

declare(strict_types=1);

namespace OmniTools\Shared\Infrastructure\Omni\Http;

use OmniTools\Shared\Infrastructure\Mapping\Exceptions\MappingException;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniInvalidResponseException;

final class OmniResponseMapper
{
    private function __construct() {}

    /**
     * @template T
     *
     * @param  callable(mixed): T  $mapper
     * @return T
     */
    public static function map(mixed $data, callable $mapper, string $endpoint): mixed
    {
        try {
            return $mapper($data);
        } catch (MappingException $exception) {
            throw new OmniInvalidResponseException(
                sprintf('Invalid Omni response: %s.', $endpoint),
                previous: $exception,
            );
        }
    }
}
