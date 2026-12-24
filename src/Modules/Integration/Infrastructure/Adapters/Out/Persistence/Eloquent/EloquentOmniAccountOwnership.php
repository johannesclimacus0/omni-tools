<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Infrastructure\Adapters\Out\Persistence\Eloquent;

use OmniTools\Modules\Integration\Infrastructure\Adapters\Out\Persistence\Eloquent\Models\OmniAccountModel;
use OmniTools\Shared\Application\DTO\OmniAccountIdentityDTO;
use OmniTools\Shared\Infrastructure\Omni\Session\OmniAccountOwnership;

final class EloquentOmniAccountOwnership implements OmniAccountOwnership
{
    public function findIdentity(int $userId, int $accountId): ?OmniAccountIdentityDTO
    {
        $account = OmniAccountModel::query()->where('user_id', $userId)->whereKey($accountId)->first(['external_id']);

        return $account === null ? null : new OmniAccountIdentityDTO($userId, $accountId, $account->external_id);
    }

    public function owns(int $userId, int $accountId): bool
    {
        return OmniAccountModel::query()->where('user_id', $userId)->whereKey($accountId)->exists();
    }
}
