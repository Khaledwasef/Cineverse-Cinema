<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Showtime;
use App\Models\Ticket;
use Carbon\Carbon;

class BookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'showtime_id' => 'required|exists:showtimes,id',
            'user_id' => 'nullable|exists:users,id',
            'seats' => 'required',
            'payment_method' => 'required|in:cash,card,online,wallet',
            'total_price' => 'sometimes|numeric'
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $showtimeId = $this->showtime_id;


            $requestedSeats = $this->seats;
            if (is_string($requestedSeats)) {
                $requestedSeats = explode(',', $requestedSeats);
            }

            if (!$showtimeId || empty($requestedSeats) || !is_array($requestedSeats)) {
                $validator->errors()->add('seats', 'You must select at least one seat.');
                return;
            }

            $showtime = Showtime::find($showtimeId);

            if ($showtime) {
                $showDateTime = Carbon::parse($showtime->date . ' ' . $showtime->start_time);
                if ($showDateTime->isPast()) {
                    $validator->errors()->add('showtime_id', 'Cannot book tickets for a past showtime.');
                    return;
                }



                $alreadyBookedSeats = Ticket::whereHas('booking', function ($query) use ($showtimeId) {
                        $query->where('showtime_id', $showtimeId)
                              ->where('status', '!=', 'cancelled');
                    })
                    ->whereIn('seat_number', $requestedSeats)
                    ->pluck('seat_number')
                    ->toArray();

                if (!empty($alreadyBookedSeats)) {
                    $seatsList = implode(', ', $alreadyBookedSeats);
                    $validator->errors()->add('seats', "Sorry, the following seats have just been booked: {$seatsList}. Please choose different seats.");
                }
            }
        });
    }


    public function getSeatsArray(): array
    {
        $seats = $this->input('seats');
        if (is_string($seats)) {
            return array_filter(explode(',', $seats));
        }
        return is_array($seats) ? $seats : [];
    }
}
