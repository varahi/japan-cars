<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seo extends Model
{
    public function news()
    {
        return $this->belongsTo(News::class);
    }

    public function car()
    {
        return $this->belongsTo(Car::class);
    }
}
