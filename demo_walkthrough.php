<?php

/*
 |--------------------------------------------------------------------------
 |  CINEVERSE — Interactive Demo Walkthrough
 |--------------------------------------------------------------------------
 |  Run with:  php demo_walkthrough.php
 |  (add  plain  to disable colors for plain terminals)
 |
 |  Walks through the whole platform: catalog, showtimes, halls, users,
 |  booking flow, PDF tickets and the JSON API.
 */

$plain = isset($argv[1]) && $argv[1] === 'plain';

final class Demo
{
    private static bool $color;

    public static function init(bool $plain): void
    {
        self::$color = ! $plain;
    }

    public static function c(string $text, string $bg = 'none'): string
    {
        $map = [
            'none' => '',
            'red' => "\033[31m",
            'green' => "\033[32m",
            'yellow' => "\033[33m",
            'blue' => "\033[34m",
            'magenta' => "\033[35m",
            'cyan' => "\033[36m",
            'white' => "\033[97m",
            'dim' => "\033[90m",
            'bgred' => "\033[48;5;52m\033[97m",
            'bgdark' => "\033[48;5;232m\033[97m",
            'bold' => "\033[1m",
            'reset' => "\033[0m",
        ];

        if (! self::$color) {
            return $text;
        }

        if ($bg === 'bold') {
            return $map['bold'] . $text . $map['reset'];
        }

        return ($map[$bg] ?? '') . $text . $map['reset'];
    }

    public static function banner(): void
    {
        $line = str_repeat('═', 64);
        echo self::c("\n" . $line . "\n", 'red');
        echo self::c("   ██████ ██ ███    ███████ ██    ██ ███████ ██████   ██████  ███████ \n", 'red');
        echo self::c("  ██      ██ ████   ██      ██    ██ ██      ██   ██ ██    ██ ██      \n", 'red');
        echo self::c("  ██      ██ ██ ██  █████   ██    ██ █████   ██████  ██    ██ ███████ \n", 'red');
        echo self::c("  ██      ██ ██  ██ ██       ██  ██  ██      ██   ██ ██    ██      ██ \n", 'red');
        echo self::c("   ██████ ██ ██   ██ ███████   ████   ███████ ██   ██  ██████  ███████ \n", 'red');
        echo self::c($line . "\n\n", 'red');
        echo self::c('   Cinema Booking Platform — Laravel 12 · Blade · MySQL · Vite/Tailwind', 'dim') . "\n";
        echo self::c('   Interactive Demo Walkthrough', 'bold') . "\n\n";
    }

    public static function section(string $title): void
    {
        echo "\n" . self::c('┌──────────────────────────────────────────────────────────────', 'cyan') . "\n";
        echo self::c('  ▶ ' . $title, 'cyan') . "\n";
        echo self::c('└──────────────────────────────────────────────────────────────', 'cyan') . "\n";
    }

    public static function step(string $label, string $value, string $status = 'green'): void
    {
        $bar = self::c('  • ', 'dim');
        echo $bar . self::c(str_pad($label, 42, '.') . ' ', 'white')
            . self::c($value, $status) . "\n";
    }

    public static function ok(string $msg): void
    {
        echo '   ' . self::c('[OK] ', 'green') . $msg . "\n";
    }

    public static function info(string $msg): void
    {
        echo '   ' . self::c('[i]  ', 'cyan') . $msg . "\n";
    }

    public static function emptyln(): void
    {
        echo "\n";
    }
}

require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use App\Models\Movie;
use App\Models\Hall;
use App\Models\Showtime;
use App\Models\Booking;
use App\Models\Ticket;
use App\Models\Watchlist;
use Carbon\Carbon;

Demo::init($plain);
Demo::banner();

/* =========================================================
   1. PLATFORM OVERVIEW
========================================================= */
Demo::section('1 · Platform Overview');

$start = microtime(true);
$totalRevenue = Booking::where('status', 'confirmed')->sum('total_price');
$ticketsSold = Ticket::count();
$upcoming = Showtime::where('date', '>=', Carbon::today()->toDateString())->count();

