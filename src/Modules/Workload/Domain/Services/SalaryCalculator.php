<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Domain\Services;

use OmniTools\Modules\Workload\Domain\ValueObjects\Duration;
use OmniTools\Modules\Workload\Domain\ValueObjects\Money;
use OmniTools\Modules\Workload\Domain\ValueObjects\PaymentRate;

final class SalaryCalculator
{
    /** @param list<Duration> $durations */
    public function calculate(array $durations, PaymentRate $rate): Money
    {
        return $rate->calculate($this->calculateTotalDuration($durations));
    }

    /** @param list<Duration> $durations */
    public function calculateTotalDuration(array $durations): Duration
    {
        return array_reduce(
            $durations,
            static fn (Duration $total, Duration $duration): Duration =>
            $total->add($duration),
            Duration::fromSeconds(0),
        );
    }
}
