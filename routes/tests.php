<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\CityController;
use App\Http\Controllers\Admin\StageListController;

// Unit tests
Route::post('/admin/news/create', [NewsController::class, 'store'])->middleware('auth');
Route::post('/admin/cities/create', [CityController::class, 'store'])->middleware('auth');
Route::post('/admin/stages-list/create', [StageListController::class, 'store'])->middleware('auth');
Route::put('/admin/stages-list/{stages_list}', [StageListController::class, 'update'])->middleware('auth');
