<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seo extends Model
{
    protected $fillable = [
        'seo_title',
        'canonical_link',
        'seo_description',
        'seo_keywords',
        'og_title',
        'og_description',
        'og_type',
        'og_url',
        'og_image',
        'twitter_title',
        'twitter_card',
        'twitter_site',
        'twitter_creator',
        'twitter_description',
        'twitter_image',
        'twitter_url',
    ];

    public function news()
    {
        return $this->belongsTo(News::class);
    }

    public function car()
    {
        return $this->belongsTo(Car::class);
    }

    public function page()
    {
        return $this->belongsTo(Page::class);
    }
}
