<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;

Route::controller(AuthController::class)->prefix("auth")->group(function () {
    Route::post("login", "login");
    Route::post("register", "register");
    Route::get("profile", "profile")->middleware("auth:sanctum");
    Route::post("logout", "logout")->middleware("auth:sanctum");
});
