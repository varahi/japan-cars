<?php

namespace App\Models;

use App\Traits\StandardFields;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    use StandardFields;

    protected $fillable = [
        'question',
        'answer',
        'position',
        'is_hidden',
        'cruser_id'
    ];
}
