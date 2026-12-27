<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\UseCases;

use OmniTools\Modules\Homework\Application\Commands\ImportAccountHomeworkCommand;
use OmniTools\Modules\Homework\Application\Exceptions\OmniSessionMissingException;
use OmniTools\Modules\Homework\Application\Ports\In\ImportAccountHomework;
use OmniTools\Modules\Homework\Application\Ports\In\ImportHomework;
use OmniTools\Modules\Homework\Application\Queries\HomeworkQuery;
use OmniTools\Modules\Integration\Application\Ports\In\GetOmniAccountSessionReference;
use OmniTools\Modules\Integration\Application\Queries\GetOmniAccountQuery;

final readonly class ImportAccountHomeworkHandler implements ImportAccountHomework
{
    public function __construct(
        private GetOmniAccountSessionReference $getReference,
        private ImportHomework $importHomework,
    ) {}

    public function execute(ImportAccountHomeworkCommand $command): void
    {
        $reference = $this->getReference->execute(new GetOmniAccountQuery($command->userId, $command->omniAccountId))
            ?? throw new OmniSessionMissingException('Omni session is missing.');

        $this->importHomework->execute(new HomeworkQuery(
            sessionId: $reference,
            groupId: $command->parameters->groupId,
            subjectId: $command->parameters->subjectId,
            limit: $command->parameters->limit,
            offset: $command->parameters->offset,
        ));
    }
}
