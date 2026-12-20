<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\Validation;

use InvalidArgumentException;
use OmniTools\Modules\Workload\Domain\Enums\PaymentUnitEnum;
use OmniTools\Modules\Workload\Domain\ValueObjects\MoneyVO;
use OmniTools\Modules\Workload\Domain\ValueObjects\PaymentRateVO;
use OmniTools\Shared\Application\Exceptions\InvalidQueryException;

final class PaymentRateValidator
{
    public function validateUserId(int $userId): void
    {
        if ($userId <= 0) {
            throw new InvalidQueryException('User ID must be positive.');
        }
    }

    public function validateId(int $id): void
    {
        if ($id <= 0) {
            throw new InvalidQueryException('Payment rate ID must be positive.');
        }
    }

    public function validateRate(MoneyVO $amount, PaymentUnitEnum $unit): void
    {
        try {
            PaymentRateVO::fromUnit($amount, $unit);
        } catch (InvalidArgumentException $e) {
            throw new InvalidQueryException('Invalid payment rate.', previous: $e);
        }
    }
}
