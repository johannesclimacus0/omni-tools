<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use LogicException;
use OmniTools\Modules\Workload\Application\DTO\SalaryResultDTO;
use OmniTools\Modules\Workload\Domain\Enums\CurrencyEnum;
use OmniTools\Modules\Workload\Domain\Enums\PaymentUnitEnum;

final class SalaryResource extends JsonResource
{
    public function __construct(
        SalaryResultDTO $resource,
        private readonly PaymentUnitEnum $unit,
    ) {
        parent::__construct($resource);
    }

    /**
     * @return array{
     *     month: int,
     *     year: int,
     *     lessonCount: int,
     *     durationSeconds: int,
     *     academicHours: float,
     *     rate: array{
     *         amount: int,
     *         currency: value-of<CurrencyEnum>,
     *         unit: value-of<PaymentUnitEnum>,
     *         unitSeconds: int,
     *     },
     *     salary: array{
     *         amount: int,
     *         currency: value-of<CurrencyEnum>,
     *     },
     * }
     */
    public function toArray(Request $request): array
    {
        $result = $this->resource;

        if (! $result instanceof SalaryResultDTO) {
            throw new LogicException('SalaryResource expects SalaryResultDTO.');
        }

        return [
            'month' => $result->month,
            'year' => $result->year,
            'lessonCount' => $result->lessonCount,
            'durationSeconds' => $result->duration->toSeconds(),
            'academicHours' => $result->duration->toAcademicHours(),
            'rate' => [
                'amount' => $result->paymentRate->amount->cents,
                'currency' => $result->paymentRate->amount->currency->value,
                'unit' => $this->unit->value,
                'unitSeconds' => $result->paymentRate->unit->toSeconds(),
            ],
            'salary' => [
                'amount' => $result->salary->cents,
                'currency' => $result->salary->currency->value,
            ],
        ];
    }
}
