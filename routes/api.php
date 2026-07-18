<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\WatchListController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::post('/login', [AuthController::class, 'login']);

// Protected Routes (Requires API Token)
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Watchlist CRUD
    Route::get('/watchlist', [WatchListController::class, 'index']);
    Route::post('/watchlist', [WatchListController::class, 'store']);
    Route::get('/watchlist/{id}', [WatchListController::class, 'show']);
    Route::put('/watchlist/{id}', [WatchListController::class, 'update']);
    Route::delete('/watchlist/{id}', [WatchListController::class, 'destroy']);

    // Filters & Search
    Route::get('/watchlist/year/{year}', [WatchListController::class, 'byYear']);
    Route::get('/watchlist/status/{status}', [WatchListController::class, 'byStatus']);
    Route::get('/watchlist/search', [WatchListController::class, 'search']);

    // Dashboard & Stats
    Route::get('/dashboard/stats', [DashboardController::class, 'stats']);
    Route::get('/dashboard/top-rated', [DashboardController::class, 'topRated']);
    Route::get('/dashboard/ott-stats', [DashboardController::class, 'ottStats']);
    Route::get('/dashboard/monthly-stats', [DashboardController::class, 'monthlyStats']);

    // Export
    Route::get('/export/csv', [WatchListController::class, 'exportCsv']);
    Route::get('/export/json', [WatchListController::class, 'exportJson']);
    Route::get('/export/pdf', [WatchListController::class, 'exportPdf']);
    Route::get('/share/list', [WatchListController::class, 'shareList']);
    Route::post('/share/social', [WatchListController::class, 'shareToSocial']);
});
