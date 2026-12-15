<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\DTO;

use OmniTools\Modules\Workload\Domain\ValueObjects\Duration;
use OmniTools\Modules\Workload\Domain\ValueObjects\Money;
use OmniTools\Modules\Workload\Domain\ValueObjects\PaymentRate;

final readonly class SalaryResult
{
    public function __construct(
        public int $month,
        public int $year,
        public int $lessonCount,
        public Duration $duration,
        public PaymentRate $paymentRate,
        public Money $salary,
    ) {}
}
