<?php

namespace App\Models;

use App\Traits\StandardFields;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use StandardFields;

    protected $fillable = [
        'title',
        'slug',
        'parent_id',
        'position',
        'is_hidden',
        'cruser_id'
    ];

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function news()
    {
        return $this->belongsToMany(News::class);
    }
}
