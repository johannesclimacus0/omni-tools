<?php

declare(strict_types=1);

namespace OmniTools\Shared\Infrastructure\Http\Support;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\Request;
use LogicException;

final class AuthenticatedUserResolver
{
    private function __construct() {}

    public static function requireUser(Request $request): Authenticatable
    {
        $user = $request->user();

        if (! $user instanceof Authenticatable) {
            throw new AuthenticationException;
        }

        return $user;
    }

    public static function requireId(Request $request): int
    {
        $id = self::requireUser($request)->getAuthIdentifier();

        if (! is_int($id) || $id <= 0) {
            throw new LogicException('Invalid authenticated user identifier.');
        }

        return $id;
    }
}
