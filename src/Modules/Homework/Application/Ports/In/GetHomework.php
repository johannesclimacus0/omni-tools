<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\Ports\In;

use OmniTools\Modules\Homework\Application\DTO\HomeworkQuery;
use OmniTools\Modules\Homework\Application\DTO\HomeworkTask;

interface GetHomework
{
    /** @return list<HomeworkTask> */
    public function execute(HomeworkQuery $query): array;
}
