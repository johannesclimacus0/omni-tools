<?php

declare(strict_types=1);

namespace OmniTools\Modules\Schedule\Infrastructure\Adapters\Out\Persistence\Postgres;

use DateTimeImmutable;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use OmniTools\Modules\Schedule\Application\DTO\ScheduleItemDTO;
use OmniTools\Modules\Schedule\Application\Ports\Out\ScheduleRepository;
use OmniTools\Shared\Application\DTO\OmniAccountIdentityDTO;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniSessionExpiredException;
use OmniTools\Shared\Infrastructure\Omni\Session\OmniAccountOwnership;

final readonly class PostgresScheduleRepository implements ScheduleRepository
{
    public function __construct(
        private OmniAccountOwnership $ownership,
    ) {}

    /** @param list<ScheduleItemDTO> $items */
    public function recordObservations(OmniAccountIdentityDTO $account, array $items, DateTimeImmutable $retrievedAt): void
    {
        if (! $this->ownership->owns($account->userId, $account->accountId)) {
            throw new OmniSessionExpiredException('Omni account is no longer linked.');
        }

        $rows = [];

        foreach ($items as $item) {
            $groups = $item->groups;
            sort($groups, SORT_STRING);

            $values = [
                'lesson_date' => $item->date->format('Y-m-d'),
                'lesson_number' => $item->lessonNumber,
                'weekday' => $item->weekday,
                'groups' => json_encode($groups, JSON_THROW_ON_ERROR),
                'classroom' => $item->classroom,
                'subject' => $item->subject,
                'starts_at' => $item->startsAt,
                'ends_at' => $item->endsAt,
                'type' => $item->type,
            ];

            $fingerprint = hash('sha256', json_encode($values, JSON_THROW_ON_ERROR));
            $rows[$fingerprint] = [
                'omni_account_id' => $account->accountId,
                'fingerprint' => $fingerprint,
                'last_retrieved_at' => $retrievedAt->format('Y-m-d H:i:s.uP'),
                ...$values,
            ];
        }

        ksort($rows);

        try {
            DB::transaction(static function () use ($rows): void {
                foreach (array_chunk($rows, 1000) as $batch) {
                    DB::table('schedule_observations')->upsert(
                        $batch,
                        ['omni_account_id', 'lesson_date', 'fingerprint'],
                        ['last_retrieved_at' => DB::raw('GREATEST(schedule_observations.last_retrieved_at, EXCLUDED.last_retrieved_at)')],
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
}
