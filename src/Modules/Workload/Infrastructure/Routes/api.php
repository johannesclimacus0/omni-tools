<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use OmniTools\Modules\Workload\Application\DTO\SavedSalaryCalculationDTO;
use OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Controllers\CalculateAndSaveHistoricalSalaryController;
use OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Controllers\CalculateAndSaveSalaryController;
use OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Controllers\CalculateHistoricalSalaryController;
use OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Controllers\CalculateSalaryController;
use OmniTools\Modules\Workload\Infrastructure\Adapters\In\Http\Controllers\ReportController;

Route::get('/', ReportController::class)
    ->name('workload.index');

Route::post('/salary', CalculateSalaryController::class);

Route::post('/salary/historical', CalculateHistoricalSalaryController::class)
    ->middleware('auth:sanctum')
    ->can('workload.salary.historical')
    ->name('workload.salary.historical');

Route::post('/salary/save', CalculateAndSaveSalaryController::class)
    ->middleware('auth:sanctum')
    ->can('create', SavedSalaryCalculationDTO::class)
    ->name('workload.salary.save');

Route::post('/salary/historical/save', CalculateAndSaveHistoricalSalaryController::class)
    ->middleware('auth:sanctum')
    ->can('workload.salary.historical')
    ->can('create', SavedSalaryCalculationDTO::class)
    ->name('workload.salary.historical.save');
