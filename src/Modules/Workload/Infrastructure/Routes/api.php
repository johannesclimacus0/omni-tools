<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Controllers\CalculateSalaryController;
use OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Controllers\ReportController;

Route::get('/', ReportController::class)
    ->name('workload.index');

Route::post('/salary', CalculateSalaryController::class);
