<?php

declare(strict_types=1);

namespace OmniTools\Modules\Synchronization\Domain\Exceptions;

use DomainException;
use OmniTools\Modules\Synchronization\Domain\Enums\SynchronizationStatusEnum;

final class InvalidSynchronizationTransitionException extends DomainException
{
    public function __construct(SynchronizationStatusEnum $currentStatus, SynchronizationStatusEnum $targetStatus)
    {
        parent::__construct(sprintf('Cannot transition sync status from %s to %s.', $currentStatus->value, $targetStatus->value));
    }
}
