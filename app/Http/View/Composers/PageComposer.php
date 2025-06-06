<?php

namespace App\Http\View\Composers;

use App\Models\Page;
use Illuminate\View\View;

class PageComposer
{
    public function compose(View $view)
    {
        // Получаем 12 последних страниц
        $sitePages = Page::latest()->take(12)->get();

        // Передаем переменную $pages в представление
        $view->with('site_pages', $sitePages);
    }
}
