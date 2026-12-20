<?php

use Illuminate\Support\Facades\Route;

Route::group([], base_path('src/Modules/Identity/Infrastructure/Routes/api.php'));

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

Route::prefix('salary-calculations')->name('salary-calculations.')->middleware('auth:sanctum')->group(
    base_path('src/Modules/Workload/Infrastructure/Routes/salary-calculations.php'),
);

Route::prefix('settings/workload')->name('settings.workload.')->middleware('auth:sanctum')->group(
    base_path('src/Modules/Workload/Infrastructure/Routes/preferences.php'),
);

if (app()->isLocal()) {
    require __DIR__.'/debug.php';
}
