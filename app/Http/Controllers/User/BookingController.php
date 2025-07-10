<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\BookingFileService;
use Illuminate\Http\Request;

class BookingController extends Controller
{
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
        $cars = $booking->cars;
        $carImages = [];
        foreach ($cars as $car) {
            $carImages[$car->id] = $car->images;
        }
        return view('site.bookings.show', compact('booking', 'carImages'));
    }

    public function uploadClientDataFile(Request $request, Booking $booking, $type)
    {
        $filePathArray = $this->bookingFileService->uploadFiles($request);

        if (is_array($filePathArray) && array_key_exists($type, $filePathArray)) {
            $filePath = $filePathArray[$type]; // Извлекаем URL по ключу $type
        } else {
            return redirect()->route('profile.booking.show', $booking)->with('error', __('messages.error_file_upload'));
        }

        if (in_array($type, [
            'bank_agreement',
            'broker_agreement',
            'invoice_receipt',
            'passport_1',
            'passport_2',
            'passport_3',
            'passport_4',
            'payment_receipt',
            'statement',
            'additional_1',
            'additional_2',
            'additional_3',
            'inn',
            'snils',
        ])) {
            $booking->update([$type => $filePath]);
        } else {
            return redirect()->route('profile.booking.show', $booking)->with('error', __('messages.error_file_upload'));
        }

        //$booking->update($validated);
        return redirect()->route('profile.booking.show', $booking)->with('success', __('messages.client_data_updated'));
    }

    public function updateType(Request $request)
    {
        //file_put_contents('type.txt', print_r($request->all(), true));
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'registration_type' => 'required|in:individual,legal',
        ]);

        $booking = Booking::find($request->booking_id);
        $booking->update(['registration_type' => $request->registration_type]);

        return response()->json(['success' => true, 'message' => 'Тип регистрации обновлен']);
    }

    public function updateGlonass(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'glonass_button' => 'required|in:0,1',
        ]);

        $booking = Booking::find($request->booking_id);
        $booking->update(['glonass_button' => $request->glonass_button]);

        return response()->json(['success' => true, 'message' => 'Значение кнопки ГЛОНАСС обновлено']);
    }
}
