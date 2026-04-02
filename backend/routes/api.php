<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/user', fn(Request $request) => $request->user());

    Route::middleware(['verified'])->group(function () {
        // User dashboard
        Route::get('/user/dashboard', [UserDashboardController::class, 'index']);

        // Admin routes
        Route::middleware(['admin'])->group(function () {
            Route::get('/admin/dashboard', [AdminDashboardController::class, 'index']);

            // Category CRUD
            Route::get('/admin/categories', [AdminCategoryController::class, 'index']);
            Route::post('/admin/categories', [AdminCategoryController::class, 'store']);
            Route::put('/admin/categories/{category}', [AdminCategoryController::class, 'update']);
            Route::delete('/admin/categories/{category}', [AdminCategoryController::class, 'destroy']);
        });
    });
});
