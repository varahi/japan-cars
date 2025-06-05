<?php

use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\PageController;

// Admin LTE
Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->name('admin.dashboard')
    ->middleware('admin');

//// Список пользователей
Route::get('admin/admins', [UserController::class, 'admins'])->name('admin.users.admins');

//
//// Просмотр пользователя
//Route::get('admin/users/{user}', [UserController::class, 'show'])->name('admin.users.show');
//
//// Create user
////Route::get('admin/users/create', [UserController::class, 'create'])->name('admin.users.create');
//
//// Форма редактирования пользователя
//Route::get('admin/users/{user}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
//
//// Обновление пользователя
//Route::put('admin/users/{user}', [UserController::class, 'update'])->name('admin.users.update');
//
//// Delete user
//Route::delete('admin/users/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy');

// Users
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::resource('users', UserController::class);
});

// Pages
Route::resource('admin/pages', PageController::class);
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::resource('pages', PageController::class);
});
