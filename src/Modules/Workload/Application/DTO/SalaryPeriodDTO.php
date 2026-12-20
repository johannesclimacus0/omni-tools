<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\DTO;

use OmniTools\Modules\Workload\Domain\ValueObjects\DurationVO;
use OmniTools\Modules\Workload\Domain\ValueObjects\MoneyVO;

final readonly class SalaryPeriodDTO
{
    public function __construct(
        public PaymentRateDTO $paymentRate,
        public int $lessonCount,
        public DurationVO $duration,
        public MoneyVO $salary,
    ) {}
}
