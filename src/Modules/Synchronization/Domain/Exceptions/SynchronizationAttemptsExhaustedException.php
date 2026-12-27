<?php

declare(strict_types=1);

namespace OmniTools\Modules\Synchronization\Domain\Exceptions;

use DomainException;

class SynchronizationAttemptsExhaustedException extends DomainException
{
    public function __construct()
    {
        parent::__construct('Attempts limit exhausted.');
    }
}
