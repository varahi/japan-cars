<?php

namespace App\Http\Controllers\Site;

use App\Models\Page;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class PageController
{
    public function show($route_name)
    {
        try {
            $page = Page::where('route_name', $route_name)->firstOrFail();
            return view('site.pages.show', compact('page'));
        } catch (ModelNotFoundException $e) {
            return redirect()->route('pages.index')->with('error', __('locallang.page_not_found'));
        }
    }
}
