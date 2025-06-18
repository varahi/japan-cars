<?php

namespace App\Http\Controllers\News;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Page;
use App\Repositories\NewsRepository;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class NewsController extends Controller
{
    public function __construct(
        private readonly NewsRepository $newsRepository,
    ) {
        //$this->middleware('html.minify');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $newsCategoryId = config('categories.news_category_id');
        $newses = $this->newsRepository->getNewsByCategoryId($newsCategoryId, '24', null, 'datetime', 'desc');
        return view('site.news.index', compact('newses'));
    }

    /**
     * Display the specified resource.
     */
    public function show($slug)
    {
        try {
            $news = News::where('slug', $slug)->firstOrFail();
            return view('site.news.show', compact('news'));
        } catch (ModelNotFoundException $e) {
            return redirect()->route('pages.index')->with('error', __('locallang.page_not_found'));
        }
    }

}
