<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\UseCases;

use InvalidArgumentException;
use OmniTools\Modules\Homework\Application\Ports\In\GetNewHomeworks;
use OmniTools\Modules\Homework\Application\Ports\Out\HomeworkGateway;

class GetNewHomeworksHandler implements GetNewHomeworks
{
    public function __construct(
        private HomeworkGateway $homeworkGateway,
    ) {}

    public function execute(string $sessionId): array
    {
        if (trim($sessionId) === '') {
            throw new InvalidArgumentException('Omni session is required.');
        }

        return $this->homeworkGateway->getNewHomeworks($sessionId);
    }
}
