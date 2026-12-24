<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\UseCases;

use OmniTools\Modules\Homework\Application\Ports\In\GetNewHomeworks;
use OmniTools\Modules\Homework\Application\Ports\Out\HomeworkGateway;
use OmniTools\Modules\Homework\Application\Validation\HomeworkQueryValidator;

final readonly class GetNewHomeworksHandler implements GetNewHomeworks
{
    public function __construct(
        private HomeworkGateway $homeworkGateway,
        private HomeworkQueryValidator $validator,
    ) {}

    public function execute(string $sessionId): array
    {
        $this->validator->validateSession($sessionId);

        return $this->homeworkGateway->getNewHomeworks($sessionId)->items;
    }
}
