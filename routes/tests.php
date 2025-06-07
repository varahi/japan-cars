<?php

use Illuminate\Support\Facades\Route;

Route::post('/admin/news/create', [\App\Http\Controllers\Admin\NewsController::class, 'store'])->middleware('auth');
