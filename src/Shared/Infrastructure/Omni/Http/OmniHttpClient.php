<?php

declare(strict_types=1);

namespace OmniTools\Shared\Infrastructure\Omni\Http;

use GuzzleHttp\Cookie\CookieJar;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use InvalidArgumentException;
use JsonException;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniInvalidResponseException;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniRequestException;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniSessionExpiredException;
use OmniTools\Shared\Infrastructure\Omni\Session\OmniSession;

final class OmniHttpClient
{
    /** @return PendingRequest<false> */
    private function create(CookieJar $cookies): PendingRequest
    {
        return Http::baseUrl(Config::string('omni.base_url'))
            ->connectTimeout(Config::integer('omni.http.connect_timeout'))
            ->timeout(Config::integer('omni.http.timeout'))
            ->withoutRedirecting()
            ->withOptions(['cookies' => $cookies]);
    }

    /** @return PendingRequest<false> */
    private function authenticated(OmniSession $session, bool $withCsrf = true): PendingRequest
    {
        $request = $this->create($session->cookies)
            ->acceptJson()
            ->withHeader('Id-Local-Hash', $session->idLocalHash);

        if ($withCsrf) {
            $request->withHeader('X-CSRF-Token', $session->csrf);
        }

        return $request;
    }

    public function getHtml(CookieJar $cookies, string $endpoint): string
    {
        return $this->send($this->create($cookies), 'GET', $endpoint)->body();
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<array-key, mixed>
     */
    public function postWithCsrf(CookieJar $cookies, string $endpoint, string $csrf, array $data): array
    {
        $request = $this->create($cookies)
            ->acceptJson()
            ->withHeader('X-CSRF-Token', $csrf);

        return $this->decodeJson(
            $this->send($request, 'POST', $endpoint, [
                'json' => $data,
            ]),
        );
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<array-key, mixed>
     */
    public function post(OmniSession $session, string $endpoint, array $data = []): array
    {
        return $this->decodeJson(
            $this->send(
                $this->authenticated($session),
                'POST',
                $endpoint,
                ['json' => $data],
                authenticated: true,
            ),
        );
    }

    /** @return array<array-key, mixed> */
    public function postEmpty(OmniSession $session, string $endpoint, bool $withCsrf = true): array
    {
        return $this->decodeJson(
            $this->send(
                $this->authenticated($session, $withCsrf),
                'POST',
                $endpoint,
                ['body' => ''],
                authenticated: true,
            ),
        );
    }

    /**
     * @param  PendingRequest<false>  $request
     * @param  array<string, mixed>  $options
     */
    private function send(
        PendingRequest $request,
        string $method,
        string $endpoint,
        array $options = [],
        bool $authenticated = false,
    ): Response {
        if (
            ! str_starts_with($endpoint, '/')
            || str_starts_with($endpoint, '//')
            || preg_match('~\A/[a-zA-Z0-9/_-]*\z~', $endpoint) !== 1
        ) {
            throw new InvalidArgumentException('Invalid Omni endpoint.');
        }

        $operation = $method.' '.$endpoint;

        try {
            $response = $request->send(
                $method,
                $endpoint,
                $options,
            );
        } catch (ConnectionException $exception) {
            throw new OmniRequestException(
                operation: $operation,
                previous: $exception,
            );
        }

        if ($authenticated && (
            $response->status() === 401
            || ($response->redirect() && parse_url($response->header('Location'), PHP_URL_PATH) === '/login/index')
        )) {
            throw new OmniSessionExpiredException('Omni session expired.');
        }

        if (! $response->successful()) {
            throw new OmniRequestException(
                operation: $operation,
                status: $response->status(),
            );
        }

        return $response;
    }

    /** @return array<array-key, mixed> */
    private function decodeJson(Response $response): array
    {
        try {
            $data = json_decode($response->body(), true, flags: JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            throw new OmniInvalidResponseException(
                'Invalid Omni JSON response.',
                previous: $exception,
            );
        }

        if (! is_array($data)) {
            throw new OmniInvalidResponseException('Invalid Omni response structure.');
        }

        return $data;
    }
}
