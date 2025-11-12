<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ServiceCategoryController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\ServiceRequestController;

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Service Categories
    Route::get('/service-categories', [ServiceCategoryController::class, 'index']);
    
    // Services
    Route::get('/services', [ServiceController::class, 'index']);
    Route::get('/services/{service}', [ServiceController::class, 'show']);
    
    // Service Requests
    Route::get('/service-requests', [ServiceRequestController::class, 'index']);
    Route::post('/service-requests', [ServiceRequestController::class, 'store']);
    Route::get('/service-requests/{serviceRequest}', [ServiceRequestController::class, 'show']);
    Route::put('/service-requests/{serviceRequest}', [ServiceRequestController::class, 'update']);
});

// Public routes (if any)
Route::get('/public/services', [ServiceController::class, 'index']);
Route::get('/public/service-categories', [ServiceCategoryController::class, 'index']);