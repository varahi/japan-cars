<?php

namespace App\Models;

use App\Traits\StandardFields;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    use HasFactory;

    use StandardFields;

    use Sluggable;

    protected $casts = [
        'purchase_date' => 'datetime',
        'loading_date' => 'datetime',
        'unloading_date' => 'datetime',
    ];

    protected $fillable = [
        'title',
        'brand',
        'model',
        'vin_number',
        'slug',
        'description',
        'image',
        'purchase_date',
        'auction',
        'lot_number',
        'price',
        'price_currency',
        'loading_date',
        'unloading_date',
        'broker',
        'transport_type',
        'category_id',
        'sbkts',
        'epts',
        'ship',
        'invoice',
        'position',
        'is_hidden',
        'cruser_id'
    ];

    public function bookings()
    {
        return $this->belongsToMany(Booking::class);
    }

    public function seo()
    {
        return $this->hasOne(Seo::class);
    }

    public function images()
    {
        return $this->hasMany(Image::class);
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
