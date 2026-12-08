<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\DTO;

final readonly class ConnectionResult
{
    public function __construct(
        public string $sessionId,
        public TeacherProfile $teacherProfile,
    ) {}
}
