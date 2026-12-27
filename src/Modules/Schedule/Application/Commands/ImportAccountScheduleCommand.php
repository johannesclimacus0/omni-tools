<?php

declare(strict_types=1);

namespace OmniTools\Modules\Schedule\Application\Commands;

use OmniTools\Modules\Schedule\Domain\ValueObjects\ScheduleParametersVO;

final readonly class ImportAccountScheduleCommand
{
    public const string TASK_TYPE = 'omni.schedule.import';

    public function __construct(
        public int $userId,
        public int $omniAccountId,
        public ScheduleParametersVO $parameters,
    ) {}
}
