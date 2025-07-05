<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\NewsRepository;
use App\Services\ImageUploadService;
use App\Services\SeoService;
use App\Services\ValidationService;
use Illuminate\Http\Request;
use App\Models\News;
use App\Models\Category;

class NewsController extends Controller
{
    private const PUBLIC_IMAGE_PATH = 'news';

    public function __construct(
        private SeoService $seoService,
        private ImageUploadService $imageUploadService,
        private readonly NewsRepository $newsRepository,
        private readonly ValidationService $validationService
    ) {
        //$this->middleware('html.minify');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $newsCategoryId = config('categories.news_category_id');
        $news = $this->newsRepository->getAdminNewsByCategoryId($newsCategoryId, '20', 'datetime', 'desc');
        return view('admin.news.index', compact('news'));
    }

    public function articles()
    {
        $articleCategoryId = config('categories.article_category_id');
        $news = $this->newsRepository->getAdminNewsByCategoryId($articleCategoryId, '20', 'created_at', 'desc');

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
        $validated = $this->validationService->transformHiddenField($validated);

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
        $validated = $this->validationService->transformHiddenField($validated);

        if ($request->has('delete_image') && $request->delete_image == '1') {
            if ($news->image) {
                $this->imageUploadService::deleteImage($news->image);
                $news->image = null;
            }
        }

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
            'html' => 'nullable|string',
            'categories' => 'nullable|array',
            'categories.*' => 'exists:categories,id',
            'image' => 'nullable|image|mimes:jpg,png,jpeg,gif|max:2048',
            'position' => 'required|integer',
            'is_hidden' => 'nullable|in:yes,no',
        ];
    }

    private function getValidatedForUpdate(Request $request, News $news): array
    {
        return $request->validate(array_merge(
            $this->getBaseValidationRules(),
            [
                'slug' => 'required|string|max:255|unique:news,slug,' . $news->id,
            ],
            [
                'slug.unique' => 'Этот слаг уже используется. Пожалуйста, выберите другой слаг.',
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
