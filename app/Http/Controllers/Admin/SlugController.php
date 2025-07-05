<?php

namespace App\Http\Controllers\Admin;

use App\Models\News;
use Cviebrock\EloquentSluggable\Services\SlugService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SlugController
{
    public function checkSlug(Request $request)
    {
        // $slug = str_slug($request->title);
        $slug = SlugService::createSlug(News::class, 'slug', $request->title);
        //file_put_contents('slug.txt', print_r($slug, true));

        return response()->json(['slug' => $slug]);
    }


}
