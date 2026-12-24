<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\Controllers\ActiveOmniAccountController;
use OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\Controllers\OmniAccountActivationController;
use OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\Controllers\OmniAccountController;
use OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\Controllers\OmniAccountDisconnectController;
use OmniTools\Modules\Integration\Infrastructure\Adapters\In\Http\Controllers\OmniAccountReconnectController;

Route::get('/', [OmniAccountController::class, 'index'])->name('index');
Route::post('/', [OmniAccountController::class, 'store'])->name('store');
Route::get('/active', ActiveOmniAccountController::class)->name('active');
Route::get('/{id}', [OmniAccountController::class, 'show'])->name('show');
Route::post('/{id}/activate', OmniAccountActivationController::class)->name('activate');
Route::post('/{id}/reconnect', OmniAccountReconnectController::class)
    ->middleware('throttle:10,1')
    ->name('reconnect');
Route::post('/{id}/disconnect', OmniAccountDisconnectController::class)->name('disconnect');
Route::delete('/{id}', [OmniAccountController::class, 'destroy'])->name('destroy');
