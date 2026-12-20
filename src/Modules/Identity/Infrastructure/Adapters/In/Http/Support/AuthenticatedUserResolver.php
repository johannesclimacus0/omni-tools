<?php

declare(strict_types=1);

namespace OmniTools\Modules\Identity\Infrastructure\Adapters\In\Http\Support;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use OmniTools\Modules\Identity\Infrastructure\Adapters\Out\Persistence\Eloquent\Models\User;

final class AuthenticatedUserResolver
{
    private function __construct() {}

    public static function requireUser(Request $request): User
    {
        $user = $request->user();

        if (! $user instanceof User) {
            throw new AuthenticationException;
        }

        return $user;
    }

    public static function requireId(Request $request): int
    {
        return self::requireUser($request)->id;
    }
}
