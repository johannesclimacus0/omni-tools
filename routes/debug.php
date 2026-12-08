<?php

declare(strict_types=1);

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('debug')->group(function (): void {
    Route::get('/session', function (Request $request) {
        abort_unless(app()->isLocal(), 404);

        abort_unless($request->hasSession(), 400);

        return response()->json([
            'token' => $request->session()->token(),
            'session_driver' => config('session.driver'),
            'omni_connected' => $request->session()->has('omni.session_id'),
        ])->header('Cache-Control', 'no-store');
    });
});
