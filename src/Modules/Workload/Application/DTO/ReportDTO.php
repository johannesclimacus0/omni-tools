<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\DTO;

use DateTimeImmutable;
use OmniTools\Shared\Application\DTO\OmniAccountIdentityDTO;

final readonly class ReportDTO
{
    /**
     * @param  list<ReportLessonDTO>  $lessons
     * @param  list<ReportDisciplineDTO>  $disciplines
     */
    public function __construct(
        public int $teacherId,
        public DateTimeImmutable $startsAt,
        public DateTimeImmutable $endsAt,
        public int $dayCount,
        public int $totalPairs,
        public string $totalHours,
        public int $totalEventPairs,
        public string $totalEventHours,
        public array $lessons,
        public array $disciplines,
        public ?OmniAccountIdentityDTO $sourceOmniAccount = null,
    ) {}
}
