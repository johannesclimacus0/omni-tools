<?php

declare(strict_types=1);

namespace OmniTools\Modules\BackgroundTasks\Domain\Exceptions;

use DomainException;
use OmniTools\Modules\BackgroundTasks\Domain\Enums\TaskStatusEnum;

final class InvalidTaskTransitionException extends DomainException
{
    public function __construct(TaskStatusEnum $currentStatus, TaskStatusEnum $targetStatus)
    {
        parent::__construct(sprintf('Cannot transition task status from %s to %s.', $currentStatus->value, $targetStatus->value));
    }
}
