<?php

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

Route::post('cp/orders', [OrdersController::class, 'store'])
    ->middleware([ThrottleValidRequestsMiddleware::class, BlockSpamAttacksMiddleware::class]);


//Route::middleware('auth:sanctum')->group(function () {
//
//});