Demo::step('Registered users', number_format(User::count()) . ' accounts');
Demo::step('Movies in catalog', number_format(Movie::count()) . ' titles');
Demo::step('Cinema halls', number_format(Hall::count()) . ' halls');
Demo::step('Scheduled showtimes', number_format(Showtime::count()) . ' upcoming');
Demo::step('Live bookings', number_format(Booking::count()));
Demo::step('Tickets issued', number_format($ticketsSold));
Demo::step('Confirmed revenue', number_format($totalRevenue, 2) . ' EGP');
Demo::step('Watchlist entries', number_format(Watchlist::count()));
Demo::emptyln();

/* =========================================================
   2. MOVIE CATALOG
========================================================= */
Demo::section('2 · Movie Catalog (Now Showing)');

$movies = Movie::where('status', 'showing')->get();
foreach ($movies as $movie) {
    $stars = str_repeat('★', round($movie->rating / 2)) . str_repeat('☆', 5 - round($movie->rating / 2));
    Demo::step(
        $movie->title . ' (' . $movie->director . ')',
        $movie->rating . ' ' . $stars,
        'yellow'
    );
    Demo::info('   genre=' . $movie->genre . ' · ' . $movie->duration . ' min · '
        . $movie->language . ' · ' . strtoupper($movie->age_rating));
}

$comingSoon = Movie::where('status', 'coming_soon')->count();
Demo::info("Coming soon: {$comingSoon} titles waiting to premiere.");
Demo::emptyln();

/* =========================================================
   3. HALLS & AUDITORIUMS
========================================================= */
Demo::section('3 · Halls & Auditoriums');

foreach (Hall::all() as $hall) {
    $status = $hall->status === 'active' ? Demo::c('[ACTIVE]', 'green') : Demo::c('[INACTIVE]', 'red');
    Demo::step(
        $hall->name,
        $hall->type . ' · ' . $hall->capacity . ' seats ' . $status,
        'white'
    );
}
Demo::emptyln();

/* =========================================================
   4. UPCOMING SHOWTIMES
========================================================= */
Demo::section('4 · Upcoming Showtimes (next 7 days)');

$sevenDays = Carbon::now()->addDays(7);
$showtimes = Showtime::with(['movie', 'hall'])
    ->whereBetween('date', [Carbon::today()->toDateString(), $sevenDays->toDateString()])
    ->orderBy('date')
    ->orderBy('start_time')
    ->take(12)
    ->get();

foreach ($showtimes as $st) {
    $when = Carbon::parse($st->date)->format('D, d M') . ' @ ' . Carbon::parse($st->start_time)->format('H:i');
    Demo::step(
        $st->movie->title ?? '?',
        $when . '  → ' . ($st->hall->name ?? '?') . '  ·  ' . number_format($st->ticket_price, 0) . ' EGP',
        'cyan'
    );
}
Demo::emptyln();

/* =========================================================
   5. ROLES & DEMO ACCOUNTS
========================================================= */
Demo::section('5 · Roles & Demo Accounts');

Demo::info('Email                                   Password    Role');
foreach (User::orderBy('id')->get() as $user) {
    $roleC = match ($user->role) {
        'admin' => 'yellow',
        'staff' => 'blue',
        default => 'green',
    };
    Demo::step(
        $user->email,
        'password    ' . str_pad($user->role, 7) . ' (' . $user->name . ')',
        $roleC
    );
}
Demo::emptyln();

/* =========================================================
   6. BOOKING FLOW DEMONSTRATION
========================================================= */
Demo::section('6 · Booking Flow');
Demo::info('Showing how the same seat-pricing logic the visitor form uses produces a booking.');

