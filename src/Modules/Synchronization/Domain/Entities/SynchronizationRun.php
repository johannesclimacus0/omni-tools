<?php

declare(strict_types=1);

namespace OmniTools\Modules\Synchronization\Domain\Entities;

use DateTimeImmutable;
use InvalidArgumentException;
use OmniTools\Modules\Synchronization\Domain\Enums\SynchronizationStatusEnum;
use OmniTools\Modules\Synchronization\Domain\Enums\SynchronizationTriggerEnum;
use OmniTools\Modules\Synchronization\Domain\Enums\SynchronizationTypeEnum;
use OmniTools\Modules\Synchronization\Domain\Exceptions\InvalidSynchronizationTransitionException;
use OmniTools\Modules\Synchronization\Domain\Exceptions\SynchronizationAttemptsExhaustedException;
use OmniTools\Modules\Synchronization\Domain\ValueObjects\HomeworkParametersVO;
use OmniTools\Modules\Synchronization\Domain\ValueObjects\ScheduleParametersVO;
use OmniTools\Modules\Synchronization\Domain\ValueObjects\WorkloadParametersVO;

final class SynchronizationRun
{
    public function __construct(
        private readonly ?int $id,
        private readonly int $omniAccountId,
        private readonly SynchronizationTypeEnum $type,
        private readonly SynchronizationTriggerEnum $trigger,
        private readonly DateTimeImmutable $createdAt,
        private SynchronizationStatusEnum $status = SynchronizationStatusEnum::Pending,
        private int $attempts = 0,
        private readonly int $maxAttempts = 3,
        private ?DateTimeImmutable $startedAt = null,
        private ?DateTimeImmutable $finishedAt = null,
        private ?string $errorCode = null,
        private ?string $errorMessage = null,
        private ?DateTimeImmutable $attemptExpiresAt = null,
        private ?DateTimeImmutable $nextAttemptAt = null,
        private readonly ScheduleParametersVO|WorkloadParametersVO|HomeworkParametersVO|null $parameters = null,
    ) {
        if ($this->id !== null && $this->id <= 0) {
            throw new InvalidArgumentException('Id must be a positive integer or null.');
        }

        if ($this->omniAccountId <= 0) {
            throw new InvalidArgumentException('Omni account id must be positive.');
        }

        if ($this->attempts < 0) {
            throw new InvalidArgumentException('Attempts cannot be negative.');
        }

        if ($this->maxAttempts < 1) {
            throw new InvalidArgumentException('Max attempts must be at least 1.');
        }

        if ($this->attempts > $this->maxAttempts) {
            throw new InvalidArgumentException('Attempts cannot exceed max attempts.');
        }

        $this->ensureValidTimeRange($this->startedAt, $this->finishedAt);
        $this->ensureValidState();
        $this->ensureValidError($this->status, $this->errorCode, $this->errorMessage);
        $this->ensureValidParameters();
    }

    public function id(): ?int
    {
        return $this->id;
    }

    public function omniAccountId(): int
    {
        return $this->omniAccountId;
    }

    public function type(): SynchronizationTypeEnum
    {
        return $this->type;
    }

    public function trigger(): SynchronizationTriggerEnum
    {
        return $this->trigger;
    }

    public function createdAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function status(): SynchronizationStatusEnum
    {
        return $this->status;
    }

    public function attempts(): int
    {
        return $this->attempts;
    }

    public function maxAttempts(): int
    {
        return $this->maxAttempts;
    }

    public function startedAt(): ?DateTimeImmutable
    {
        return $this->startedAt;
    }

    public function finishedAt(): ?DateTimeImmutable
    {
        return $this->finishedAt;
    }

    public function errorCode(): ?string
    {
        return $this->errorCode;
    }

    public function errorMessage(): ?string
    {
        return $this->errorMessage;
    }

