<?php

declare(strict_types=1);

namespace OmniTools\Modules\BackgroundTasks\Domain\Enums;

enum TaskStatusEnum: string
{
    case Pending = 'pending';
    case Running = 'running';
    case Retrying = 'retrying';
    case Succeeded = 'succeeded';
    case Failed = 'failed';

    public function canTransitionTo(self $target): bool
    {
        return match ($this) {
            self::Pending, self::Retrying => in_array($target, [
                self::Running,
                self::Failed,
            ], true),

            self::Running => in_array($target, [
                self::Succeeded,
                self::Failed,
                self::Retrying,
            ], true),

            self::Succeeded, self::Failed, => false,
        };
    }

    public function isTerminal(): bool
    {
        return match ($this) {
            self::Succeeded, self::Failed, => true,

            default => false,
        };
    }
}
