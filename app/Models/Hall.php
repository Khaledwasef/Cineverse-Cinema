<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hall extends Model
{
    //
    protected $fillable = ['name', 'type', 'capacity', 'description', 'layout', 'status'];
    public function showtimes()
    {
        return $this->hasMany(Showtime::class);
    }
}
