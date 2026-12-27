<?php

declare(strict_types=1);

namespace OmniTools\Modules\Synchronization\Domain\Enums;

enum SynchronizationTypeEnum: string
{
    case Schedule = 'schedule';
    case Homework = 'homework';
    case NewHomeworks = 'new_homeworks';
    case Workload = 'workload';
}
