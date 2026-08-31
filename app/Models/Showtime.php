<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Showtime extends Model
{
    //
    protected $fillable = [
        'movie_id',
        'hall_id',
        'date',
        'start_time',
        'end_time',
        'ticket_price',
    ];
    public function movie()
    {
        return $this->belongsTo(Movie::class, 'movie_id', 'id');
    }

    public function hall()
    {
        return $this->belongsTo(Hall::class);
    }
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
