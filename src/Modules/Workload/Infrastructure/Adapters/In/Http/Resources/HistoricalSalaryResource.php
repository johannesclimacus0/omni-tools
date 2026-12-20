<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use LogicException;
use OmniTools\Modules\Workload\Application\DTO\HistoricalSalaryResultDTO;
use OmniTools\Modules\Workload\Application\DTO\SalaryPeriodDTO;
use OmniTools\Modules\Workload\Domain\Enums\CurrencyEnum;
use OmniTools\Modules\Workload\Domain\Enums\PaymentUnitEnum;
use OmniTools\Modules\Workload\Domain\ValueObjects\MoneyVO;

final class HistoricalSalaryResource extends JsonResource
{
    /**
     * @return array{
     *     month: int,
     *     year: int,
     *     lessonCount: int,
     *     durationSeconds: int,
     *     academicHours: float,
     *     periods: list<array{
     *         rate: array{
     *             id: int,
     *             amount: int,
     *             currency: value-of<CurrencyEnum>,
     *             unit: value-of<PaymentUnitEnum>,
     *             effectiveFrom: string,
     *         },
     *         lessonCount: int,
     *         durationSeconds: int,
     *         academicHours: float,
     *         salary: array{
     *             amount: int,
     *             currency: value-of<CurrencyEnum>,
     *         },
     *     }>,
     *     totals: list<array{
     *         amount: int,
     *         currency: value-of<CurrencyEnum>,
     *     }>,
     * }
     */
    public function toArray(Request $request): array
    {
        $result = $this->resource;

        if (! $result instanceof HistoricalSalaryResultDTO) {
            throw new LogicException('HistoricalSalaryResource expects HistoricalSalaryResultDTO.');
        }

        return [
            'month' => $result->month,
            'year' => $result->year,
            'lessonCount' => $result->lessonCount,
            'durationSeconds' => $result->duration->toSeconds(),
            'academicHours' => $result->duration->toAcademicHours(),
            'periods' => array_map(
                static fn (SalaryPeriodDTO $period): array => SalaryPeriodResource::make($period)->toArray($request),
                $result->periods,
            ),
            'totals' => array_map(
                static fn (MoneyVO $total): array => [
                    'amount' => $total->cents,
                    'currency' => $total->currency->value,
                ],
                $result->totals,
            ),
        ];
    }
}
