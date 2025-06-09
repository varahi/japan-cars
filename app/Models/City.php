<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'image',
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
}
