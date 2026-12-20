<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Support;

use OmniTools\Modules\Workload\Application\Exceptions\PaymentRateNotFoundException;

final class PaymentRateHttpContext
{
    private function __construct() {}

    public static function rateId(string $id): int
    {
        $value = filter_var($id, FILTER_VALIDATE_INT);

        if (! is_int($value) || $value <= 0) {
            throw new PaymentRateNotFoundException('Payment rate not found.');
        }

        return $value;
    }
}
