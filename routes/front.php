<?php

use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Form\ContactController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\MailCheckController;
use App\Http\Controllers\Site\CityController;
use App\Http\Controllers\Site\FaqController;
use App\Http\Controllers\Site\NewsController;
use App\Http\Controllers\Site\PageController;
use App\Http\Controllers\Site\ReviewController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\TicketController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\BookingController;

// Front-end pages
Route::middleware(['set.city'])->group(function () {
    Route::get('/', [IndexController::class, 'index'])->name('site.pages.index');
    Route::get('/pages/{slug}', [PageController::class, 'show'])->name('pages.show');
    Route::get('/pages/{route_name}', [PageController::class, 'show'])->name('pages.show');
    Route::resource('news', NewsController::class)->parameters(['news' => 'slug']);
    Route::resource('reviews', ReviewController::class);
    Route::resource('faqs', FaqController::class);
});

// Contact form
//Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
//Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Feedback form
//Route::get('/feedback-form', [\App\Http\Controllers\Form\FeedbackCallController::class, 'create'])->name('feedback_form.create');
Route::post('/feedback-form', [\App\Http\Controllers\Form\FeedbackCallController::class, 'store'])->name('feedback_form.store');

//Route::get('/calculate-form', [\App\Http\Controllers\Form\CalculateController::class, 'create'])->name('calculate_form.create');
//Route::post('/calculate-form', [\App\Http\Controllers\Form\CalculateController::class, 'store'])->name('calculate_form.store'); // Temporarily turned off
Route::post('/simple-calculate-form', [\App\Http\Controllers\Form\SimpleCalculateController::class, 'store'])->name('simple_calculate_form.store');

//Route::get('/request-form', [\App\Http\Controllers\Form\RequestController::class, 'create'])->name('request_form.create');
Route::post('/request-form', [\App\Http\Controllers\Form\RequestController::class, 'store'])->name('request_form.store');

Route::post('/request-transportation-form', [\App\Http\Controllers\Form\RequestTransportationController::class, 'store'])
    ->name('request_transportation_form.store');

// User tickets
Route::group(['middleware' => ['auth', 'user', 'email.confirmed', 'set.city']], function () {
    Route::get('/tickets', [TicketController::class, 'index'])->name('user.tickets.index');
    Route::get('/tickets/show/{ticket}', [TicketController::class, 'show'])->name('user.tickets.show');
    Route::get('/tickets/edit/{ticket}', [TicketController::class, 'edit'])->name('user.tickets.edit');
    Route::post('/tickets', [TicketController::class, 'store'])->name('user.tickets.store');
    Route::get('/ticket-create', [TicketController::class, 'create'])->name('user.tickets.create');
    Route::post('/tickets/{ticket}/responses', [TicketController::class, 'storeResponse'])->name('user.tickets.responses.store');
});

// Profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'profile'])->name('profile.profile');
    Route::post('/profile/logout', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'logout'])->name('profile.logout');
});

Route::group(['middleware' => ['auth', 'user', 'email.confirmed', 'set.city']], function () {
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/profile/change-password', [ProfileController::class, 'changePassword'])->name('profile.change_password');
    Route::put('/profile/update-password', [ProfileController::class, 'updatePassword'])->name('profile.update_password');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    //Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::put('/profile/upload-agreement', [ProfileController::class, 'uploadAgreement'])->name('profile.upload_agreement');
    Route::put('/profile/upload-receipt', [ProfileController::class, 'uploadReceipt'])->name('profile.upload_receipt');
    Route::get('/profile/booking-detail-{booking}', [BookingController::class, 'show'])->name('profile.booking.show');
    Route::put('/profile/upload-client-data-file/{booking}/{type}', [BookingController::class, 'uploadClientDataFile'])
        ->name('profile.upload_client_data_file');
    Route::post('/booking/update-type', [BookingController::class, 'updateType'])->name('booking.update.type');
    Route::post('/booking/update-glonass', [BookingController::class, 'updateGlonass'])->name('booking.update.glonass');
});

Route::post('/set-city', [CityController::class, 'setCity']);
Route::get('/mail-check', [MailCheckController::class, 'index']);
Route::post('/mail-check', [MailCheckController::class, 'check'])->name('mail.check');
Route::get('/email/verify/{id}/{hash}', [VerifyEmailController::class, '__invoke'])
    ->middleware(['signed'])
    ->name('verification.verify');
