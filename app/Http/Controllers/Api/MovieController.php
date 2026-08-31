<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Movie;
use App\Models\Watchlist;

class MovieController extends Controller
{
    //
    public function index(Request $request){
        $query = Movie::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', '%' . $search . '%')
                  ->orWhere('original_title', 'LIKE', '%' . $search . '%');
            });
        }

        if ($request->filled('genre') && $request->genre !== 'all') {
            $query->whereRaw('LOWER(genre) = ?', [mb_strtolower($request->genre)]);
        }

        if ($request->filled('country') && $request->country !== 'all') {
            $query->whereRaw('LOWER(country) = ?', [mb_strtolower($request->country)]);
        }

        $movies = $query->latest()->get();
        return response()->json(
            [
                'status' => true,
                'message' => 'Movies fetched successfully',
                'movies' => $movies
            ]
        );
    }
    public function show($id){
        $movie = Movie::find($id);
        if (!$movie) {
            return response()->json(
                [
                    'status' => false,
                    'message' => 'Movie not found'
                ],
                404
            );
        }
        return response()->json(
            [
                'status' => true,
                'message' => 'Movie fetched successfully',
                'movie' => $movie
            ]
        );

    }

    public function addToWatchlist(Request $request){
        $request->validate([
            'movie_id' => 'required|exists:movies,id',
            'device_id' => 'required|string'
        ]);
        $userId = auth('sanctum')->id();
        $deviceId = $request->device_id;
        $movieId = $request->movie_id;
        $query = Watchlist::where('movie_id', $movieId);
        if ($userId) {
            $query->where('user_id', $userId);

        }else{
            $query->where('device_id', $deviceId);
        }

        if($query->exists()){
            return response()->json([
                'status' => false,
                'message' => 'Movie already exists in watchlist'
            ], 400);
        }
        $watchlist = Watchlist::create([
            'user_id' => $userId,
            'device_id' => $deviceId,
            'movie_id' => $movieId
        ]);
        return response()->json([
            'status' => true,
            'message' => 'Movie added to watchlist successfully',
            'watchlist' => $watchlist
        ], 200);
    }

    public function viewWatchlist(Request $request){
        $request->validate([
            'device_id' => 'required|string'
        ]);
        $userId = auth('sanctum')->id();
        $query = Watchlist::with('movie');
        if ($userId) {
            $query->where('user_id', $userId);
        }
        else{
            $query->where('device_id', $request->device_id);
        }
        $watchlists = $query->latest()->get();
        if ($watchlists->isEmpty()) {
            return response()->json([
                'status' => false,
                'message' => 'Watchlist not found'
            ], 404);
        }
        return response()->json([
            'status' => true,
            'message' => 'Watchlist fetched successfully',
            'watchlists' => $watchlists
        ], 200);
    }

    public function removeFromWatchlist(Request $request, $movieId){
        $request->validate([
            'device_id' => 'required|string',
        ]);
        $userId = auth('sanctum')->id();
        $query = Watchlist::where('movie_id', $movieId);
        if ($userId) {
            $query->where('user_id', $userId);
        }
        else{
            $query->where('device_id', $request->device_id);
        }
        $deleted = $query->delete();
        if (!$deleted) {
            return response()->json([
                'status' => false,
                'message' => 'Movie not found in watchlist'
            ], 404);
        }
        return response()->json([
            'status' => true,
            'message' => 'Movie removed from watchlist successfully'
        ], 200);
    }

}
