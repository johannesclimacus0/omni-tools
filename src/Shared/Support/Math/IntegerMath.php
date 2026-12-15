<?php

declare(strict_types=1);

namespace OmniTools\Shared\Support\Math;

use OverflowException;

final class IntegerMath
{
    private function __construct() {}

    public static function add(int $a, int $b): int
    {
        return self::ensureInteger($a + $b);
    }

    public static function subtract(int $a, int $b): int
    {
        return self::ensureInteger($a - $b);
    }

    public static function multiply(int $a, int $b): int
    {
        return self::ensureInteger($a * $b);
    }

    private static function ensureInteger(int|float $value): int
    {
        if (! is_int($value)) {
            throw new OverflowException('Integer arithmetic overflow.');
        }

        return $value;
    }
}
