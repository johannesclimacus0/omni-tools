<?php

declare(strict_types=1);

namespace OmniTools\Modules\BackgroundTasks\Application\DTO;

final readonly class TaskContextDTO
{
    /** @param array<array-key, mixed> $payload */
    public function __construct(
        public int $runId,
        public ?int $userId,
        public array $payload,
        public int $attempt,
    ) {}
}
