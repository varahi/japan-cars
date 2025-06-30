<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
class BookingController extends Controller
{
    /**
     * Show the form for editing the specified resource.
     */
    public function show(Booking $booking)
    {
        //$this->authorize('edit', $ticket);
        return view('site.bookings.show', compact('booking'));
    }

}
