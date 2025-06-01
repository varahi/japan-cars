<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SeoService;
use Illuminate\Http\Request;
use App\Models\News;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    public const PUBLIC_IMAGE_FOLDER = 'public';

    public function __construct(
        private SeoService $seoService,
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $news = News::orderBy('datetime', 'desc')->paginate(10);
        return view('admin.news.index', compact('news'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.news.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:news,slug',
            'teaser' => 'nullable|string',
            'datetime' => 'required|date',
            'author' => 'nullable|string|max:255',
            'author_email' => 'nullable|email|max:255',
            'bodytext' => 'nullable|string',
            'image' => 'nullable|string',
            'categories' => 'nullable|array',
            'categories.*' => 'exists:categories,id'
        ]);

        $news = News::create($validated);

        // Categories update
        $this->categoriesUpdate($news, $validated);

        // Seo update
        $this->seoService->updateSeo($request, $news);

        //        if (!empty($validated['categories'])) {
        //            $news->categories()->sync($validated['categories']);
        //        }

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

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:news,slug,' . $news->id,
            'teaser' => 'nullable|string',
            'datetime' => 'required|date',
            'author' => 'nullable|string|max:255',
            'author_email' => 'nullable|email|max:255',
            'bodytext' => 'nullable|string',
            'categories' => 'nullable|array',
            'categories.*' => 'exists:categories,id',
            'image' => 'nullable|string',
            //'image' => 'nullable|image|mimes:jpg,png,jpeg,gif|max:2048',
        ]);


        if ($request->hasFile('image')) {
            // Remove old avatar
            if ($news->image) {
                Storage::disk('public')->delete($news->image);
            }

            // Upload new avatar
            $path = $request->file('image')->store('images', self::PUBLIC_IMAGE_FOLDER);
            $validated['image'] = $path;
        }

        $news->update($validated);

        // Categories update
        $this->categoriesUpdate($news, $validated);

        // Seo update
        $this->seoService->updateSeo($request, $news);

        return redirect()->route('admin.news.index')->with('success', __('messages.news_updated'));
    }

    private function categoriesUpdate(News $news, array $validated)
    {
        if (!empty($validated['categories'])) {
            $news->categories()->sync($validated['categories']);
        } else {
            $news->categories()->detach();
        }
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
}
