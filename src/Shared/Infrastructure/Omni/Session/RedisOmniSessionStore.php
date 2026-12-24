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
use OmniTools\Shared\Application\DTO\OmniAccountIdentityDTO;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniSessionBusyException;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniSessionExpiredException;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniSessionStorageException;
use RedisException;

final class RedisOmniSessionStore
{
    private const string KEY_PREFIX = 'omni:session:';

    private const string REFERENCE_PATTERN = '/\A(?:[1-9][0-9]*:[1-9][0-9]*:)?[a-f0-9]{64}\z/';

    private const string LOCK_PREFIX = 'omni:session:lock:';

    public function __construct(
        private readonly OmniAccountOwnership $ownership,
    ) {}

    public function save(OmniSession $session): string
    {
        return $this->store(bin2hex(random_bytes(32)), $session);
    }

    public function captureAuthorizationGeneration(int $userId): string
    {
        $script = <<<'LUA'
            local generation = redis.call('GET', KEYS[1]) or ARGV[1]
            redis.call('SET', KEYS[1], generation, 'EX', ARGV[2])
            return generation
        LUA;

        try {
            $generation = $this->connection()->eval(
                $script,
                1,
                $this->generationKey($userId),
                bin2hex(random_bytes(32)),
                (string) $this->generationTtl(),
            );
        } catch (RedisException $e) {
            throw new OmniSessionStorageException('Failed to begin Omni authorization.', previous: $e);
        }

        if (! is_string($generation) || $generation === '') {
            throw new OmniSessionStorageException('Failed to begin Omni authorization.');
        }

        return $generation;
    }

    public function ensureAuthorizationGeneration(int $userId, string $generation): void
    {
        try {
            $current = $this->connection()->get($this->generationKey($userId));
        } catch (RedisException $e) {
            throw new OmniSessionStorageException('Failed to verify Omni authorization.', previous: $e);
        }

        if ($current !== $generation) {
            throw new OmniSessionBusyException('Omni authorization changed. Retry the connection.');
        }
    }

    public function saveForAccount(int $userId, int $accountId, OmniSession $session, string $generation): string
    {
        $this->ensureOwned($userId, $accountId);
        $reference = $userId.':'.$accountId.':'.bin2hex(random_bytes(32));

        $script = <<<'LUA'
            if redis.call('GET', KEYS[1]) ~= ARGV[1] then
                return 0
            end

            redis.call('SET', KEYS[1], ARGV[2], 'EX', ARGV[3])
            redis.call('SET', KEYS[2], ARGV[4], 'EX', ARGV[5])
            return 1
        LUA;

        try {
            $result = $this->connection()->eval(
                $script,
                2,
                $this->generationKey($userId),
                $this->accountKey($userId, $accountId),
                $generation,
                bin2hex(random_bytes(32)),
                (string) $this->generationTtl(),
                $this->encodeForReference($reference, $session),
                (string) $this->ttl(),
            );
        } catch (RedisException $e) {
            try {
                $this->deleteReference($reference, invalidatePending: false);
            } catch (OmniSessionStorageException $cleanupFailure) {
                report($cleanupFailure);
            }

            throw new OmniSessionStorageException('Failed to publish Omni authorization.', previous: $e);
        }

        return match ($result) {
            1 => $reference,
            0 => throw new OmniSessionBusyException('Omni authorization changed. Retry the connection.'),
            default => throw new OmniSessionStorageException('Failed to publish Omni authorization.'),
        };
    }

    /**
     * @template T
     *
     * @param  callable(OmniSession): T  $operation
     * @return T
     */
    public function withAccountSession(int $userId, int $accountId, callable $operation): mixed
    {
        $reference = $this->findAccountReference($userId, $accountId)
            ?? throw new OmniSessionExpiredException('Omni session expired.');

        return $this->withSession($reference, $operation);
    }

    public function findAccountReference(int $userId, int $accountId): ?string
    {
        $this->ensureOwned($userId, $accountId);

        try {
            $stored = $this->connection()->get($this->accountKey($userId, $accountId));
        } catch (RedisException $e) {
            throw new OmniSessionStorageException('Failed to access Omni session.', previous: $e);
        }

        return $stored === null ? null : $userId.':'.$accountId.':'.substr($stored, 0, 64);
    }

    public function revokeAccount(int $userId, int $accountId): void
    {
        $this->ensureOwned($userId, $accountId);

        $script = <<<'LUA'
            redis.call('SET', KEYS[1], ARGV[1], 'EX', ARGV[2])
            redis.call('DEL', KEYS[2])
            return 1
        LUA;

        try {
            $result = $this->connection()->eval(
                $script,
                2,
                $this->generationKey($userId),
                $this->accountKey($userId, $accountId),
                bin2hex(random_bytes(32)),
                (string) $this->generationTtl(),
            );
        } catch (RedisException $e) {
            throw new OmniSessionStorageException('Failed to revoke Omni authorization.', previous: $e);
        }

        if ($result !== 1) {
            throw new OmniSessionStorageException('Failed to revoke Omni authorization.');
        }
    }

