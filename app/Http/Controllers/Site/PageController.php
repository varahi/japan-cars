<?php

namespace App\Http\Controllers\Site;

use App\Models\Page;
use App\Services\SeoService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;

class PageController
{
    public function __construct(
        private SeoService $seoService,
    ) {
    }

    public function show(Request $request, $slug)
    {
        try {
            $page = Page::where('slug', $slug)->firstOrFail();
            $seoData = $this->seoService->prepareSeoData($page);
            $seoImage = $this->seoService->getAbsoluteImageUrl($page->image);

            return view('site.pages.show', [
                'page' => $page,
                'seoTitle' => $seoData['title'],
                'seoDescription' => $seoData['description'],
                'seoImage' => $seoImage,
            ]);
        } catch (ModelNotFoundException $e) {
            return redirect()->route('site.pages.index')->with('error', __('locallang.page_not_found'));
        }
    }
}
