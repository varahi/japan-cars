<?php

use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\CarController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CityController;
use App\Http\Controllers\Admin\StageListController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\FeedbackController;

// Admin LTE
Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->name('admin.dashboard')
    ->middleware('admin');

// User list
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

// Profile
Route::get('admin/profile', [ProfileController::class, 'edit'])->name('profile.edit');
Route::post('admin/profile', [ProfileController::class, 'update'])->name('profile.update');

// Pages
Route::resource('admin/pages', PageController::class);
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::resource('pages', PageController::class);
});

// News
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    // Standard News
    Route::resource('news', NewsController::class);
    // Add route for /admin/articles
    Route::get('articles', [NewsController::class, 'articles'])->name('articles.index');
});

Route::group(['prefix' => 'admin/categories', 'as' => 'admin.categories.'], function () {
    Route::get('/', [CategoryController::class, 'index'])->name('index');
    Route::get('/create', [CategoryController::class, 'create'])->name('create');
    Route::post('/', [CategoryController::class, 'store'])->name('store');
    Route::get('/{category}/edit', [CategoryController::class, 'edit'])->name('edit');
    Route::put('/{category}', [CategoryController::class, 'update'])->name('update');
    Route::delete('/{category}', [CategoryController::class, 'destroy'])->name('destroy');
});

// Cars
//Route::resource('admin/cars', CarController::class);
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::resource('cars', CarController::class);
});

// Booking
//Route::resource('admin/bookings', BookingController::class);
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::resource('bookings', BookingController::class);
});

// Cities
//Route::resource('admin/cities', CityController::class);
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::resource('cities', CityController::class);
});

// Stage Lists
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::resource('stages-list', StageListController::class);
});

// Contacts
Route::get('/admin/contacts', [ContactController::class, 'index'])->name('admin.contacts.index');
Route::middleware(['auth', 'admin'])->group(function () {
    Route::delete('/admin/contact/delete/{contact}', [ContactController::class, 'destroy'])->name('admin.contacts.destroy');
});

// Feedbacks
Route::get('/admin/callbacks', [FeedbackController::class, 'callbackIndex'])->name('admin.feedbacks.callbacks');
Route::get('/admin/calculates', [FeedbackController::class, 'calculateIndex'])->name('admin.feedbacks.calculates');
Route::get('/admin/requests', [FeedbackController::class, 'requestIndex'])->name('admin.feedbacks.requests');
Route::middleware(['auth', 'admin'])->group(function () {
    Route::delete('/admin/feedbacks/delete/{feedback}', [FeedbackController::class, 'destroy'])->name('admin.feedbacks.destroy');
});

// Reviews
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::resource('reviews', ReviewController::class);
});

// FAQS
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::resource('faqs', FaqController::class);
});
