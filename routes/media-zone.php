<?php

use Illuminate\Support\Facades\Route;
use OKamal\LaravelMediaZone\Http\Controllers\MediaZoneController;

Route::prefix(config('media-zone.routes.prefix'))
    ->name(config('media-zone.routes.name'))
    ->middleware(config('media-zone.routes.middleware'))
    ->controller(MediaZoneController::class)
    ->group(function () {
        Route::post('/', 'store')->name('store');
        Route::delete('/{media}', 'destroy')->name('destroy');
    });