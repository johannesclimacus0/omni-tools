<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\Ports\In;

use OmniTools\Modules\Integration\Application\DTO\TeacherProfileDTO;

interface GetOmniProfile
{
    public function execute(string $sessionId): TeacherProfileDTO;
}
