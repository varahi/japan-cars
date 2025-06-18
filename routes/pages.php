<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\News\NewsController;
use App\Http\Controllers\Site\PageController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController;

// Front-end pages
//Route::resource('pages', IndexController::class)->parameters([
//    'pages' => 'slug'
//]);

Route::get('/pages/{slug}', [PageController::class, 'show'])->name('pages.show');
Route::get('/pages/{route_name}', [PageController::class, 'show'])->name('pages.show');

// Front-end news
Route::resource('news', NewsController::class)->parameters([
    'news' => 'slug'
]);


// Contact form
Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
