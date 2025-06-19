<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\Site\NewsController;
use App\Http\Controllers\Site\PageController;
use App\Http\Controllers\Site\ReviewController;
use App\Http\Controllers\Site\FaqController;
use Illuminate\Support\Facades\Route;

// Front-end pages
//Route::resource('pages', IndexController::class)->parameters([
//    'pages' => 'slug'
//]);

Route::get('/pages/{slug}', [PageController::class, 'show'])->name('pages.show');
Route::get('/pages/{route_name}', [PageController::class, 'show'])->name('pages.show');

// Front-end news
Route::resource('news', NewsController::class)->parameters(['news' => 'slug']);

// Front-end reviews
Route::resource('reviews', ReviewController::class);

// Front-end faqs
Route::resource('faqs', FaqController::class);

// Contact form
Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
