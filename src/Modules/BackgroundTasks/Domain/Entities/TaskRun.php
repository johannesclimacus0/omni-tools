<?php

declare(strict_types=1);

namespace OmniTools\Modules\BackgroundTasks\Domain\Entities;

use DateTimeImmutable;
use InvalidArgumentException;
use OmniTools\Modules\BackgroundTasks\Domain\Enums\TaskStatusEnum;
use OmniTools\Modules\BackgroundTasks\Domain\Exceptions\InvalidTaskTransitionException;
use OmniTools\Modules\BackgroundTasks\Domain\Exceptions\TaskAttemptsExhaustedException;
use OmniTools\Modules\BackgroundTasks\Domain\ValueObjects\TaskTypeVO;

final class TaskRun
{
    /** @param array<array-key, mixed> $payload */
    public function __construct(
        private readonly ?int $id,
        private readonly DateTimeImmutable $createdAt,
        private readonly TaskTypeVO $type,
        private readonly ?int $userId,
        private readonly array $payload,
        private TaskStatusEnum $status = TaskStatusEnum::Pending,
        private int $attempts = 0,
        private readonly int $maxAttempts = 3,
        private ?DateTimeImmutable $startedAt = null,
        private ?DateTimeImmutable $finishedAt = null,
        private ?DateTimeImmutable $attemptExpiresAt = null,
        private ?DateTimeImmutable $nextAttemptAt = null,
        private ?string $errorCode = null,
        private ?string $errorMessage = null,
    ) {
        $this->ensureValidTimeRange($this->startedAt, $this->finishedAt);
        $this->ensureValidState();
        $this->ensureValidError($this->status, $this->errorCode, $this->errorMessage);
        $this->ensureValidPayload($this->payload);
    }

    public function id(): ?int
    {
        return $this->id;
    }

    public function createdAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function status(): TaskStatusEnum
    {
        return $this->status;
    }

    public function type(): TaskTypeVO
    {
        return $this->type;
    }

    public function userId(): ?int
    {
        return $this->userId;
    }

