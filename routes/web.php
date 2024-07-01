<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/auth/register', [\App\Http\Controllers\Api\UserController::class, 'createUser']);
Route::post('/auth/login', [\App\Http\Controllers\Api\UserController::class, 'loginUser']);
