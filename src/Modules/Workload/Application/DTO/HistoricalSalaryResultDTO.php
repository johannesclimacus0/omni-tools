<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\DTO;

use OmniTools\Modules\Workload\Domain\ValueObjects\DurationVO;
use OmniTools\Modules\Workload\Domain\ValueObjects\MoneyVO;
use OmniTools\Shared\Application\DTO\OmniAccountIdentityDTO;

final readonly class HistoricalSalaryResultDTO
{
    /**
     * @param  list<SalaryPeriodDTO>  $periods
     * @param  list<MoneyVO>  $totals
     */
    public function __construct(
        public int $month,
        public int $year,
        public int $lessonCount,
        public DurationVO $duration,
        public array $periods,
        public array $totals,
        public ?OmniAccountIdentityDTO $sourceOmniAccount = null,
    ) {}
}
