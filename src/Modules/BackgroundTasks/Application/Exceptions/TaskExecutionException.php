<?php

declare(strict_types=1);

namespace OmniTools\Modules\BackgroundTasks\Application\Exceptions;

use RuntimeException;
use Throwable;

final class TaskExecutionException extends RuntimeException
{
    public function __construct(
        public readonly string $errorCode,
        public readonly ?int $retryDelaySeconds = null,
        ?Throwable $previous = null,
    ) {
        parent::__construct($errorCode, previous: $previous);
    }
}
