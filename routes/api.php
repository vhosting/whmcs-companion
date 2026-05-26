<?php

use App\Http\Controllers\Api\RoutesController;
use App\Http\Middleware\CheckApiToken;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => CheckApiToken::class, 'as' => 'api.'], function () {

    Route::get('/user', [RoutesController::class, 'user'])->name('user');
    Route::get('/products/{userid}', [RoutesController::class, 'products'])->name('products');

});
