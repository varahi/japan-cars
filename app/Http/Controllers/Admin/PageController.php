<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Repositories\NewsRepository;
use App\Services\ImageUploadService;
use App\Services\SeoService;
use App\Services\StandardSortingService;
use App\Services\ValidationService;
use Illuminate\Http\Request;

class PageController extends Controller
{
    private const PUBLIC_IMAGE_PATH = 'site';

    public function __construct(
        private SeoService $seoService,
        private ImageUploadService $imageUploadService,
        private readonly StandardSortingService $sortingService,
        private readonly ValidationService $validationService
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $sort = $request->input('sort', 'id'); // Default sorting is by position
        $direction = $request->input('direction', 'desc');

        // Get basic query
        $query = Page::query();
        $sortedQuery = $this->sortingService->sort($query, $sort, $direction);
        $pages = $sortedQuery->paginate(20);

        return view('admin.pages.index', compact('pages'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $page = new Page();
        return view('admin.pages.create', compact('page'));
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
            $validated['image'] = $this->imageUploadService->uploadImage($request, new Page(), self::PUBLIC_IMAGE_PATH, 'image');
        }
        $page = Page::create($validated);

        // Seo update
        $this->seoService->updateSeo($request, $page);

        return redirect()->route('admin.pages.index')->with('success', __('messages.created_successfully'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Page $page)
    {
        return view('admin.pages.show', compact('page'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Page $page)
    {
        return view('admin.pages.edit', compact('page'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Page $page)
    {
        $validated = $this->getValidatedForUpdate($request, $page);
        $validated = $this->validationService->transformHiddenField($validated);

        if ($request->has('delete_image') && $request->delete_image == '1') {
            if ($page->image) {
                $this->imageUploadService::deleteImage($page->image);
                $page->image = null;
            }
        }

        if ($request->hasFile('image')) {
            $validated['image'] = $this->imageUploadService->uploadImage($request, $page, self::PUBLIC_IMAGE_PATH, 'image');
        }
        $page->update($validated);

        // Seo update
        $this->seoService->updateSeo($request, $page);

        return redirect()->route('admin.pages.index')->with('success', __('messages.updated_successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Page $page)
    {
        $page->categories()->detach();
        $page->delete();

        return redirect()->route('admin.pages.index')->with('success', __('messages.deleted_successfully'));
    }

    private function getBaseValidationRules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'nav_title' => 'nullable|string|max:255',
            'route_name' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'canonical_link' => 'nullable|string|max:255',
            'teaser' => 'nullable|string',
            'datetime' => 'nullable|date',
            'author' => 'nullable|string|max:255',
            'author_email' => 'nullable|email|max:255',
            'bodytext' => 'nullable|string',
            'html' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,png,jpeg,gif|max:2048',
            'position' => 'required|integer',
            'is_hidden' => 'nullable|in:yes,no',
        ];
    }

    private function getValidatedForUpdate(Request $request, Page $page): array
    {
        return $request->validate(array_merge(
            $this->getBaseValidationRules(),
            [
                'slug' => 'required|string|unique:pages,slug,' . $page->id,
            ]
        ));
    }

    private function getValidatedForStore(Request $request): array
    {
        return $request->validate(array_merge(
            $this->getBaseValidationRules(),
            [
                'slug' => 'required|string|unique:pages,slug',
            ]
        ));
    }
}
