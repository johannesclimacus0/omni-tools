<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\Out\Persistence\Eloquent;

use Illuminate\Support\Facades\DB;
use LogicException;
use OmniTools\Modules\Workload\Application\DTO\SalaryCalculationSnapshotDTO;
use OmniTools\Modules\Workload\Application\DTO\SalaryPeriodSnapshotDTO;
use OmniTools\Modules\Workload\Application\Ports\Out\SalaryCalculationRepository;
use OmniTools\Modules\Workload\Infrastructure\Adapters\Out\Persistence\Eloquent\Models\SalaryCalculationModel;
use OmniTools\Modules\Workload\Infrastructure\Adapters\Out\Persistence\Eloquent\Models\SalaryCalculationPeriodModel;

final class EloquentSalaryCalculationRepository implements SalaryCalculationRepository
{
    public function create(int $userId, SalaryCalculationSnapshotDTO $snapshot): int
    {
        return DB::transaction(
            function () use ($userId, $snapshot): int {
                $model = new SalaryCalculationModel([
                    'user_id' => $userId,
                    'mode' => $snapshot->mode,
                    'month' => $snapshot->month,
                    'year' => $snapshot->year,
                    'lesson_count' => $snapshot->lessonCount,
                    'duration_seconds' => $snapshot->duration->toSeconds(),
                ]);

                if (! $model->save()) {
                    throw new LogicException('Salary calculation persistence was cancelled.');
                }

                $this->persistPeriods($model->id, $snapshot->periods);

                return $model->id;
            },
        );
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
}
