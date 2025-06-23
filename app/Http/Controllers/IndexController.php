<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Review;
use App\Repositories\NewsRepository;
use Carbon\Carbon;

class IndexController extends Controller
{
    public function __construct(
        private readonly NewsRepository $newsRepository,
    ) {
        //$this->middleware('html.minify');
    }

    public function index()
    {
        setlocale(LC_TIME, 'ru_RU.UTF-8');
        Carbon::setLocale('ru');

        $newsCategoryId = config('categories.news_category_id');
        $last_news = $this->newsRepository->getNewsByCategoryId($newsCategoryId, '20', null, 'datetime', 'desc');
        $reviews = Review::where('is_hidden', 0)->orderBy('position')->get();
        $faqs = Faq::where('is_hidden', 0)->orderBy('position')->get();
        return view('site.pages.index', [
            'last_news' => $last_news,
            'reviews' => $reviews,
            'faqs' => $faqs,
            'seoDescription' => env('SEO_DESCRIPTION'),
        ]);
    }

    public function testEnv()
    {
        //dd(getenv());
    }
}
