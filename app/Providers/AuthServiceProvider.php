<?php

namespace App\Providers;

use App\Models\Booking;
use App\Models\Ticket;
use App\Policies\BookingPolicy;
use App\Policies\TicketPolicy;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Ticket::class => TicketPolicy::class,
        Booking::class => BookingPolicy::class,
    ];

}
