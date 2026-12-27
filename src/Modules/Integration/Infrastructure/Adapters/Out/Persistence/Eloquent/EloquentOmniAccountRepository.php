<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Infrastructure\Adapters\Out\Persistence\Eloquent;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use OmniTools\Modules\Identity\Infrastructure\Adapters\Out\Persistence\Eloquent\Models\User;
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
        $now = now();

        $row = DB::selectOne(
            <<<'SQL'
                INSERT INTO omni_accounts (user_id, external_id, full_name, created_at, updated_at)
                VALUES (?, ?, ?, ?, ?)
                ON CONFLICT (external_id) DO UPDATE
                SET full_name = EXCLUDED.full_name,
                    updated_at = CASE
                        WHEN omni_accounts.full_name IS DISTINCT FROM EXCLUDED.full_name THEN EXCLUDED.updated_at
                        ELSE omni_accounts.updated_at
                    END
                WHERE omni_accounts.user_id = EXCLUDED.user_id
                RETURNING id, user_id, external_id, full_name
                SQL,
            [$userId, $profile->externalId, $profile->fullName, $now, $now],
            useReadPdo: false,
        );

        if ($row === null) {
            throw new OmniAccountConflictException('Omni account is already linked.');
        }

        return $this->toDTO(new OmniAccountModel()->newFromBuilder((array) $row));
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

    public function findByIdForSynchronization(int $id): ?OmniAccountDTO
    {
        $model = OmniAccountModel::query()->whereKey($id)->first();

        return $model === null ? null : $this->toDTO($model);
    }

    /**
     * @template T
     *
     * @param  callable(): T  $operation
     * @return T
     */
    public function withLockedOwner(int $userId, callable $operation): mixed
    {
        return DB::transaction(static function () use ($userId, $operation): mixed {
            if (User::query()->whereKey($userId)->lockForUpdate()->first(['id']) === null) {
                throw new OmniAccountNotFoundException('Omni account not found.');
            }

            return $operation();
        });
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
