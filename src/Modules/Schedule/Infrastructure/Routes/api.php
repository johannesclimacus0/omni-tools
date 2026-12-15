<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use OmniTools\Modules\Schedule\Infrastructure\Adapters\In\Http\Controllers\ScheduleController;

Route::get('/', ScheduleController::class);
