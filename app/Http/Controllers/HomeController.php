<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Showtime;
use Carbon\Carbon;

class HomeController extends Controller
{
    //
    public function index()
    {
        $now = Carbon::now();
        $today = $now->toDateString();
        $currentTime = $now->toTimeString();

        $upcoming = function () use ($today, $currentTime) {
            return Showtime::with(['movie', 'hall'])
                ->where(function ($query) use ($today, $currentTime) {
                    $query->where('date', '>', $today)
                          ->orWhere(function ($q) use ($today, $currentTime) {
                              $q->where('date', '=', $today)
                                ->where('start_time', '>', $currentTime);
                          });
                })
                ->orderBy('date', 'asc')
                ->orderBy('start_time', 'asc');
        };

        $showtimes = (clone $upcoming())->take(4)->get();
        $schedule = $upcoming()->get();

        $genres = $schedule->pluck('movie.genre')->filter()->unique()->sort()->values();
        $countries = $schedule->pluck('movie.country')->filter()->unique()->sort()->values();
        $halls = $schedule->pluck('hall.name')->filter()->unique()->sort()->values();

        return view('index', compact('showtimes', 'schedule', 'genres', 'countries', 'halls'));
    }
}
