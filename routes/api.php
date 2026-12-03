<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\CategoryController;
use Illuminate\Support\Facades\Route;

Route::controller(AuthController::class)->prefix("auth")->group(function () {
    Route::post("login", "login");
    Route::post("register", "register");
    Route::get("profile", "profile")->middleware("auth:sanctum");
    Route::post("logout", "logout")->middleware("auth:sanctum");
});

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('categories', CategoryController::class)->whereNumber('category');
    Route::apiResource('books', BookController::class)->whereNumber('book');
});
