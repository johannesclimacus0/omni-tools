<?php

declare(strict_types=1);

namespace OmniTools\Modules\Synchronization\Application\Commands;

use OmniTools\Modules\Synchronization\Domain\Enums\SynchronizationTriggerEnum;
use OmniTools\Modules\Synchronization\Domain\Enums\SynchronizationTypeEnum;
use OmniTools\Modules\Synchronization\Domain\ValueObjects\HomeworkParametersVO;
use OmniTools\Modules\Synchronization\Domain\ValueObjects\ScheduleParametersVO;
use OmniTools\Modules\Synchronization\Domain\ValueObjects\WorkloadParametersVO;
use OmniTools\Shared\Application\Exceptions\InvalidQueryException;

final readonly class StartSynchronizationCommand
{
    public function __construct(
        public int $userId,
        public int $omniAccountId,
        public SynchronizationTypeEnum $type,
        public SynchronizationTriggerEnum $trigger,
        public ScheduleParametersVO|WorkloadParametersVO|HomeworkParametersVO|null $parameters = null,
    ) {
        if ($userId <= 0 || $omniAccountId <= 0) {
            throw new InvalidQueryException('Invalid identifier.');
        }
    }
}
