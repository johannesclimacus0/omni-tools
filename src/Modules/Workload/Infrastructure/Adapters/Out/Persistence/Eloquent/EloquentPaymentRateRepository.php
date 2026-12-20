<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\Out\Persistence\Eloquent;

use DateTimeImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use LogicException;
use OmniTools\Modules\Workload\Application\DTO\PaymentRateDTO;
use OmniTools\Modules\Workload\Application\Exceptions\PaymentRateConflictException;
use OmniTools\Modules\Workload\Application\Ports\Out\PaymentRateRepository;
use OmniTools\Modules\Workload\Domain\Enums\CurrencyEnum;
use OmniTools\Modules\Workload\Domain\Enums\PaymentUnitEnum;
use OmniTools\Modules\Workload\Domain\ValueObjects\MoneyVO;
use OmniTools\Modules\Workload\Infrastructure\Adapters\Out\Persistence\Eloquent\Models\PaymentRateModel;

final class EloquentPaymentRateRepository implements PaymentRateRepository
{
    /** @return list<PaymentRateDTO> */
    public function findAllByUser(int $userId): array
    {
        $models = $this->forUser($userId)->orderByDesc('effective_from')->get();

        $rates = [];

        foreach ($models as $model) {
            $rates[] = $this->toDTO($model);
        }

        return $rates;
    }

    public function findById(int $userId, int $id): ?PaymentRateDTO
    {
        $model = $this->forUser($userId)->whereKey($id)->first();

        return $model === null ? null : $this->toDTO($model);
    }

    public function findEffectiveAt(int $userId, DateTimeImmutable $date): ?PaymentRateDTO
    {
        $model = $this->forUser($userId)
            ->where('effective_from', '<=', $date->format('Y-m-d'))
            ->orderByDesc('effective_from')
            ->first();

        return $model === null ? null : $this->toDTO($model);
    }

    public function create(
        int $userId,
        MoneyVO $amount,
        PaymentUnitEnum $unit,
        DateTimeImmutable $effectiveFrom,
    ): PaymentRateDTO {
        $model = new PaymentRateModel([
            'user_id' => $userId,
            ...$this->attributes($amount, $unit, $effectiveFrom),
        ]);

        return $this->persist($model);
    }

    public function update(
        int $userId,
        int $id,
        MoneyVO $amount,
        PaymentUnitEnum $unit,
        DateTimeImmutable $effectiveFrom,
    ): ?PaymentRateDTO {
        return DB::transaction(function () use (
            $userId,
            $id,
            $amount,
            $unit,
            $effectiveFrom,
        ): ?PaymentRateDTO {
            $model = $this->forUser($userId)
                ->whereKey($id)
                ->lockForUpdate()
                ->first();

            if ($model === null) {
                return null;
            }

            $model->fill($this->attributes($amount, $unit, $effectiveFrom));

            return $this->persist($model);
        });
    }

    public function delete(int $userId, int $id): bool
    {
        return $this->forUser($userId)
            ->whereKey($id)
            ->delete() === 1;
    }

    /** @return Builder<PaymentRateModel> */
    private function forUser(int $userId): Builder
    {
        return PaymentRateModel::query()->where('user_id', $userId);
    }

    /**
     * @return array{
     *     amount: int,
     *     currency: CurrencyEnum,
     *     unit: PaymentUnitEnum,
     *     effective_from: string,
     * }
     */
    private function attributes(
        MoneyVO $amount,
        PaymentUnitEnum $unit,
        DateTimeImmutable $effectiveFrom,
    ): array {
        return [
            'amount' => $amount->cents,
            'currency' => $amount->currency,
            'unit' => $unit,
            'effective_from' => $effectiveFrom->format('Y-m-d'),
        ];
    }

    private function persist(PaymentRateModel $model): PaymentRateDTO
    {
        try {
            if (! $model->save()) {
                throw new LogicException('Payment rate persistence was cancelled.');
            }
        } catch (UniqueConstraintViolationException $e) {
            $detail = $e->errorInfo[2] ?? null;

            if (
                $e->errorInfo[0] !== '23505'
                || ! is_string($detail)
                || ! str_contains($detail, '"payment_rates_user_id_effective_from_unique"')
            ) {
                throw $e;
            }

            throw new PaymentRateConflictException('A payment rate already exists for this effective date.', previous: $e);
        }

        return $this->toDTO($model);
    }

    private function toDTO(PaymentRateModel $model): PaymentRateDTO
    {
        return new PaymentRateDTO(
            id: $model->id,
            userId: $model->user_id,
            amount: new MoneyVO(
                cents: $model->amount,
                currency: $model->currency,
            ),
            unit: $model->unit,
            effectiveFrom: DateTimeImmutable::createFromInterface(
                $model->effective_from,
            ),
        );
    }
}
