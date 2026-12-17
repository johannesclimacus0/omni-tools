<?php

declare(strict_types=1);

namespace OmniTools\Shared\Infrastructure\Omni\Session;

use GuzzleHttp\Cookie\CookieJar;
use Illuminate\Contracts\Cache\LockProvider;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Contracts\Encryption\EncryptException;
use Illuminate\Redis\Connections\Connection;
use Illuminate\Redis\Connections\PhpRedisConnection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Redis;
use InvalidArgumentException;
use JsonException;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniSessionBusyException;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniSessionExpiredException;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniSessionStorageException;
use RedisException;

final class RedisOmniSessionStore
{
    private const string KEY_PREFIX = 'omni:session:';

    private const string LOCK_PREFIX = 'omni:session:lock:';

    public function save(OmniSession $session): string
    {
        $sessionId = bin2hex(random_bytes(32));

        try {
            $stored = $this->connection()->setex(
                $this->key($sessionId),
                $this->ttl(),
                $this->encode($session),
            );
        } catch (RedisException $e) {
            throw new OmniSessionStorageException('Failed to store Omni session.', previous: $e);
        }

        if ($stored !== true) {
            throw new OmniSessionStorageException('Failed to store Omni session.');
        }

        return $sessionId;
    }

    /**
     * @template T
     *
     * @param  callable(OmniSession): T  $operation
     * @return T
     */
    public function withSession(string $sessionId, callable $operation): mixed
    {
        $lockTtl = Config::integer('omni.session_lock_ttl');
        $lockWait = Config::integer('omni.session_lock_wait');
        $httpTimeout = Config::integer('omni.http.timeout');

        if ($lockWait < 0 || $httpTimeout <= 0 || $lockTtl <= $httpTimeout) {
            throw new OmniSessionStorageException('Invalid Omni session lock configuration.');
        }

        try {
            $store = Cache::store('redis')->getStore();

            if (! $store instanceof LockProvider) {
                throw new OmniSessionStorageException('Omni session store does not support locking.');
            }

            $lock = $store->lock(self::LOCK_PREFIX.$sessionId, $lockTtl);

            $lock->block($lockWait);

            try {
                $stored = $this->read($sessionId);

                $session = $this->decode($stored);

                $result = $operation($session);

                $this->refresh(
                    $sessionId,
                    $stored,
                    $session,
                );

                return $result;
            } finally {
                $lock->release();
            }
        } catch (LockTimeoutException $e) {
            throw new OmniSessionBusyException('Omni session is busy.', previous: $e);
        } catch (RedisException $e) {
            throw new OmniSessionStorageException('Failed to access Omni session.', previous: $e);
        }
    }

    public function delete(string $sessionId): void
    {
        try {
            $this->connection()->del($this->key($sessionId));
        } catch (RedisException $e) {
            throw new OmniSessionStorageException('Failed to delete Omni session.', previous: $e);
        }
    }

    private function read(string $sessionId): string
    {
        return $this->connection()->get($this->key($sessionId))
            ?? throw new OmniSessionExpiredException('Omni session expired.');
    }

    private function refresh(string $sessionId, string $original, OmniSession $session): void
    {
        $script = <<<'LUA'
            local current = redis.call('GET', KEYS[1])

            if not current then
                return 0
            end

            if current ~= ARGV[1] then
                return -1
            end

            redis.call('SET', KEYS[1], ARGV[2], 'EX', ARGV[3])

            return 1
        LUA;

        $result = $this->connection()->eval(
            $script,
            1,
            $this->key($sessionId),
            $original,
            $this->encode($session),
            (string) $this->ttl(),
        );

        match ($result) {
            1 => null,

            0 => throw new OmniSessionExpiredException('Omni session expired.'),

            -1 => throw new OmniSessionBusyException('Omni session has changed.'),

            default => throw new OmniSessionStorageException('Failed to refresh Omni session.'),
        };
    }

    private function encode(OmniSession $session): string
    {
        try {
            return Crypt::encryptString(
                json_encode([
                    'cookies' => $session->cookies->toArray(),
                    'csrf' => $session->csrf,
                    'idLocalHash' => $session->idLocalHash,
                ], JSON_THROW_ON_ERROR),
            );
        } catch (EncryptException|JsonException $e) {
            throw new OmniSessionStorageException('Failed to encode Omni session.', previous: $e);
        }
    }

    private function decode(string $stored): OmniSession
    {
        try {
            $data = json_decode(
                Crypt::decryptString($stored),
                true,
                flags: JSON_THROW_ON_ERROR,
            );
        } catch (DecryptException|JsonException $e) {
            throw new OmniSessionStorageException('Failed to decode Omni session.', previous: $e);
        }

        if (
            ! is_array($data)
            || ! is_array($data['cookies'] ?? null)
            || ! is_string($data['csrf'] ?? null)
            || trim($data['csrf']) === ''
            || ! is_string($data['idLocalHash'] ?? null)
            || trim($data['idLocalHash']) === ''
        ) {
            throw new OmniSessionStorageException('Invalid Omni session.');
        }

        try {
            $cookies = new CookieJar(false, $data['cookies']);
        } catch (InvalidArgumentException $e) {
            throw new OmniSessionStorageException('Invalid Omni session cookies.', previous: $e);
        }

        return new OmniSession(
            cookies: $cookies,
            csrf: $data['csrf'],
            idLocalHash: $data['idLocalHash'],
        );
    }

    private function connection(): PhpRedisConnection
    {
        return $this->requirePhpRedisConnection(
            Redis::connection(
                Config::string('cache.stores.redis.connection'),
            ),
        );
    }

    private function requirePhpRedisConnection(Connection $connection): PhpRedisConnection
    {
        if (! $connection instanceof PhpRedisConnection) {
            throw new OmniSessionStorageException('Unsupported Omni Redis connection.');
        }

        return $connection;
    }

    private function key(string $sessionId): string
    {
        return self::KEY_PREFIX.$sessionId;
    }

    private function ttl(): int
    {
        $ttl = Config::integer('omni.session_ttl');

        if ($ttl <= 0) {
            throw new OmniSessionStorageException('Invalid Omni session TTL.');
        }

        return $ttl;
    }
}
