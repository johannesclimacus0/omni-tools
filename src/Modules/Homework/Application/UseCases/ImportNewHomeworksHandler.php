<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\UseCases;

use DateTimeImmutable;
use OmniTools\Modules\Homework\Application\DTO\HomeworkObservationDTO;
use OmniTools\Modules\Homework\Application\Ports\In\ImportNewHomeworks;
use OmniTools\Modules\Homework\Application\Ports\Out\HomeworkGateway;
use OmniTools\Modules\Homework\Application\Ports\Out\HomeworkRepository;
use OmniTools\Modules\Homework\Application\Validation\HomeworkQueryValidator;
use OmniTools\Shared\Application\Exceptions\InvalidQueryException;

final readonly class ImportNewHomeworksHandler implements ImportNewHomeworks
{
    public function __construct(
        private HomeworkGateway $gateway,
        private HomeworkRepository $repository,
        private HomeworkQueryValidator $validator,
    ) {}

    public function execute(string $sessionId): void
    {
        $this->validator->validateSession($sessionId);

        $result = $this->gateway->getNewHomeworks($sessionId);
        $account = $result->account ?? throw new InvalidQueryException('A linked Omni account is required to import homework.');

        $observations = array_map(HomeworkObservationDTO::fromNewHomework(...), $result->items);

        $this->repository->recordObservations($account, $observations, new DateTimeImmutable);
    }
}
