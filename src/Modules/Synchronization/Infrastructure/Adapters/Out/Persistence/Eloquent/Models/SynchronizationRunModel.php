<?php

declare(strict_types=1);

namespace OmniTools\Modules\Synchronization\Infrastructure\Adapters\Out\Persistence\Eloquent\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use OmniTools\Modules\Synchronization\Domain\Enums\SynchronizationStatusEnum;
use OmniTools\Modules\Synchronization\Domain\Enums\SynchronizationTriggerEnum;
use OmniTools\Modules\Synchronization\Domain\Enums\SynchronizationTypeEnum;

#[Table(name: 'synchronization_runs')]
#[Fillable([
    'omni_account_id',
    'type',
    'status',
    'trigger',
    'started_at',
    'attempt_expires_at',
    'next_attempt_at',
    'finished_at',
    'error_code',
    'error_message',
    'created_at',
    'attempts',
    'max_attempts',
    'parameters',
])]
class SynchronizationRunModel extends Model
{
    public const UPDATED_AT = null;

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'omni_account_id' => 'integer',
            'type' => SynchronizationTypeEnum::class,
            'status' => SynchronizationStatusEnum::class,
            'trigger' => SynchronizationTriggerEnum::class,
            'started_at' => 'immutable_datetime',
            'attempt_expires_at' => 'immutable_datetime',
            'next_attempt_at' => 'immutable_datetime',
            'finished_at' => 'immutable_datetime',
            'error_code' => 'string',
            'error_message' => 'string',
            'created_at' => 'immutable_datetime',
            'attempts' => 'integer',
            'max_attempts' => 'integer',
            'parameters' => 'array',
        ];
    }
}
