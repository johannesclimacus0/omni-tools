<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Infrastructure\Adapters\Out\Persistence\Eloquent;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use OmniTools\Modules\Integration\Application\DTO\OmniAccountDTO;
use OmniTools\Modules\Integration\Application\DTO\TeacherProfileDTO;
use OmniTools\Modules\Integration\Application\Exceptions\OmniAccountConflictException;
use OmniTools\Modules\Integration\Application\Exceptions\OmniAccountNotFoundException;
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

    /** @return list<OmniAccountDTO> */
    public function findAllByUser(int $userId): array
    {
        $models = $this->forUser($userId)
            ->orderBy('id')
            ->get();

        $accounts = [];

        foreach ($models as $model) {
            $accounts[] = $this->toDTO($model);
        }

        return $accounts;
    }

    public function findById(int $userId, int $id): ?OmniAccountDTO
    {
        $model = $this->forUser($userId)
            ->whereKey($id)
            ->first();

        return $model === null ? null : $this->toDTO($model);
    }

    /**
     * @template T
     *
     * @param  callable(OmniAccountDTO): T  $operation
     * @return T
     */
    public function withLockedAccount(int $userId, int $id, callable $operation): mixed
    {
        return DB::transaction(function () use ($userId, $id, $operation): mixed {
            $model = $this->forUser($userId)->whereKey($id)->lockForUpdate()->first();

            if ($model === null) {
                throw new OmniAccountNotFoundException('Omni account not found.');
            }

            return $operation($this->toDTO($model));
        });
    }

    public function unlink(int $userId, int $id): bool
    {
        return $this->forUser($userId)
            ->whereKey($id)
            ->delete() === 1;
    }

    /** @return Builder<OmniAccountModel> */
    private function forUser(int $userId): Builder
    {
        return OmniAccountModel::query()->where('user_id', $userId);
    }

    private function toDTO(OmniAccountModel $model): OmniAccountDTO
    {
        return new OmniAccountDTO(
            id: $model->id,
            userId: $model->user_id,
            externalId: $model->external_id,
            fullName: $model->full_name,
        );
    }
}
