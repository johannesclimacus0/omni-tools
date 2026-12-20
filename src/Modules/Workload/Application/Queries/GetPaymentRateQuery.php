<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\Queries;

final readonly class GetPaymentRateQuery
{
    public function __construct(
        public int $userId,
        public int $id,
    ) {}
}
