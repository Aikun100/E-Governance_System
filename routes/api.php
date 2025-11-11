<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // E-Governance API Routes
    Route::get('/service-categories', [App\Http\Controllers\Api\ServiceCategoryController::class, 'index']);
    Route::get('/services', [App\Http\Controllers\Api\ServiceController::class, 'index']);
    Route::get('/service-requests', [App\Http\Controllers\Api\ServiceRequestController::class, 'index']);
    Route::post('/service-requests', [App\Http\Controllers\Api\ServiceRequestController::class, 'store']);
    Route::get('/service-requests/{serviceRequest}', [App\Http\Controllers\Api\ServiceRequestController::class, 'show']);
});