<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Infrastructure\Adapters\Out\Omni\Authentication;

use GuzzleHttp\Cookie\CookieJar;
use OmniTools\Modules\Integration\Application\DTO\CredentialsDTO;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniAuthenticationException;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniInvalidResponseException;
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

        $loginPage = $this->httpClient->getHtml($cookies, '/login/index');

        $csrf = $this->csrfExtractor->extract($loginPage);

        $login = $this->httpClient->postWithCsrf(
            cookies: $cookies,
            endpoint: '/auth/login',
            csrf: $csrf,
            data: [
                'LoginForm' => [
                    'id_city' => null,
                    'username' => $credentials->username,
                    'password' => $credentials->password,
                ],
            ],
        );

        $success = $login['success'] ?? null;

        if ($success === false) {
            throw new OmniAuthenticationException('Omni authentication failed.');
        }

        if ($success !== true) {
            throw new OmniInvalidResponseException('Invalid Omni authentication response.');
        }

        $idLocalHash = $login['IdLocalHash'] ?? null;

        if (! is_string($idLocalHash) || $idLocalHash === '') {
            throw new OmniInvalidResponseException('IdLocalHash is missing.');
        }

        $dashboard = $this->httpClient->getHtml($cookies, '/');

        return new OmniSession(
            cookies: $cookies,
            csrf: $this->csrfExtractor->extract($dashboard),
            idLocalHash: $idLocalHash,
        );
    }
}
