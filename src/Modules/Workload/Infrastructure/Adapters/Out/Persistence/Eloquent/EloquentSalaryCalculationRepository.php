<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\Out\Persistence\Eloquent;

use DateTimeImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use LogicException;
use OmniTools\Modules\Workload\Application\DTO\SalaryCalculationPageDTO;
use OmniTools\Modules\Workload\Application\DTO\SalaryCalculationSnapshotDTO;
use OmniTools\Modules\Workload\Application\DTO\SalaryPeriodSnapshotDTO;
use OmniTools\Modules\Workload\Application\DTO\SavedSalaryCalculationDTO;
use OmniTools\Modules\Workload\Application\Ports\Out\SalaryCalculationRepository;
use OmniTools\Modules\Workload\Application\Queries\GetSalaryCalculationsQuery;
use OmniTools\Modules\Workload\Domain\ValueObjects\DurationVO;
use OmniTools\Modules\Workload\Domain\ValueObjects\MoneyVO;
use OmniTools\Modules\Workload\Domain\ValueObjects\PaymentRateVO;
use OmniTools\Modules\Workload\Infrastructure\Adapters\Out\Persistence\Eloquent\Models\SalaryCalculationModel;
use OmniTools\Modules\Workload\Infrastructure\Adapters\Out\Persistence\Eloquent\Models\SalaryCalculationPeriodModel;
use OmniTools\Shared\Application\DTO\OmniAccountIdentityDTO;
use OmniTools\Shared\Application\Exceptions\InvalidQueryException;

final class EloquentSalaryCalculationRepository implements SalaryCalculationRepository
{
    public function create(int $userId, SalaryCalculationSnapshotDTO $snapshot): int
    {
        $source = $snapshot->sourceOmniAccount;

        if ($source !== null && $source->userId !== $userId) {
            throw new InvalidQueryException('Omni account does not belong to the calculation owner.');
        }

        return DB::transaction(
            function () use ($userId, $snapshot, $source): int {
                $model = new SalaryCalculationModel([
                    'user_id' => $userId,
                    'mode' => $snapshot->mode,
                    'month' => $snapshot->month,
                    'year' => $snapshot->year,
                    'lesson_count' => $snapshot->lessonCount,
                    'duration_seconds' => $snapshot->duration->toSeconds(),
                    'source_omni_account_id' => $source?->accountId,
                    'source_omni_external_id' => $source?->externalId,
                ]);

                if (! $model->save()) {
                    throw new LogicException('Salary calculation persistence was cancelled.');
                }

                $this->persistPeriods($model->id, $snapshot->periods);

                return $model->id;
            },
        );
    }

    public function findPage(GetSalaryCalculationsQuery $query): SalaryCalculationPageDTO
    {
        $builder = $this->forUser($query->userId)->with('periods');

        if ($query->year !== null) {
            $builder->where('year', $query->year);
        }

        if ($query->month !== null) {
            $builder->where('month', $query->month);
        }

        if ($query->mode !== null) {
            $builder->where('mode', $query->mode->value);
        }

        if ($query->sourceOmniAccountId !== null) {
            $builder->where('source_omni_account_id', $query->sourceOmniAccountId);
        }

        $paginator = $builder
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(
                perPage: $query->perPage,
                page: $query->page,
            );

        $items = [];

        foreach ($paginator->items() as $model) {
            $items[] = $this->toDTO($model);
        }

        return new SalaryCalculationPageDTO(
            items: $items,
            page: $paginator->currentPage(),
            perPage: $paginator->perPage(),
            total: $paginator->total(),
            lastPage: $paginator->lastPage(),
        );
    }

    public function findById(int $userId, int $id): ?SavedSalaryCalculationDTO
    {
        $model = $this->forUser($userId)
            ->with('periods')
            ->whereKey($id)
            ->first();

        return $model === null ? null : $this->toDTO($model);
    }

    public function delete(int $userId, int $id): bool
    {
        return $this->forUser($userId)->whereKey($id)->delete() === 1;
    }

    /** @return Builder<SalaryCalculationModel> */
    private function forUser(int $userId): Builder
    {
        return SalaryCalculationModel::query()->where('user_id', $userId);
    }

    /** @param list<SalaryPeriodSnapshotDTO> $periods */
    private function persistPeriods(int $calculationId, array $periods): void
    {
        if ($periods === []) {
            return;
        }

        $rows = [];

        foreach ($periods as $position => $period) {
            $rows[] = [
                'salary_calculation_id' => $calculationId,
                'position' => $position,
                'source_payment_rate_id' => $period->sourcePaymentRateId,
                'rate_effective_from' => $period->rateEffectiveFrom?->format('Y-m-d'),
                'rate_amount' => $period->paymentRate->amount->cents,
                'currency' => $period->paymentRate->amount->currency->value,
                'rate_unit_seconds' => $period->paymentRate->unit->toSeconds(),
                'lesson_count' => $period->lessonCount,
                'duration_seconds' => $period->duration->toSeconds(),
                'salary_amount' => $period->salary->cents,
            ];
        }

        if (! SalaryCalculationPeriodModel::query()->insert($rows)) {
            throw new LogicException('Salary calculation periods could not be persisted.');
        }
    }

    private function toDTO(SalaryCalculationModel $model): SavedSalaryCalculationDTO
    {
        $periods = [];

        foreach ($model->periods as $period) {
            $periods[] = $this->toPeriodDTO($period);
        }

        $accountId = $model->source_omni_account_id;
        $externalId = $model->source_omni_external_id;

        return new SavedSalaryCalculationDTO(
            id: $model->id,
            userId: $model->user_id,
            snapshot: new SalaryCalculationSnapshotDTO(
                mode: $model->mode,
                month: $model->month,
                year: $model->year,
                lessonCount: $model->lesson_count,
                duration: DurationVO::fromSeconds(
                    $model->duration_seconds,
                ),
                periods: $periods,
                sourceOmniAccount: $accountId === null || $externalId === null
                    ? null
                    : new OmniAccountIdentityDTO($model->user_id, $accountId, $externalId),
            ),
            createdAt: DateTimeImmutable::createFromInterface(
                $model->created_at,
            ),
        );
    }

    private function toPeriodDTO(SalaryCalculationPeriodModel $model): SalaryPeriodSnapshotDTO
    {
        return new SalaryPeriodSnapshotDTO(
            paymentRate: PaymentRateVO::perDuration(
                new MoneyVO(
                    cents: $model->rate_amount,
                    currency: $model->currency,
                ),
                DurationVO::fromSeconds(
                    $model->rate_unit_seconds,
                ),
            ),
            lessonCount: $model->lesson_count,
            duration: DurationVO::fromSeconds(
                $model->duration_seconds,
            ),
            salary: new MoneyVO(
                cents: $model->salary_amount,
                currency: $model->currency,
            ),
            sourcePaymentRateId: $model->source_payment_rate_id,
            rateEffectiveFrom: $model->rate_effective_from === null
                ? null
                : DateTimeImmutable::createFromInterface(
                    $model->rate_effective_from,
                ),
        );
    }
}
