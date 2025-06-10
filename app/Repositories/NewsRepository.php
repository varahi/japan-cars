<?php

namespace App\Repositories;

use App\Models\News;
use App\Services\StandardSortingService;

class NewsRepository
{
    public function __construct(
        private readonly StandardSortingService $sortingService,
    ) {
    }

    public function getAdminNewsByCategoryId($categoryId, $paginate, $sort = '', $direction = '')
    {

        $query = News::whereHas('categories', function ($query) use ($categoryId) {
            $query->where('categories.id', $categoryId);
        });

        // Applied sorting
        $query = $this->sortingService->sort($query, $sort, $direction);

        return $query->paginate($paginate);
    }

    public function getNewsByCategoryId($categoryId, $paginate = null, $limit = null, $sort = '', $direction = '')
    {

        $query = News::whereHas('categories', function ($query) use ($categoryId) {
            $query->where('categories.id', $categoryId);
        })
            ->where('is_hidden', 0);

        $query = $this->sortingService->sort($query, $sort, $direction);

        // If a limit is set, use take()
        if ($limit) {
            return $query->take($limit)->get();
        }

        // If pagination is set, use paginate()
        return $query->paginate($paginate);
    }
}
