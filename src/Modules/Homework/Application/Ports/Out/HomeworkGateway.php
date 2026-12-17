<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\Ports\Out;

use OmniTools\Modules\Homework\Application\DTO\HomeworkTaskDTO;
use OmniTools\Modules\Homework\Application\DTO\NewHomeworkDTO;
use OmniTools\Modules\Homework\Application\Queries\HomeworkQuery;

interface HomeworkGateway
{
    /** @return list<HomeworkTaskDTO> */
    public function getHomework(HomeworkQuery $query): array;

    /** @return list<NewHomeworkDTO> */
    public function getNewHomeworks(string $sessionId): array;
}
