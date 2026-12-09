<?php

declare(strict_types=1);

namespace OmniTools\Modules\Integration\Infrastructure\Adapters\Out\Omni;

use GuzzleHttp\Cookie\CookieJar;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use OmniTools\Modules\Integration\Application\DTO\ConnectionResult;
use OmniTools\Modules\Integration\Application\DTO\Credentials;
use OmniTools\Modules\Integration\Application\DTO\TeacherProfile;
use OmniTools\Modules\Integration\Application\Ports\Out\OmniGateway;
use OmniTools\Modules\Integration\Infrastructure\Adapters\Out\Omni\Authentication\CsrfExtractor;
use OmniTools\Modules\Integration\Infrastructure\Adapters\Out\Omni\Mapping\TeacherProfileMapper;
use RuntimeException;

final class OmniGatewayAdapter implements OmniGateway
{
    public function __construct(
        private CsrfExtractor $csrfExtractor,
        private TeacherProfileMapper $profileMapper,
    ) {}

    public function connect(Credentials $credentials): ConnectionResult
    {
        $cookies = new CookieJar;

        $loginPage = $this->client($cookies)
            ->get('/login/index');

        if (! $loginPage->successful()) {
            throw new RuntimeException('Failed to load login page.');
        }

        $csrf = $this->csrfExtractor->extract($loginPage->body());

        $login = $this->client($cookies)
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

        $dashboard = $this->client($cookies)->get('/');

        if (! $dashboard->successful()) {
            throw new RuntimeException('Failed to load dashboard.');
        }

        $csrf = $this->csrfExtractor->extract($dashboard->body());

        $profile = $this->fetchProfile($cookies, $csrf, $idLocalHash);

        $sessionId = bin2hex(random_bytes(32));

        $stored = Cache::store('redis')->put(
            'omni:session:'.$sessionId,
            Crypt::encryptString(json_encode([
                'cookies' => $cookies->toArray(),
                'csrf' => $csrf,
                'idLocalHash' => $idLocalHash,
            ], JSON_THROW_ON_ERROR)),
            now()->addMinutes(30),
        );

        if (! $stored) {
            throw new RuntimeException('Failed to store Omni session.');
        }

        return new ConnectionResult(
            sessionId: $sessionId,
            teacherProfile: $profile,
        );
    }

    public function getProfile(string $sessionId): TeacherProfile
    {
        $stored = Cache::store('redis')->get('omni:session:'.$sessionId);

        if (! is_string($stored)) {
            throw new RuntimeException('Omni session expired.');
        }

        $session = json_decode(
            Crypt::decryptString($stored),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        if (
            ! is_array($session)
            || ! is_array($session['cookies'] ?? null)
            || ! is_string($session['csrf'] ?? null)
            || ! is_string($session['idLocalHash'] ?? null)
        ) {
            throw new RuntimeException('Invalid Omni session.');
        }

        $cookies = new CookieJar(false, $session['cookies']);

        return $this->fetchProfile(
            $cookies,
            $session['csrf'],
            $session['idLocalHash'],
        );
    }

    private function client(CookieJar $cookies): PendingRequest
    {
        return Http::baseUrl('https://omni.top-academy.ru')
            ->connectTimeout(10)
            ->timeout(30)
            ->withoutRedirecting()
            ->withOptions(['cookies' => $cookies]);
    }

    private function fetchProfile(CookieJar $cookies, string $csrf, string $idLocalHash): TeacherProfile
    {
        $response = $this->client($cookies)
            ->acceptJson()
            ->withHeaders([
                'Id-Local-Hash' => $idLocalHash,
                'X-CSRF-Token' => $csrf,
            ])
            ->post('/profile/get-profile');

        if (! $response->successful()) {
            throw new RuntimeException('Failed to retrieve profile.');
        }

        return $this->profileMapper->map($response->json('teach_info'));
    }
}
