<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\DTO;

final readonly class OmniAccountActivationDTO
{
    public function __construct(
        public OmniAccountDTO $account,
        public ?string $sessionId,
    ) {}
}
