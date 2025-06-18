<?php

namespace App\Http\Controllers\Site;

use App\Models\Page;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class PageController
{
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
