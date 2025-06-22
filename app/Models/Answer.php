<?php

namespace App\Models;

use App\Traits\StandardFields;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    use HasFactory;

    use StandardFields;

    protected $fillable = [
        'answer',
        'ticket_id',
        'user_id',
        'position',
        'is_hidden',
        'cruser_id'

    ];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