    public function parameters(): ScheduleParametersVO|WorkloadParametersVO|HomeworkParametersVO|null
    {
        return $this->parameters;
    }

    public function nextAttemptAt(): ?DateTimeImmutable
    {
        return $this->nextAttemptAt;
    }

    public function hasAttemptsAvailable(): bool
    {
        return $this->attempts < $this->maxAttempts;
    }

    public function attemptExpiresAt(): ?DateTimeImmutable
    {
        return $this->attemptExpiresAt;
    }

    public function isAttemptExpired(DateTimeImmutable $now): bool
    {
        return $this->status === SynchronizationStatusEnum::Running
            && $this->attemptExpiresAt !== null
            && $now >= $this->attemptExpiresAt;
    }

    public function recoverExpiredAttempt(DateTimeImmutable $now): bool
    {
        if (!$this->isAttemptExpired($now)) {
            return false;
        }

        if ($this->hasAttemptsAvailable()) {
            $this->retry('attempt_expired', $now);
        } else {
            $this->fail($now, 'attempt_expired');
        }

        return true;
    }

    public function canStartAt(DateTimeImmutable $now): bool
    {
        if ($this->status === SynchronizationStatusEnum::Pending) {
            return true;
        }

        if ($this->status === SynchronizationStatusEnum::Retrying) {
            return $now >= $this->nextAttemptAt;
        }

        return false;
    }

    public function start(DateTimeImmutable $now, DateTimeImmutable $attemptExpiresAt): void
    {
        $this->ensureAttemptsAvailable();
        $this->ensureValidTimeRange($this->startedAt, $now);
        if ($attemptExpiresAt <= $now) {
            throw new InvalidArgumentException('Attempt expiration must be after the start time.');
        }

        if ($this->status === SynchronizationStatusEnum::Retrying && ! $this->canStartAt($now)) {
            throw new InvalidArgumentException('Cannot start before the scheduled retry time.');
        }

        $this->transitionTo(SynchronizationStatusEnum::Running);
        $this->attemptExpiresAt = $attemptExpiresAt;

        $this->attempts++;
        $this->startedAt ??= $now;

        $this->errorCode = null;
        $this->errorMessage = null;
    }

    public function succeed(DateTimeImmutable $now): void
    {
        $this->finishWith(SynchronizationStatusEnum::Succeeded, $now);
    }

    public function fail(DateTimeImmutable $now, string $errorCode, ?string $errorMessage = null): void
    {
        $this->finishWith(SynchronizationStatusEnum::Failed, $now, $errorCode, $errorMessage);
    }

    public function retry(string $errorCode, DateTimeImmutable $nextAttemptAt, ?string $errorMessage = null): void
    {
        $this->ensureAttemptsAvailable();

        $this->ensureValidError(SynchronizationStatusEnum::Retrying, $errorCode, $errorMessage);

        $this->transitionTo(SynchronizationStatusEnum::Retrying);
        $this->nextAttemptAt = $nextAttemptAt;

        $this->errorCode = $errorCode;
        $this->errorMessage = $errorMessage;
    }

    public function requireReauth(DateTimeImmutable $now, string $errorCode, ?string $errorMessage = null): void
    {
        $this->finishWith(SynchronizationStatusEnum::ReauthRequired, $now, $errorCode, $errorMessage);
    }

    private function finishWith(
        SynchronizationStatusEnum $targetStatus,
        DateTimeImmutable $now,
        ?string $errorCode = null,
        ?string $errorMessage = null,
    ): void {
        $this->ensureValidTimeRange($this->startedAt, $now);
        $this->ensureValidError($targetStatus, $errorCode, $errorMessage);

        $this->transitionTo($targetStatus);

        $this->finishedAt = $now;
        $this->errorCode = $errorCode;
        $this->errorMessage = $errorMessage;
    }

