<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Carbon\Carbon;

class ReviewController extends Controller
{
    public function index()
    {
        setlocale(LC_TIME, 'ru_RU.UTF-8');
        Carbon::setLocale('ru');
        $reviews = Review::where('is_hidden', 0)->orderBy('position')->get();

        return view('site.reviews.index', [
            'reviews' => $reviews,
            'seoDescription' => env('SEO_DESCRIPTION'),
            'seoTitle' => 'Отзывы наших клиентов' .' - '. env('SEO_TITLE'),
        ]);
    }

}
