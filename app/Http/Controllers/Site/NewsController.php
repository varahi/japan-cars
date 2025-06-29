<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Repositories\NewsRepository;
use App\Services\SeoService;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class NewsController extends Controller
{
    public function __construct(
        private readonly NewsRepository $newsRepository,
        private SeoService $seoService,
    ) {
        //$this->middleware('html.minify');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $newsCategoryId = config('categories.news_category_id');
        $newses = $this->newsRepository->getNewsByCategoryId($newsCategoryId, '12', null, 'datetime', 'desc');

        return view('site.news.index', [
            'newses' => $newses,
            'seoDescription' => env('SEO_DESCRIPTION'),
            'seoTitle' => 'Новости' .' - '. env('SEO_TITLE'),
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show($slug)
    {
        try {
            $news = News::where('slug', $slug)->firstOrFail();
            $seoData = $this->seoService->prepareSeoData($news);
            $seoImage = $this->seoService->getAbsoluteImageUrl($news->image);

            return view(
                'site.news.show',
                [
                'news' => $news,
                'seoTitle' => $seoData['title'],
                'seoDescription' => $seoData['description'],
                'seoImage' => $seoImage,
            ]
            );
        } catch (ModelNotFoundException $e) {
            return redirect()->route('site.pages.index')->with('error', __('locallang.page_not_found'));
        }
    }

}
