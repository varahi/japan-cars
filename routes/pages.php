<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController;

// Front-end pages
Route::resource('pages', IndexController::class)->parameters([
    'pages' => 'slug'
]);
