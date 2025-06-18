<?php

namespace App\Http\Controllers;

use App\Repositories\NewsRepository;

//use App\Models\Post;

class IndexController extends Controller
{
    public function __construct(
        private readonly NewsRepository $newsRepository,
    ) {
        //$this->middleware('html.minify');
    }

    public function index()
    {

        $newsCategoryId = config('categories.news_category_id');
        //$last_news = $this->newsRepository->getNewsByCategoryId($newsCategoryId, '', '3');
        $last_news = $this->newsRepository->getNewsByCategoryId($newsCategoryId, '20', null, 'datetime', 'desc');

        return view('site.pages.index', compact('last_news'));
    }
}
