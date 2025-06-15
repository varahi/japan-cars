<?php

namespace App\Models;

use App\Traits\StandardFields;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    use StandardFields;

    protected $casts = [
        'date' => 'date',
    ];

    protected $fillable = [
        'author',
        'slug',
        'image',
        'city',
        'car',
        'date',
        'description',
        'position',
        'is_hidden',
        'cruser_id'
    ];
}
