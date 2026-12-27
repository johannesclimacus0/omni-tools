<?php

declare(strict_types=1);

namespace OmniTools\Modules\BackgroundTasks\Infrastructure\Adapters\Out\Persistence\Eloquent\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use OmniTools\Modules\BackgroundTasks\Domain\Enums\TaskStatusEnum;

#[Table('task_runs', timestamps: false, dateFormat: 'Y-m-d H:i:s.uP')]
#[Fillable([
    'user_id',
    'type',
    'payload',
    'status',
    'attempts',
    'max_attempts',
    'created_at',
    'started_at',
    'finished_at',
    'attempt_expires_at',
    'next_attempt_at',
    'error_code',
    'error_message',
])]
final class TaskRunModel extends Model
{
    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'payload' => 'array',
            'status' => TaskStatusEnum::class,
            'attempts' => 'integer',
            'max_attempts' => 'integer',
            'created_at' => 'immutable_datetime',
            'started_at' => 'immutable_datetime',
            'finished_at' => 'immutable_datetime',
            'attempt_expires_at' => 'immutable_datetime',
            'next_attempt_at' => 'immutable_datetime',
        ];
    }
}
