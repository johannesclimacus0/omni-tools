<?php

declare(strict_types=1);

namespace OmniTools\Modules\Synchronization\Domain\Enums;

enum SynchronizationTriggerEnum: string
{
    case Manual = 'manual';
    case Scheduled = 'scheduled';
}
