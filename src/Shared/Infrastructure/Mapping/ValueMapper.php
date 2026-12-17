<?php

declare(strict_types=1);

namespace OmniTools\Shared\Infrastructure\Mapping;

use OmniTools\Shared\Infrastructure\Mapping\Exceptions\MappingException;

final class ValueMapper
{
    private function __construct() {}

    public static function asInt(mixed $value): int
    {
        if (! is_int($value) && ! is_string($value)) {
            throw new MappingException('Invalid integer value.');
        }

        $result = filter_var($value, FILTER_VALIDATE_INT);

        if (! is_int($result)) {
            throw new MappingException('Invalid integer value.');
        }

        return $result;
    }

    public static function asNonNegativeInt(mixed $value): int
    {
        $result = self::asInt($value);

        if ($result < 0) {
            throw new MappingException('Invalid non-negative integer value.');
        }

        return $result;
    }

    public static function asNullableInt(mixed $value): ?int
    {
        return $value === null ? null : self::asInt($value);
    }

    public static function asString(mixed $value): string
    {
        if (! is_string($value)) {
            throw new MappingException('Invalid string value.');
        }

        return $value;
    }

    public static function asNonBlankString(mixed $value): string
    {
        $result = self::asString($value);

        if (trim($result) === '') {
            throw new MappingException('Invalid non-blank string value.');
        }

        return $result;
    }

    public static function asNullableString(mixed $value): ?string
    {
        return $value === null ? null : self::asString($value);
    }

    public static function asNullableNonBlankString(mixed $value): ?string
    {
        $result = self::asNullableString($value);

        return $result === null || trim($result) === ''
            ? null
            : $result;
    }

    public static function asBool(mixed $value): bool
    {
        return match ($value) {
            true, '1', 1 => true,
            false, '0', 0 => false,
            default => throw new MappingException('Invalid boolean value.'),
        };
    }

    /** @return array<array-key, mixed> */
    public static function asArray(mixed $value): array
    {
        if (! is_array($value)) {
            throw new MappingException('Invalid array value.');
        }

        return $value;
    }

    /** @return list<string> */
    public static function splitCommaSeparated(string $value): array
    {
        return explode(',', $value)
                |> (fn ($x) => array_map('trim', $x))
                |> (fn ($x) => array_filter($x, static fn (string $item): bool => $item !== ''))
                |> array_values(...);
    }
}
