<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\CityController;

// Unit tests
Route::post('/admin/news/create', [NewsController::class, 'store'])->middleware('auth');
Route::post('/admin/cities/create', [CityController::class, 'store'])->middleware('auth');
