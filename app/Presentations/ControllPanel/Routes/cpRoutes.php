<?php

use App\Presentations\ControllPanel\Controllers\OrdersController;
use Illuminate\Support\Facades\Route;

Route::get('cp/status', function () {
    return 'OK';
});

Route::get('/test', function () {
    dd('test');
});

Route::post('cp/orders', [OrdersController::class, 'store']);


//Route::middleware('auth:sanctum')->group(function () {
//
//});
