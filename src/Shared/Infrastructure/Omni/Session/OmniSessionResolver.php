<?php

declare(strict_types=1);

namespace OmniTools\Shared\Infrastructure\Omni\Session;

use Illuminate\Http\Request;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniConnectionRequiredException;
use OmniTools\Shared\Infrastructure\Omni\Exceptions\OmniSessionRequiredException;

final class OmniSessionResolver
{
    private const string SESSION_KEY = 'omni.session_id';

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

        $sessionId = $request->session()->get(self::SESSION_KEY);

        return is_string($sessionId) && trim($sessionId) !== ''
            ? $sessionId
            : null;
    }

    public static function requireId(Request $request): string
    {
        return self::find($request)
            ?? throw new OmniConnectionRequiredException('Omni connection required.');
    }

    public static function attach(Request $request, string $sessionId): void
    {
        self::ensureAvailable($request);

        $session = $request->session();

        $session->regenerate(true);

        $session->put(self::SESSION_KEY, $sessionId);
    }

    public static function forget(Request $request): void
    {
        if ($request->hasSession()) {
            $request->session()->forget(self::SESSION_KEY);
        }
    }
}