$demoShowtime = Showtime::with(['movie', 'hall'])->orderBy('date')->first();
if ($demoShowtime) {
    Demo::ok('Chosen showtime: '
        . $demoShowtime->movie->title . ' — '
        . Carbon::parse($demoShowtime->date)->format('d M Y') . ' @ '
        . Carbon::parse($demoShowtime->start_time)->format('H:i'));

    $seats = ['A5', 'A6', 'E1', 'E2'];
    $total = 0;
    foreach ($seats as $seat) {
        $price = str_starts_with($seat, 'E')
            ? $demoShowtime->ticket_price * 1.5
            : $demoShowtime->ticket_price;
        $total += $price;
        Demo::step(
            'Seat ' . $seat . ($seat[0] === 'E' ? ' (VIP ×1.5)' : ' (Regular)'),
            number_format($price, 2) . ' EGP',
            'yellow'
        );
    }
    Demo::step('Total for 4 seats', number_format($total, 2) . ' EGP', 'red');
    Demo::step('Database stores', $demoShowtime->movie->title, 'green');
} else {
    Demo::info('No showtimes found to demonstrate the booking flow.');
}
Demo::emptyln();

/* =========================================================
   7. PDF TICKET GENERATION
========================================================= */
Demo::section('7 · PDF Ticket Generation (dompdf)');

$demoBooking = Booking::with(['showtime.movie', 'showtime.hall'])->where('status', 'confirmed')->first();
if ($demoBooking) {
    $pdfDir = storage_path('app/demo');
    if (! is_dir($pdfDir)) {
        mkdir($pdfDir, 0775, true);
    }
    try {
        $pdf = Barryvdh\DomPDF\Facade\Pdf::loadView('visitor.pdf_ticket', ['booking' => $demoBooking]);
        $pdfFile = $pdfDir . '/CINEVERSE-Ticket-CNV-' . str_pad($demoBooking->id, 5, '0', STR_PAD_LEFT) . '.pdf';
        file_put_contents($pdfFile, $pdf->output());
        Demo::ok('PDF generated → ' . str_replace(base_path(), '.', $pdfFile)
            . ' (' . number_format(filesize($pdfFile)) . ' bytes)');
        Demo::info('Booking CNV-000' . $demoBooking->id . ' · seats ' . $demoBooking->seat_numbers
            . ' · ' . number_format($demoBooking->total_price, 2) . ' EGP');
    } catch (\Throwable $e) {
        Demo::info('PDF generation skipped: ' . $e->getMessage());
    }
} else {
    Demo::info('No confirmed bookings to generate a PDF for.');
}
Demo::emptyln();

/* =========================================================
   8. JWT / JSON API
========================================================= */
Demo::section('8 · JSON REST API');

$appUrl = env('APP_URL', 'http://localhost:8000');
$apiRoutes = [
    'GET ' . $appUrl . '/api/movies' => 'List all movies as JSON',
    'GET ' . $appUrl . '/api/movies/{id}' => 'Single movie payload',
];

foreach ($apiRoutes as $route => $desc) {
    Demo::step($route, $desc, 'magenta');
}

if (function_exists('curl_init')) {
    $ch = curl_init($appUrl . '/api/movies');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    $body = curl_exec($ch);
    curl_close($ch);
    if (is_string($body)) {
        $data = json_decode($body, true);
        if (is_array($data)) {
            Demo::ok('/api/movies returned ' . count($data) . ' movie JSON object(s)');
        }
    }
}
Demo::emptyln();

/* =========================================================
   9. AI CHAT ASSISTANT
========================================================= */
Demo::section('9 · AI Cinema Assistant (Gemini)');

$hasKey = filled(env('GEMINI_API_KEY'));
Demo::step('Gemini API key', $hasKey ? 'configured' : 'not configured', $hasKey ? 'green' : 'yellow');
Demo::info('The floating robot button on the visitor site opens a live chat that answers '
    . 'questions about the movies and showtimes.');
Demo::emptyln();

/* =========================================================
   10. WRAP UP
========================================================= */
Demo::section('10 · Wrap Up');

$elapsed = round(microtime(true) - $start, 2);
Demo::ok('Walkthrough completed in ' . $elapsed . 's.');
Demo::info('Demo admin:        admin.demo@cineverse.test / password');
Demo::info('Demo visitor:      ahmed.visitor@cineverse.test / password');
Demo::info('Run the server:    php artisan serve  →  http://127.0.0.1:8000');
Demo::info('Generate this walkthrough again with the same demo data (idempotent seeder).');
echo Demo::c("\n" . str_repeat('═', 64) . "\n\n", 'red');