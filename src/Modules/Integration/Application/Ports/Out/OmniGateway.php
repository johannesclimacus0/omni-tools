<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\Ports\Out;

use OmniTools\Modules\Integration\Application\DTO\ConnectionResultDTO;
use OmniTools\Modules\Integration\Application\DTO\CredentialsDTO;
use OmniTools\Modules\Integration\Application\DTO\TeacherProfileDTO;

interface OmniGateway
{
    public function connect(CredentialsDTO $credentials, ?int $userId = null): ConnectionResultDTO;

    public function getProfile(string $sessionId): TeacherProfileDTO;

    public function disconnect(string $sessionId): void;
}
