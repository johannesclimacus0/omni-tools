<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\ExportHomeworkController;
use OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\ExportNewHomeworksController;
use OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\GetNewHomeworksController;
use OmniTools\Modules\Homework\Infrastructure\Adapters\In\Http\HomeworkController;

Route::get('/', HomeworkController::class);

Route::post('/export', ExportHomeworkController::class);

Route::prefix('new')->group(static function (): void {
    Route::get('/', GetNewHomeworksController::class);

    Route::post('/export', ExportNewHomeworksController::class);
});
