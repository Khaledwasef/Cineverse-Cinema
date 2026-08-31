<?php

namespace App\Http\Controllers\Admin;
use App\Models\Booking;
use App\Models\User;
use App\Models\Showtime;
use App\Models\Ticket;
use App\Models\Hall;
use App\Models\Movie;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //
    public function index()
    {
        $totalRevenue = Booking::where('status', 'confirmed')->sum('total_price');
        $totalBookings = Booking::count();
        $totalCustomers = User::where('role', 'visitor')->count();
        $totalMovies = Movie::count();
        
        $latestMovies = Movie::latest()->take(3)->get();
        
        $recentBookings = Booking::with(['user', 'showtime.movie', 'showtime.hall'])
            ->latest()
            ->take(5)
            ->get();
            
        // Revenue Chart Data (Last 7 days)
        $revenueData = Booking::where('status', 'confirmed')
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->selectRaw('DATE(created_at) as date, SUM(total_price) as total')
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get()
            ->pluck('total', 'date')
            ->toArray();

        // Fill in missing days with 0
        $chartDates = [];
        $chartRevenues = [];
        for ($i = 6; $i >= 0; $i--) {
            $dateStr = now()->subDays($i)->format('Y-m-d');
            $chartDates[] = \Carbon\Carbon::parse($dateStr)->format('M d');
            $chartRevenues[] = $revenueData[$dateStr] ?? 0;
        }

        // Top Movies Chart Data (By ticket sales)
        $topMoviesData = \Illuminate\Support\Facades\DB::table('tickets')
            ->join('bookings', 'tickets.booking_id', '=', 'bookings.id')
            ->join('showtimes', 'bookings.showtime_id', '=', 'showtimes.id')
            ->join('movies', 'showtimes.movie_id', '=', 'movies.id')
            ->where('bookings.status', 'confirmed')
            ->select('movies.title', \Illuminate\Support\Facades\DB::raw('COUNT(tickets.id) as tickets_sold'))
            ->groupBy('movies.id', 'movies.title')
            ->orderByDesc('tickets_sold')
            ->take(5)
            ->get();
            
        $topMovieLabels = $topMoviesData->pluck('title')->toArray();
        $topMovieSales = $topMoviesData->pluck('tickets_sold')->toArray();

        return view('admin.dashboard', compact(
            'totalRevenue', 'totalBookings', 'totalCustomers', 'totalMovies', 
            'latestMovies', 'recentBookings', 
            'chartDates', 'chartRevenues', 'topMovieLabels', 'topMovieSales'
        ));
    }
}
