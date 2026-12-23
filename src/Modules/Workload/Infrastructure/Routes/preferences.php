<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Controllers\WorkloadPreferencesController;

Route::controller(WorkloadPreferencesController::class)->group(static function (): void {
    Route::get('/', 'show')->name('show');
    Route::put('/', 'update')->name('update');
});
