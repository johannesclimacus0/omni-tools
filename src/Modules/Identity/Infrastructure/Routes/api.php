<?php

use Illuminate\Support\Facades\Route;
use OmniTools\Modules\Identity\Infrastructure\Adapters\In\Http\Controllers\Api\CurrentUserController;
use OmniTools\Modules\Identity\Infrastructure\Adapters\In\Http\Controllers\Api\Settings\PreferencesController;
use OmniTools\Modules\Identity\Infrastructure\Adapters\In\Http\Controllers\Api\Settings\SecurityController;

Route::middleware('auth:sanctum')->group(function (): void {
    Route::get('/user', CurrentUserController::class)->name('api.v1.user');

    Route::get('/settings/security', SecurityController::class)
        ->middleware('verified')
        ->name('api.v1.settings.security');

    Route::get('/settings/preferences', [PreferencesController::class, 'show'])
        ->middleware('verified')
        ->name('api.v1.settings.preferences.show');

    Route::put('/settings/preferences', [PreferencesController::class, 'update'])
        ->middleware('verified')
        ->name('api.v1.settings.preferences.update');
});
