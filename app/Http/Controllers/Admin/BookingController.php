<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bookings = Booking::orderBy('id', 'desc')->paginate(20);
        return view('admin.bookings.index', compact('bookings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $booking = new Booking();
        $users = User::role('user')->paginate(9999);
        return view('admin.bookings.create', compact('booking', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'inn' => 'required|string|max:255',
            'documents_scans' => 'nullable|file',
            'broker_agreement' => 'nullable|file',
            'passport' => 'nullable|file',
            'agreement' => 'nullable|file',
            'invoice_payment' => 'nullable|file',
            'payment_receipt' => 'nullable|file',
            'signed_agreement' => 'nullable|file',
            'registration_type' => 'string|max:255',
            'glonass_button' => 'nullable|string|max:255',
            'logistics_information' => 'nullable|string',
            'user_id' => 'required|exists:users,id',
            //'users' => 'required|array',
            //'users.*' => 'exists:users,id'
        ]);

        //dd($validated);

        Booking::create($validated);
        return redirect()->route('admin.bookings.index')->with('success', 'Booking created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Booking $booking)
    {
        return view('admin.bookings.show', compact('booking'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Booking $booking)
    {
        $users = User::role('user')->paginate(9999);
        $selectedUser = $booking->user;

        return view('admin.bookings.edit', compact('booking', 'users', 'selectedUser'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'documents_scans' => 'nullable|file',
            'broker_agreement' => 'nullable|file',
            'passport' => 'nullable|file',
            'inn' => 'required|string|max:255',
            'agreement' => 'nullable|file',
            'invoice_payment' => 'nullable|file',
            'payment_receipt' => 'nullable|file',
            'signed_agreement' => 'nullable|file',
            'registration_type' => 'required|string|max:255',
            'glonass_button' => 'nullable|string|max:255',
            'logistics_information' => 'nullable|string',
            'user_id' => 'required|exists:users,id',
        ]);

        $booking->update($validated);
        return redirect()->route('admin.bookings.index')->with('success', 'Booking updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Booking $booking)
    {
        $booking->delete();
        return redirect()->route('admin.bookings.index')->with('success', 'Booking deleted successfully.');
    }
}
