<?php

declare(strict_types=1);

namespace OmniTools\Modules\BackgroundTasks\Infrastructure\Adapters\Out\Registry;

use LogicException;
use OmniTools\Modules\BackgroundTasks\Application\Ports\Out\TaskHandler;
use OmniTools\Modules\BackgroundTasks\Application\Ports\Out\TaskHandlerRegistry;
use OmniTools\Modules\BackgroundTasks\Domain\ValueObjects\TaskTypeVO;

final class LaravelTaskHandlerRegistry implements TaskHandlerRegistry
{
    /** @var array<string, TaskHandler> */
    private array $handlers = [];

    /** @param iterable<TaskHandler> $handlers */
    public function __construct(
        iterable $handlers,
    ) {
        foreach ($handlers as $handler) {
            $key = $handler->type()->value;

            if (isset($this->handlers[$key])) {
                throw new LogicException("Duplicate task handler for {$key}.");
            }

            $this->handlers[$key] = $handler;
        }
    }

    public function find(TaskTypeVO $type): ?TaskHandler
    {
        return $this->handlers[$type->value] ?? null;
    }
}
