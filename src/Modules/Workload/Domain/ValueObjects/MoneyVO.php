<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Domain\ValueObjects;

use InvalidArgumentException;
use OmniTools\Modules\Workload\Domain\Enums\CurrencyEnum;
use OmniTools\Shared\Support\Math\IntegerMath;

final readonly class Money
{
    public function __construct(
        public int          $cents,
        public CurrencyEnum $currency,
    ) {}

    public function add(self $other): self
    {
        $this->assertSameCurrency($other);

        return new self(
            IntegerMath::add($this->cents, $other->cents),
            $this->currency,
        );
    }

    public function subtract(self $other): self
    {
        $this->assertSameCurrency($other);

        return new self(
            IntegerMath::subtract($this->cents, $other->cents),
            $this->currency,
        );
    }

    public function multiply(int $multiplier): self
    {
        return new self(
            IntegerMath::multiply($this->cents, $multiplier),
            $this->currency,
        );
    }

    public function equals(self $other): bool
    {
        return $this->cents === $other->cents
            && $this->currency === $other->currency;
    }

    public function isZero(): bool
    {
        return $this->cents === 0;
    }

    public function isNegative(): bool
    {
        return $this->cents < 0;
    }

    private function assertSameCurrency(self $other): void
    {
        if ($this->currency !== $other->currency) {
            throw new InvalidArgumentException('Currencies must match.');
        }
    }
}
