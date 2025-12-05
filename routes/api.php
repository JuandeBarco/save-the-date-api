<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'test', 'middleware' => ['throttle:10,1']], function () {
    Route::get('/', function () {
        return response()->json(['message' => 'Hello World']);
    });
});

require_once __DIR__ . '/v1/api.php';

