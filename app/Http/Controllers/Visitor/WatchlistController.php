<?php

namespace App\Http\Controllers\Visitor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Watchlist;
use Illuminate\Support\Facades\Auth;

class WatchlistController extends Controller
{
    //
    public function index(){
        $watchlists = Watchlist::with('movie')->where('user_id', Auth::id())->get();

        return view('visitor.watchlist', compact('watchlists'));
    }
    public function toggle(Request $request){
        $request->validate([
            'movie_id' => 'required|exists:movies,id'
        ]);

        if (!Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Please log in to manage your watchlist.',
                    'in_watchlist' => false
                ], 401);
            }
            return redirect()->route('login');
        }

        $userId = Auth::id();
        $movieId = $request->movie_id;
        $existing = Watchlist::where('user_id', $userId)->where('movie_id', $movieId)->first();
        if ($existing) {
            $existing->delete();
            $message = 'Movie removed from watchlist successfully';
            $inWatchlist = false;
        }else{
            Watchlist::create([
                'user_id' => $userId,
                'movie_id' => $movieId
            ]);
            $message = 'Movie added to watchlist successfully';
            $inWatchlist = true;
        }

        if ($request->expectsJson()) {
            return response()->json([
                'status' => true,
                'message' => $message,
                'in_watchlist' => $inWatchlist
            ]);
        }

        return back()->with('success', $message);
    }
}
