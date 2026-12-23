<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Infrastructure\Adapters\Out\Persistence\Eloquent;

use Illuminate\Support\Facades\DB;
use OmniTools\Modules\Integration\Application\DTO\OmniAccountDTO;
use OmniTools\Modules\Integration\Application\DTO\TeacherProfileDTO;
use OmniTools\Modules\Integration\Application\Exceptions\OmniAccountConflictException;
use OmniTools\Modules\Integration\Application\Ports\Out\OmniAccountRepository;
use OmniTools\Modules\Integration\Infrastructure\Adapters\Out\Persistence\Eloquent\Models\OmniAccountModel;

final class EloquentOmniAccountRepository implements OmniAccountRepository
{
    public function link(int $userId, TeacherProfileDTO $profile): OmniAccountDTO
    {
        return DB::transaction(
            static function () use ($userId, $profile): OmniAccountDTO {
                $now = now();

                OmniAccountModel::query()->insertOrIgnore([
                    'user_id' => $userId,
                    'external_id' => $profile->externalId,
                    'full_name' => $profile->fullName,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                $model = OmniAccountModel::query()
                    ->where('external_id', $profile->externalId)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($model->user_id !== $userId) {
                    throw new OmniAccountConflictException('Omni account is already linked.');
                }

                $model->full_name = $profile->fullName;

                $model->saveOrFail();

                return new OmniAccountDTO(
                    id: $model->id,
                    userId: $model->user_id,
                    externalId: $model->external_id,
                    fullName: $model->full_name,
                );
            },
        );
    }
}
