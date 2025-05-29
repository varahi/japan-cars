<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

// Admin LTE
Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->name('admin.dashboard')
    ->middleware('admin');

// Список пользователей
Route::get('admin/users', [UserController::class, 'index'])->name('admin.users.index');

// Просмотр пользователя
Route::get('admin/users/{user}', [UserController::class, 'show'])->name('admin.users.show');

// Форма редактирования пользователя
Route::get('admin/users/{user}/edit', [UserController::class, 'edit'])->name('admin.users.edit');

// Обновление пользователя
Route::put('admin/users/{user}', [UserController::class, 'update'])->name('admin.users.update');

// Delete user
Route::delete('admin/users/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy');

