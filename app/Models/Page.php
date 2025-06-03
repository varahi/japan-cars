<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Page extends Model
{
    protected $casts = [
        'datetime' => 'datetime',
    ];

    protected $fillable = [
        'title',
        'subtitle',
        'nav_title',
        'canonical_link',
        'slug',
        'teaser',
        'bodytext',
        'image',
        'author',
        'author_email',
        'datetime',
        'position',
    ];


    public function seo()
    {
        return $this->hasOne(Seo::class);
    }

    public function getImageUrlAttribute()
    {
        return $this->image ? Storage::url($this->image) : asset('default-image.png');
    }
}
