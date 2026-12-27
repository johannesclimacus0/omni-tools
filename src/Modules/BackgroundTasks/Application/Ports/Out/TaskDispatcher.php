<?php

declare(strict_types=1);

namespace OmniTools\Modules\BackgroundTasks\Application\Ports\Out;

interface TaskDispatcher
{
    public function dispatch(int $runId): void;
}
