<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\DTO;

final readonly class Credentials
{
    public function __construct(
        public string $username,
        public string $password
    ) {}
}
