<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/auth/register', [\App\Http\Controllers\Api\UserController::class, 'createUser']);
Route::post('/auth/login', [\App\Http\Controllers\Api\UserController::class, 'loginUser']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/posts', [\App\Http\Controllers\PostController::class, 'index']);
    Route::post('/post', [\App\Http\Controllers\PostController::class, 'createPost']);
});
