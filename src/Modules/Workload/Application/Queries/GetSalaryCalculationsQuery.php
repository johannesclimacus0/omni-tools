<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\Queries;

use OmniTools\Modules\Workload\Domain\Enums\SalaryCalculationModeEnum;
use OmniTools\Shared\Application\Exceptions\InvalidQueryException;

final readonly class GetSalaryCalculationsQuery
{
    public function __construct(
        public int $userId,
        public ?int $year = null,
        public ?int $month = null,
        public ?SalaryCalculationModeEnum $mode = null,
        public int $page = 1,
        public int $perPage = 20,
        public ?int $sourceOmniAccountId = null,
    ) {
        if ($userId <= 0) {
            throw new InvalidQueryException('User ID must be positive.');
        }

        if ($sourceOmniAccountId !== null && $sourceOmniAccountId <= 0) {
            throw new InvalidQueryException('Invalid source Omni account identifier.');
        }

        if ($year !== null && ($year < 1 || $year > 9999)) {
            throw new InvalidQueryException('Invalid year.');
        }

        if ($month !== null && ($month < 1 || $month > 12)) {
            throw new InvalidQueryException('Invalid month.');
        }

        if ($page < 1 || $page > 1_000_000) {
            throw new InvalidQueryException('Invalid page.');
        }

        if ($perPage < 1 || $perPage > 100) {
            throw new InvalidQueryException('Invalid page size.');
        }
    }
}
