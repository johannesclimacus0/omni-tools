<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Application\Exceptions;

use DateTimeImmutable;
use RuntimeException;

final class MissingPaymentRateException extends RuntimeException
{
    public function __construct(
        public readonly DateTimeImmutable $date,
    ) {
        parent::__construct(
            sprintf('No payment rate is available for %s.', $date->format('Y-m-d')),
        );
    }
}
