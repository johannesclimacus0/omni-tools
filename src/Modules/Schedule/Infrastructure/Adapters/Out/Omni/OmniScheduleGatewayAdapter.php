<?php

declare(strict_types=1);

namespace OmniTools\Modules\Schedule\Infrastructure\Adapters\Out\Omni;

use Carbon\CarbonImmutable;
use OmniTools\Modules\Schedule\Application\DTO\ScheduleItemDTO;
use OmniTools\Modules\Schedule\Application\Ports\Out\ScheduleGateway;
use OmniTools\Modules\Schedule\Application\Queries\ScheduleQuery;
use OmniTools\Modules\Schedule\Infrastructure\Adapters\Out\Omni\Calendar\WeekOffsetCalculator;
use OmniTools\Modules\Schedule\Infrastructure\Adapters\Out\Omni\Mapping\ScheduleMapper;
use OmniTools\Shared\Infrastructure\Mapping\Exceptions\MappingException;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniInvalidResponseException;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniRequestException;
use OmniTools\Shared\Infrastructure\Omni\Http\OmniHttpClient;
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

    /** @return list<ScheduleItemDTO> */
    public function getSchedule(ScheduleQuery $query): array
    {
        $session = $this->sessionStore->get($query->sessionId);

        $now = CarbonImmutable::now($query->from->getTimezone());

        $weeks = $this->weekOffsetCalculator->calculate($query->from, $query->to, $now);

        $items = [];

        foreach ($weeks as $week) {
            $items = array_merge($items, $this->fetchWeek($session, $week));
        }

        $items = $this->filterByDate($items, $query);

        usort($items, static fn (ScheduleItemDTO $a, ScheduleItemDTO $b): int => [$a->date, $a->lessonNumber] <=> [$b->date, $b->lessonNumber],
        );

        return $items;
    }

    /** @return list<ScheduleItemDTO> */
    private function fetchWeek(OmniSession $session, int $week): array
    {
        $response = $this->httpClient
            ->create($session->cookies)
            ->acceptJson()
            ->withHeaders([
                'Id-Local-Hash' => $session->idLocalHash,
                'X-CSRF-Token' => $session->csrf,
            ])
            ->post('/schedule/get-schedule', [
                'week' => $week,
            ]);

        if (! $response->successful()) {
            throw new OmniRequestException(
                operation: 'POST /schedule/get-schedule',
                status: $response->status(),
            );
        }

        try {
            return $this->mapper->map($response->json());
        } catch (MappingException $exception) {
            throw new OmniInvalidResponseException(
                'Invalid Omni schedule response.',
                previous: $exception,
            );
        }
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
