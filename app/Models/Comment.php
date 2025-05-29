<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = ['title', 'slug', 'author', 'author_email', 'news_id'];

    public function news()
    {
        return $this->belongsTo(News::class);
    }
}
