<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController;

//use App\Http\Controllers\PageController;
//
//Route::prefix('pages')->name('pages.')->group(function () {
//    // Показать список всех страниц
//    Route::get('/', [PageController::class, 'index'])->name('index');
//
//    // Показать форму создания новой страницы
//    Route::get('/create', [PageController::class, 'create'])->name('create');
//
//    // Сохранить новую страницу
//    Route::post('/', [PageController::class, 'store'])->name('store');
//
//    // Показать конкретную страницу (по slug)
//    Route::get('/{slug}', [PageController::class, 'show'])->name('show');
//
//    // Показать форму редактирования страницы
//    Route::get('/{slug}/edit', [PageController::class, 'edit'])->name('edit');
//
//    // Обновить существующую страницу
//    Route::put('/{slug}', [PageController::class, 'update'])->name('update');
//
//    // Удалить страницу
//    Route::delete('/{slug}', [PageController::class, 'destroy'])->name('destroy');
//});


Route::resource('pages', IndexController::class)->parameters([
    'pages' => 'slug'
]);
