<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\Queries;

final readonly class GetPaymentRatesQuery
{
    public function __construct(
        public int $userId,
    ) {}
}
