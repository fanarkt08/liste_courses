<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ShoppingListController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:8,1')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login',    [AuthController::class, 'login']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/list', [ShoppingListController::class, 'show']);

    Route::post('/items',          [ItemController::class, 'store']);
    Route::put('/items/{item}',    [ItemController::class, 'update']);
    Route::delete('/items/{item}', [ItemController::class, 'destroy']);
});
