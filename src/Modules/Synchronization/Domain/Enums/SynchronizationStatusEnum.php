<?php

declare(strict_types=1);

namespace OmniTools\Modules\Synchronization\Domain\Enums;

enum SynchronizationStatusEnum: string
{
    case Pending = 'pending';
    case Running = 'running';
    case Retrying = 'retrying';
    case Succeeded = 'succeeded';
    case Failed = 'failed';
    case ReauthRequired = 'reauth_required';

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
                self::ReauthRequired,
            ], true),

            self::Succeeded, self::Failed, self::ReauthRequired => false,
        };
    }
    public function isTerminal(): bool
    {
        return match ($this) {
            self::Succeeded,
            self::Failed,
            self::ReauthRequired => true,

            default => false,
        };
    }
}
