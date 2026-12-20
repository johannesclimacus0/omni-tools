<?php

namespace OmniTools\Modules\Identity\Infrastructure\Adapters\In\Http\Controllers\Api\Settings;

use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use OmniTools\Modules\Identity\Infrastructure\Adapters\In\Http\Requests\ProfileDeleteRequest;

class DeleteAccountController
{
    /**
     * Delete the authenticated user's account and invalidate the session.
     */
    public function __invoke(ProfileDeleteRequest $request): Response
    {
        $user = $request->user();

        Auth::guard('web')->logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->noContent();
    }
}
