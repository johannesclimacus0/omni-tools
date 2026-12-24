<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Infrastructure\Adapters\Out\Omni;

use OmniTools\Modules\Integration\Application\DTO\ConnectionResultDTO;
use OmniTools\Modules\Integration\Application\DTO\CredentialsDTO;
use OmniTools\Modules\Integration\Application\DTO\TeacherProfileDTO;
use OmniTools\Modules\Integration\Application\Ports\Out\OmniAccountRepository;
use OmniTools\Modules\Integration\Application\Ports\Out\OmniGateway;
use OmniTools\Modules\Integration\Infrastructure\Adapters\Out\Omni\Authentication\OmniAuthenticator;
use OmniTools\Modules\Integration\Infrastructure\Adapters\Out\Omni\Mapping\TeacherProfileMapper;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniInvalidResponseException;
use OmniTools\Shared\Infrastructure\Omni\Http\OmniHttpClient;
use OmniTools\Shared\Infrastructure\Omni\Http\OmniResponseMapper;
use OmniTools\Shared\Infrastructure\Omni\Session\OmniSession;
use OmniTools\Shared\Infrastructure\Omni\Session\RedisOmniSessionStore;

final readonly class OmniGatewayAdapter implements OmniGateway
{
    public function __construct(
        private OmniAuthenticator $authenticator,
        private OmniHttpClient $httpClient,
        private TeacherProfileMapper $profileMapper,
        private RedisOmniSessionStore $sessionStore,
        private OmniAccountRepository $accounts,
    ) {}

    public function connect(CredentialsDTO $credentials, ?int $userId = null): ConnectionResultDTO
    {
        $session = $this->authenticator->authenticate($credentials);

        $profile = $this->fetchProfile($session);

        if ($profile->externalId <= 0) {
            throw new OmniInvalidResponseException('Invalid external account identifier.');
        }

        $account = $userId === null ? null : $this->accounts->link($userId, $profile);
        $sessionId = $account === null
            ? $this->sessionStore->save($session)
            : $this->sessionStore->saveForAccount($account->userId, $account->id, $session);

        return new ConnectionResultDTO($sessionId, $profile);
    }

    public function getProfile(string $sessionId): TeacherProfileDTO
    {
        return $this->sessionStore->withSession(
            $sessionId,
            $this->fetchProfile(...),
        );
    }

    public function disconnect(string $sessionId): void
    {
        $this->sessionStore->delete($sessionId);
    }

    private function fetchProfile(OmniSession $session): TeacherProfileDTO
    {
        $endpoint = '/profile/get-profile';

        $data = $this->httpClient->post(
            session: $session,
            endpoint: $endpoint,
        );

        return OmniResponseMapper::map(
            $data['teach_info'] ?? null,
            $this->profileMapper->map(...),
            $endpoint,
        );
    }
}
