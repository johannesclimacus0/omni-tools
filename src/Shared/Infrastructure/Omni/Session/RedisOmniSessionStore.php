<?php

declare(strict_types=1);

namespace OmniTools\Shared\Infrastructure\Omni\Session;

use GuzzleHttp\Cookie\CookieJar;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Crypt;
use RuntimeException;

final class RedisOmniSessionStore
{
    public function save(OmniSession $session): string
    {
        $sessionId = bin2hex(random_bytes(32));

        $stored = Cache::store('redis')->put(
            'omni:session:'.$sessionId,
            Crypt::encryptString(json_encode([
                'cookies' => $session->cookies->toArray(),
                'csrf' => $session->csrf,
                'idLocalHash' => $session->idLocalHash,
            ], JSON_THROW_ON_ERROR)),
            now()->addSeconds(Config::integer('omni.session_ttl')),
        );

        if (! $stored) {
            throw new RuntimeException('Failed to store Omni session.');
        }

        return $sessionId;
    }

    public function get(string $sessionId): OmniSession
    {
        $stored = Cache::store('redis')->get(
            'omni:session:'.$sessionId,
        );

        if (! is_string($stored)) {
            throw new RuntimeException('Omni session expired.');
        }

        $session = json_decode(
            Crypt::decryptString($stored),
            true,
            512,
            JSON_THROW_ON_ERROR,
        );

        if (
            ! is_array($session)
            || ! is_array($session['cookies'] ?? null)
            || ! is_string($session['csrf'] ?? null)
            || ! is_string($session['idLocalHash'] ?? null)
        ) {
            throw new RuntimeException('Invalid Omni session.');
        }

        return new OmniSession(
            cookies: new CookieJar(false, $session['cookies']),
            csrf: $session['csrf'],
            idLocalHash: $session['idLocalHash'],
        );
    }

    public function delete(string $sessionId): void
    {
        Cache::store('redis')->forget('omni:session:'.$sessionId);
    }
}
