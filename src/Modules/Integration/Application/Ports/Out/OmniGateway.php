<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\Ports\Out;

use OmniTools\Modules\Integration\Application\DTO\ConnectionResult;
use OmniTools\Modules\Integration\Application\DTO\Credentials;
use OmniTools\Modules\Integration\Application\DTO\TeacherProfile;

interface OmniGateway
{
    public function connect(Credentials $credentials): ConnectionResult;

    public function getProfile(string $sessionId): TeacherProfile;

    public function disconnect(string $sessionId): void;
}
