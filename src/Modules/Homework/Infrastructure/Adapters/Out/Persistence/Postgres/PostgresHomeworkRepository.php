<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Infrastructure\Adapters\Out\Persistence\Postgres;

use DateTimeImmutable;
use Illuminate\Database\Query\Expression;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use OmniTools\Modules\Homework\Application\DTO\HomeworkObservationDTO;
use OmniTools\Modules\Homework\Application\Ports\Out\HomeworkRepository;
use OmniTools\Shared\Application\DTO\OmniAccountIdentityDTO;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniSessionExpiredException;
use OmniTools\Shared\Infrastructure\Omni\Session\OmniAccountOwnership;

final readonly class PostgresHomeworkRepository implements HomeworkRepository
{
    public function __construct(
        private OmniAccountOwnership $ownership,
    ) {}

    /** @param list<HomeworkObservationDTO> $observations */
    public function recordObservations(OmniAccountIdentityDTO $account, array $observations, DateTimeImmutable $retrievedAt): void
    {
        if ($observations === []) {
            return;
        }

        if (! $this->ownership->owns($account->userId, $account->accountId)) {
            throw new OmniSessionExpiredException('Omni account is no longer linked.');
        }

        $tasks = [];
        $submissions = [];
        $retrievedAtValue = $retrievedAt->format('Y-m-d H:i:s.uP');

        foreach ($observations as $observation) {
            $taskKey = [
                'omni_account_id' => $account->accountId,
                'external_task_id' => $observation->taskId,
            ];

            $tasks[$observation->taskId] = [
                ...$taskKey,
                'external_subject_id' => $observation->subjectId,
                'external_group_id' => $observation->groupId,
                'title' => $observation->title,
                'issued_on' => $observation->issuedOn->format('Y-m-d'),
                'last_retrieved_at' => $retrievedAtValue,
            ];

            foreach ($observation->submissions as $submission) {
                if ($submission->id === null) {
                    continue;
                }

                $key = $observation->taskId.':'.$submission->id;
                $submissions[$key] = [
                    ...$taskKey,
                    'external_submission_id' => $submission->id,
                    'submitted_at' => $submission->submittedAt?->format('Y-m-d H:i:sP')
                        ?? ($submissions[$key]['submitted_at'] ?? null),
                    'last_retrieved_at' => $retrievedAtValue,
                ];
            }
        }

        ksort($tasks);
        ksort($submissions);

        try {
            DB::transaction(function () use ($tasks, $submissions): void {
                foreach (array_chunk($tasks, 1000) as $batch) {
                    DB::table('omni_homework_tasks')->upsert(
                        $batch,
                        ['omni_account_id', 'external_task_id'],
                        [
                            'external_subject_id' => $this->latestKnownValue('omni_homework_tasks', 'external_subject_id'),
                            'external_group_id' => $this->latestKnownValue('omni_homework_tasks', 'external_group_id'),
                            'title' => $this->latestKnownValue('omni_homework_tasks', 'title'),
                            'issued_on' => $this->latestKnownValue('omni_homework_tasks', 'issued_on'),
                            'last_retrieved_at' => DB::raw('GREATEST(omni_homework_tasks.last_retrieved_at, EXCLUDED.last_retrieved_at)'),
                        ],
                    );
                }

                foreach (array_chunk($submissions, 1000) as $batch) {
                    DB::table('omni_homework_submissions')->upsert(
                        $batch,
                        ['omni_account_id', 'external_task_id', 'external_submission_id'],
                        [
                            'submitted_at' => $this->latestKnownValue('omni_homework_submissions', 'submitted_at'),
                            'last_retrieved_at' => DB::raw('GREATEST(omni_homework_submissions.last_retrieved_at, EXCLUDED.last_retrieved_at)'),
                        ],
                    );
                }
            });
        } catch (QueryException $exception) {
            if ($exception->getCode() !== '23503') {
                throw $exception;
            }

            throw new OmniSessionExpiredException('Omni account is no longer linked.', previous: $exception);
        }
    }

    /**
     * @param  literal-string  $table
     * @param  literal-string  $column
     * @return Expression<literal-string&non-falsy-string>
     */
    private function latestKnownValue(string $table, string $column): Expression
    {
        return new Expression(
            "COALESCE(
                CASE WHEN EXCLUDED.last_retrieved_at >= {$table}.last_retrieved_at THEN EXCLUDED.{$column} END,
                {$table}.{$column},
                EXCLUDED.{$column}
            )",
        );
    }
}
