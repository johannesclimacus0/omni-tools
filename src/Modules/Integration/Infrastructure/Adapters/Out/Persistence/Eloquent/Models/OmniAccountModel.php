<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Infrastructure\Adapters\Out\Persistence\Eloquent\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use OmniTools\Modules\Identity\Infrastructure\Adapters\Out\Persistence\Eloquent\Models\User;

/**
 * @property int $id
 * @property int $user_id
 * @property int $external_id
 * @property string $full_name
 */
#[Table('omni_accounts')]
final class OmniAccountModel extends Model
{
    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'external_id' => 'integer',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
