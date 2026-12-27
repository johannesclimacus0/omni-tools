<?php

declare(strict_types=1);

namespace OmniTools\Modules\BackgroundTasks\Application\Ports\Out;

use OmniTools\Modules\BackgroundTasks\Application\DTO\TaskContextDTO;
use OmniTools\Modules\BackgroundTasks\Domain\ValueObjects\TaskTypeVO;

interface TaskHandler
{
    public function type(): TaskTypeVO;

    public function handle(TaskContextDTO $context): void;
}
