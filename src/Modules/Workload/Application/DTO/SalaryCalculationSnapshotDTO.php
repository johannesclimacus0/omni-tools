<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\DTO;

use OmniTools\Modules\Workload\Domain\Enums\SalaryCalculationModeEnum;
use OmniTools\Modules\Workload\Domain\ValueObjects\DurationVO;
use OmniTools\Shared\Application\DTO\OmniAccountIdentityDTO;

final readonly class SalaryCalculationSnapshotDTO
{
    /** @param list<SalaryPeriodSnapshotDTO> $periods */
    public function __construct(
        public SalaryCalculationModeEnum $mode,
        public int $month,
        public int $year,
        public int $lessonCount,
        public DurationVO $duration,
        public array $periods,
        public ?OmniAccountIdentityDTO $sourceOmniAccount = null,
    ) {}
}
