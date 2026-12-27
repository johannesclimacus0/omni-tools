<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Infrastructure\Adapters\In\BackgroundTasks;

use InvalidArgumentException;
use OmniTools\Modules\BackgroundTasks\Application\DTO\TaskContextDTO;
use OmniTools\Modules\BackgroundTasks\Application\Exceptions\TaskExecutionException;
use OmniTools\Modules\BackgroundTasks\Application\Ports\Out\TaskHandler;
use OmniTools\Modules\BackgroundTasks\Domain\ValueObjects\TaskTypeVO;
use OmniTools\Modules\Homework\Application\Commands\ImportAccountHomeworkCommand;
use OmniTools\Modules\Homework\Application\Exceptions\OmniSessionMissingException;
use OmniTools\Modules\Homework\Application\Ports\In\ImportAccountHomework;
use OmniTools\Modules\Homework\Domain\ValueObjects\HomeworkParametersVO;
use OmniTools\Modules\Integration\Application\Exceptions\OmniAccountNotFoundException;
use OmniTools\Modules\Integration\Application\Exceptions\OmniSessionStorageUnavailableException;

final readonly class ImportHomeworkTaskHandler implements TaskHandler
{
    public function __construct(private ImportAccountHomework $importHomework) {}

    public function type(): TaskTypeVO
    {
        return new TaskTypeVO(ImportAccountHomeworkCommand::TASK_TYPE);
    }

    public function handle(TaskContextDTO $context): void
    {
        if ($context->userId === null || $context->userId <= 0) {
            throw new TaskExecutionException('invalid_homework_payload');
        }

        $payload = $context->payload;
        foreach (['omni_account_id', 'group_id', 'subject_id', 'limit', 'offset'] as $key) {
            if (! is_int($payload[$key] ?? null)) {
                throw new TaskExecutionException('invalid_homework_payload');
            }
        }

        $accountId = $payload['omni_account_id'];
        if ($accountId <= 0) {
            throw new TaskExecutionException('invalid_homework_payload');
        }

        try {
            $parameters = new HomeworkParametersVO(
                groupId: $payload['group_id'],
                subjectId: $payload['subject_id'],
                limit: $payload['limit'],
                offset: $payload['offset'],
            );
        } catch (InvalidArgumentException $e) {
            throw new TaskExecutionException('invalid_homework_payload', previous: $e);
        }

        try {
            $this->importHomework->execute(new ImportAccountHomeworkCommand($context->userId, $accountId, $parameters));
        } catch (OmniSessionStorageUnavailableException $e) {
            throw new TaskExecutionException('omni_session_storage_unavailable', 60, $e);
        } catch (OmniAccountNotFoundException $e) {
            throw new TaskExecutionException('omni_account_not_found', previous: $e);
        } catch (OmniSessionMissingException $e) {
            throw new TaskExecutionException('omni_session_missing', previous: $e);
        }
    }
}
