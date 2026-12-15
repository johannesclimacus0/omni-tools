<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\ConnectOmniController;
use OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\DisconnectOmniController;
use OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\GetOmniProfileController;

Route::post('/connect', ConnectOmniController::class)
    ->middleware('throttle:10,1');

Route::get('/profile', GetOmniProfileController::class);

Route::post('/disconnect', DisconnectOmniController::class);
