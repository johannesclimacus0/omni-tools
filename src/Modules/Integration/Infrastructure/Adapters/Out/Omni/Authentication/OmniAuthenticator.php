<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Infrastructure\Adapters\Out\Omni\Authentication;

use GuzzleHttp\Cookie\CookieJar;
use OmniTools\Modules\Integration\Application\DTO\Credentials;
use OmniTools\Modules\Integration\Infrastructure\Adapters\Out\Omni\Http\OmniHttpClient;
use OmniTools\Modules\Integration\Infrastructure\Adapters\Out\Omni\Session\OmniSession;
use RuntimeException;

final readonly class OmniAuthenticator
{
    public function __construct(
        private OmniHttpClient $httpClient,
        private CsrfExtractor $csrfExtractor,
    ) {}

    public function authenticate(Credentials $credentials): OmniSession
    {
        $cookies = new CookieJar;

        $loginPage = $this->httpClient->create($cookies)
            ->get('/login/index');

        if (! $loginPage->successful()) {
            throw new RuntimeException('Failed to load login page.');
        }

        $csrf = $this->csrfExtractor->extract($loginPage->body());

        $login = $this->httpClient->create($cookies)
            ->acceptJson()
            ->withHeader('X-CSRF-Token', $csrf)
            ->post('/auth/login', [
                'LoginForm' => [
                    'id_city' => null,
                    'username' => $credentials->username,
                    'password' => $credentials->password,
                ],
            ]);

        if (! $login->successful() || $login->json('success') !== true) {
            throw new RuntimeException('Omni authentication failed.');
        }

        $idLocalHash = $login->json('IdLocalHash');

        if (! is_string($idLocalHash) || $idLocalHash === '') {
            throw new RuntimeException('IdLocalHash is missing.');
        }

        $dashboard = $this->httpClient->create($cookies)->get('/');

        if (! $dashboard->successful()) {
            throw new RuntimeException('Failed to load dashboard.');
        }

        return new OmniSession(
            cookies: $cookies,
            csrf: $this->csrfExtractor->extract($dashboard->body()),
            idLocalHash: $idLocalHash,
        );
    }
}
