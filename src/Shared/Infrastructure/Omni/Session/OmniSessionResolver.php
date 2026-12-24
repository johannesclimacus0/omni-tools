<?php

declare(strict_types=1);

namespace OmniTools\Shared\Infrastructure\Omni\Session;

use Illuminate\Http\Request;
use LogicException;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniConnectionRequiredException;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniSessionRequiredException;

final class OmniSessionResolver
{
    private const string SESSION_KEY = 'omni.session_id';

    private const string OWNER_KEY = 'omni.owner_id';

    private const string ACCOUNT_KEY = 'omni.active_account_id';

    private function __construct() {}

    public static function ensureAvailable(Request $request): void
    {
        if (! $request->hasSession()) {
            throw new OmniSessionRequiredException('HTTP session is required.');
        }
    }

    public static function find(Request $request): ?string
    {
        if (! $request->hasSession()) {
            return null;
        }

        $ownerId = self::resolveOwnerId($request);

        $session = $request->session();

        $sessionId = $session->get(self::SESSION_KEY);

        if (! is_string($sessionId) || trim($sessionId) === '') {
            return null;
        }

        if (
            ! $session->exists(self::OWNER_KEY)
            || $session->get(self::OWNER_KEY) !== $ownerId
            || ($ownerId !== null && ! str_starts_with($sessionId, $ownerId.':'))
            || (is_int($session->get(self::ACCOUNT_KEY))
                && ! str_starts_with($sessionId, $ownerId.':'.$session->get(self::ACCOUNT_KEY).':'))
            || ($ownerId === null && self::isAccountReference($sessionId))
        ) {
            self::forget($request);

            return null;
        }

        return $sessionId;
    }

    public static function requireId(Request $request, ?int $ownerId = null): string
    {
        if ($ownerId !== null && self::resolveOwnerId($request) !== $ownerId) {
            throw new OmniConnectionRequiredException('Omni connection required.');
        }

        return self::find($request)
            ?? throw new OmniConnectionRequiredException('Omni connection required.');
    }

    public static function attach(Request $request, ?string $sessionId, ?int $accountId = null): void
    {
        self::ensureAvailable($request);

        $ownerId = self::resolveOwnerId($request);

        if (
            ($ownerId === null && ($accountId !== null || $sessionId === null || self::isAccountReference($sessionId)))
            || ($ownerId !== null && ($accountId === null || $accountId <= 0))
            || ($ownerId !== null && $sessionId !== null && ! str_starts_with($sessionId, $ownerId.':'.$accountId.':'))
        ) {
            throw new LogicException('Invalid Omni browser session context.');
        }

        $session = $request->session();

        $session->regenerate(true);

        $session->put([
            self::SESSION_KEY => $sessionId,
            self::OWNER_KEY => $ownerId,
            self::ACCOUNT_KEY => $accountId,
        ]);
    }

    public static function activeAccountId(Request $request, int $userId): ?int
    {
        if (! $request->hasSession() || self::resolveOwnerId($request) !== $userId) {
            return null;
        }

        $session = $request->session();

        if ($session->get(self::OWNER_KEY) !== $userId) {
            return null;
        }

        $accountId = $session->get(self::ACCOUNT_KEY);

        if (is_int($accountId) && $accountId > 0) {
            return $accountId;
        }

        $reference = self::find($request);

        if ($reference === null) {
            return null;
        }

        $parts = explode(':', $reference);
        $accountId = (int) ($parts[1] ?? 0);

        return $accountId > 0 ? $accountId : null;
    }

    public static function forgetAuthorization(Request $request): void
    {
        if ($request->hasSession()) {
            $request->session()->forget(self::SESSION_KEY);
        }
    }

    public static function detach(Request $request): ?string
    {
        if (! $request->hasSession()) {
            return null;
        }

        $session = $request->session();

        $sessionId = $session->pull(self::SESSION_KEY);

        $session->forget([self::OWNER_KEY, self::ACCOUNT_KEY]);

        return is_string($sessionId) && trim($sessionId) !== ''
            ? $sessionId
            : null;
    }

    public static function forget(Request $request): void
    {
        if ($request->hasSession()) {
            $request->session()->forget([
                self::SESSION_KEY,
                self::OWNER_KEY,
                self::ACCOUNT_KEY,
            ]);
        }
    }

    public static function isAccountReference(string $sessionId): bool
    {
        return str_contains($sessionId, ':');
    }

    public static function resolveOwnerId(Request $request): ?int
    {
        $user = $request->user('web');

        if ($user === null) {
            return null;
        }

        $id = $user->getAuthIdentifier();

        if (! is_int($id) || $id <= 0) {
            throw new LogicException('Invalid authenticated user identifier.');
        }

        return $id;
    }
}
