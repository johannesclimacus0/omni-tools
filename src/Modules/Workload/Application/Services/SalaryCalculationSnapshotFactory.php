<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\Services;

use OmniTools\Modules\Workload\Application\DTO\HistoricalSalaryResultDTO;
use OmniTools\Modules\Workload\Application\DTO\SalaryCalculationSnapshotDTO;
use OmniTools\Modules\Workload\Application\DTO\SalaryPeriodDTO;
use OmniTools\Modules\Workload\Application\DTO\SalaryPeriodSnapshotDTO;
use OmniTools\Modules\Workload\Application\DTO\SalaryResultDTO;
use OmniTools\Modules\Workload\Domain\Enums\SalaryCalculationModeEnum;

final class SalaryCalculationSnapshotFactory
{
    public function fromManual(SalaryResultDTO $result): SalaryCalculationSnapshotDTO
    {
        return new SalaryCalculationSnapshotDTO(
            mode: SalaryCalculationModeEnum::Manual,
            month: $result->month,
            year: $result->year,
            lessonCount: $result->lessonCount,
            duration: $result->duration,
            periods: [
                new SalaryPeriodSnapshotDTO(
                    paymentRate: $result->paymentRate,
                    lessonCount: $result->lessonCount,
                    duration: $result->duration,
                    salary: $result->salary,
                    sourcePaymentRateId: null,
                    rateEffectiveFrom: null,
                ),
            ],
            sourceOmniAccount: $result->sourceOmniAccount,
        );
    }

    public function fromHistorical(HistoricalSalaryResultDTO $result): SalaryCalculationSnapshotDTO
    {
        return new SalaryCalculationSnapshotDTO(
            mode: SalaryCalculationModeEnum::Historical,
            month: $result->month,
            year: $result->year,
            lessonCount: $result->lessonCount,
            duration: $result->duration,
            periods: array_map(
                static fn (SalaryPeriodDTO $period): SalaryPeriodSnapshotDTO => new SalaryPeriodSnapshotDTO(
                    paymentRate: $period->paymentRate->toPaymentRate(),
                    lessonCount: $period->lessonCount,
                    duration: $period->duration,
                    salary: $period->salary,
                    sourcePaymentRateId: $period->paymentRate->id,
                    rateEffectiveFrom: $period->paymentRate->effectiveFrom,
                ), $result->periods),
            sourceOmniAccount: $result->sourceOmniAccount,
        );
    }
}
