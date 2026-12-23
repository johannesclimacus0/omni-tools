<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use LogicException;
use OmniTools\Modules\Workload\Application\DTO\SalaryPeriodSnapshotDTO;
use OmniTools\Modules\Workload\Domain\Enums\CurrencyEnum;

final class SalaryPeriodSnapshotResource extends JsonResource
{
    /**
     * @return array{
     *     rate: array{
     *         id: int|null,
     *         amount: int,
     *         currency: value-of<CurrencyEnum>,
     *         unitSeconds: int,
     *         effectiveFrom: string|null,
     *     },
     *     lessonCount: int,
     *     durationSeconds: int,
     *     academicHours: float,
     *     salary: array{
     *         amount: int,
     *         currency: value-of<CurrencyEnum>,
     *     },
     * }
     */
    public function toArray(Request $request): array
    {
        $period = $this->resource;

        if (! $period instanceof SalaryPeriodSnapshotDTO) {
            throw new LogicException('SalaryPeriodSnapshotResource expects SalaryPeriodSnapshotDTO.');
        }

        return [
            'rate' => [
                'id' => $period->sourcePaymentRateId,
                'amount' => $period->paymentRate->amount->cents,
                'currency' => $period->paymentRate->amount->currency->value,
                'unitSeconds' => $period->paymentRate->unit->toSeconds(),
                'effectiveFrom' => $period->rateEffectiveFrom?->format('Y-m-d'),
            ],
            'lessonCount' => $period->lessonCount,
            'durationSeconds' => $period->duration->toSeconds(),
            'academicHours' => $period->duration->toAcademicHours(),
            'salary' => [
                'amount' => $period->salary->cents,
                'currency' => $period->salary->currency->value,
            ],
        ];
    }
}
