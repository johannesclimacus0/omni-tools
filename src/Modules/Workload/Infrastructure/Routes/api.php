<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\CalculateSalaryController;
use OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\ReportController;

Route::get('/', ReportController::class)
    ->name('workload.index');

Route::post('/salary', CalculateSalaryController::class);
