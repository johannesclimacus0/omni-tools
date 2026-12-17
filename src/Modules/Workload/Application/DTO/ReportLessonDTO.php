<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\DTO;

use DateTimeImmutable;

final readonly class ReportLessonDTO
{
    /**
     * @param  list<string>  $groupNames
     */
    public function __construct(
        public int $scheduleId,
        public int $lessonNumber,
        public DateTimeImmutable $date,
        public int $groupId,
        public array $groupNames,
        public int $disciplineId,
        public string $disciplineName,
        public ?string $topic,
        public int $durationSeconds,
    ) {}
}
