<?php

declare(strict_types=1);

namespace OmniTools\Modules\Synchronization\Application\UseCases;

use DateTimeImmutable;
use LogicException;
use OmniTools\Modules\Integration\Application\Exceptions\OmniAccountNotFoundException;
use OmniTools\Modules\Integration\Application\Exceptions\OmniSessionStorageUnavailableException;
use OmniTools\Modules\Integration\Application\Ports\In\GetOmniSessionReferenceForSynchronization;
use OmniTools\Modules\Schedule\Application\Ports\In\ImportSchedule;
use OmniTools\Modules\Schedule\Application\Queries\ScheduleQuery;
use OmniTools\Modules\Synchronization\Application\Commands\ExecuteSynchronizationCommand;
use OmniTools\Modules\Synchronization\Application\Ports\In\ExecuteSynchronization;
use OmniTools\Modules\Synchronization\Application\Ports\Out\SynchronizationRunRepository;
use OmniTools\Modules\Synchronization\Domain\ValueObjects\ScheduleParametersVO;

final readonly class ExecuteSynchronizationHandler implements ExecuteSynchronization
{
    private const int ATTEMPT_TIMEOUT_SECONDS = 120;

    private const int SESSION_STORAGE_RETRY_DELAY_SECONDS = 60;

    public function __construct(
        private SynchronizationRunRepository $runRepository,
        private GetOmniSessionReferenceForSynchronization $getSessionReference,
        private ImportSchedule $importSchedule,
    ) {}

    public function execute(ExecuteSynchronizationCommand $command): void
    {
        $now = new DateTimeImmutable();
        $expiresAt = $now->modify('+' . self::ATTEMPT_TIMEOUT_SECONDS . ' seconds');

        $run = $this->runRepository->tryStart($command->runId, $now, $expiresAt);

        if ($run === null) {
            return;
        }

        try {
            $reference = $this->getSessionReference->execute($run->omniAccountId());
        } catch (OmniSessionStorageUnavailableException) {
            $failedAt = new DateTimeImmutable();
            $errorCode = 'omni_session_storage_unavailable';

            if ($run->hasAttemptsAvailable()) {
                $nextAttemptAt = $failedAt->modify('+' . self::SESSION_STORAGE_RETRY_DELAY_SECONDS . ' seconds');
                $run->retry($errorCode, $nextAttemptAt);
            } else {
                $run->fail($failedAt, $errorCode);
            }

            $this->runRepository->save($run);

            return;
        } catch (OmniAccountNotFoundException) {
            if ($this->runRepository->findById($command->runId) === null) {
                return;
            }

            $run->fail(new DateTimeImmutable(), 'omni_account_not_found');
            $this->runRepository->save($run);

            return;
        }

        if ($reference === null) {
            $run->requireReauth(new DateTimeImmutable(), 'omni_session_missing');
            $this->runRepository->save($run);

            return;
        }

        $parameters = $run->parameters();

        if (! ($parameters instanceof ScheduleParametersVO)) {
            throw new LogicException("Unsupported synchronization type: {$run->type()->value}.");
        }

        $this->importSchedule->execute(new ScheduleQuery(
            sessionId: $reference,
            from: $parameters->from,
            to: $parameters->to,
        ));

        $run->succeed(new DateTimeImmutable());
        $this->runRepository->save($run);
    }
}