    private function generationKey(int $userId): string
    {
        return 'omni:authorization:generation:'.$userId;
    }

    private function generationTtl(): int
    {
        return max($this->ttl(), 5 * Config::integer('omni.http.timeout'));
    }

    private function accountKey(int $userId, int $accountId): string
    {
        return self::KEY_PREFIX.$userId.':'.$accountId;
    }

    private function store(string $sessionId, OmniSession $session): string
    {
        try {
            $stored = $this->connection()->setex(
                $this->key($sessionId),
                $this->ttl(),
                $this->encodeForReference($sessionId, $session),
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
        if (preg_match(self::REFERENCE_PATTERN, $sessionId) !== 1) {
            throw new OmniSessionExpiredException('Omni session expired.');
        }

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

            $lock = $store->lock(self::LOCK_PREFIX.$this->storageId($sessionId), $lockTtl);

            $lock->block($lockWait);

            try {
                $stored = $this->read($sessionId);

                $session = $this->decodeForReference($sessionId, $stored);

                try {
                    $result = $operation($session);
                } catch (OmniSessionExpiredException $e) {
                    $this->deleteReference($sessionId, invalidatePending: false);

                    throw $e;
                }

                if ($session->account !== null) {
                    $this->ensureOwned($session->account->userId, $session->account->accountId);
                }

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
        if (preg_match(self::REFERENCE_PATTERN, $sessionId) !== 1) {
            return;
        }

        $this->deleteReference($sessionId, invalidatePending: true);
    }

    private function deleteReference(string $sessionId, bool $invalidatePending): void
    {
        try {
            $key = $this->key($sessionId);
            $token = $this->accountToken($sessionId);

            if ($token === '') {
                $this->connection()->del($key);

                return;
            }

            $script = <<<'LUA'
                local current = redis.call('GET', KEYS[1])

                if not current or string.sub(current, 1, 64) ~= ARGV[1] then
                    return 0
                end

                if ARGV[2] == '1' then
                    redis.call('SET', KEYS[2], ARGV[3], 'EX', ARGV[4])
                end

                redis.call('DEL', KEYS[1])
                return 1
            LUA;

            $userId = (int) explode(':', $sessionId, 2)[0];

            $result = $this->connection()->eval(
                $script,
                2,
                $key,
                $this->generationKey($userId),
                $token,
                $invalidatePending ? '1' : '0',
                bin2hex(random_bytes(32)),
                (string) $this->generationTtl(),
            );

            if ($result !== 0 && $result !== 1) {
                throw new OmniSessionStorageException('Failed to delete Omni session.');
            }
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
            $this->encodeForReference($sessionId, $session),
            (string) $this->ttl(),
        );

        match ($result) {
            1 => null,

            0 => throw new OmniSessionExpiredException('Omni session expired.'),

            -1 => throw new OmniSessionBusyException('Omni session has changed.'),

            default => throw new OmniSessionStorageException('Failed to refresh Omni session.'),
        };
    }

    private function ensureOwned(int $userId, int $accountId): void
    {
        if (! $this->ownership->owns($userId, $accountId)) {
            throw new OmniSessionExpiredException('Omni session expired.');
        }
    }

    private function encodeForReference(string $sessionId, OmniSession $session): string
    {
        return $this->accountToken($sessionId).$this->encode($session);
    }

    private function decodeForReference(string $sessionId, string $stored): OmniSession
    {
        $token = $this->accountToken($sessionId);

        if (! str_starts_with($stored, $token)) {
            throw new OmniSessionExpiredException('Omni session expired.');
        }

        $account = null;

        if ($token !== '') {
            $parts = explode(':', $sessionId);
            $account = $this->ownership->findIdentity((int) $parts[0], (int) ($parts[1] ?? 0))
                ?? throw new OmniSessionExpiredException('Omni session expired.');
        }

        return $this->decode(substr($stored, strlen($token)), $account);
    }

    private function accountToken(string $sessionId): string
    {
        $separator = strrpos($sessionId, ':');

        return $separator === false ? '' : substr($sessionId, $separator + 1);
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

    private function decode(string $stored, ?OmniAccountIdentityDTO $account): OmniSession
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
            account: $account,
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
        return self::KEY_PREFIX.$this->storageId($sessionId);
    }

    private function storageId(string $sessionId): string
    {
        $separator = strrpos($sessionId, ':');

        return $separator === false ? $sessionId : substr($sessionId, 0, $separator);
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
