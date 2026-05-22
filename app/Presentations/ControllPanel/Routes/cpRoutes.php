<?php

use Illuminate\Support\Facades\Route;

Route::get('/status', function () {
    return 'OK';
});

Route::get('/test', function () {
    dd('test');
});

Route::middleware('auth:sanctum')->group(function () {

});
