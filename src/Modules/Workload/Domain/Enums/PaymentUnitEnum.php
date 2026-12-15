<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Domain\Enums;

enum PaymentUnit: string
{
    case AcademicHour = 'academic_hour';
    case Pair = 'pair';
    case Hour = 'hour';
}
