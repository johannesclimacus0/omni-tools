<?php

namespace OmniTools\Modules\Identity\Infrastructure\Adapters\In\Http\Controllers\Api;

use Illuminate\Http\Request;
use OmniTools\Modules\Identity\Infrastructure\Adapters\In\Http\Resources\UserResource;

class CurrentUserController
{
    /**
     * Return the authenticated user for SPA bootstrap and revalidation.
     */
    public function __invoke(Request $request): UserResource
    {
        return new UserResource($request->user());
    }
}
