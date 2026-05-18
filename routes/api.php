<?php

use App\Http\Controllers\modules\ClientController;
use App\Http\Controllers\modules\CondominiumController;
use App\Http\Controllers\modules\OrdersController;
use App\Http\Controllers\modules\ProfileController;
use App\Http\Controllers\modules\UserPermissionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\UserController;

Route::prefix('auth')->group(function () {
    Route::post('/register', [UserController::class, 'register']);
    Route::post('/login', [UserController::class, 'login']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [UserController::class, 'show']);
    Route::get('/dashboard', [UserController::class, 'dashboard']);

    Route::post('/trial/start', [UserController::class, 'startTrial']);
    Route::post('/companies/link', [UserController::class, 'linkCompany']);

    Route::apiResource('condominiums', CondominiumController::class)
        ->only(['index', 'store', 'show', 'update', 'destroy']);

    Route::apiResource('clients', ClientController::class)
        ->only(['index', 'store', 'show', 'update', 'destroy']);

    Route::apiResource('orders', OrdersController::class)
        ->only(['index', 'store', 'show', 'update', 'destroy']);

    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);

    Route::delete('/orders/{order}', [OrdersController::class, 'destroy']);
Route::get('/orders/{order}', [OrdersController::class, 'show']);

    Route::prefix('permissions')->group(function () {
        Route::get('/users', [UserPermissionController::class, 'indexUsers']);
        Route::get('/modules', [UserPermissionController::class, 'indexModulesAndPermissions']);
        Route::get('/users/{user}', [UserPermissionController::class, 'getUserPermissions']);
        Route::put('/users/{user}', [UserPermissionController::class, 'updatePermissions']);
    });
});