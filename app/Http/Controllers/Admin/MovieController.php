<?php

namespace App\Http\Controllers\Admin;

use App\Models\Movie;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreMovieRequest;
use Illuminate\Support\Facades\Storage;

class MovieController extends Controller
{
    //
    public function create()
    {
        return view('admin.movies.create');
    }
    public function store(StoreMovieRequest $request)
    {
        // Validate the incoming request data
        $validated = $request->validated();
        if ($request->hasFile('poster')) {
            $validated['poster'] = $request->file('poster')->store('movies', 'public');
        }
        // Create a new movie record in the database
        Movie::create($validated);

        return redirect()->route('admin.movies')->with('success', 'Movie created successfully!');
    }
    public function index(Request $request)
    {
        $query = Movie::query();

        // Apply search filter if provided
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('genre')) {
            $query->where('genre', $request->genre);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $movies = $query->latest()->paginate(10);
        $totalMovies = Movie::count();
        $showingCount = Movie::where('status', 'showing')->count();
        $comingCount = Movie::where('status', 'coming')->count();
        $avgRating = Movie::avg('rating');

        return view('admin.movies.movies', compact('movies', 'totalMovies', 'showingCount', 'comingCount', 'avgRating'));
    }
    public function destroy(Movie $movie)
    {

        if ($movie->poster) {
            Storage::disk('public')->delete($movie->poster);
        }


        $movie->delete();

        return redirect()->route('admin.movies')->with('delete', 'Movie deleted successfully!');
    }

    public function edit(Movie $movie)
    {
        return view('admin.movies.edit', compact('movie'));
    }

    public function update(StoreMovieRequest $request, Movie $movie)
    {
        $validated = $request->validated();

        if ($request->hasFile('poster')) {
            // Delete the old poster if it exists
            if ($movie->poster) {
                Storage::disk('public')->delete($movie->poster);
            }
            $validated['poster'] = $request->file('poster')->store('movies', 'public');
        }

        $movie->update($validated);

        return redirect()->route('admin.movies')->with('update', 'Movie updated successfully!');
    }

    public function show(Movie $movie)
    {
        return view('admin.movies.show', compact('movie'));
    }
}
