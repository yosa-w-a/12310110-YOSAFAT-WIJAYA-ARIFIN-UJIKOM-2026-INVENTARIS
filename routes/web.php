<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ItemController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Staff\DashboardController as StaffDashboardController;
use App\Http\Controllers\Staff\ItemController as StaffItemController;
use App\Http\Controllers\Staff\LendingController;
use App\Http\Controllers\Staff\UserController as StaffUserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==========================================
// AREA ADMIN
// ==========================================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    
    Route::get('/dashboard', function() { return view('admin.dashboard'); })->name('dashboard');
    
    // Categories Export (Harus ditaruh SEBELUM resource categories)
    Route::get('categories/export', [CategoryController::class, 'exportExcel'])->name('categories.export');
    Route::resource('categories', CategoryController::class)->except(['show']);
    
    // Fitur Tambahan: Export Excel (Harus ditaruh SEBELUM resource items agar tidak bentrok dengan {item} id)
    Route::get('items/export', [ItemController::class, 'exportExcel'])->name('items.export');
    
    // Items CRUD
    Route::resource('items', ItemController::class)->except(['show']);

    // Users Export
    Route::get('users/export', [UserController::class, 'exportExcel'])->name('users.export');
    
    // Users CRUD
    Route::resource('users', UserController::class);

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/stats', [DashboardController::class, 'getRealtimeStats'])->name('dashboard.stats');
    Route::get('items/{item}/lendings', [ItemController::class, 'lendingDetails'])->name('items.lending_details');
});

// ==========================================
// AREA STAFF
// ==========================================
Route::middleware(['auth', 'role:staff'])->prefix('staff')->name('staff.')->group(function () {
    
    Route::get('/dashboard', [StaffDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/stats', [StaffDashboardController::class, 'stats'])->name('dashboard.stats');
    
    Route::get('/items', [StaffItemController::class, 'index'])->name('items.index');
    
    // Lending Routes
    Route::get('lendings/export', [LendingController::class, 'exportExcel'])->name('lendings.export');
    Route::put('lendings/{lending}/return', [LendingController::class, 'markAsReturned'])->name('lendings.return');
    Route::resource('lendings', LendingController::class)->except(['show', 'edit', 'update']);

    // Route Users (Edit Profil Sendiri)
    Route::get('users/edit', [StaffUserController::class, 'edit'])->name('users.edit');
    Route::put('users/update', [StaffUserController::class, 'update'])->name('users.update');
    Route::get('users/export', [StaffUserController::class, 'export'])->name('users.export');
});
