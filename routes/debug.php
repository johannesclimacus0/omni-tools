<?php

declare(strict_types=1);

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use OmniTools\Shared\Infrastructure\Omni\Session\OmniSessionResolver;

Route::prefix('debug')->group(function (): void {
    Route::get('/session', function (Request $request) {
        abort_unless(app()->isLocal(), 404);

        abort_unless($request->hasSession(), 400);

        return response()->json([
            'token' => $request->session()->token(),
            'session_driver' => config('session.driver'),
            'omni_connected' => OmniSessionResolver::find($request) !== null,
        ])->header('Cache-Control', 'no-store');
    });
});
