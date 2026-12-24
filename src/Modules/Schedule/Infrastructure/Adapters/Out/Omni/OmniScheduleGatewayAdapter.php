<?php

declare(strict_types=1);

namespace OmniTools\Modules\Schedule\Infrastructure\Adapters\Out\Omni;

use Carbon\CarbonImmutable;
use OmniTools\Modules\Schedule\Application\DTO\ScheduleItemDTO;
use OmniTools\Modules\Schedule\Application\DTO\ScheduleResultDTO;
use OmniTools\Modules\Schedule\Application\Ports\Out\ScheduleGateway;
use OmniTools\Modules\Schedule\Application\Queries\ScheduleQuery;
use OmniTools\Modules\Schedule\Infrastructure\Adapters\Out\Omni\Calendar\WeekOffsetCalculator;
use OmniTools\Modules\Schedule\Infrastructure\Adapters\Out\Omni\Mapping\ScheduleMapper;
use OmniTools\Shared\Infrastructure\Omni\Http\OmniHttpClient;
use OmniTools\Shared\Infrastructure\Omni\Http\OmniResponseMapper;
use OmniTools\Shared\Infrastructure\Omni\Session\OmniSession;
use OmniTools\Shared\Infrastructure\Omni\Session\RedisOmniSessionStore;

final readonly class OmniScheduleGatewayAdapter implements ScheduleGateway
{
    public function __construct(
        private OmniHttpClient $httpClient,
        private RedisOmniSessionStore $sessionStore,
        private WeekOffsetCalculator $weekOffsetCalculator,
        private ScheduleMapper $mapper,
    ) {}

    public function getSchedule(ScheduleQuery $query): ScheduleResultDTO
    {
        $now = CarbonImmutable::now($query->from->getTimezone());

        $weeks = $this->weekOffsetCalculator->calculate($query->from, $query->to, $now);

        $items = [];
        $account = null;

        foreach ($weeks as $week) {
            $result = $this->sessionStore->withSession(
                $query->sessionId,
                fn (OmniSession $session): ScheduleResultDTO => $this->fetchWeek($session, $week),
            );

            $items = array_merge($items, $result->items);
            $account = $result->account;
        }

        $items = $this->filterByDate($items, $query);

        usort($items, static fn (ScheduleItemDTO $a, ScheduleItemDTO $b): int => [$a->date, $a->lessonNumber] <=> [$b->date, $b->lessonNumber],
        );

        return new ScheduleResultDTO($items, $account);
    }

    private function fetchWeek(OmniSession $session, int $week): ScheduleResultDTO
    {
        $endpoint = '/schedule/get-schedule';

        $data = $this->httpClient->post(
            session: $session,
            endpoint: $endpoint,
            data: ['week' => $week],
        );

        $items = OmniResponseMapper::map(
            $data,
            $this->mapper->map(...),
            $endpoint,
        );

        return new ScheduleResultDTO($items, $session->account);
    }

    /**
     * @param  list<ScheduleItemDTO>  $items
     * @return list<ScheduleItemDTO>
     */
    private function filterByDate(array $items, ScheduleQuery $query): array
    {
        return array_values(array_filter(
            $items,
            static fn (ScheduleItemDTO $item): bool => $item->date >= $query->from
                && $item->date <= $query->to,
        ));
    }
}
