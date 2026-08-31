<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MovieController;
use App\Http\Controllers\Admin\HallController;
use App\Http\Controllers\Admin\ShowtimeController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Visitor\HomeController as VisitorHomeController;
use App\Http\Controllers\Visitor\AiChatController;
use App\Http\Controllers\Visitor\WatchlistController;
use App\Http\Controllers\Visitor\BookingController as VisitorBookingController;


Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/login', function () { return view('login'); })->name('login');
Route::get('/register', function () { return view('register'); });
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/dashboard', function () {
    return auth()->user()->role === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('visitor.index');
})->middleware('auth');

// Admin Routes Group
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Movies
    Route::get('/movies', [MovieController::class, 'index'])->name('movies');
    Route::get('/movies/create', function () { return view('admin.movies.create'); })->name('movies.create');
    Route::post('/movies/create', [MovieController::class, 'store'])->name('movies.store');
    Route::get('/movies/{movie}/edit', [MovieController::class, 'edit'])->name('movies.edit');
    Route::put('/movies/{movie}', [MovieController::class, 'update'])->name('movies.update');
    Route::delete('/movies/{movie}', [MovieController::class, 'destroy'])->name('movies.destroy');
    Route::get('/movies/{movie}', [MovieController::class, 'show'])->name('movies.show');

    // Halls
    Route::get('/halls', [HallController::class, 'index'])->name('halls.index');
    Route::get('/halls/create', [HallController::class, 'create'])->name('halls.create');
    Route::post('/halls', [HallController::class, 'store'])->name('halls.store');
    Route::get('/halls/{hall}/edit', [HallController::class, 'edit'])->name('halls.edit');
    Route::put('/halls/{hall}', [HallController::class, 'update'])->name('halls.update');
    Route::delete('/halls/{hall}', [HallController::class, 'destroy'])->name('halls.destroy');

    // Showtimes
    Route::get('/showtimes', [ShowtimeController::class, 'index'])->name('showtimes.index');
    Route::get('/showtimes/create', [ShowtimeController::class, 'create'])->name('showtimes.create');
    Route::post('/showtimes', [ShowtimeController::class, 'store'])->name('showtimes.store');
    Route::get('/showtimes/{showtime}/edit', [ShowtimeController::class, 'edit'])->name('showtimes.edit');
    Route::put('/showtimes/{showtime}', [ShowtimeController::class, 'update'])->name('showtimes.update');
    Route::delete('/showtimes/{showtime}', [ShowtimeController::class, 'destroy'])->name('showtimes.destroy');
    Route::get('/showtimes/{showtime}', [ShowtimeController::class, 'show'])->name('showtimes.show');

    // Bookings
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/create/{showtime}', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking}/edit', [BookingController::class, 'edit'])->name('bookings.edit');
    Route::put('/bookings/{booking}', [BookingController::class, 'update'])->name('bookings.update');
    Route::delete('/bookings/{booking}', [BookingController::class, 'destroy'])->name('bookings.destroy');
    Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::get('/bookings/{booking}/print', [BookingController::class, 'print'])->name('bookings.print');

    // Users
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
});

// Coming Soon
Route::get('/coming-soon', function () { return view('admin.coming-soon'); })->name('coming-soon');

// Visitor Routes
Route::get('/visitor', [VisitorHomeController::class, 'index'])->name('visitor.index');
Route::post('/ai-chat', [AiChatController::class, 'sendMessage'])->name('ai.chat');
Route::get('/ai-chat/audio', [AiChatController::class, 'generateAudio'])->name('ai.chat.audio');
Route::post('/ai-chat/movie', [AiChatController::class, 'storeMovie'])->name('ai.movie.store');
Route::get('/movie/{id}', [VisitorHomeController::class, 'show'])->name('visitor.movies.show');
Route::get('/my-watchlist', [WatchlistController::class, 'index'])->name('visitor.watchlists.index');
Route::post('/watchlist/toggle', [WatchlistController::class, 'toggle'])->name('visitor.watchlist');
Route::middleware('auth')->group(function () {
    Route::get('/book/showtime/{id}', [VisitorBookingController::class, 'create'])->name('visitor.booking.create');
    Route::post('/book/showtime/{id}', [VisitorBookingController::class, 'store'])->name('visitor.booking.store');
});
Route::get('/my-tickets', [VisitorBookingController::class, 'myTickets'])->name('tickets.index');
Route::get('/my-tickets/{booking}/pdf', [VisitorBookingController::class, 'downloadPdf'])->name('visitor.tickets.pdf');
