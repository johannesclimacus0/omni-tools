<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\DTO;

final readonly class SalaryCalculationPageDTO
{
    /** @param list<SavedSalaryCalculationDTO> $items */
    public function __construct(
        public array $items,
        public int $page,
        public int $perPage,
        public int $total,
        public int $lastPage,
    ) {}
}
