<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Domain\ValueObjects;

use InvalidArgumentException;
use OmniTools\Modules\Workload\Domain\Enums\PaymentUnitEnum;
use OmniTools\Shared\Support\Math\IntegerMath;

final readonly class PaymentRate
{
    private function __construct(
        public Money $amount,
        public Duration $unit,
    ) {
        if ($amount->isNegative()) {
            throw new InvalidArgumentException('Payment rate cannot be negative.');
        }

        if ($unit->isZero()) {
            throw new InvalidArgumentException('Payment rate unit cannot be zero.');
        }
    }

    public static function perAcademicHour(Money $amount): self
    {
        return new self($amount, Duration::fromAcademicHours(1));
    }

    public static function perPair(Money $amount): self
    {
        return new self($amount, Duration::fromAcademicHours(2));
    }

    public static function perHour(Money $amount): self
    {
        return new self($amount, Duration::fromHours(1));
    }

    public static function perDuration(Money $amount, Duration $unit): self
    {
        return new self($amount, $unit);
    }

    public function calculate(Duration $duration): Money
    {
        $product = IntegerMath::multiply($this->amount->cents, $duration->toSeconds());

        $divisor = $this->unit->toSeconds();

        $cents = intdiv($product, $divisor);
        $remainder = $product % $divisor;

        if ($remainder >= $divisor - $remainder) {
            $cents = IntegerMath::add($cents, 1);
        }

        return new Money($cents, $this->amount->currency);
    }

    public function equals(self $other): bool
    {
        return $this->amount->equals($other->amount) && $this->unit->equals($other->unit);
    }

    public function isZero(): bool
    {
        return $this->amount->isZero();
    }

    public static function fromUnit(Money $amount, PaymentUnitEnum $unit): self
    {
        return match ($unit) {
            PaymentUnitEnum::AcademicHour => self::perAcademicHour($amount),
            PaymentUnitEnum::Pair => self::perPair($amount),
            PaymentUnitEnum::Hour => self::perHour($amount),
        };
    }
}
