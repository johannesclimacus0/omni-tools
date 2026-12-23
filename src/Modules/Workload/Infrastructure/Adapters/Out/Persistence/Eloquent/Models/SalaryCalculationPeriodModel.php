<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\Out\Persistence\Eloquent\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use OmniTools\Modules\Workload\Domain\Enums\CurrencyEnum;

/**
 * @property int $id
 * @property int $salary_calculation_id
 * @property int $position
 * @property int|null $source_payment_rate_id
 * @property CarbonImmutable|null $rate_effective_from
 * @property int $rate_amount
 * @property CurrencyEnum $currency
 * @property int $rate_unit_seconds
 * @property int $lesson_count
 * @property int $duration_seconds
 * @property int $salary_amount
 */
#[Table('salary_calculation_periods')]
final class SalaryCalculationPeriodModel extends Model
{
    public $timestamps = false;

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'salary_calculation_id' => 'integer',
            'position' => 'integer',
            'source_payment_rate_id' => 'integer',
            'rate_effective_from' => 'immutable_date',
            'rate_amount' => 'integer',
            'currency' => CurrencyEnum::class,
            'rate_unit_seconds' => 'integer',
            'lesson_count' => 'integer',
            'duration_seconds' => 'integer',
            'salary_amount' => 'integer',
        ];
    }

    /** @return BelongsTo<SalaryCalculationModel, $this> */
    public function salaryCalculation(): BelongsTo
    {
        return $this->belongsTo(SalaryCalculationModel::class, 'salary_calculation_id');
    }
}
