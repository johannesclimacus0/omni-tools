<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Domain\Services;

use OmniTools\Modules\Workload\Domain\ValueObjects\DurationVO;
use OmniTools\Modules\Workload\Domain\ValueObjects\MoneyVO;
use OmniTools\Modules\Workload\Domain\ValueObjects\PaymentRateVO;

final class SalaryCalculator
{
    /** @param list<DurationVO> $durations */
    public function calculate(array $durations, PaymentRateVO $rate): MoneyVO
    {
        return $rate->calculate($this->calculateTotalDuration($durations));
    }

    /** @param list<DurationVO> $durations */
    public function calculateTotalDuration(array $durations): DurationVO
    {
        return array_reduce(
            $durations,
            static fn (DurationVO $total, DurationVO $duration): DurationVO => $total->add($duration),
            DurationVO::fromSeconds(0),
        );
    }
}
