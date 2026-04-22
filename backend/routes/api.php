<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ItineraryController as AdminItineraryController;
use App\Http\Controllers\Admin\PlaceController as AdminPlaceController;
use App\Http\Controllers\Admin\PlaceImageController as AdminPlaceImageController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Api\ItineraryAiController;
use App\Http\Controllers\Public\PlaceController as PublicPlaceController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\ItineraryController as UserItineraryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/categories', [PublicPlaceController::class, 'categories']);

Route::prefix('destinations')->group(function () {
    Route::get('/', [PublicPlaceController::class, 'index']);
    Route::get('/featured', [PublicPlaceController::class, 'featured']);
    Route::get('/{place:slug}', [PublicPlaceController::class, 'show']);
});

// AI Itinerary — guest access (generate only, never saved to DB)
Route::post('/itinerary/generate', [ItineraryAiController::class, 'generate']);

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/user', fn(Request $request) => $request->user());

    Route::middleware(['verified'])->group(function () {
        // User dashboard
        Route::get('/user/dashboard', [UserDashboardController::class, 'index']);

        // User itineraries (save, view, delete)
        Route::post('/user/itineraries', [UserItineraryController::class, 'store']);
        Route::get('/user/itineraries/{itinerary}', [UserItineraryController::class, 'show']);
        Route::delete('/user/itineraries/{itinerary}', [UserItineraryController::class, 'destroy']);

        // Admin routes
        Route::middleware(['admin'])->group(function () {
            Route::get('/admin/dashboard', [AdminDashboardController::class, 'index']);

            // Category CRUD
            Route::get('/admin/categories', [AdminCategoryController::class, 'index']);
            Route::post('/admin/categories', [AdminCategoryController::class, 'store']);
            Route::put('/admin/categories/{category}', [AdminCategoryController::class, 'update']);
            Route::delete('/admin/categories/{category}', [AdminCategoryController::class, 'destroy']);

            // Place CRUD
            Route::get('/admin/places/categories', [AdminPlaceController::class, 'categories']);
            Route::get('/admin/places', [AdminPlaceController::class, 'index']);
            Route::post('/admin/places', [AdminPlaceController::class, 'store']);
            Route::put('/admin/places/{place}', [AdminPlaceController::class, 'update']);
            Route::delete('/admin/places/{place}', [AdminPlaceController::class, 'destroy']);

            // Place image gallery
            Route::post('/admin/places/{place}/images', [AdminPlaceImageController::class, 'store']);
            Route::patch('/admin/place-images/{image}', [AdminPlaceImageController::class, 'update']);
            Route::delete('/admin/place-images/{image}', [AdminPlaceImageController::class, 'destroy']);

            // Users
            Route::get('/admin/users', [AdminUserController::class, 'index']);
            Route::patch('/admin/users/{user}/toggle-admin', [AdminUserController::class, 'toggleAdmin']);
            Route::delete('/admin/users/{user}', [AdminUserController::class, 'destroy']);

            // Itineraries
            Route::get('/admin/itineraries', [AdminItineraryController::class, 'index']);
            Route::delete('/admin/itineraries/{itinerary}', [AdminItineraryController::class, 'destroy']);
        });
    });
});
