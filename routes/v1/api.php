<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\Auth\RegisterController;
use App\Http\Controllers\Api\V1\Auth\LoginController;
use App\Http\Controllers\Api\V1\Plans\PlanController;

Route::group(['prefix' => 'v1'], function () {

    Route::group(['prefix' => 'auth', 'middleware' => ['throttle:60,1']], function () {
        Route::post('register', [RegisterController::class, 'register']);
        Route::post('login', [LoginController::class, 'login']);
    });

    Route::group(['prefix' => 'plans'], function () {
        Route::get('/', [PlanController::class, 'index']);
    });
});