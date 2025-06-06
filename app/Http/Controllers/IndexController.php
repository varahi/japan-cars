<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Page;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;

//use App\Models\Post;

class IndexController extends Controller
{
    public function __construct()
    {
        //$this->middleware('html.minify');
    }

    public function index()
    {
        return view('site.pages.index');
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
