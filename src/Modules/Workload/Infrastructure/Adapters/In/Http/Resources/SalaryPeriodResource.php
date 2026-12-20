<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use LogicException;
use OmniTools\Modules\Workload\Application\DTO\SalaryPeriodDTO;
use OmniTools\Modules\Workload\Domain\Enums\CurrencyEnum;
use OmniTools\Modules\Workload\Domain\Enums\PaymentUnitEnum;

final class SalaryPeriodResource extends JsonResource
{
    /**
     * @return array{
     *     rate: array{
     *         id: int,
     *         amount: int,
     *         currency: value-of<CurrencyEnum>,
     *         unit: value-of<PaymentUnitEnum>,
     *         effectiveFrom: string,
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

        if (! $period instanceof SalaryPeriodDTO) {
            throw new LogicException('SalaryPeriodResource expects SalaryPeriodDTO.');
        }

        return [
            'rate' => PaymentRateResource::make($period->paymentRate)->toArray($request),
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
