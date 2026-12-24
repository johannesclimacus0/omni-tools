<?php

declare(strict_types=1);

namespace OmniTools\Modules\Schedule\Application\UseCases;

use OmniTools\Modules\Schedule\Application\DTO\ScheduleItemDTO;
use OmniTools\Modules\Schedule\Application\Ports\In\GetSchedule;
use OmniTools\Modules\Schedule\Application\Ports\Out\ScheduleGateway;
use OmniTools\Modules\Schedule\Application\Queries\ScheduleQuery;
use OmniTools\Modules\Schedule\Application\Validation\ScheduleQueryValidator;

final readonly class GetScheduleHandler implements GetSchedule
{
    public function __construct(
        private ScheduleGateway $gateway,
        private ScheduleQueryValidator $validator,
    ) {}

    /** @return list<ScheduleItemDTO> */
    public function execute(ScheduleQuery $query): array
    {
        $this->validator->validate($query);

        return $this->gateway->getSchedule($query)->items;
    }
}
