<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\NewsController;
use Illuminate\Support\Facades\Route;

// Example routing Html minifyer for news
//Route::middleware(['html.minify'])->group(function () {
//    Route::get('/admin/news', [NewsController::class, 'index']);
//    Route::get('/admin/articles', [NewsController::class, 'articles']);
//});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    // Standard News
    Route::resource('news', NewsController::class);
    // Add route for /admin/articles
    Route::get('articles', [NewsController::class, 'articles'])->name('articles.index');
});


Route::group(['prefix' => 'admin/categories', 'as' => 'admin.categories.'], function() {
    Route::get('/', [CategoryController::class, 'index'])->name('index');
    Route::get('/create', [CategoryController::class, 'create'])->name('create');
    Route::post('/', [CategoryController::class, 'store'])->name('store');
    Route::get('/{category}/edit', [CategoryController::class, 'edit'])->name('edit');
    Route::put('/{category}', [CategoryController::class, 'update'])->name('update');
    Route::delete('/{category}', [CategoryController::class, 'destroy'])->name('destroy');
});
