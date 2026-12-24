<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Adapters\Out\Persistence\Postgres;

use DateTimeImmutable;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use OmniTools\Modules\Workload\Application\DTO\ReportDisciplineDTO;
use OmniTools\Modules\Workload\Application\DTO\ReportDTO;
use OmniTools\Modules\Workload\Application\DTO\ReportLessonDTO;
use OmniTools\Modules\Workload\Application\Ports\Out\WorkloadReportRepository;
use OmniTools\Shared\Application\DTO\OmniAccountIdentityDTO;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniSessionExpiredException;
use OmniTools\Shared\Infrastructure\Omni\Session\OmniAccountOwnership;

final readonly class PostgresWorkloadReportRepository implements WorkloadReportRepository
{
    public function __construct(
        private OmniAccountOwnership $ownership,
    ) {}

    public function recordObservation(OmniAccountIdentityDTO $account, ReportDTO $report, DateTimeImmutable $retrievedAt): void
    {
        if (! $this->ownership->owns($account->userId, $account->accountId)) {
            throw new OmniSessionExpiredException('Omni account is no longer linked.');
        }

        $snapshot = $this->encodeSnapshot($report);

        try {
            DB::table('workload_report_observations')->upsert(
                [[
                    'omni_account_id' => $account->accountId,
                    'report_month' => $report->startsAt->format('Y-m-01'),
                    'fingerprint' => hash('sha256', $snapshot),
                    'report' => $snapshot,
                    'last_retrieved_at' => $retrievedAt->format('Y-m-d H:i:s.uP'),
                ]],
                ['omni_account_id', 'report_month', 'fingerprint'],
                ['last_retrieved_at' => DB::raw('GREATEST(workload_report_observations.last_retrieved_at, EXCLUDED.last_retrieved_at)')],
            );
        } catch (QueryException $exception) {
            if ($exception->getCode() !== '23503') {
                throw $exception;
            }

            throw new OmniSessionExpiredException('Omni account is no longer linked.', previous: $exception);
        }
    }

    private function encodeSnapshot(ReportDTO $report): string
    {
        $lessons = array_map(
            static fn (ReportLessonDTO $lesson): array => [
                'date' => $lesson->date->format('Y-m-d'),
                'externalScheduleId' => $lesson->scheduleId,
                'lessonNumber' => $lesson->lessonNumber,
                'externalGroupId' => $lesson->groupId,
                'externalDisciplineId' => $lesson->disciplineId,
                'disciplineName' => $lesson->disciplineName,
                'durationSeconds' => $lesson->durationSeconds,
            ],
            $report->lessons,
        );

        usort($lessons, static fn (array $left, array $right): int => [
            $left['date'],
            $left['externalScheduleId'],
            $left['lessonNumber'],
            $left['externalGroupId'],
            $left['externalDisciplineId'],
            $left['durationSeconds'],
        ] <=> [
            $right['date'],
            $right['externalScheduleId'],
            $right['lessonNumber'],
            $right['externalGroupId'],
            $right['externalDisciplineId'],
            $right['durationSeconds'],
        ] ?: strcmp($left['disciplineName'], $right['disciplineName']));

        $disciplines = array_map(
            static fn (ReportDisciplineDTO $discipline): array => [
                'name' => $discipline->name,
                'lessonCount' => $discipline->lessonCount,
                'durationSeconds' => $discipline->durationSeconds,
            ],
            $report->disciplines,
        );

        usort($disciplines, static fn (array $left, array $right): int => strcmp($left['name'], $right['name'])
            ?: [$left['lessonCount'], $left['durationSeconds']] <=> [$right['lessonCount'], $right['durationSeconds']]);

        return json_encode([
            'startsOn' => $report->startsAt->format('Y-m-d'),
            'endsOn' => $report->endsAt->format('Y-m-d'),
            'dayCount' => $report->dayCount,
            'totalPairs' => $report->totalPairs,
            'totalHours' => $report->totalHours,
            'totalEventPairs' => $report->totalEventPairs,
            'totalEventHours' => $report->totalEventHours,
            'lessons' => $lessons,
            'disciplines' => $disciplines,
        ], JSON_THROW_ON_ERROR);
    }
}
