<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\UseCases;

use DateTimeImmutable;
use OmniTools\Modules\Homework\Application\DTO\HomeworkObservationDTO;
use OmniTools\Modules\Homework\Application\DTO\HomeworkTaskDTO;
use OmniTools\Modules\Homework\Application\Ports\In\ImportHomework;
use OmniTools\Modules\Homework\Application\Ports\Out\HomeworkGateway;
use OmniTools\Modules\Homework\Application\Ports\Out\HomeworkRepository;
use OmniTools\Modules\Homework\Application\Queries\HomeworkQuery;
use OmniTools\Modules\Homework\Application\Validation\HomeworkQueryValidator;
use OmniTools\Shared\Application\Exceptions\InvalidQueryException;

final readonly class ImportHomeworkHandler implements ImportHomework
{
    public function __construct(
        private HomeworkGateway $gateway,
        private HomeworkRepository $repository,
        private HomeworkQueryValidator $validator,
    ) {}

    public function execute(HomeworkQuery $query): void
    {
        $this->validator->validate($query);

        $result = $this->gateway->getHomework($query);
        $account = $result->account ?? throw new InvalidQueryException('A linked Omni account is required to import homework.');

        $observations = array_map(
            static fn (HomeworkTaskDTO $task): HomeworkObservationDTO => HomeworkObservationDTO::fromTask($task, $query->subjectId),
            $result->items,
        );

        $this->repository->recordObservations($account, $observations, new DateTimeImmutable);
    }
}
