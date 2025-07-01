<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\BookingFileService;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    private const DOCUMETS_IMAGE_PATH = 'documents';

    public function __construct(
        private BookingFileService $bookingFileService
    ) {
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function show(Booking $booking)
    {
        $this->authorize('show', $booking);
        return view('site.bookings.show', compact('booking'));
    }

    public function uploadBankAgreement(Request $request, Booking $booking)
    {
        $validated =  $this->bookingFileService->uploadFiles($request);
        $booking->update($validated);

        return redirect()->route('profile.booking.show', $booking)->with('success', __('messages.client_data_updated'));
    }
}
