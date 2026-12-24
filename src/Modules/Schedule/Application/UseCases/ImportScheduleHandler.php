<?php

declare(strict_types=1);

namespace OmniTools\Modules\Schedule\Application\UseCases;

use DateTimeImmutable;
use OmniTools\Modules\Schedule\Application\Ports\In\ImportSchedule;
use OmniTools\Modules\Schedule\Application\Ports\Out\ScheduleGateway;
use OmniTools\Modules\Schedule\Application\Ports\Out\ScheduleRepository;
use OmniTools\Modules\Schedule\Application\Queries\ScheduleQuery;
use OmniTools\Modules\Schedule\Application\Validation\ScheduleQueryValidator;
use OmniTools\Shared\Application\Exceptions\InvalidQueryException;

final readonly class ImportScheduleHandler implements ImportSchedule
{
    public function __construct(
        private ScheduleGateway $gateway,
        private ScheduleRepository $repository,
        private ScheduleQueryValidator $validator,
    ) {}

    public function execute(ScheduleQuery $query): void
    {
        $this->validator->validate($query);

        $result = $this->gateway->getSchedule($query);
        $account = $result->account ?? throw new InvalidQueryException('A linked Omni account is required to import a schedule.');

        if ($result->items !== []) {
            $this->repository->recordObservations($account, $result->items, new DateTimeImmutable);
        }
    }
}
