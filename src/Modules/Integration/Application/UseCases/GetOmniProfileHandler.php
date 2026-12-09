<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\UseCases;

use OmniTools\Modules\Integration\Application\DTO\TeacherProfile;
use OmniTools\Modules\Integration\Application\Ports\In\GetOmniProfile;
use OmniTools\Modules\Integration\Application\Ports\Out\OmniGateway;

class GetOmniProfileHandler implements GetOmniProfile
{
    public function __construct(
        private OmniGateway $gateway,
    ) {}

    public function execute(string $sessionId): TeacherProfile
    {
        return $this->gateway->getProfile($sessionId);
    }
}
