<?php

declare(strict_types=1);

namespace OmniTools\Modules\BackgroundTasks\Domain\Exceptions;

use DomainException;

class TaskAttemptsExhaustedException extends DomainException
{
    public function __construct()
    {
        parent::__construct('Attempts limit exhausted.');
    }
}
