<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\UseCases;

use OmniTools\Modules\Homework\Application\Ports\In\GetNewHomeworks;
use OmniTools\Modules\Homework\Application\Ports\Out\HomeworkGateway;
use OmniTools\Shared\Application\Exceptions\InvalidQueryException;

final readonly class GetNewHomeworksHandler implements GetNewHomeworks
{
    public function __construct(
        private HomeworkGateway $homeworkGateway,
    ) {}

    public function execute(string $sessionId): array
    {
        if (trim($sessionId) === '') {
            throw new InvalidQueryException('Omni session is required.');
        }

        return $this->homeworkGateway->getNewHomeworks($sessionId);
    }
}
