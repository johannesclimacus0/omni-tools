<?php

use App\Http\Controllers\Api\CurrentUserController;
use App\Http\Controllers\Api\Settings\PreferencesController;
use App\Http\Controllers\Api\Settings\SecurityController;
use Illuminate\Support\Facades\Route;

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

Route::prefix('omni')->group(static function (): void {
    Route::group([],
        base_path('src/Modules/Integration/Infrastructure/Routes/api.php'),
    );

    Route::middleware('omni.connected')->group(static function (): void {
        Route::prefix('schedule')->group(
            base_path('src/Modules/Schedule/Infrastructure/Routes/api.php'),
        );

        Route::prefix('homeworks')->group(
            base_path('src/Modules/Homework/Infrastructure/Routes/api.php'),
        );

        Route::prefix('workload')->group(
            base_path('src/Modules/Workload/Infrastructure/Routes/api.php'),
        );
    });
});

Route::prefix('payment-rates')->name('payment-rates.')->middleware('auth:sanctum')->group(
    base_path('src/Modules/Workload/Infrastructure/Routes/payment-rates.php'),
);

if (app()->isLocal()) {
    require __DIR__.'/debug.php';
}
