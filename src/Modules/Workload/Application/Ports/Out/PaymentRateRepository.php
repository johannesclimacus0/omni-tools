<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\Ports\Out;

use DateTimeImmutable;
use OmniTools\Modules\Workload\Application\DTO\PaymentRateDTO;
use OmniTools\Modules\Workload\Domain\Enums\PaymentUnitEnum;
use OmniTools\Modules\Workload\Domain\ValueObjects\MoneyVO;

interface PaymentRateRepository
{
    /** @return list<PaymentRateDTO> */
    public function findAllByUser(int $userId): array;

    public function findById(int $userId, int $id): ?PaymentRateDTO;

    public function findEffectiveAt(int $userId, DateTimeImmutable $date): ?PaymentRateDTO;

    public function create(int $userId, MoneyVO $amount, PaymentUnitEnum $unit, DateTimeImmutable $effectiveFrom): PaymentRateDTO;

    public function update(
        int $userId,
        int $id,
        MoneyVO $amount,
        PaymentUnitEnum $unit,
        DateTimeImmutable $effectiveFrom,
    ): ?PaymentRateDTO;

    public function delete(int $userId, int $id): bool;
}
