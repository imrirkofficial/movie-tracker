<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Http\Controllers\WatchListController;
use App\Http\Controllers\AuthController;

// Public Routes (যে কেউ দেখতে পারবে)
Route::get('/', [WatchListController::class, 'index'])->name('watchlist.index');
Route::get('/dashboard', [WatchListController::class, 'dashboard'])->name('watchlist.dashboard');
Route::get('/export-csv', [WatchListController::class, 'exportCsv'])->name('watchlist.export');

// Auth Routes (লগইনের জন্য)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes (শুধুমাত্র লগইন করা থাকলে অ্যাক্সেস করা যাবে)
Route::middleware('auth')->group(function () {
    Route::get('/create', [WatchListController::class, 'create'])->name('watchlist.create');
    Route::post('/store', [WatchListController::class, 'store'])->name('watchlist.store');
    
    Route::get('/edit/{id}', [WatchListController::class, 'edit'])->name('watchlist.edit');
    Route::post('/update/{id}', [WatchListController::class, 'update'])->name('watchlist.update');
    Route::delete('/delete/{id}', [WatchListController::class, 'destroy'])->name('watchlist.destroy');
    
    Route::get('/tmdb-search', [WatchListController::class, 'searchTmdb'])->name('tmdb.search');
});

// Admin Account তৈরির জন্য টেম্পোরারি রাউট
Route::get('/setup-admin', function() {
    User::updateOrCreate(
        ['email' => 'robin@admin.com'],
        [
            'name' => 'Rabiul Islam Robin',
            'password' => Hash::make('password123')
        ]
    );
    return 'Admin account created successfully! You can now <a href="/login">Login here</a>.';
});