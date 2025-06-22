<?php

namespace App\Models;

use App\Traits\StandardFields;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    use StandardFields;

    protected $fillable = [
        'title',
        'description',
        'user_id',
        'closed',
        'priority',
        'status',
        'position',
        'is_hidden',
        'cruser_id',
        'close_ticket',
        'open_ticket'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }
}
