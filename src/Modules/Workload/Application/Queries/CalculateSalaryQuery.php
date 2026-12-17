<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\Queries;

use OmniTools\Modules\Workload\Domain\ValueObjects\PaymentRateVO;

final readonly class CalculateSalaryQuery
{
    public function __construct(
        public ReportQuery $reportQuery,
        public PaymentRateVO $paymentRate,
    ) {}
}
