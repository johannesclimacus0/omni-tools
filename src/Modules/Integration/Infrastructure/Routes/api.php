<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\Controllers\ConnectOmniController;
use OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\Controllers\DisconnectOmniController;
use OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\Controllers\GetOmniProfileController;

Route::post('/connect', ConnectOmniController::class)
    ->middleware('throttle:10,1')
    ->name('omni.connect');

Route::get('/profile', GetOmniProfileController::class)
    ->middleware('omni.connected');

Route::post('/disconnect', DisconnectOmniController::class);

Route::prefix('accounts')->name('omni.accounts.')->middleware('auth:sanctum')->group(__DIR__.'/accounts.php');
