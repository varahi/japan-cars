<?php

namespace App\Models;

use App\Traits\StandardFields;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Page extends Model
{
    use StandardFields;

    use Sluggable;

    protected $casts = [
        'datetime' => 'datetime',
    ];

    protected $fillable = [
        'title',
        'subtitle',
        'nav_title',
        'canonical_link',
        'slug',
        'route_name',
        'teaser',
        'bodytext',
        'html',
        'image',
        'author',
        'author_email',
        'datetime',
        'position',
        'is_hidden',
        'cruser_id'
    ];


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
