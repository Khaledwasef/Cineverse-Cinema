<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    //
    protected $fillable = [
        'user_id',
        'showtime_id',
        'seat_numbers',
        'tickets_count',
        'total_price',
        'status',
        'payment_method',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function showtime()
    {
        return $this->belongsTo(Showtime::class);
    }
    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}
