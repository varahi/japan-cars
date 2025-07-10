<?php

namespace App\Models;

use App\Traits\StandardFields;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    use StandardFields;

    protected $casts = [
        'date' => 'date',
    ];

    protected $fillable = [
        'date',
        'documents_scans',
        'broker_agreement',
        'passport',
        'inn',
        'snils',
        'agreement',
        'invoice_payment',
        'payment_receipt',
        'signed_agreement',
        'registration_type',
        'glonass_button',
        'logistics_information',
        'user_id',
        'car_id',
        'direction',
        'shipping_cost',
        'bank_agreement',
        'statement',
        'passport_1',
        'passport_2',
        'passport_3',
        'passport_4',
        'invoice_receipt',
        'delivery_contract',
        'additional_1',
        'additional_2',
        'additional_3',
        'additional_3',
        'dop1',
        'dop2',
        'dop3',
        'position',
        'is_hidden',
        'cruser_id'
    ];

    public function cars()
    {
        return $this->belongsToMany(Car::class);
    }

    public function stages()
    {
        return $this->hasMany(Stage::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
