<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\WatchListController;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

// Guest Routes (যারা লগইন করেনি, তারা শুধু এই রাউটগুলোই অ্যাক্সেস করতে পারবে)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

// Protected Routes (লগইন করা ছাড়া এই রাউটগুলোর কোনোটিতেই ঢোকা যাবে না)
Route::middleware('auth')->group(function () {

    // হোমপেজ এবং ড্যাশবোর্ড
    Route::get('/', [WatchListController::class, 'index'])->name('watchlist.index');
    Route::get('/dashboard', [WatchListController::class, 'dashboard'])->name('watchlist.dashboard');

    // মুভি অ্যাড, এডিট, ডিলিট
    Route::get('/create', [WatchListController::class, 'create'])->name('watchlist.create');
    Route::post('/store', [WatchListController::class, 'store'])->name('watchlist.store');
    Route::get('/edit/{id}', [WatchListController::class, 'edit'])->name('watchlist.edit');
    Route::post('/update/{id}', [WatchListController::class, 'update'])->name('watchlist.update');
    Route::delete('/delete/{id}', [WatchListController::class, 'destroy'])->name('watchlist.destroy');

    // API এবং এক্সপোর্ট
    Route::get('/tmdb-search', [WatchListController::class, 'searchTmdb'])->name('tmdb.search');
    Route::get('/export-csv', [WatchListController::class, 'exportCsv'])->name('watchlist.export');
    Route::get('/import-csv', [WatchListController::class, 'showImport'])->name('watchlist.import.show');
    Route::post('/import-csv', [WatchListController::class, 'importCsv'])->name('watchlist.import');
    Route::get('/template-csv', [WatchListController::class, 'downloadTemplate'])->name('watchlist.template');

    // Backup Management
    Route::get('/backup', [WatchListController::class, 'listBackups'])->name('watchlist.backup');
    Route::post('/backup/create', [WatchListController::class, 'backup'])->name('watchlist.backup.create');
    Route::get('/backup/download/{filename}', [WatchListController::class, 'downloadBackup'])->name('watchlist.backup.download');
    Route::post('/backup/delete/{filename}', [WatchListController::class, 'deleteBackup'])->name('watchlist.backup.delete');

    // New Features
    Route::get('/gallery', [WatchListController::class, 'gallery'])->name('watchlist.gallery');
    Route::get('/top-rated', [WatchListController::class, 'topRated'])->name('watchlist.top-rated');
    Route::get('/history', [WatchListController::class, 'watchHistory'])->name('watchlist.history');
    Route::post('/reorder', [WatchListController::class, 'reorder'])->name('watchlist.reorder');

    // PDF & Sharing
    Route::get('/export-pdf', [WatchListController::class, 'exportPdf'])->name('watchlist.pdf');
    Route::get('/share-list', [WatchListController::class, 'shareList'])->name('watchlist.share');
    Route::post('/share-social', [WatchListController::class, 'shareToSocial'])->name('watchlist.share.social');

    // লগআউট
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Admin Account তৈরির জন্য টেম্পোরারি রাউট (কাজ শেষ হলে এটি মুছে ফেলতে পারেন)
Route::get('/setup-admin', function () {
    User::updateOrCreate(
        ['email' => 'robin@admin.com'],
        [
            'name' => 'Rabiul Islam Robin',
            'password' => Hash::make('password123'),
        ]
    );

    return 'Admin account created successfully! You can now <a href="/login">Login here</a>.';
});
