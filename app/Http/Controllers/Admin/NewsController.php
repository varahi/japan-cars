<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Middleware\HtmlMinifyMiddleware;
use App\Repositories\NewsRepository;
use App\Services\ImageUploadService;
use App\Services\SeoService;
use Illuminate\Http\Request;
use App\Models\News;
use App\Models\Category;

class NewsController extends Controller
{
    private const PUBLIC_IMAGE_PATH = 'images';
    private const NEWS_CATEGORY_ID = '1';
    private const ARTICLE_CATEGORY_ID = '2';

    public function __construct(
        private SeoService $seoService,
        private ImageUploadService $imageUploadService,
        private readonly NewsRepository $newsRepository,
    ) {
        $this->middleware('html.minify');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $news = $this->newsRepository->getNewsByCategoryId(self::NEWS_CATEGORY_ID);
        //$news = News::orderBy('datetime', 'desc')->paginate(20);
        return view('admin.news.index', compact('news'));
    }

    public function articles()
    {
        $news = $this->newsRepository->getNewsByCategoryId(self::ARTICLE_CATEGORY_ID);

        return view('admin.news.articles', compact('news'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        $news = new News();
        return view('admin.news.create', compact('categories', 'news'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $this->getValidatedForStore($request);

        // Upload image
        if ($request->hasFile('image')) {
            $validated['image'] = $this->imageUploadService->uploadImage($request, new News(), self::PUBLIC_IMAGE_PATH, 'image');
        }
        $news = News::create($validated);

        // Categories update
        $this->categoriesUpdate($news, $validated);

        // Seo update
        $this->seoService->updateSeo($request, $news);

        return redirect()->route('admin.news.index')->with('success', __('messages.news_created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(News $news)
    {
        return view('admin.news.show', compact('news'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(News $news)
    {
        $categories = Category::all();
        $selectedCategories = $news->categories->pluck('id')->toArray();
        return view('admin.news.edit', compact('news', 'categories', 'selectedCategories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, News $news)
    {
        $validated = $this->getValidatedForUpdate($request, $news);
        if ($request->hasFile('image')) {
            $validated['image'] = $this->imageUploadService->uploadImage($request, $news, self::PUBLIC_IMAGE_PATH, 'image');
        }

        $news->update($validated);

        // Categories update
        $this->categoriesUpdate($news, $validated);

        // Seo update
        $this->seoService->updateSeo($request, $news);

        return redirect()->route('admin.news.index')->with('success', __('messages.news_updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(News $news)
    {
        $news->categories()->detach();
        $news->delete();

        return redirect()->route('admin.news.index')->with('success', __('messages.news_deleted'));
    }

    private function categoriesUpdate(News $news, array $validated)
    {
        if (!empty($validated['categories'])) {
            $news->categories()->sync($validated['categories']);
        } else {
            $news->categories()->detach();
        }
    }

    private function getBaseValidationRules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'teaser' => 'nullable|string',
            'datetime' => 'required|date',
            'author' => 'nullable|string|max:255',
            'author_email' => 'nullable|email|max:255',
            'bodytext' => 'nullable|string',
            'categories' => 'nullable|array',
            'categories.*' => 'exists:categories,id',
            'image' => 'nullable|image|mimes:jpg,png,jpeg,gif|max:2048',
        ];
    }

    private function getValidatedForUpdate(Request $request, News $news): array
    {
        return $request->validate(array_merge(
            $this->getBaseValidationRules(),
            [
                'slug' => 'required|string|unique:news,slug,' . $news->id,
            ]
        ));
    }

    private function getValidatedForStore(Request $request): array
    {
        return $request->validate(array_merge(
            $this->getBaseValidationRules(),
            [
                'slug' => 'required|string|unique:news,slug',
            ]
        ));
    }

}
