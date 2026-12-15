<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\Out\Omni\Mapping;

use DateTimeImmutable;
use DateTimeZone;
use Illuminate\Support\Facades\Config;
use OmniTools\Modules\Workload\Application\DTO\ReportDisciplineDTO;
use OmniTools\Modules\Workload\Application\DTO\ReportDTO;
use OmniTools\Modules\Workload\Application\DTO\ReportLessonDTO;
use RuntimeException;

final class ReportMapper
{
    public function map(mixed $data): ReportDTO
    {
        $data = $this->asArray($data);

        return new ReportDTO(
            teacherId: $this->asInt($data['teach'] ?? null),
            startsAt: $this->asDate($data['start'] ?? null),
            endsAt: $this->asDate($data['end'] ?? null),
            dayCount: $this->asInt($data['count_day'] ?? null),
            totalPairs: $this->asInt($data['total_pairs'] ?? null),
            totalHours: $this->asString($data['total_hours'] ?? null),
            totalEventPairs: $this->asInt($data['total_event_pairs'] ?? null),
            totalEventHours: $this->asString($data['total_event_hours'] ?? null),
            lessons: $this->mapLessons($data['details_report'] ?? null),
            disciplines: $this->mapDisciplines($data['spec_reports'] ?? null),
        );
    }

    /** @return list<ReportDisciplineDTO> */
    private function mapDisciplines(mixed $data): array
    {
        $data = $this->asArray($data);

        $disciplines = [];

        foreach ($data as $name => $discipline) {
            $disciplines[] = $this->mapDiscipline(
                $this->asString($name),
                $discipline,
            );
        }

        return $disciplines;
    }

    private function mapDiscipline(string $name, mixed $data): ReportDisciplineDTO
    {
        $data = $this->asArray($data);

        return new ReportDisciplineDTO(
            name: $name,
            lessonCount: $this->asInt($data['count_lenta'] ?? null),
            durationSeconds: $this->asInt($data['duration'] ?? null),
        );
    }

    /**
     * @return list<ReportLessonDTO>
     */
    private function mapLessons(mixed $data): array
    {
        $days = $this->asArray($data);

        $lessons = [];

        foreach ($days as $day) {
            $day = $this->asArray($day);

            foreach ($day as $lesson) {
                $lessons[] = $this->mapLesson($lesson);
            }
        }

        return $lessons;
    }

    private function mapLesson(mixed $lesson): ReportLessonDTO
    {
        $data = $this->asArray($lesson);

        return new ReportLessonDTO(
            scheduleId: $this->asInt($data['id_rasp'] ?? null),
            lessonNumber: $this->asInt($data['nlenta'] ?? null),
            date: $this->asDate($data['date_vizit'] ?? null),
            groupId: $this->asInt($data['id_tgroups'] ?? null),
            groupNames: $this->mapGroupNames($data['name_tgroups'] ?? null),
            disciplineId: $this->asInt($data['id_spec'] ?? null),
            disciplineName: $this->asString($data['name_spec'] ?? null),
            topic: $this->asNullableString($data['theme'] ?? null),
            durationSeconds: $this->asInt($data['duration'] ?? null),
        );
    }

    private function asInt(mixed $value): int
    {
        if (! is_int($value) && ! is_string($value)) {
            throw new RuntimeException('Invalid report integer.');
        }

        $result = filter_var(
            $value,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 0]],
        );

        if (! is_int($result)) {
            throw new RuntimeException('Invalid report integer.');
        }

        return $result;
    }

    private function asString(mixed $value): string
    {
        if (! is_string($value) || trim($value) === '') {
            throw new RuntimeException('Invalid report string.');
        }

        return $value;
    }

    private function asNullableString(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        if (! is_string($value)) {
            throw new RuntimeException('Invalid nullable report string.');
        }

        return trim($value) === '' ? null : $value;
    }

    private function asDate(mixed $value): DateTimeImmutable
    {
        $value = $this->asString($value);

        $date = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $value,
            new DateTimeZone(Config::string('omni.timezone')),
        );

        if ($date === false || $date->format('Y-m-d') !== $value) {
            throw new RuntimeException('Invalid report date.');
        }

        return $date;
    }

    /**
     * @return array<array-key, mixed>
     */
    private function asArray(mixed $value): array
    {
        if (! is_array($value)) {
            throw new RuntimeException('Invalid report array.');
        }

        return $value;
    }

    /**
     * @return list<string>
     */
    private function mapGroupNames(mixed $value): array
    {
        $value = $this->asString($value);

        $groups = array_map('trim', explode(',', $value));

        return array_values(array_filter(
            $groups,
            static fn (string $group): bool => $group !== '',
        ));
    }
}
