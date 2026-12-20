<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\DTO;

use DateTimeImmutable;
use OmniTools\Modules\Workload\Domain\Enums\PaymentUnitEnum;
use OmniTools\Modules\Workload\Domain\ValueObjects\MoneyVO;
use OmniTools\Modules\Workload\Domain\ValueObjects\PaymentRateVO;

final readonly class PaymentRateDTO
{
    public function __construct(
        public int $id,
        public int $userId,
        public MoneyVO $amount,
        public PaymentUnitEnum $unit,
        public DateTimeImmutable $effectiveFrom,
    ) {}

    public function toPaymentRate(): PaymentRateVO
    {
        return PaymentRateVO::fromUnit(
            $this->amount,
            $this->unit,
        );
    }
}
