<?php

namespace App\Http\Controllers\Visitor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Movie;
use App\Models\Showtime;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
class HomeController extends Controller
{
    //
    public function index(){
        $movies = Movie::latest()->get();
        
        $now = Carbon::now();
        $today = $now->toDateString();
        $currentTime = $now->toTimeString();

        $showtimes = Showtime::with(['movie', 'hall'])
            ->where(function ($query) use ($today, $currentTime) {
                $query->where('date', '>', $today)
                      ->orWhere(function ($q) use ($today, $currentTime) {
                          $q->where('date', '=', $today)
                            ->where('start_time', '>', $currentTime);
                      });
            })
            ->get();
            
        $genres = Movie::select('genre')->distinct()->orderBy('genre')->pluck('genre');
        $countries = Movie::select('country')->distinct()->orderBy('country')->pluck('country');

        return view('visitor.index', compact('movies', 'showtimes', 'genres', 'countries'));
    }

    public function show($id)
    {
        $movie = \App\Models\Movie::findOrFail($id);

        $now = \Carbon\Carbon::now();
        $today = $now->toDateString();
        $currentTime = $now->toTimeString();

        $showtimes = \App\Models\Showtime::with('hall')
            ->where('movie_id', $id)
            ->where(function ($query) use ($today, $currentTime) {
                $query->where('date', '>', $today)
                      ->orWhere(function ($q) use ($today, $currentTime) {
                          $q->where('date', '=', $today)
                            ->where('start_time', '>', $currentTime);
                      });
            })
            ->orderBy('date', 'asc')
            ->orderBy('start_time', 'asc')
            ->get();

        $inWatchlist = false;
        if (Auth::check()) {
            $inWatchlist = \App\Models\Watchlist::where('user_id', Auth::id())
                            ->where('movie_id', $id)->exists();
        }

        return view('visitor.show', compact('movie', 'showtimes', 'inWatchlist'));
    }
}
