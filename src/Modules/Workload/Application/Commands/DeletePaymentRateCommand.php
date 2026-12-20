<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\Commands;

final readonly class DeletePaymentRateCommand
{
    public function __construct(
        public int $userId,
        public int $id,
    ) {}
}
