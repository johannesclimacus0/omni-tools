<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\DTO;

final readonly class ReportDisciplineDTO
{
    public function __construct(
        public string $name,
        public int $lessonCount,
        public int $durationSeconds,
    ) {}
}
