<?php

declare(strict_types=1);

namespace OmniTools\Shared\Infrastructure\Mapping;

use DateTimeImmutable;
use DateTimeZone;
use Illuminate\Support\Facades\Config;
use OmniTools\Shared\Infrastructure\Mapping\Exceptions\MappingException;

final class DateMapper
{
    private function __construct() {}

    public static function asDate(mixed $value): DateTimeImmutable
    {
        return self::parse($value, 'Y-m-d');
    }

    public static function asDateTime(mixed $value): DateTimeImmutable
    {
        return self::parse($value, 'Y-m-d H:i:s');
    }

    public static function asNullableDateTime(mixed $value): ?DateTimeImmutable
    {
        return $value === null
            ? null
            : self::asDateTime($value);
    }

    private static function parse(mixed $value, string $format): DateTimeImmutable
    {
        $value = ValueMapper::asString($value);

        if (str_contains($value, "\0")) {
            throw new MappingException('Invalid date value.');
        }

        $date = DateTimeImmutable::createFromFormat(
            '!'.$format,
            $value,
            new DateTimeZone(Config::string('omni.timezone')),
        );

        if ($date === false || $date->format($format) !== $value) {
            throw new MappingException('Invalid date value.');
        }

        return $date;
    }
}
