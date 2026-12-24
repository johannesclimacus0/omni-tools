<?php

declare(strict_types=1);

namespace OmniTools\Modules\Schedule\Application\DTO;

use OmniTools\Shared\Application\DTO\OmniAccountIdentityDTO;

final readonly class ScheduleResultDTO
{
    /** @param list<ScheduleItemDTO> $items */
    public function __construct(
        public array $items,
        public ?OmniAccountIdentityDTO $account,
    ) {}
}
