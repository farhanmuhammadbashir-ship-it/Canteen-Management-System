<?php
// routes/web.php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ItemController;
use App\Http\Controllers\Admin\UserApprovalController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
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
    ->middleware(['auth', 'verified', 'approved']) // Email Verify + Approval enabled
    ->name('home');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'approved']) // Email Verify + Approval enabled
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    // USER PROFILE MANAGEMENT
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ORDERS
    Route::post('/orders', [\App\Http\Controllers\OrderController::class, 'store'])->name('orders.store');
    Route::get('/my-orders', [\App\Http\Controllers\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [\App\Http\Controllers\OrderController::class, 'show'])->name('orders.show');

    // ADMIN PANEL GROUP (AdminMiddleware applies ROLE-BASED LOGIN)
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        // CRUD on Categories
        Route::resource('categories', CategoryController::class);

        // CRUD on Items
        Route::resource('items', ItemController::class);

        // User approval routes (approve/disapprove)
        Route::patch('users/{user}/approve', [UserApprovalController::class, 'approve'])->name('users.approve');
        Route::patch('users/{user}/disapprove', [UserApprovalController::class, 'disapprove'])->name('users.disapprove');

        // AJAX API endpoint for search/filter (MUST be before resource route to avoid conflict)
        Route::get('items/search', [ItemController::class, 'search'])->name('items.search');
    });
});

require __DIR__.'/auth.php'; // THIS SHOULD BE LINE 46 (or around there)
