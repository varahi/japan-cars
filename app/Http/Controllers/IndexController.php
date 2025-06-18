<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Repositories\NewsRepository;
use Illuminate\Database\Eloquent\ModelNotFoundException;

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

    public function show($slug)
    {
        try {
            $page = Page::where('slug', $slug)->firstOrFail();
            return view('site.pages.show', compact('page'));
        } catch (ModelNotFoundException $e) {
            return redirect()->route('pages.index')->with('error', __('locallang.page_not_found'));
        }
    }
}
