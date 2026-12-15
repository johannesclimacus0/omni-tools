<?php

declare(strict_types=1);

namespace OmniTools\Shared\Infrastructure\Omni\Exceptions;

use Throwable;

final class OmniRequestException extends OmniException
{
    public function __construct(
        public readonly string $operation,
        public readonly ?int $status = null,
        ?Throwable $previous = null,
    ) {
        parent::__construct(
            sprintf('Omni request failed: %s.', $operation),
            0,
            $previous,
        );
    }
}
