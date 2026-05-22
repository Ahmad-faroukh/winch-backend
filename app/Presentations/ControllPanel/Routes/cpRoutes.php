<?php

use App\Presentations\ControllPanel\Controllers\DriversController;
use App\Presentations\ControllPanel\Controllers\OrdersController;
use App\Presentations\ControllPanel\Middleware\BlockSpamAttacksMiddleware;
use App\Presentations\ControllPanel\Middleware\ThrottleValidRequestsMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('cp/status', function () {
    return 'OK';
});

Route::get('/test', function () {
    dd('test');
});

Route::post('api/cp/orders', [OrdersController::class, 'store'])
    ->middleware([ThrottleValidRequestsMiddleware::class, BlockSpamAttacksMiddleware::class]);

Route::get('api/cp/orders', [OrdersController::class, 'index']);
Route::get('api/cp/drivers-select', [DriversController::class, 'getDriversForSelect']);
Route::post('api/cp/orders/{id}/assign', [OrdersController::class, 'assignOrder']);


//Route::middleware('auth:sanctum')->group(function () {
//
//});
