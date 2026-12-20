<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\Commands;

use DateTimeImmutable;
use OmniTools\Modules\Workload\Domain\Enums\PaymentUnitEnum;
use OmniTools\Modules\Workload\Domain\ValueObjects\MoneyVO;

final readonly class UpdatePaymentRateCommand
{
    public function __construct(
        public int $userId,
        public int $id,
        public MoneyVO $amount,
        public PaymentUnitEnum $unit,
        public DateTimeImmutable $effectiveFrom,
    ) {}
}
