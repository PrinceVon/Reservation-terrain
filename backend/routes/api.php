<?php

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use App\Http\Controllers\TerrainController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/terrains', [TerrainController::class, 'index']);
Route::get('/terrains/{id}', [TerrainController::class, 'show']);
Route::middleware('auth:sanctum')->apiResource('terrains', TerrainController::class)->except(['index', 'show']);
Route::middleware('auth:sanctum')->apiResource('reservations', ReservationController::class);
Route::middleware('auth:sanctum')->apiResource('messages', MessageController::class)->only(['index', 'store']);
Route::middleware('auth:sanctum')->post('/paiements/{reservation}', [PaymentController::class, 'simulate']);
Route::get('/reviews', [ReviewController::class, 'index']);
Route::get('/reviews/{id}', [ReviewController::class, 'show']);
Route::middleware('auth:sanctum')->apiResource('reviews', ReviewController::class)->only(['store', 'update', 'destroy']);
Route::middleware('auth:sanctum')->get('/dashboard/client', [DashboardController::class, 'client']);
Route::middleware('auth:sanctum')->get('/dashboard/admin', [DashboardController::class, 'admin']);
Route::middleware('auth:sanctum')->get('/dashboard/superadmin', [DashboardController::class, 'superadmin']);

Route::middleware('auth:sanctum')->group(function () {
    Route::middleware('superadmin')->group(function () {
        Route::apiResource('admins', \App\Http\Controllers\AdminManagementController::class)->except(['show']);
        Route::apiResource('locations', \App\Http\Controllers\AdminManagementController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::get('/rapports', [\App\Http\Controllers\ReportController::class, 'index']);
    });
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy']);
    Route::patch('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
    Route::post('/profile', [ProfileController::class, 'update']);
    Route::delete('/profile/photo', [ProfileController::class, 'deletePhoto']);
}); 