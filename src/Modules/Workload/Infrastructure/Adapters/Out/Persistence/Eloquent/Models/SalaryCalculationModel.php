<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\Out\Persistence\Eloquent\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use OmniTools\Modules\Identity\Infrastructure\Adapters\Out\Persistence\Eloquent\Models\User;
use OmniTools\Modules\Workload\Domain\Enums\SalaryCalculationModeEnum;

/**
 * @property int $id
 * @property int $user_id
 * @property SalaryCalculationModeEnum $mode
 * @property int $month
 * @property int $year
 * @property int $lesson_count
 * @property int $duration_seconds
 * @property CarbonImmutable $created_at
 */
#[Table('salary_calculations')]
#[Fillable([
    'user_id',
    'mode',
    'month',
    'year',
    'lesson_count',
    'duration_seconds',
])]
final class SalaryCalculationModel extends Model
{
    public $timestamps = false;

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'mode' => SalaryCalculationModeEnum::class,
            'month' => 'integer',
            'year' => 'integer',
            'lesson_count' => 'integer',
            'duration_seconds' => 'integer',
            'created_at' => 'immutable_datetime',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return HasMany<SalaryCalculationPeriodModel, $this> */
    public function periods(): HasMany
    {
        return $this->hasMany(SalaryCalculationPeriodModel::class, 'salary_calculation_id')
            ->orderBy('position');
    }
}
