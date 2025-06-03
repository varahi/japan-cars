<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    use HasFactory;

    protected $casts = [
        'purchase_date' => 'datetime',
        'loading_date' => 'datetime',
        'unloading_date' => 'datetime',
    ];

    protected $fillable = [
        'title', 'brand', 'model', 'vin_number', 'slug', 'description', 'image', 'purchase_date', 'auction',
        'lot_number', 'price', 'loading_date', 'unloading_date', 'broker', 'transport_type', 'category_id'
    ];

    public function bookings()
    {
        return $this->belongsToMany(Booking::class);
    }

    public function seo()
    {
        return $this->hasOne(Seo::class);
    }

    //    public function category()
    //    {
    //        return $this->belongsTo(Category::class);
    //    }
}
