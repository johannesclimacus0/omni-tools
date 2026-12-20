<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\Out\Persistence\Eloquent\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use OmniTools\Modules\Identity\Infrastructure\Adapters\Out\Persistence\Eloquent\Models\User;
use OmniTools\Modules\Workload\Domain\Enums\CurrencyEnum;
use OmniTools\Modules\Workload\Domain\Enums\PaymentUnitEnum;
use OmniTools\Modules\Workload\Domain\Enums\SalaryCalculationModeEnum;

/**
 * @property int $user_id
 * @property SalaryCalculationModeEnum $calculation_mode
 * @property CurrencyEnum $default_currency
 * @property PaymentUnitEnum $default_payment_unit
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Table('workload_preferences')]
final class WorkloadPreferencesModel extends Model
{
    protected $primaryKey = 'user_id';

    public $incrementing = false;

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'calculation_mode' => SalaryCalculationModeEnum::class,
            'default_currency' => CurrencyEnum::class,
            'default_payment_unit' => PaymentUnitEnum::class,
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
