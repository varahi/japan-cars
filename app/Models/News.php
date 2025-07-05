<?php

namespace App\Models;

use App\Traits\StandardFields;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Cviebrock\EloquentSluggable\Sluggable;

class News extends Model
{
    use StandardFields;

    use Sluggable;

    protected $casts = [
        'datetime' => 'datetime',
    ];

    protected $fillable = [
        'title',
        'slug',
        'teaser',
        'datetime',
        'author',
        'author_email',
        'bodytext',
        'html',
        'image',
        'position',
        'is_hidden',
        'cruser_id'
    ];

    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function seo()
    {
        return $this->hasOne(Seo::class);
    }

    public function getImageUrlAttribute()
    {
        return $this->image ? Storage::url($this->image) : asset('default-image.png');
    }

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title'
            ]
        ];
    }
}
