<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\ShowtimeRequest;
use App\Models\Showtime;
use App\Models\Movie;
use App\Models\Hall;

class ShowtimeController extends Controller
{
    //
    public function index(Request $request)
    {
        $query = Showtime::with(['movie', 'hall'])
            ->latest('date')
            ->latest('start_time');

        // Search
        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->whereHas('movie', function ($movie) use ($search) {

                    $movie->where(
                        'title',
                        'like',
                        "%{$search}%"
                    );
                })->orWhereHas('hall', function ($hall) use ($search) {

                    $hall->where(
                        'name',
                        'like',
                        "%{$search}%"
                    );
                });
            });
        }

        // Filter by movie
        if ($request->filled('movie_id')) {

            $query->where(
                'movie_id',
                $request->movie_id
            );
        }

        // Filter by hall
        if ($request->filled('hall_id')) {

            $query->where(
                'hall_id',
                $request->hall_id
            );
        }

        // Showtimes
        $showtimes = $query->paginate(10);

        // Movies for filter
        $movies = Movie::orderBy('title')->get();

        // Halls for filter
        $halls = Hall::orderBy('name')->get();

        return view(
            'admin.showtimes.index',
            compact(
                'showtimes',
                'movies',
                'halls'
            )
        );
    }
    public function create()
    {
        $movies = Movie::orderBy('title')->get();

        $halls = Hall::where('status', 'active')->orderBy('name')->get();
        return view('admin.showtimes.create', compact('movies', 'halls'));
    }
    public function store(ShowtimeRequest $request)
    {
        $validated = $request->validated();
        Showtime::create($validated);
        // Validate and store the showtime
        return redirect()->route('admin.showtimes.index')->with('success', 'Showtime created successfully!');
    }

    public function show(Showtime $showtime)
    {
        return view('admin.showtimes.show', compact('showtime'));
    }
    public function edit(Showtime $showtime)
    {
        $movies = Movie::orderBy('title')->get();
        $halls = Hall::orderBy('name')->get();
        return view('admin.showtimes.edit', compact('showtime', 'movies', 'halls'));
    }
    public function update(ShowtimeRequest $request, Showtime $showtime)
    {
        $validated = $request->validated();
        $showtime->update($validated);
        return redirect()->route('admin.showtimes.index')->with('success', 'Showtime updated successfully!');
    }
    public function destroy(Showtime $showtime)
    {
        $showtime->delete();
        return redirect()->route('admin.showtimes.index')->with('success', 'Showtime deleted successfully!');
    }
}

