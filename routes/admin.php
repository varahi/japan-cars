<?php

use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\CarController;
use App\Http\Controllers\Admin\CarImageController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CityController;
use App\Http\Controllers\Admin\CKEditorController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\FeedbackController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\SlugController;
use App\Http\Controllers\Admin\StageListController;
use App\Http\Controllers\Admin\TicketController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\StageImageController;
use App\Http\Controllers\Admin\FormEmailSettingsController;
use App\Http\Controllers\Admin\SocialSettingsController;

// Admin LTE
Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->name('admin.dashboard')
    ->middleware('admin');

// Site email configuration
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/form-emails', [FormEmailSettingsController::class, 'index'])->name('form-emails.index');
    Route::post('/form-emails', [FormEmailSettingsController::class, 'update'])->name('form-emails.update');
});

// Site WhatsApp configuration
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('/whatsapp', [SocialSettingsController::class, 'editWhatsApp'])->name('settings.whatsapp.edit');
    Route::post('/whatsapp', [SocialSettingsController::class, 'updateWhatsApp'])->name('settings.whatsapp.update');
});

// Users list
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::resource('users', UserController::class);
    Route::get('admins', [UserController::class, 'admins'])->name('admin.users.admins');
});

// Profile
Route::group(['middleware' => ['auth', 'admin']], function () {
    Route::get('admin/profile', [ProfileController::class, 'edit'])->name('admin.profile.edit');
    Route::post('admin/profile', [ProfileController::class, 'update'])->name('admin.profile.update');
});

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

// Categories
Route::group(['prefix' => 'admin/categories', 'as' => 'admin.categories.', 'middleware' => ['auth', 'admin']], function () {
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
Route::group(['middleware' => ['auth', 'admin']], function () {
    Route::get('/admin/callbacks', [FeedbackController::class, 'callbackIndex'])->name('admin.feedbacks.callbacks');
    Route::get('/admin/calculates', [FeedbackController::class, 'calculateIndex'])->name('admin.feedbacks.calculates');
    Route::get('/admin/requests', [FeedbackController::class, 'requestIndex'])
        ->name('admin.feedbacks.requests');
    Route::get('/admin/transportation-requests', [FeedbackController::class, 'requestTransportationIndex'])
        ->name('admin.feedbacks.transportation_requests');

    // Multiple images for cars upload with dropzone
    Route::get('/cars/{car}/images', [CarImageController::class, 'index'])->name('cars.images.index');
    Route::post('/cars/{car}/images', [CarImageController::class, 'store'])->name('cars.images.store');
    Route::delete('/cars/{car}/images/{image}', [CarImageController::class, 'destroy'])
        ->name('cars.images.destroy');

    // Multiple images for stages upload with dropzone
    Route::get('/stages/{stage}/images', [StageImageController::class, 'index'])->name('stages.images.index');
    Route::post('/stages/{stage}/images', [StageImageController::class, 'store'])->name('stages.images.store');
    Route::delete('/stages/{stage}/images/{image}', [StageImageController::class, 'destroy'])
        ->name('stages.images.destroy');
});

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

// Tickets
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::resource('tickets', TicketController::class);
    Route::post('/tickets/{ticket}/responses', [TicketController::class, 'storeResponse'])->name('tickets.responses.store');

    //Route::get('tickets', [TicketController::class, 'index'])->name('admin.tickets.index');
    //Route::get('tickets-closed', [TicketController::class, 'indexClosed'])->name('admin.tickets.indexClosed');
    //Route::get('/admin/tickets', [TicketController::class, 'indexOpen'])->name('tickets.indexOpen');
    //Route::get('/admin/tickets/show/{ticket}', [TicketController::class, 'show'])->name('admin.tickets.show');
});

// Answers
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::resource('answers', \App\Http\Controllers\Admin\AnswerController::class);
});

// Upload image into ckeditor
Route::post('ckeditor/upload', [CkeditorController::class, 'uploadMedia'])->name('ckeditor.upload');
Route::post('pages/check_slug', [SlugController::class, 'checkSlug'])->name('pages.check_slug');

