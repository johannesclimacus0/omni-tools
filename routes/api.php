<?php

use App\Http\Controllers\Api\CurrentUserController;
use App\Http\Controllers\Api\Settings\PreferencesController;
use App\Http\Controllers\Api\Settings\SecurityController;
use Illuminate\Support\Facades\Route;
use OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\ExportHomeworkController;
use OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\ExportNewHomeworksController;
use OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\GetNewHomeworksController;
use OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\HomeworkController;
use OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\ConnectOmniController;
use OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\DisconnectOmniController;
use OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\GetOmniProfileController;
use OmniTools\Modules\Schedule\Infrastructure\Adapters\In\Http\ScheduleController;
use OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\CalculateSalaryController;
use OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\ReportController;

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

Route::post('/omni/connect', ConnectOmniController::class)
    ->middleware('throttle:10,1');

Route::get('/omni/profile', GetOmniProfileController::class);

Route::post('/omni/disconnect', DisconnectOmniController::class);

Route::get('/omni/schedule', ScheduleController::class);

Route::get('/omni/homeworks', HomeworkController::class);

Route::post('/omni/homeworks/export', ExportHomeworkController::class);

Route::get('/omni/homeworks/new', GetNewHomeworksController::class);

Route::post('/omni/homeworks/new/export', ExportNewHomeworksController::class);

Route::get('/omni/workload', ReportController::class)->name('workload.index');

Route::post('/omni/workload/salary', CalculateSalaryController::class);

if (app()->isLocal()) {
    require __DIR__.'/debug.php';
}
