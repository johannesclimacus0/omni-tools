<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\Out\Persistence\Eloquent;

use OmniTools\Modules\Workload\Application\DTO\WorkloadPreferencesDTO;
use OmniTools\Modules\Workload\Application\Ports\Out\WorkloadPreferencesRepository;
use OmniTools\Modules\Workload\Infrastructure\Adapters\Out\Persistence\Eloquent\Models\WorkloadPreferencesModel;

final class EloquentWorkloadPreferencesRepository implements WorkloadPreferencesRepository
{
    public function findByUser(int $userId): ?WorkloadPreferencesDTO
    {
        $model = WorkloadPreferencesModel::query()->find($userId);

        return $model === null
            ? null
            : new WorkloadPreferencesDTO(
                calculationMode: $model->calculation_mode,
                defaultCurrency: $model->default_currency,
                defaultPaymentUnit: $model->default_payment_unit,
            );
    }

    public function save(int $userId, WorkloadPreferencesDTO $preferences): void
    {
        WorkloadPreferencesModel::query()->upsert(
            [
                [
                    'user_id' => $userId,
                    'calculation_mode' => $preferences->calculationMode->value,
                    'default_currency' => $preferences->defaultCurrency->value,
                    'default_payment_unit' => $preferences->defaultPaymentUnit->value,
                ],
            ],
            ['user_id'],
            [
                'calculation_mode',
                'default_currency',
                'default_payment_unit',
            ],
        );
    }
}
