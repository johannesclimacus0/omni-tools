<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\Out\Persistence\Eloquent\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use OmniTools\Modules\Identity\Infrastructure\Adapters\Out\Persistence\Eloquent\Models\User;
use OmniTools\Modules\Workload\Domain\Enums\CurrencyEnum;
use OmniTools\Modules\Workload\Domain\Enums\PaymentUnitEnum;

/**
 * @property int $id
 * @property int $user_id
 * @property int $amount
 * @property CurrencyEnum $currency
 * @property PaymentUnitEnum $unit
 * @property CarbonImmutable $effective_from
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Table('payment_rates')]
#[Fillable([
    'user_id',
    'amount',
    'currency',
    'unit',
    'effective_from',
])]
final class PaymentRateModel extends Model
{
    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'amount' => 'integer',
            'currency' => CurrencyEnum::class,
            'unit' => PaymentUnitEnum::class,
            'effective_from' => 'immutable_date',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
