<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Infrastructure\Adapters\Out\Persistence\Eloquent;

use OmniTools\Modules\Integration\Infrastructure\Adapters\Out\Persistence\Eloquent\Models\OmniAccountModel;
use OmniTools\Shared\Infrastructure\Omni\Session\OmniAccountOwnership;

final class EloquentOmniAccountOwnership implements OmniAccountOwnership
{
    public function owns(int $userId, int $accountId): bool
    {
        return OmniAccountModel::query()->where('user_id', $userId)->whereKey($accountId)->exists();
    }
}
