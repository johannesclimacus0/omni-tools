<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Domain\Enums;

enum SalaryCalculationModeEnum: string
{
    case Manual = 'manual';
    case Historical = 'historical';
}
