<?php

namespace App\Http\Controllers\Visitor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Showtime;
use App\Models\Booking;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function create($id)
    {
        $showtime = Showtime::with('movie', 'hall')->findOrFail($id);

        $bookedSeats = Ticket::whereHas('booking', function ($query) use ($id) {
            $query->where('showtime_id', $id)
                  ->where('status', '!=', 'cancelled');
        })->pluck('seat_number')->toArray();

        return view('visitor.booking', compact('showtime', 'bookedSeats'));
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'seats' => 'required|array|min:1',
        ]);

        $showtime = Showtime::findOrFail($id);

        // Server-side validation to prevent double booking
        $alreadyBookedSeats = Ticket::whereHas('booking', function ($query) use ($id) {
            $query->where('showtime_id', $id)
                  ->where('status', '!=', 'cancelled');
        })->whereIn('seat_number', $request->seats)->exists();

        if ($alreadyBookedSeats) {
            return back()->withErrors(['seats' => 'One or more selected seats are already booked. Please refresh and try again.']);
        }

        $seatsString = implode(',', $request->seats);
        $ticketsCount = count($request->seats);
        
        // Calculate Total Price considering VIP seats
        $totalPrice = 0;
        foreach ($request->seats as $seat) {
            $isVip = str_starts_with($seat, 'E');
            $price = $isVip ? ($showtime->ticket_price * 1.5) : $showtime->ticket_price;
            $totalPrice += $price;
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($request, $id, $seatsString, $ticketsCount, $totalPrice, $showtime) {
            $booking = Booking::create([
                'user_id' => Auth::id(),
                'showtime_id' => $id,
                'seat_numbers' => $seatsString,
                'tickets_count' => $ticketsCount,
                'total_price' => $totalPrice,
                'status' => 'pending',
                'payment_method' => 'cash_at_counter'
            ]);

            // Create individual ticket records for the admin panel and future checks
            foreach ($request->seats as $seat) {
                $isVip = str_starts_with($seat, 'E');
                $price = $isVip ? ($showtime->ticket_price * 1.5) : $showtime->ticket_price;
                
                Ticket::create([
                    'booking_id' => $booking->id,
                    'seat_number' => $seat,
                    'price' => $price,
                ]);
            }
        });

        return redirect()->route('tickets.index')->with('success', 'Tickets booked successfully! Please pay at the counter.');
    }
    public function myTickets()
    {
        $bookings = Booking::with(['showtime.movie', 'showtime.hall'])
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('visitor.tickets', compact('bookings'));
    }

    public function downloadPdf($id)
    {
        $booking = Booking::with(['showtime.movie', 'showtime.hall'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('visitor.pdf_ticket', compact('booking'));
        
        $filename = 'CINEVERSE-Ticket-CNV-' . str_pad($booking->id, 5, '0', STR_PAD_LEFT) . '.pdf';
        
        return $pdf->download($filename);
    }
}
