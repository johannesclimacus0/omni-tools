<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\DTO;

use DateTimeImmutable;
use OmniTools\Modules\Workload\Domain\ValueObjects\DurationVO;
use OmniTools\Modules\Workload\Domain\ValueObjects\MoneyVO;
use OmniTools\Modules\Workload\Domain\ValueObjects\PaymentRateVO;

final readonly class SalaryPeriodSnapshotDTO
{
    public function __construct(
        public PaymentRateVO $paymentRate,
        public int $lessonCount,
        public DurationVO $duration,
        public MoneyVO $salary,
        public ?int $sourcePaymentRateId,
        public ?DateTimeImmutable $rateEffectiveFrom,
    ) {}
}
