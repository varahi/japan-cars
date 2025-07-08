<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'city',
        'brand',
        'year',
        'message',
        'appeal_type',
        'car_type',
        'car',
        'delivery_direction',
        'price',
    ];
}
