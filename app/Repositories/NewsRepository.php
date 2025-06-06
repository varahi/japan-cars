<?php

namespace App\Repositories;

use App\Models\News;

class NewsRepository
{
    //    public function getNewsByCategoryId($categoryId)
    //    {
    //        return News::whereHas('categories', function ($query) use ($categoryId) {
    //            $query->where('id', $categoryId);
    //        })
    //            ->orderBy('datetime', 'desc')
    //            ->paginate(20);
    //    }

    public function getNewsByCategoryId($categoryId)
    {
        return News::whereHas('categories', function ($query) use ($categoryId) {
            $query->where('categories.id', $categoryId); // Указание таблицы categories
        })
            ->orderBy('datetime', 'desc')
            ->paginate(20);
    }
}
