<?php

declare(strict_types=1);

namespace OmniTools\Modules\Homework\Application\DTO;

use OmniTools\Shared\Application\DTO\OmniAccountIdentityDTO;

/** @template T */
final readonly class HomeworkResultDTO
{
    /** @param list<T> $items */
    public function __construct(
        public array $items,
        public ?OmniAccountIdentityDTO $account,
    ) {}
}
