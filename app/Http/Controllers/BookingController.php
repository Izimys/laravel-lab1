<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookingRequest;
use App\Models\Booking;
use Illuminate\Support\Facades\Gate;

class BookingController extends Controller
{
    public function showForm()
    {
        $roomTypes = ['Стандартний', 'Напівлюкс', 'Люкс', 'Президентський'];
        return view('booking.form', compact('roomTypes'));
    }

    public function processForm(BookingRequest $request)
    {
        $data = $request->validated();

        Booking::create([
            ...$data,
            'user_id' => auth()->id(),
            'status' => 'pending',
        ]);

        return view('booking.confirm', $data);
    }

    public function confirm(Booking $booking)
    {
        Gate::authorize('confirm', $booking);

        $booking->update(['status' => 'confirmed']);

        return back()->with('status', "Бронювання №{$booking->id} підтверджено.");
    }

    public function cancel(Booking $booking)
    {
        Gate::authorize('cancel', $booking);

        $booking->update(['status' => 'cancelled']);

        return back()->with('status', "Бронювання №{$booking->id} скасовано.");
    }
}
