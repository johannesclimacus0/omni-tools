<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Domain\ValueObjects;

use InvalidArgumentException;
use OmniTools\Shared\Support\Math\IntegerMath;

final readonly class DurationVO
{
    private const int SECONDS_PER_MINUTE = 60;

    private const int SECONDS_PER_HOUR = 3600;

    private const int MINUTES_PER_ACADEMIC_HOUR = 45;

    public const int SECONDS_PER_ACADEMIC_HOUR =
        self::MINUTES_PER_ACADEMIC_HOUR * self::SECONDS_PER_MINUTE;

    private function __construct(
        private int $seconds,
    ) {
        self::assertNonNegative($this->seconds);
    }

    public static function fromSeconds(int $seconds): self
    {
        return new self($seconds);
    }

    public static function fromMinutes(int $minutes): self
    {
        self::assertNonNegative($minutes);

        return new self(
            IntegerMath::multiply($minutes, self::SECONDS_PER_MINUTE),
        );
    }

    public static function fromHours(int $hours): self
    {
        self::assertNonNegative($hours);

        return new self(
            IntegerMath::multiply($hours, self::SECONDS_PER_HOUR),
        );
    }

    public static function fromAcademicHours(int $academicHours): self
    {
        self::assertNonNegative($academicHours);

        return new self(
            IntegerMath::multiply(
                $academicHours,
                self::SECONDS_PER_ACADEMIC_HOUR,
            ),
        );
    }

    public function toSeconds(): int
    {
        return $this->seconds;
    }

    public function toMinutes(): float
    {
        return $this->seconds / self::SECONDS_PER_MINUTE;
    }

    public function toHours(): float
    {
        return $this->seconds / self::SECONDS_PER_HOUR;
    }

    public function toAcademicHours(): float
    {
        return $this->seconds / self::SECONDS_PER_ACADEMIC_HOUR;
    }

    public function toPairs(): float
    {
        return $this->seconds / (self::SECONDS_PER_ACADEMIC_HOUR * 2);
    }

    public function add(self $other): self
    {
        return new self(
            IntegerMath::add($this->seconds, $other->seconds),
        );
    }

    public function equals(self $other): bool
    {
        return $this->seconds === $other->seconds;
    }

    public function isZero(): bool
    {
        return $this->seconds === 0;
    }

    private static function assertNonNegative(int $value): void
    {
        if ($value < 0) {
            throw new InvalidArgumentException(
                'Duration cannot be less than zero.',
            );
        }
    }
}
