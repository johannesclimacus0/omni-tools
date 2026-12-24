<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\Out\Omni\Mapping;

use OmniTools\Modules\Workload\Application\DTO\ReportDisciplineDTO;
use OmniTools\Modules\Workload\Application\DTO\ReportDTO;
use OmniTools\Modules\Workload\Application\DTO\ReportLessonDTO;
use OmniTools\Shared\Application\DTO\OmniAccountIdentityDTO;
use OmniTools\Shared\Infrastructure\Mapping\DateMapper;
use OmniTools\Shared\Infrastructure\Mapping\ValueMapper;

final class ReportMapper
{
    public function map(mixed $data, ?OmniAccountIdentityDTO $sourceOmniAccount = null): ReportDTO
    {
        $data = ValueMapper::asArray($data);

        return new ReportDTO(
            teacherId: ValueMapper::asNonNegativeInt($data['teach'] ?? null),
            startsAt: DateMapper::asDate($data['start'] ?? null),
            endsAt: DateMapper::asDate($data['end'] ?? null),
            dayCount: ValueMapper::asNonNegativeInt($data['count_day'] ?? null),
            totalPairs: ValueMapper::asNonNegativeInt($data['total_pairs'] ?? null),
            totalHours: ValueMapper::asNonBlankString($data['total_hours'] ?? null),
            totalEventPairs: ValueMapper::asNonNegativeInt($data['total_event_pairs'] ?? null),
            totalEventHours: ValueMapper::asNonBlankString($data['total_event_hours'] ?? null),
            lessons: $this->mapLessons($data['details_report'] ?? null),
            disciplines: $this->mapDisciplines($data['spec_reports'] ?? null),
            sourceOmniAccount: $sourceOmniAccount,
        );
    }

    /** @return list<ReportDisciplineDTO> */
    private function mapDisciplines(mixed $data): array
    {
        $disciplines = [];

        foreach (ValueMapper::asArray($data) as $name => $discipline) {
            $disciplines[] = $this->mapDiscipline(
                ValueMapper::asNonBlankString($name),
                $discipline,
            );
        }

        return $disciplines;
    }

    private function mapDiscipline(string $name, mixed $data): ReportDisciplineDTO
    {
        $data = ValueMapper::asArray($data);

        return new ReportDisciplineDTO(
            name: $name,
            lessonCount: ValueMapper::asNonNegativeInt($data['count_lenta'] ?? null),
            durationSeconds: ValueMapper::asNonNegativeInt($data['duration'] ?? null),
        );
    }

    /** @return list<ReportLessonDTO> */
    private function mapLessons(mixed $data): array
    {
        $lessons = [];

        foreach (ValueMapper::asArray($data) as $day) {
            foreach (ValueMapper::asArray($day) as $lesson) {
                $lessons[] = $this->mapLesson($lesson);
            }
        }

        return $lessons;
    }

    private function mapLesson(mixed $lesson): ReportLessonDTO
    {
        $data = ValueMapper::asArray($lesson);

        return new ReportLessonDTO(
            scheduleId: ValueMapper::asNonNegativeInt($data['id_rasp'] ?? null),
            lessonNumber: ValueMapper::asNonNegativeInt($data['nlenta'] ?? null),
            date: DateMapper::asDate($data['date_vizit'] ?? null),
            groupId: ValueMapper::asNonNegativeInt($data['id_tgroups'] ?? null),
            groupNames: ValueMapper::splitCommaSeparated(
                ValueMapper::asNonBlankString($data['name_tgroups'] ?? null),
            ),
            disciplineId: ValueMapper::asNonNegativeInt($data['id_spec'] ?? null),
            disciplineName: ValueMapper::asNonBlankString($data['name_spec'] ?? null),
            topic: ValueMapper::asNullableNonBlankString($data['theme'] ?? null),
            durationSeconds: ValueMapper::asNonNegativeInt($data['duration'] ?? null),
        );
    }
}
