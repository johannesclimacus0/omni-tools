<?php

declare(strict_types=1);

namespace OmniTools\Modules\Schedule\Infrastructure\Adapters\In\BackgroundTasks;

use DateTimeImmutable;
use InvalidArgumentException;
use OmniTools\Modules\BackgroundTasks\Application\DTO\TaskContextDTO;
use OmniTools\Modules\BackgroundTasks\Application\Exceptions\TaskExecutionException;
use OmniTools\Modules\BackgroundTasks\Application\Ports\Out\TaskHandler;
use OmniTools\Modules\BackgroundTasks\Domain\ValueObjects\TaskTypeVO;
use OmniTools\Modules\Integration\Application\Exceptions\OmniAccountNotFoundException;
use OmniTools\Modules\Integration\Application\Exceptions\OmniSessionStorageUnavailableException;
use OmniTools\Modules\Schedule\Application\Commands\ImportAccountScheduleCommand;
use OmniTools\Modules\Schedule\Application\Exceptions\OmniSessionMissingException;
use OmniTools\Modules\Schedule\Application\Ports\In\ImportAccountSchedule;
use OmniTools\Modules\Schedule\Domain\ValueObjects\ScheduleParametersVO;

final readonly class ImportScheduleTaskHandler implements TaskHandler
{
    public function __construct(private ImportAccountSchedule $importSchedule) {}

    public function type(): TaskTypeVO
    {
        return new TaskTypeVO(ImportAccountScheduleCommand::TASK_TYPE);
    }

    public function handle(TaskContextDTO $context): void
    {
        $accountId = $context->payload['omni_account_id'] ?? null;
        if ($context->userId === null || $context->userId <= 0 || ! is_int($accountId) || $accountId <= 0) {
            throw new TaskExecutionException('invalid_schedule_payload');
        }

        try {
            $parameters = new ScheduleParametersVO(
                $this->date($context->payload['from'] ?? null),
                $this->date($context->payload['to'] ?? null),
            );
        } catch (InvalidArgumentException $e) {
            throw new TaskExecutionException('invalid_schedule_payload', previous: $e);
        }

        try {
            $this->importSchedule->execute(new ImportAccountScheduleCommand($context->userId, $accountId, $parameters));
        } catch (OmniSessionStorageUnavailableException $e) {
            throw new TaskExecutionException('omni_session_storage_unavailable', 60, $e);
        } catch (OmniAccountNotFoundException $e) {
            throw new TaskExecutionException('omni_account_not_found', previous: $e);
        } catch (OmniSessionMissingException $e) {
            throw new TaskExecutionException('omni_session_missing', previous: $e);
        }
    }

    private function date(mixed $value): DateTimeImmutable
    {
        if (! is_string($value) || ! preg_match('/\A[0-9]{4}-[0-9]{2}-[0-9]{2}\z/', $value)) {
            throw new TaskExecutionException('invalid_schedule_payload');
        }

        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        if ($date === false || $date->format('Y-m-d') !== $value) {
            throw new TaskExecutionException('invalid_schedule_payload');
        }

        return $date;
    }
}