    private function transitionTo(SynchronizationStatusEnum $targetStatus): void
    {
        if (!$this->status->canTransitionTo($targetStatus)) {
            throw new InvalidSynchronizationTransitionException($this->status, $targetStatus);
        }

        $this->status = $targetStatus;
        $this->attemptExpiresAt = null;
        $this->nextAttemptAt = null;
    }

    private function ensureAttemptsAvailable(): void
    {
        if (!$this->hasAttemptsAvailable()) {
            throw new SynchronizationAttemptsExhaustedException();
        }
    }

    private function ensureValidTimeRange(?DateTimeImmutable $start, ?DateTimeImmutable $finish): void
    {
        if ($start !== null && $start < $this->createdAt) {
            throw new InvalidArgumentException('Start time cannot be before creation time.');
        }

        if ($finish !== null && $finish < $this->createdAt) {
            throw new InvalidArgumentException('Finish time cannot be before creation time.');
        }

        if ($start !== null && $finish !== null && $finish < $start) {
            throw new InvalidArgumentException('Finish time cannot be before start time.');
        }
    }

    private function ensureValidState(): void
    {
        if (($this->status === SynchronizationStatusEnum::Retrying) !== ($this->nextAttemptAt !== null)) {
            throw new InvalidArgumentException('Next attempt time must be set exactly when retrying.');
        }

        if (($this->status === SynchronizationStatusEnum::Running) !== ($this->attemptExpiresAt !== null)) {
            throw new InvalidArgumentException('Only running synchronizations must have an attempt expiration.');
        }

        if ($this->attemptExpiresAt !== null && $this->startedAt !== null && $this->attemptExpiresAt <= $this->startedAt) {
            throw new InvalidArgumentException('Attempt expiration must be after the start time.');
        }

        if ($this->status->isTerminal() !== ($this->finishedAt !== null)) {
            throw new InvalidArgumentException('Finish time does not match synchronization status.');
        }

        if (($this->attempts > 0) !== ($this->startedAt !== null)) {
            throw new InvalidArgumentException('Start time does not match attempts count.');
        }

        if ($this->status === SynchronizationStatusEnum::Pending && $this->attempts !== 0) {
            throw new InvalidArgumentException('Pending synchronization cannot have attempts.');
        }

        if (
            $this->status !== SynchronizationStatusEnum::Pending
            && $this->status !== SynchronizationStatusEnum::Failed
            && $this->startedAt === null
        ) {
            throw new InvalidArgumentException('Synchronization must have been started.');
        }

        if ($this->status === SynchronizationStatusEnum::Retrying && !$this->hasAttemptsAvailable())
        {
            throw new InvalidArgumentException('Retrying synchronization must have attempts available.');
        }
    }

    private function ensureValidError(SynchronizationStatusEnum $status, ?string $errorCode, ?string $errorMessage): void
    {
        $requiresError = in_array($status, [
            SynchronizationStatusEnum::Failed,
            SynchronizationStatusEnum::Retrying,
            SynchronizationStatusEnum::ReauthRequired,
        ], true);

        if ($requiresError) {
            if ($errorCode === null || trim($errorCode) === '') {
                throw new InvalidArgumentException('Error code is required.');
            }

            return;
        }

        if ($errorCode !== null || $errorMessage !== null) {
            throw new InvalidArgumentException('Synchronization status cannot contain an error.');
        }
    }

    private function ensureValidParameters(): void
    {
        $valid = match ($this->type) {
            SynchronizationTypeEnum::Schedule => $this->parameters instanceof ScheduleParametersVO,
            SynchronizationTypeEnum::Workload => $this->parameters instanceof WorkloadParametersVO,
            SynchronizationTypeEnum::Homework => $this->parameters instanceof HomeworkParametersVO,
            SynchronizationTypeEnum::NewHomeworks => $this->parameters === null,
        };

        if (!$valid) {
            throw new InvalidArgumentException(sprintf('Invalid parameters for synchronization type "%s".', $this->type->value));
        }
    }
}
