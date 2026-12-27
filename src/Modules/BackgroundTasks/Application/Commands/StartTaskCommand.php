<?php

declare(strict_types=1);

namespace OmniTools\Modules\BackgroundTasks\Application\Commands;

use OmniTools\Modules\BackgroundTasks\Domain\ValueObjects\TaskTypeVO;

final readonly class StartTaskCommand
{
    /** @param array<array-key, mixed> $payload */
    public function __construct(
        public TaskTypeVO $type,
        public ?int $userId,
        public array $payload,
        public int $maxAttempts = 3,
    ) {}
}
