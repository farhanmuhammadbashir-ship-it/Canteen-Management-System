<?php
// routes/web.php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ItemController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

// DEFAULT DASHBOARD (FOR ALL AUTHENTICATED USERS)
Route::get('/home', [HomeController::class, 'index'])
    ->middleware(['auth', 'verified']) // Email Verify enabled
    ->name('home');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified']) // Email Verify enabled
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    // USER PROFILE MANAGEMENT
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ADMIN PANEL GROUP (AdminMiddleware applies ROLE-BASED LOGIN)
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', function () { return view('admin.dashboard'); })->name('dashboard');

        // CRUD on Categories
        Route::resource('categories', CategoryController::class);

        // CRUD on Items
        Route::resource('items', ItemController::class);

        // AJAX API endpoint for search/filter (MUST be before resource route to avoid conflict)
        Route::get('items/search', [ItemController::class, 'search'])->name('items.search');
    });
});

require __DIR__.'/auth.php'; // THIS SHOULD BE LINE 46 (or around there)