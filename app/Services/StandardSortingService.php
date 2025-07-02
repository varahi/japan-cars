<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;

class StandardSortingService
{
    public function sort(Builder $query, string $sort, string|null $direction): Builder
    {
        // Checking for valid values
        if (!in_array($sort, ['position', 'title', 'created_at', 'id', 'datetime', 'direction'])) {
            $sort = 'position';
        }

        if (!in_array($direction, ['asc', 'desc'])) {
            $direction = 'asc';
        }

        // Applying sorting to a query
        return $query->orderBy($sort, $direction);
    }

}
