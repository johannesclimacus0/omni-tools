<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\DTO;

use DateTimeImmutable;
use OmniTools\Modules\Workload\Domain\ValueObjects\MoneyVO;

final readonly class SavedSalaryCalculationDTO
{
    public function __construct(
        public int $id,
        public int $userId,
        public SalaryCalculationSnapshotDTO $snapshot,
        public DateTimeImmutable $createdAt,
    ) {}

    /** @return list<MoneyVO> */
    public function totals(): array
    {
        $totals = [];

        foreach ($this->snapshot->periods as $period) {
            $salary = $period->salary;
            $currency = $salary->currency->value;

            $totals[$currency] = isset($totals[$currency])
                ? $totals[$currency]->add($salary)
                : $salary;
        }

        ksort($totals);

        return array_values($totals);
    }
}
