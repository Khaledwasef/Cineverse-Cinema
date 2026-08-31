<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Movie extends Model
{
    protected $fillable = [
        'title',
        'original_title',
        'release_date',
        'description',
        'genre',
        'duration',
        'language',
        'rating',
        'age_rating',
        'country',
        'director',
        'cast',
        'trailer_url',
        'poster',
        'is_published',
        'is_featured',
        'status',
    ];

    public function watchlists(): HasMany
    {
        return $this->hasMany(Watchlist::class);
    }

    public function showtimes(): HasMany
    {
        return $this->hasMany(Showtime::class);
    }
}
