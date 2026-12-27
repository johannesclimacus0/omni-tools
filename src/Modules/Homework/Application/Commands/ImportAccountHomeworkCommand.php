<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\Commands;

use OmniTools\Modules\Homework\Domain\ValueObjects\HomeworkParametersVO;

final readonly class ImportAccountHomeworkCommand
{
    public const string TASK_TYPE = 'omni.homework.import';

    public function __construct(
        public int $userId,
        public int $omniAccountId,
        public HomeworkParametersVO $parameters,
    ) {}
}
