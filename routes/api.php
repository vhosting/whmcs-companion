<?php

use App\Http\Controllers\Api\RoutesController;
use App\Http\Middleware\CheckApiToken;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => CheckApiToken::class, 'as' => 'api.'], function () {

    Route::get('/client', [RoutesController::class, 'client'])->name('client');
    Route::get('/client/{id}', [RoutesController::class, 'clientById'])->name('client-by-id');
    Route::get('/products/{clientid}', [RoutesController::class, 'products'])->name('products');
    Route::get('/product/{serviceId}', [RoutesController::class, 'product'])->name('product');

});
