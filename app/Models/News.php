<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class News extends Model
{
    protected $casts = [
        'datetime' => 'datetime',
    ];
    protected $fillable = [
        'title', 'slug', 'teaser', 'datetime', 'author', 'author_email',
        'seo_title', 'og_title', 'og_description', 'og_type', 'og_url', 'og_image', 'bodytext', 'image', 'position'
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
}
