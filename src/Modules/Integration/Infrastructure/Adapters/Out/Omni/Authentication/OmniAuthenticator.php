<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Infrastructure\Adapters\Out\Omni\Authentication;

use GuzzleHttp\Cookie\CookieJar;
use OmniTools\Modules\Integration\Application\DTO\CredentialsDTO;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniAuthenticationException;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniInvalidResponseException;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniRequestException;
use OmniTools\Shared\Infrastructure\Omni\Http\OmniHttpClient;
use OmniTools\Shared\Infrastructure\Omni\Session\OmniSession;

final readonly class OmniAuthenticator
{
    public function __construct(
        private OmniHttpClient $httpClient,
        private CsrfExtractor $csrfExtractor,
    ) {}

    public function authenticate(CredentialsDTO $credentials): OmniSession
    {
        $cookies = new CookieJar;

        $loginPage = $this->httpClient->create($cookies)
            ->get('/login/index');

        if (! $loginPage->successful()) {
            throw new OmniRequestException(
                operation: 'GET /login/index',
                status: $loginPage->status(),
            );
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

        if (! $login->successful()) {
            throw new OmniRequestException(
                operation: 'POST /auth/login',
                status: $login->status(),
            );
        }

        $success = $login->json('success');

        if ($success === false) {
            throw new OmniAuthenticationException('Omni authentication failed.');
        }

        if ($success !== true) {
            throw new OmniInvalidResponseException('Invalid Omni authentication response.');
        }

        $idLocalHash = $login->json('IdLocalHash');

        if (! is_string($idLocalHash) || $idLocalHash === '') {
            throw new OmniInvalidResponseException('IdLocalHash is missing.');
        }

        $dashboard = $this->httpClient->create($cookies)
            ->get('/');

        if (! $dashboard->successful()) {
            throw new OmniRequestException(
                operation: 'GET /',
                status: $dashboard->status(),
            );
        }

        return new OmniSession(
            cookies: $cookies,
            csrf: $this->csrfExtractor->extract($dashboard->body()),
            idLocalHash: $idLocalHash,
        );
    }
}
