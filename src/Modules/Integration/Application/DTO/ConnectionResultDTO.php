<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\DTO;

final readonly class ConnectionResultDTO
{
    public function __construct(
        public string $sessionId,
        public TeacherProfileDTO $teacherProfile,
        public ?int $accountId = null,
    ) {}
}
