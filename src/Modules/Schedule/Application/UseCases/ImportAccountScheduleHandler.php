<?php

declare(strict_types=1);

namespace OmniTools\Modules\Schedule\Application\UseCases;

use OmniTools\Modules\Integration\Application\Ports\In\GetOmniAccountSessionReference;
use OmniTools\Modules\Integration\Application\Queries\GetOmniAccountQuery;
use OmniTools\Modules\Schedule\Application\Commands\ImportAccountScheduleCommand;
use OmniTools\Modules\Schedule\Application\Exceptions\OmniSessionMissingException;
use OmniTools\Modules\Schedule\Application\Ports\In\ImportAccountSchedule;
use OmniTools\Modules\Schedule\Application\Ports\In\ImportSchedule;
use OmniTools\Modules\Schedule\Application\Queries\ScheduleQuery;

final readonly class ImportAccountScheduleHandler implements ImportAccountSchedule
{
    public function __construct(
        private GetOmniAccountSessionReference $getReference,
        private ImportSchedule $importSchedule,
    ) {}

    public function execute(ImportAccountScheduleCommand $command): void
    {
        $reference = $this->getReference->execute(new GetOmniAccountQuery($command->userId, $command->omniAccountId))
            ?? throw new OmniSessionMissingException('Omni session is missing.');

        $this->importSchedule->execute(new ScheduleQuery(
            sessionId: $reference,
            from: $command->parameters->from,
            to: $command->parameters->to,
        ));
    }
}
