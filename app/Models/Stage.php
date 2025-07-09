<?php

namespace App\Models;

use App\Traits\StandardFields;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stage extends Model
{
    use HasFactory;

    use StandardFields;

    protected $fillable = [
        'title',
        'booking_id',
        'stage_list_id',
        'image',
        'date',
        'departure_city_id',
        'arrival_city_id',
        'intermediate_city_id',
        'position',
        'is_hidden',
        'cruser_id'
    ];


    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function stageList()
    {
        return $this->belongsTo(StageList::class);
    }

    public function departureCity()
    {
        return $this->belongsTo(City::class, 'departure_city_id');
    }

    public function arrivalCity()
    {
        return $this->belongsTo(City::class, 'arrival_city_id');
    }

    public function intermediateCity()
    {
        return $this->belongsTo(City::class, 'intermediate_city_id');
    }

    public function images()
    {
        return $this->hasMany(Image::class);
    }
}
