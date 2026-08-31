<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Showtime;
use App\Models\Ticket;
use App\Http\Requests\BookingRequest;

class BookingController extends Controller
{
    //
    public function index()
    {
        $bookings = Booking::with([
            'user',
            'showtime.movie',
            'showtime.hall',
        ])
            ->latest()
            ->paginate(10);

        return view('admin.bookings.index', compact('bookings'));
    }
    public function show(Booking $booking)
    {
        $booking->load(['user', 'showtime.movie', 'showtime.hall', 'tickets']);
        return view('admin.bookings.show', compact('booking'));
    }
    public function destroy(Booking $booking)
    {
        $booking->delete();
        return redirect()->route('admin.bookings.index')->with('success', 'Booking deleted successfully.');
    }
    public function edit(Booking $booking)
    {
        $booking->load(['user', 'showtime.movie', 'showtime.hall', 'tickets']);
        return view('admin.bookings.edit', compact('booking'));
    }
    public function update(Request $request, Booking $booking)
    {
        $validatedData = $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled',
        ]);

        $booking->update($validatedData);

        return redirect()->route('admin.bookings.index')->with('success', 'Booking updated successfully.');
    }
    public function create(Showtime $showtime)
    {
        $bookedSeats = \App\Models\Ticket::whereHas('booking', function ($query) use ($showtime) {
            $query->where('showtime_id', $showtime->id)
                ->where('status', '!=', 'cancelled');
        })->pluck('seat_number')->toArray();

        return view('admin.bookings.create', compact('showtime', 'bookedSeats'));
    }
    public function store(BookingRequest $request)
    {
        $showtime = Showtime::findOrFail($request->showtime_id);
        $seatsArray = $request->getSeatsArray();
        $booking = Booking::create([
            'user_id' => $request->user_id ?? null,
            'showtime_id' => $showtime->id,
            'tickets_count' => count($seatsArray),
            'total_price' => $request->total_price,
            'status' => 'confirmed',
            'payment_method' => $request->payment_method,
        ]);

        foreach ($seatsArray as $seat) {
            Ticket::create([
                'booking_id' => $booking->id,
                'seat_number' => $seat,
                'price' => $showtime->ticket_price,
            ]);
        }

        return redirect()->route('admin.bookings.create', $showtime->id)->with('seats', $seatsArray)->with('success', 'Booking created successfully.');
    }
}
