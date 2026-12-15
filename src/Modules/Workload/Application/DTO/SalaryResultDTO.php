<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\DTO;

use OmniTools\Modules\Workload\Domain\ValueObjects\DurationVO;
use OmniTools\Modules\Workload\Domain\ValueObjects\MoneyVO;
use OmniTools\Modules\Workload\Domain\ValueObjects\PaymentRateVO;

final readonly class SalaryResult
{
    public function __construct(
        public int           $month,
        public int           $year,
        public int           $lessonCount,
        public DurationVO    $duration,
        public PaymentRateVO $paymentRate,
        public MoneyVO       $salary,
    ) {}
}
