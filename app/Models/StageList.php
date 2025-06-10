<?php

namespace App\Models;

use App\Traits\StandardFields;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StageList extends Model
{
    use HasFactory;

    use StandardFields;

    protected $fillable = [
        'title',
        'description',
        'position',
        'is_hidden',
        'cruser_id'
    ];

    public function stages()
    {
        return $this->hasMany(Stage::class);
    }
}
