@extends('layouts.admin')

@section('title', 'Showtime Details — CINEVERSE')

@section('content')

<style>
    /* =====================================================
       SHOWTIME DETAILS PAGE
    ===================================================== */
    .showtime-show-page {
        width: 100%;
        padding: 30px 40px;
    }

    /* =====================================================
       PAGE HEADER
    ===================================================== */
    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 28px;
    }

    .page-header-left h2 {
        font-family: 'Playfair Display', 'Cairo', serif;
        font-size: 30px;
        margin-bottom: 6px;
        color: #fff;
    }

    .page-header-left p {
        color: #666;
        font-size: 10px;
    }

    .header-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .back-btn,
    .edit-btn {
        height: 40px;
        padding: 0 15px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border-radius: 7px;
        font-size: 9px;
        font-weight: 600;
        text-decoration: none;
        transition: .25s;
    }

    .back-btn {
        border: 1px solid var(--border);
        background: rgba(255, 255, 255, .035);
        color: #777;
    }

    .back-btn:hover {
        color: #fff;
        background: rgba(255, 255, 255, .07);
    }

    .edit-btn {
        border: none;
        background: var(--red);
        color: #fff;
        box-shadow: 0 8px 20px rgba(229, 9, 20, .15);
    }

    .edit-btn:hover {
        background: var(--red-dark);
        transform: translateY(-1px);
    }

    /* =====================================================
       HERO
    ===================================================== */
    .showtime-hero {
        position: relative;
        margin-bottom: 20px;
        border: 1px solid var(--border);
        border-radius: 12px;
        background:
            linear-gradient(135deg,
                rgba(229, 9, 20, .08),
                transparent 50%),
            var(--surface);
    }

    .hero-backdrop {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-size: cover;
        background-position: center;
        opacity: 0.15;
        border-radius: 12px;
        z-index: 1;
        mask-image: linear-gradient(to right, transparent, black);
        -webkit-mask-image: linear-gradient(to right, transparent, black);
    }

    .hero-content {
        position: relative;
        z-index: 2;
        width: 100%;
        padding: 28px;
    }

    .hero-top {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 14px;
    }

    .status-badge {
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 8px;
        font-weight: 700;
    }

    .status-active {
        color: #4ade80;
        background: rgba(74, 222, 128, .08);
        border: 1px solid rgba(74, 222, 128, .15);
    }

    .status-past {
        color: #888;
        background: rgba(255, 255, 255, .05);
        border: 1px solid rgba(255, 255, 255, .08);
    }

    .hero-title {
        max-width: 650px;
        color: #fff;
        font-family: 'Playfair Display', 'Cairo', serif;
        font-size: 32px;
        margin-bottom: 10px;
    }

    .hero-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 18px;
        color: #888;
        font-size: 9px;
    }

    .hero-meta span {
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }

    .hero-meta i {
        color: var(--red);
    }

    /* =====================================================
       MAIN GRID
    ===================================================== */
    .showtime-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.5fr) minmax(280px, .8fr);
        gap: 20px;
        align-items: start;
    }

    /* =====================================================
       CARDS
    ===================================================== */
    .info-card {
        margin-bottom: 20px;
        border: 1px solid var(--border);
        border-radius: 11px;
        background: var(--surface);
        overflow: hidden;
    }

    .info-card:last-child {
        margin-bottom: 0;
    }

    .card-header {
        min-height: 62px;
        padding: 0 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        border-bottom: 1px solid var(--border);
    }

    .card-title {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .card-icon {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
        color: var(--red);
        background: rgba(229, 9, 20, .09);
        font-size: 11px;
    }

    .card-title h3 {
        color: #fff;
        font-size: 12px;
        font-weight: 700;
    }

    .card-title p {
        margin-top: 3px;
        color: #555;
        font-size: 8px;
    }

    .card-body {
        padding: 20px;
    }

    /* =====================================================
       MOVIE DETAILS
    ===================================================== */
    .movie-info {
        display: flex;
        gap: 20px;
        align-items: flex-start;
    }

    .movie-poster {
        width: 100px;
        height: 145px;
        flex-shrink: 0;
        border-radius: 8px;
        object-fit: cover;
        background: rgba(255, 255, 255, .04);
        border: 1px solid var(--border);
    }

    .movie-poster-placeholder {
        width: 100px;
        height: 145px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 8px;
        color: #555;
        background: rgba(255, 255, 255, .04);
    }

    .movie-details {
        flex: 1;
        min-width: 0;
    }

    .movie-details h3 {
        color: #fff;
        font-size: 17px;
        margin-bottom: 9px;
    }

    .movie-description {
        color: #666;
        font-size: 9px;
        line-height: 1.8;
        margin-bottom: 15px;
    }

    .movie-info-list {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .movie-tag {
        padding: 7px 10px;
        border-radius: 6px;
        color: #888;
        background: rgba(255, 255, 255, .035);
        border: 1px solid rgba(255, 255, 255, .05);
        font-size: 8px;
    }

    /* =====================================================
       SCHEDULE & STATS
    ===================================================== */
    .schedule-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }

    .schedule-item {
        padding: 15px;
        border: 1px solid rgba(255, 255, 255, .06);
        border-radius: 8px;
        background: rgba(255, 255, 255, .02);
    }

    .schedule-label {
        display: block;
        color: #555;
        font-size: 8px;
        margin-bottom: 7px;
    }

    .schedule-value {
        color: #ddd;
        font-size: 11px;
        font-weight: 600;
    }

    .schedule-value i {
        color: var(--red);
        margin-right: 7px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }

    .stat-box {
        padding: 16px;
        border: 1px solid rgba(255, 255, 255, .06);
        border-radius: 8px;
        background: rgba(255, 255, 255, .02);
    }

    .stat-box-icon {
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 13px;
        border-radius: 7px;
        color: var(--red);
        background: rgba(229, 9, 20, .08);
        font-size: 10px;
    }

    .stat-value {
        display: block;
        color: #fff;
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .stat-label {
        color: #555;
        font-size: 8px;
    }

    .booking-progress {
        margin-top: 18px;
    }

    .progress-info {
        display: flex;
        justify-content: space-between;
        color: #666;
        font-size: 8px;
        margin-bottom: 8px;
    }

    .progress-bar {
        height: 7px;
        overflow: hidden;
        border-radius: 20px;
        background: rgba(255, 255, 255, .05);
    }

    .progress-value {
        height: 100%;
        border-radius: inherit;
        background: var(--red);
    }

    /* =====================================================
       HALL INFO & QUICK ACTIONS
    ===================================================== */
    .hall-name {
        color: #fff;
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .hall-meta {
        display: flex;
        align-items: center;
        gap: 7px;
        color: #666;
        font-size: 9px;
    }

    .hall-meta i {
        color: var(--red);
    }

    .hall-type {
        margin-top: 14px;
        padding: 8px 11px;
        display: inline-flex;
        border-radius: 6px;
        color: #aaa;
        background: rgba(255, 255, 255, .04);
        font-size: 8px;
        text-transform: uppercase;
    }

    .quick-actions {
        display: grid;
        gap: 9px;
    }

    .quick-btn {
        height: 42px;
        padding: 0 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border: 1px solid var(--border);
        border-radius: 7px;
        background: rgba(255, 255, 255, .025);
        color: #888;
        font-size: 9px;
        text-decoration: none;
        transition: .25s;
    }

    .quick-btn:hover {
        color: #fff;
        background: rgba(255, 255, 255, .05);
        border-color: rgba(255, 255, 255, .12);
    }

    .quick-btn i:first-child {
        color: var(--red);
    }

    /* =====================================================
       LIVE HALL LAYOUT (CANVAS)
    ===================================================== */
    .layout-viewport {
        width: 100%;
        height: 600px;
        overflow: auto;
        position: relative;
        background:
            linear-gradient(rgba(255, 255, 255, .025) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255, 255, 255, .025) 1px, transparent 1px);
        background-size: 25px 25px;
        border-radius: 0 0 11px 11px;
    }

    .showtime-canvas {
        position: relative;
        width: 1400px;
        height: 650px;
        transform-origin: 0 0;
        margin: 20px auto;
    }

    .screen-element {
        position: absolute;
        width: 550px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 0 0 50% 50%;
        border-bottom: 5px solid rgba(255, 255, 255, .7);
        color: #666;
        font-size: 8px;
        font-weight: 700;
        letter-spacing: 4px;
        text-shadow: 0 0 15px rgba(255, 255, 255, .2);
    }

    .screen-element::after {
        content: "";
        position: absolute;
        bottom: -7px;
        left: 10%;
        width: 80%;
        height: 15px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .08);
        filter: blur(10px);
    }

    .layout-seat {
        position: absolute;
        width: 44px;
        height: 48px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(255, 255, 255, .15);
        border-radius: 9px 9px 5px 5px;
        background: linear-gradient(145deg, #242424, #111);
        color: #888;
    }

    .layout-seat::before {
        content: "";
        position: absolute;
        top: 5px;
        left: 6px;
        right: 6px;
        height: 17px;
        border-radius: 6px 6px 3px 3px;
        background: #2d2d2d;
        border: 1px solid rgba(255, 255, 255, .08);
    }

    .layout-seat::after {
        content: "";
        position: absolute;
        bottom: 5px;
        left: 8px;
        right: 8px;
        height: 9px;
        border-radius: 3px;
        background: #191919;
    }

    .layout-seat span {
        position: relative;
        z-index: 2;
        margin-top: 17px;
        color: #aaa;
        font-size: 15px;
        font-weight: 700;
    }

    .layout-seat.vip {
        border-color: rgba(212, 175, 55, .45);
        background: linear-gradient(145deg, #3a3015, #17130a);
    }

    .layout-seat.vip::before {
        background: #4a3d19;
    }

    .layout-seat.vip span {
        color: #d4af37;
    }

    .layout-seat.disabled {
        border-color: rgba(80, 150, 255, .5);
        background: linear-gradient(145deg, #142337, #0b1118);
    }

    .layout-seat.disabled::before {
        background: #18304c;
    }

    .layout-seat.disabled span {
        color: #70a9ff;
    }

    .aisle-element {
        position: absolute;
        width: 120px;
        height: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px dashed rgba(255, 255, 255, .12);
        border-radius: 5px;
        background: rgba(255, 255, 255, .015);
        color: #444;
        font-size: 7px;
        letter-spacing: 1px;
    }

    .legend {
        display: flex;
        align-items: center;
        gap: 20px;
        padding: 15px 20px;
        border-top: 1px solid var(--border);
        background: var(--surface);
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 6px;
        color: #555;
        font-size: 9px;
        font-weight: 600;
    }

    .legend-dot {
        width: 11px;
        height: 11px;
        border-radius: 3px;
        background: #252525;
    }

    .legend-dot.vip {
        background: #3a3015;
        border: 1px solid #8d7628;
    }

    .legend-dot.disabled {
        background: #142337;
        border: 1px solid #386da8;
    }

    /* =====================================================
       RESPONSIVE
    ===================================================== */
    @media(max-width: 1000px) {
        .showtime-grid {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 650px) {
        .page-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .header-actions {
            width: 100%;
        }

        .header-actions a {
            flex: 1;
        }

        .hero-title {
            font-size: 25px;
        }

        .movie-info {
            flex-direction: column;
        }

        .schedule-grid,
        .stats-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="showtime-show-page">

    {{-- ==============================================
         PAGE HEADER
    =============================================== --}}
    <div class="page-header">
        <div class="page-header-left">
            <h2>Showtime Details</h2>
            <p>Complete information and booking overview</p>
        </div>

        <div class="header-actions">
            <a href="{{ route('admin.showtimes.index') }}" class="back-btn">
                <i class="fa-solid fa-arrow-left"></i> Back
            </a>
            <a href="{{ route('admin.showtimes.edit', $showtime) }}" class="edit-btn">
                <i class="fa-solid fa-pen"></i> Edit Showtime
            </a>
        </div>
    </div>

    {{-- ==============================================
         HERO
    =============================================== --}}
    <div class="showtime-hero">
        @if($showtime->movie->backdrop ?? false)
        <div class="hero-backdrop" style="background-image: url('{{ asset('storage/' . $showtime->movie->backdrop) }}');"></div>
        @endif

        <div class="hero-content">
            <div class="hero-top">
                @php
                $showDateTime = \Carbon\Carbon::parse($showtime->date . ' ' . $showtime->start_time);
                @endphp

                @if($showDateTime->isFuture())
                <span class="status-badge status-active">UPCOMING</span>
                @else
                <span class="status-badge status-past">COMPLETED</span>
                @endif
            </div>

            <h1 class="hero-title">{{ $showtime->movie->title }}</h1>

            <div class="hero-meta">
                <span>
                    <i class="fa-solid fa-calendar"></i>
                    {{ \Carbon\Carbon::parse($showtime->date)->format('F d, Y') }}
                </span>
                <span>
                    <i class="fa-solid fa-clock"></i>
                    {{ \Carbon\Carbon::parse($showtime->start_time)->format('h:i A') }}
                </span>
                <span>
                    <i class="fa-solid fa-building"></i>
                    {{ $showtime->hall->name }}
                </span>
            </div>
        </div>
    </div>

    {{-- ==============================================
         MAIN GRID (Info & Stats)
    =============================================== --}}
    <div class="showtime-grid">

        {{-- LEFT COLUMN --}}
        <div class="details-column">

            {{-- MOVIE INFORMATION --}}
            <div class="info-card">
                <div class="card-header">
                    <div class="card-title">
                        <div class="card-icon"><i class="fa-solid fa-film"></i></div>
                        <div>
                            <h3>Movie Information</h3>
                            <p>Details about the selected movie</p>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <div class="movie-info">
                        @if($showtime->movie->poster)
                        <img src="{{ asset('storage/' . $showtime->movie->poster) }}" class="movie-poster" alt="{{ $showtime->movie->title }}">
                        @else
                        <div class="movie-poster-placeholder"><i class="fa-solid fa-film"></i></div>
                        @endif

                        <div class="movie-details">
                            <h3>{{ $showtime->movie->title }}</h3>
                            @if($showtime->movie->description)
                            <p class="movie-description">
                                {{ Str::limit($showtime->movie->description, 250) }}
                            </p>
                            @endif

                            <div class="movie-info-list">
                                @if($showtime->movie->genre)
                                <span class="movie-tag">{{ $showtime->movie->genre }}</span>
                                @endif
                                @if($showtime->movie->duration)
                                <span class="movie-tag">{{ $showtime->movie->duration }} min</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- SCHEDULE --}}
            <div class="info-card">
                <div class="card-header">
                    <div class="card-title">
                        <div class="card-icon"><i class="fa-solid fa-calendar-days"></i></div>
                        <div>
                            <h3>Schedule</h3>
                            <p>Showtime date and duration</p>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <div class="schedule-grid">
                        <div class="schedule-item">
                            <span class="schedule-label">DATE</span>
                            <div class="schedule-value">
                                <i class="fa-solid fa-calendar"></i>
                                {{ \Carbon\Carbon::parse($showtime->date)->format('d M Y') }}
                            </div>
                        </div>
                        <div class="schedule-item">
                            <span class="schedule-label">START TIME</span>
                            <div class="schedule-value">
                                <i class="fa-solid fa-play"></i>
                                {{ \Carbon\Carbon::parse($showtime->start_time)->format('h:i A') }}
                            </div>
                        </div>
                        <div class="schedule-item">
                            <span class="schedule-label">END TIME</span>
                            <div class="schedule-value">
                                <i class="fa-solid fa-stop"></i>
                                {{ \Carbon\Carbon::parse($showtime->end_time)->format('h:i A') }}
                            </div>
                        </div>
                        <div class="schedule-item">
                            <span class="schedule-label">TICKET PRICE</span>
                            <div class="schedule-value">
                                <i class="fa-solid fa-ticket"></i>
                                {{ number_format($showtime->ticket_price, 2) }} EGP
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- BOOKING STATISTICS --}}
            <div class="info-card">
                <div class="card-header">
                    <div class="card-title">
                        <div class="card-icon"><i class="fa-solid fa-chart-pie"></i></div>
                        <div>
                            <h3>Booking Statistics</h3>
                            <p>Current reservation overview</p>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    @php
                    $totalSeats = $showtime->hall->capacity ?? 0;


                    $bookedSeats = \App\Models\Ticket::whereHas('booking', function ($query) use ($showtime) {
                    $query->where('showtime_id', $showtime->id)
                    ->where('status', '!=', 'cancelled');
                    })->count();

                    $availableSeats = max(0, $totalSeats - $bookedSeats);
                    $occupancy = $totalSeats > 0 ? ($bookedSeats / $totalSeats) * 100 : 0;

                    $totalprice = \App\Models\Ticket::whereHas('booking', function ($query) use ($showtime) {
                    $query->where('showtime_id', $showtime->id)
                    ->where('status', '!=', 'cancelled');
                    })
                    @endphp

                    <div class="stats-grid">
                        <div class="stat-box">
                            <div class="stat-box-icon"><i class="fa-solid fa-chair"></i></div>
                            <span class="stat-value">{{ $totalSeats }}</span>
                            <span class="stat-label">Total Seats</span>
                        </div>
                        <div class="stat-box">
                            <div class="stat-box-icon"><i class="fa-solid fa-ticket"></i></div>
                            <span class="stat-value">{{ $bookedSeats }}</span>
                            <span class="stat-label">Booked Seats</span>
                        </div>
                        <div class="stat-box">
                            <div class="stat-box-icon"><i class="fa-solid fa-check"></i></div>
                            <span class="stat-value">{{ $availableSeats }}</span>
                            <span class="stat-label">Available Seats</span>
                        </div>
                        <div class="stat-box">
                            <div class="stat-box-icon"><i class="fa-solid fa-percent"></i></div>
                            <span class="stat-value">{{ number_format($occupancy, 0) }}%</span>
                            <span class="stat-label">Occupancy Rate</span>
                        </div>
                        <div class="stat-box">
                            <div class="stat-box-icon"><i class="fa-solid fa-money-bill"></i></div>
                            <span class="stat-value">{{ number_format($totalprice->sum('price'), 2) }}</span>
                            <span class="stat-label">Total Revenue</span>
                        </div>
                    </div>

                    <div class="booking-progress">
                        <div class="progress-info">
                            <span>Hall Occupancy</span>
                            <span>{{ $bookedSeats }} / {{ $totalSeats }}</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-value" style="width: {{ min(100, $occupancy) }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- RIGHT COLUMN --}}
        <div class="side-column">

            {{-- HALL INFORMATION --}}
            <div class="info-card">
                <div class="card-header">
                    <div class="card-title">
                        <div class="card-icon"><i class="fa-solid fa-building"></i></div>
                        <div>
                            <h3>Cinema Hall</h3>
                            <p>Assigned screening hall</p>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <div class="hall-name">{{ $showtime->hall->name }}</div>
                    <div class="hall-meta">
                        <i class="fa-solid fa-chair"></i>
                        {{ $showtime->hall->capacity }} Seats
                    </div>
                    @if($showtime->hall->type)
                    <div class="hall-type">{{ $showtime->hall->type }}</div>
                    @endif
                </div>
            </div>

            {{-- QUICK ACTIONS --}}
            <div class="info-card">
                <div class="card-header">
                    <div class="card-title">
                        <div class="card-icon"><i class="fa-solid fa-bolt"></i></div>
                        <div>
                            <h3>Quick Actions</h3>
                            <p>Manage this showtime</p>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <div class="quick-actions">
                        <a href="{{ route('admin.showtimes.edit', $showtime) }}" class="quick-btn">
                            <span><i class="fa-solid fa-pen"></i> Edit Showtime</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                        <a href="{{ route('admin.halls.edit', $showtime->hall) }}" class="quick-btn">
                            <span><i class="fa-solid fa-building"></i> View Hall</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                        <a href="{{ route('admin.movies.show', $showtime->movie) }}" class="quick-btn">
                            <span><i class="fa-solid fa-film"></i> View Movie</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

        </div>

    </div>

    {{-- ==============================================
         LIVE HALL LAYOUT (FULL WIDTH CANVAS)
    =============================================== --}}
    <div class="info-card" style="margin-top: 10px;">
        <div class="card-header">
            <div class="card-title">
                <div class="card-icon"><i class="fa-solid fa-couch"></i></div>
                <div>
                    <h3>Live Hall Layout</h3>
                    <p>Actual seating arrangement for {{ $showtime->hall->name }}</p>
                </div>
            </div>
        </div>

        {{-- No padding here so the grid edge goes flush --}}
        <div class="layout-viewport">
            <div class="showtime-canvas" id="showtimeCanvas">

                @php
                $layoutData = $showtime->hall->layout;

                if (is_string($layoutData)) {
                $layoutData = json_decode($layoutData, true);
                }
                if (is_string($layoutData)) {
                $layoutData = json_decode($layoutData, true);
                }

                $elements = $layoutData['elements'] ?? [];
                $screen = $layoutData['screen'] ?? ['x' => 350, 'y' => 45];
                @endphp

                @if(empty($elements))
                <div style="text-align: center; padding-top: 100px; color: #888;">
                    <i class="fa-solid fa-triangle-exclamation" style="font-size: 30px; margin-bottom: 15px;"></i>
                    <p>No layout map found for this hall.</p>
                </div>
                @else
                {{-- SCREEN --}}
                <div class="screen-element" style="left: {{ $screen['x'] ?? 350 }}px; top: {{ $screen['y'] ?? 45 }}px;">
                    SCREEN
                </div>

                {{-- ELEMENTS (SEATS & AISLES) --}}
                @foreach($elements as $element)
                @if(($element['type'] ?? '') === 'aisle')
                <div class="aisle-element" style="left: {{ $element['x'] ?? 0 }}px; top: {{ $element['y'] ?? 0 }}px;">
                    AISLE
                </div>
                @else
                <div class="layout-seat {{ $element['type'] ?? 'seat' }}" style="left: {{ $element['x'] ?? 0 }}px; top: {{ $element['y'] ?? 0 }}px;">
                    <span>{{ $element['seat_number'] ?? '—' }}</span>
                </div>
                @endif
                @endforeach
                @endif

            </div>
        </div>

        {{-- LEGEND --}}
        <div class="legend">
            <div class="legend-item"><span class="legend-dot"></span> Standard</div>
            <div class="legend-item"><span class="legend-dot vip"></span> VIP</div>
            <div class="legend-item"><span class="legend-dot disabled"></span> Accessible</div>
        </div>
    </div>

</div>

@endsection

