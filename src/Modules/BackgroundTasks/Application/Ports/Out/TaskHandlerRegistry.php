<?php

declare(strict_types=1);

namespace OmniTools\Modules\BackgroundTasks\Application\Ports\Out;

use OmniTools\Modules\BackgroundTasks\Domain\ValueObjects\TaskTypeVO;

interface TaskHandlerRegistry
{
    public function find(TaskTypeVO $type): ?TaskHandler;
}
