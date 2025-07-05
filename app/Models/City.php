<?php

namespace App\Models;

use App\Traits\StandardFields;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    use HasFactory;

    use StandardFields;

    use Sluggable;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'image',
        'position',
        'is_hidden',
        'cruser_id'
    ];

    public function departureStages()
    {
        return $this->hasMany(Stage::class, 'departure_city_id');
    }

    public function arrivalStages()
    {
        return $this->hasMany(Stage::class, 'arrival_city_id');
    }

    public function intermediateStages()
    {
        return $this->hasMany(Stage::class, 'intermediate_city_id');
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
