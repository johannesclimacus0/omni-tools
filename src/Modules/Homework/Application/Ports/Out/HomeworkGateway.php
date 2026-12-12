<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\Ports\Out;

use OmniTools\Modules\Homework\Application\DTO\HomeworkQuery;
use OmniTools\Modules\Homework\Application\DTO\HomeworkTask;

interface HomeworkGateway
{
    /** @return list<HomeworkTask> */
    public function getHomework(HomeworkQuery $query): array;
}
