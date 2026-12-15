<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\DTO;

final readonly class TeacherProfile
{
    public function __construct(
        public int $externalId,
        public string $fullName,
        public ?string $position,
        public ?string $corporateEmail,
        public ?string $photoUrl,
    ) {}
}
