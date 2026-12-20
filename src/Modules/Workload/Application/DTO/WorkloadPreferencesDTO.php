<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\DTO;

use OmniTools\Modules\Workload\Domain\Enums\CurrencyEnum;
use OmniTools\Modules\Workload\Domain\Enums\PaymentUnitEnum;
use OmniTools\Modules\Workload\Domain\Enums\SalaryCalculationModeEnum;

final readonly class WorkloadPreferencesDTO
{
    public function __construct(
        public SalaryCalculationModeEnum $calculationMode,
        public CurrencyEnum $defaultCurrency,
        public PaymentUnitEnum $defaultPaymentUnit,
    ) {}

    public static function defaults(): self
    {
        return new self(
            calculationMode: SalaryCalculationModeEnum::Manual,
            defaultCurrency: CurrencyEnum::RUB,
            defaultPaymentUnit: PaymentUnitEnum::Pair,
        );
    }
}
