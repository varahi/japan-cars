<?php

use App\Http\Controllers\Admin\CarController;
use App\Http\Controllers\Admin\BookingController;
use Illuminate\Support\Facades\Route;

Route::resource('admin/cars', CarController::class);

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::resource('cars', CarController::class);
});

Route::resource('admin/bookings', BookingController::class);
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::resource('bookings', BookingController::class);
});
