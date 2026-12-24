<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\UseCases;

use OmniTools\Modules\Homework\Application\DTO\HomeworkTaskDTO;
use OmniTools\Modules\Homework\Application\Ports\In\GetHomework;
use OmniTools\Modules\Homework\Application\Ports\Out\HomeworkGateway;
use OmniTools\Modules\Homework\Application\Queries\HomeworkQuery;
use OmniTools\Modules\Homework\Application\Validation\HomeworkQueryValidator;

final readonly class GetHomeworkHandler implements GetHomework
{
    public function __construct(
        private HomeworkGateway $homeworkGateway,
        private HomeworkQueryValidator $validator,
    ) {}

    /** @return list<HomeworkTaskDTO> */
    public function execute(HomeworkQuery $query): array
    {
        $this->validator->validate($query);

        return $this->homeworkGateway->getHomework($query)->items;
    }
}
