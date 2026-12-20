<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Controllers\SalaryCalculationController;

Route::controller(SalaryCalculationController::class)->group(static function (): void {
    Route::get('/', 'index')->name('index');
    Route::get('/{id}', 'show')->whereNumber('id')->name('show');
    Route::delete('/{id}', 'destroy')->whereNumber('id')->name('destroy');
});
