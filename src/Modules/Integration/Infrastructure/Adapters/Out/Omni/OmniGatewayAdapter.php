<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Infrastructure\Adapters\Out\Omni;

use OmniTools\Modules\Integration\Application\DTO\ConnectionResultDTO;
use OmniTools\Modules\Integration\Application\DTO\CredentialsDTO;
use OmniTools\Modules\Integration\Application\DTO\TeacherProfileDTO;
use OmniTools\Modules\Integration\Application\Ports\Out\OmniGateway;
use OmniTools\Modules\Integration\Infrastructure\Adapters\Out\Omni\Authentication\OmniAuthenticator;
use OmniTools\Modules\Integration\Infrastructure\Adapters\Out\Omni\Mapping\TeacherProfileMapper;
use OmniTools\Shared\Infrastructure\Omni\Http\OmniHttpClient;
use OmniTools\Shared\Infrastructure\Omni\Session\OmniSession;
use OmniTools\Shared\Infrastructure\Omni\Session\RedisOmniSessionStore;
use RuntimeException;

final readonly class OmniGatewayAdapter implements OmniGateway
{
    public function __construct(
        private OmniAuthenticator $authenticator,
        private OmniHttpClient $httpClient,
        private TeacherProfileMapper $profileMapper,
        private RedisOmniSessionStore $sessionStore,
    ) {}

    public function connect(CredentialsDTO $credentials): ConnectionResultDTO
    {
        $session = $this->authenticator->authenticate($credentials);

        $profile = $this->fetchProfile($session);

        $sessionId = $this->sessionStore->save($session);

        return new ConnectionResultDTO($sessionId, $profile);
    }

    public function getProfile(string $sessionId): TeacherProfileDTO
    {
        $session = $this->sessionStore->get($sessionId);

        return $this->fetchProfile($session);
    }

    public function disconnect(string $sessionId): void
    {
        $this->sessionStore->delete($sessionId);
    }

    private function fetchProfile(OmniSession $session): TeacherProfileDTO
    {
        $response = $this->httpClient->create($session->cookies)
            ->acceptJson()
            ->withHeaders([
                'Id-Local-Hash' => $session->idLocalHash,
                'X-CSRF-Token' => $session->csrf,
            ])
            ->post('/profile/get-profile');

        if (! $response->successful()) {
            throw new RuntimeException('Failed to retrieve profile.');
        }

        return $this->profileMapper->map($response->json('teach_info'));
    }
}
