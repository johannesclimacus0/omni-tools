<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Domain\ValueObjects;

use InvalidArgumentException;
use OmniTools\Modules\Workload\Domain\Enums\PaymentUnitEnum;
use OmniTools\Shared\Support\Math\IntegerMath;

final readonly class PaymentRateVO
{
    private function __construct(
        public MoneyVO $amount,
        public DurationVO $unit,
    ) {
        if ($amount->isNegative()) {
            throw new InvalidArgumentException('Payment rate cannot be negative.');
        }

        if ($unit->isZero()) {
            throw new InvalidArgumentException('Payment rate unit cannot be zero.');
        }
    }

    public static function perAcademicHour(MoneyVO $amount): self
    {
        return new self($amount, DurationVO::fromAcademicHours(1));
    }

    public static function perPair(MoneyVO $amount): self
    {
        return new self($amount, DurationVO::fromAcademicHours(2));
    }

    public static function perHour(MoneyVO $amount): self
    {
        return new self($amount, DurationVO::fromHours(1));
    }

    public static function perDuration(MoneyVO $amount, DurationVO $unit): self
    {
        return new self($amount, $unit);
    }

    public function calculate(DurationVO $duration): MoneyVO
    {
        $product = IntegerMath::multiply($this->amount->cents, $duration->toSeconds());

        $divisor = $this->unit->toSeconds();

        $cents = intdiv($product, $divisor);
        $remainder = $product % $divisor;

        if ($remainder >= $divisor - $remainder) {
            $cents = IntegerMath::add($cents, 1);
        }

        return new MoneyVO($cents, $this->amount->currency);
    }

    public function equals(self $other): bool
    {
        return $this->amount->equals($other->amount) && $this->unit->equals($other->unit);
    }

    public function isZero(): bool
    {
        return $this->amount->isZero();
    }

    public static function fromUnit(MoneyVO $amount, PaymentUnitEnum $unit): self
    {
        return match ($unit) {
            PaymentUnitEnum::AcademicHour => self::perAcademicHour($amount),
            PaymentUnitEnum::Pair => self::perPair($amount),
            PaymentUnitEnum::Hour => self::perHour($amount),
        };
    }
}
