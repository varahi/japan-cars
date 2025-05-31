<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $casts = [
        'date' => 'date',
    ];

    protected $fillable = [
        'date', 'documents_scans', 'broker_agreement', 'passport', 'inn', 'agreement', 'invoice_payment', 'payment_receipt',
        'signed_agreement', 'registration_type', 'glonass_button', 'logistics_information',
    ];

    public function cars()
    {
        return $this->belongsToMany(Car::class);
    }

    public function stages()
    {
        return $this->hasMany(Stage::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class);
    }
}
