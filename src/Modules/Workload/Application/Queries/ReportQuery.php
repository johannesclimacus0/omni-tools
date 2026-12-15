<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\Queries;

final readonly class ReportQuery
{
    public function __construct(
        public string $sessionId,
        public int $month,
        public int $year,
    ) {}
}
