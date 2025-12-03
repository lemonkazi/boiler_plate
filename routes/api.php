<?php

use App\Http\Controllers\API\V1\AuthController;
use App\Http\Controllers\API\V1\ProductController;
use Illuminate\Support\Facades\Route;

/**
 * API Routes (Version 1)
 *
 * SOLID: Single Responsibility Principle (SRP)
 * Routes are organized by version and resource type.
 *
 * API Versioning: All routes are prefixed with /api/v1
 */

// API V1 Routes
Route::prefix('v1')->group(function () {

    // Public Authentication Routes
    Route::post('/register', [AuthController::class, 'register'])
        ->name('api.v1.register');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('api.v1.login');

    // Protected Routes (Require Authentication)
    Route::middleware('auth:api')->group(function () {

        // Authentication
        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('api.v1.logout');

        Route::get('/me', [AuthController::class, 'me'])
            ->name('api.v1.me');

        // Product Routes (All authenticated users can view)
        Route::get('/products', [ProductController::class, 'index'])
            ->name('api.v1.products.index');

        Route::get('/products/{id}', [ProductController::class, 'show'])
            ->name('api.v1.products.show');

        // Product Management Routes (Admin Only)
        // Authorization is handled in the Form Request classes
        Route::post('/products', [ProductController::class, 'store'])
            ->name('api.v1.products.store');

        Route::put('/products/{id}', [ProductController::class, 'update'])
            ->name('api.v1.products.update');

        Route::delete('/products/{id}', [ProductController::class, 'destroy'])
            ->name('api.v1.products.destroy');
    });
});

