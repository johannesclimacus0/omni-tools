<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use LogicException;
use OmniTools\Modules\Workload\Application\DTO\SalaryPeriodSnapshotDTO;
use OmniTools\Modules\Workload\Application\DTO\SavedSalaryCalculationDTO;
use OmniTools\Modules\Workload\Domain\Enums\CurrencyEnum;
use OmniTools\Modules\Workload\Domain\Enums\SalaryCalculationModeEnum;
use OmniTools\Modules\Workload\Domain\ValueObjects\MoneyVO;

final class SavedSalaryCalculationResource extends JsonResource
{
    /**
     * @return array{
     *     id: int,
     *     mode: value-of<SalaryCalculationModeEnum>,
     *     createdAt: string,
     *     sourceOmniAccount: array{id: int, externalId: int}|null,
     *     month: int,
     *     year: int,
     *     lessonCount: int,
     *     durationSeconds: int,
     *     academicHours: float,
     *     periods: list<array{
     *         rate: array{
     *             id: int|null,
     *             amount: int,
     *             currency: value-of<CurrencyEnum>,
     *             unitSeconds: int,
     *             effectiveFrom: string|null,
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
        $calculation = $this->resource;

        if (! $calculation instanceof SavedSalaryCalculationDTO) {
            throw new LogicException('SavedSalaryCalculationResource expects SavedSalaryCalculationDTO.');
        }

        $snapshot = $calculation->snapshot;
        $source = $snapshot->sourceOmniAccount;

        return [
            'id' => $calculation->id,
            'mode' => $snapshot->mode->value,
            'createdAt' => $calculation->createdAt->format(DATE_ATOM),
            'sourceOmniAccount' => $source === null ? null : [
                'id' => $source->accountId,
                'externalId' => $source->externalId,
            ],
            'month' => $snapshot->month,
            'year' => $snapshot->year,
            'lessonCount' => $snapshot->lessonCount,
            'durationSeconds' => $snapshot->duration->toSeconds(),
            'academicHours' => $snapshot->duration->toAcademicHours(),
            'periods' => array_map(
                static fn (SalaryPeriodSnapshotDTO $period): array => SalaryPeriodSnapshotResource::make($period)->toArray($request),
                $snapshot->periods,
            ),
            'totals' => array_map(
                static fn (MoneyVO $total): array => [
                    'amount' => $total->cents,
                    'currency' => $total->currency->value,
                ],
                $calculation->totals(),
            ),
        ];
    }
}
