<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Application\UseCases;

use OmniTools\Modules\Integration\Application\DTO\TeacherProfileDTO;
use OmniTools\Modules\Integration\Application\Ports\In\GetOmniProfile;
use OmniTools\Modules\Integration\Application\Ports\Out\OmniGateway;

final readonly class GetOmniProfileHandler implements GetOmniProfile
{
    public function __construct(
        private OmniGateway $gateway,
    ) {}

    public function execute(string $sessionId): TeacherProfileDTO
    {
        return $this->gateway->getProfile($sessionId);
    }
}