    /** @return array<array-key, mixed> */
    public function payload(): array
    {
        return $this->payload;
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

    public function attemptExpiresAt(): ?DateTimeImmutable
    {
        return $this->attemptExpiresAt;
    }

    public function nextAttemptAt(): ?DateTimeImmutable
    {
        return $this->nextAttemptAt;
    }

    public function errorCode(): ?string
    {
        return $this->errorCode;
    }

    public function errorMessage(): ?string
    {
        return $this->errorMessage;
    }

    public function hasAttemptsAvailable(): bool
    {
        return $this->attempts < $this->maxAttempts;
    }

    public function isAttemptExpired(DateTimeImmutable $now): bool
    {
        return $this->status === TaskStatusEnum::Running
            && $this->attemptExpiresAt !== null
            && $now >= $this->attemptExpiresAt;
    }

    public function recoverExpiredAttempt(DateTimeImmutable $now): bool
    {
        if (! $this->isAttemptExpired($now)) {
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
        if ($this->status === TaskStatusEnum::Pending) {
            return true;
        }

        if ($this->status === TaskStatusEnum::Retrying) {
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

        if ($this->status === TaskStatusEnum::Retrying && ! $this->canStartAt($now)) {
            throw new InvalidArgumentException('Cannot start before the scheduled retry time.');
        }

        $this->transitionTo(TaskStatusEnum::Running);
        $this->attemptExpiresAt = $attemptExpiresAt;

        $this->attempts++;
        $this->startedAt ??= $now;

        $this->errorCode = null;
        $this->errorMessage = null;
    }

    public function succeed(DateTimeImmutable $now): void
    {
        $this->finishWith(TaskStatusEnum::Succeeded, $now);
    }

    public function fail(DateTimeImmutable $now, string $errorCode, ?string $errorMessage = null): void
    {
        $this->finishWith(TaskStatusEnum::Failed, $now, $errorCode, $errorMessage);
    }

    public function retry(string $errorCode, DateTimeImmutable $nextAttemptAt, ?string $errorMessage = null): void
    {
        $this->ensureAttemptsAvailable();

        $this->ensureValidError(TaskStatusEnum::Retrying, $errorCode, $errorMessage);
        if ($this->startedAt !== null && $nextAttemptAt < $this->startedAt) {
            throw new InvalidArgumentException('Retry time cannot be before the first start.');
        }

        $this->transitionTo(TaskStatusEnum::Retrying);
        $this->nextAttemptAt = $nextAttemptAt;

        $this->errorCode = $errorCode;
        $this->errorMessage = $errorMessage;
    }

    private function finishWith(
        TaskStatusEnum $targetStatus,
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

    private function ensureAttemptsAvailable(): void
    {
        if (! $this->hasAttemptsAvailable()) {
            throw new TaskAttemptsExhaustedException;
        }
    }

    private function transitionTo(TaskStatusEnum $targetStatus): void
    {
        if (! $this->status->canTransitionTo($targetStatus)) {
            throw new InvalidTaskTransitionException($this->status, $targetStatus);
        }

        $this->status = $targetStatus;
        $this->attemptExpiresAt = null;
        $this->nextAttemptAt = null;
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
        if ($this->attemptExpiresAt !== null && $this->startedAt !== null && $this->attemptExpiresAt <= $this->startedAt) {
            throw new InvalidArgumentException('Attempt expiration must be after the start time.');
        }

        if (($this->attempts > 0) !== ($this->startedAt !== null)) {
            throw new InvalidArgumentException('Start time does not match attempts count.');
        }
        if ($this->id !== null && $this->id <= 0) {
            throw new InvalidArgumentException('Id must be a positive integer or null.');
        }

        if ($this->userId !== null && $this->userId <= 0) {
            throw new InvalidArgumentException('User id must be positive.');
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

        if (($this->status === TaskStatusEnum::Running) !== ($this->attemptExpiresAt !== null)) {
            throw new InvalidArgumentException('Attempt expiration does not match task status.');
        }

        if (($this->status === TaskStatusEnum::Retrying) !== ($this->nextAttemptAt !== null)) {
            throw new InvalidArgumentException('Next attempt time must be set exactly when retrying.');
        }

        if ($this->status === TaskStatusEnum::Retrying && $this->attempts >= $this->maxAttempts) {
            throw new InvalidArgumentException('Retrying tasks must have attempts available.');
        }

        if ($this->status->isTerminal() !== ($this->finishedAt !== null)) {
            throw new InvalidArgumentException('Finish time does not match task status.');
        }

        if ($this->status === TaskStatusEnum::Pending && $this->attempts !== 0) {
            throw new InvalidArgumentException('Pending tasks must have no attempts.');
        }

        if ($this->attempts === 0 && ! in_array($this->status, [TaskStatusEnum::Pending, TaskStatusEnum::Failed], true)) {
            throw new InvalidArgumentException('Task status requires at least one attempt.');
        }

        if ($this->nextAttemptAt !== null && $this->startedAt !== null && $this->nextAttemptAt < $this->startedAt) {
            throw new InvalidArgumentException('Retry time cannot be before the first start.');
        }
    }

    private function ensureValidError(TaskStatusEnum $status, ?string $errorCode, ?string $errorMessage): void
    {
        if (in_array($status, [TaskStatusEnum::Retrying, TaskStatusEnum::Failed], true)) {
            if ($errorCode === null || trim($errorCode) === '') {
                throw new InvalidArgumentException('Task error code is required.');
            }

            return;
        }

        if ($errorCode !== null || $errorMessage !== null) {
            throw new InvalidArgumentException('Task status does not allow an error.');
        }
    }

    /** @param array<array-key, mixed> $payload */
    private function ensureValidPayload(array $payload, int $depth = 1): void
    {
        if ($depth > 512) {
            throw new InvalidArgumentException('Task payload exceeds the JSON nesting limit.');
        }

        foreach ($payload as $key => $value) {
            if (is_string($key) && ! mb_check_encoding($key, 'UTF-8')) {
                throw new InvalidArgumentException('Task payload keys must be valid UTF-8.');
            }

            if (is_array($value)) {
                $this->ensureValidPayload($value, $depth + 1);

                continue;
            }

            if ($value === null || is_bool($value) || is_int($value)) {
                continue;
            }

            if (is_float($value) && is_finite($value)) {
                continue;
            }

            if (is_string($value) && mb_check_encoding($value, 'UTF-8')) {
                continue;
            }

            throw new InvalidArgumentException('Task payload contains an unsupported JSON value.');
        }
    }
}
