@extends('layouts.admin')

@section('title', 'Booking Details — CINEVERSE')

@section('content')

<style>
    .booking-show-page {
        width: 100%;
        padding: 30px 40px;
    }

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

    .back-btn {
        height: 40px;
        padding: 0 17px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border-radius: 7px;
        background: rgba(255, 255, 255, .04);
        border: 1px solid var(--border);
        color: #aaa;
        font-size: 9px;
        font-weight: 700;
        text-decoration: none;
        transition: .25s;
    }

    .back-btn:hover {
        color: #fff;
        background: rgba(255, 255, 255, .08);
    }

    .grid {
        display: grid;
        grid-template-columns: 1.4fr 1fr;
        gap: 20px;
        align-items: start;
    }

    .card {
        border: 1px solid var(--border);
        border-radius: 11px;
        background: var(--surface);
        overflow: hidden;
    }

    .card-header {
        min-height: 60px;
        padding: 0 20px;
        display: flex;
        align-items: center;
        gap: 11px;
        border-bottom: 1px solid var(--border);
    }

    .card-header-icon {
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

    .card-header h3 {
        color: #fff;
        font-size: 12px;
        font-weight: 700;
    }

    .card-body {
        padding: 22px;
    }

    /* ============ MOVIE ============ */
    .movie-poster {
        width: 100%;
        height: 240px;
        border-radius: 9px;
        object-fit: cover;
        margin-bottom: 18px;
        background: #1a1a1a;
    }

    .movie-title {
        color: #fff;
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .movie-genre {
        color: #666;
        font-size: 9px;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    /* ============ INFO ROWS ============ */
    .info-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 13px 0;
        border-bottom: 1px solid rgba(255, 255, 255, .05);
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-label {
        color: #666;
        font-size: 9px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .info-label i {
        color: #444;
        width: 14px;
        text-align: center;
    }

    .info-value {
        color: #ddd;
        font-size: 10px;
        font-weight: 600;
        text-align: right;
    }

    /* ============ STATUS ============ */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 11px;
        border-radius: 6px;
        font-size: 8px;
        font-weight: 700;
        text-transform: capitalize;
    }

    .status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .status-confirmed { color: #22c55e; background: rgba(34,197,94,.1); }
    .status-pending { color: #f59e0b; background: rgba(245,158,11,.1); }
    .status-cancelled { color: #ef4444; background: rgba(239,68,68,.1); }
    .status-default { color: #888; background: rgba(255,255,255,.06); }

    /* ============ TICKETS TABLE ============ */
    .tickets-table {
        width: 100%;
        border-collapse: collapse;
    }

    .tickets-table th {
        padding: 10px 12px;
        text-align: left;
        color: #555;
        font-size: 8px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
        border-bottom: 1px solid var(--border);
    }

    .tickets-table td {
        padding: 12px;
        color: #bbb;
        font-size: 10px;
        border-bottom: 1px solid rgba(255, 255, 255, .04);
    }

    .tickets-table tbody tr:last-child td { border-bottom: none; }

    .seat-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 42px;
        padding: 5px 9px;
        border-radius: 6px;
        color: #fff;
        background: rgba(229, 9, 20, .15);
        border: 1px solid rgba(229, 9, 20, .3);
        font-size: 9px;
        font-weight: 700;
    }

    /* ============ CUSTOMER ============ */
    .user-cell {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 0;
    }

    .user-avatar {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: rgba(255, 255, 255, .06);
        color: #aaa;
        font-size: 12px;
        font-weight: 700;
        flex-shrink: 0;
    }

    .user-info strong {
        display: block;
        color: #ddd;
        font-size: 11px;
        margin-bottom: 3px;
    }

    .user-info span {
        color: #666;
        font-size: 9px;
    }

    /* ============ TOTAL ============ */
    .total-box {
        margin-top: 16px;
        padding: 18px;
        border-radius: 9px;
        background: rgba(229, 9, 20, .08);
        border: 1px solid rgba(229, 9, 20, .22);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .total-label {
        color: #aaa;
        font-size: 9px;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .total-value {
        color: #fff;
        font-size: 22px;
        font-weight: 800;
    }

    .total-value small {
        color: #777;
        font-size: 10px;
        font-weight: 600;
        margin-left: 4px;
    }

    @media(max-width: 900px) {
        .grid { grid-template-columns: 1fr; }
        .booking-show-page { padding: 20px 15px; }
    }
</style>

<div class="booking-show-page">

    {{-- PAGE HEADER --}}
    <div class="page-header">
        <div class="page-header-left">
            <h2>Booking #{{ $booking->id }}</h2>
            <p>Full booking details and ticket breakdown</p>
        </div>
        <a href="{{ route('admin.bookings.edit', $booking) }}" class="back-btn">
            <i class="fa-solid fa-pen"></i> Edit Booking
        </a>
    </div>

    <div class="grid">

        {{-- LEFT: MOVIE + BOOKING INFO --}}
        <div class="card">
            <div class="card-header">
                <div class="card-header-icon"><i class="fa-solid fa-film"></i></div>
                <h3>Movie & Booking Info</h3>
            </div>
            <div class="card-body">

                @if($booking->showtime?->movie?->poster)
                    <img class="movie-poster" src="{{ asset('storage/' . $booking->showtime->movie->poster) }}" alt="{{ $booking->showtime->movie->title }}">
                @endif

                <div class="movie-title">{{ $booking->showtime?->movie?->title ?? 'Unknown Movie' }}</div>
                <div class="movie-genre">{{ $booking->showtime?->movie?->genre ?? '' }}</div>

                <div class="info-row">
                    <span class="info-label"><i class="fa-solid fa-hashtag"></i> Booking Reference</span>
                    <span class="info-value">CNV-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label"><i class="fa-solid fa-calendar"></i> Date</span>
                    <span class="info-value">{{ $booking->showtime?->date ? \Carbon\Carbon::parse($booking->showtime->date)->format('d M, Y') : 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label"><i class="fa-solid fa-clock"></i> Time</span>
                    <span class="info-value">{{ $booking->showtime?->start_time ?? '--:--' }} → {{ $booking->showtime?->end_time ?? '--:--' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label"><i class="fa-solid fa-building"></i> Hall</span>
                    <span class="info-value">{{ $booking->showtime?->hall?->name ?? 'N/A' }} ({{ $booking->showtime?->hall?->type ?? '' }})</span>
                </div>
                <div class="info-row">
                    <span class="info-label"><i class="fa-solid fa-chair"></i> Seats</span>
                    <span class="info-value">{{ $booking->seat_numbers ?? 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label"><i class="fa-solid fa-ticket"></i> Tickets Count</span>
                    <span class="info-value">{{ $booking->tickets_count }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label"><i class="fa-solid fa-money-bill-wave"></i> Payment Method</span>
                    <span class="info-value" style="text-transform: capitalize;">{{ str_replace('_', ' ', $booking->payment_method ?? 'N/A') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label"><i class="fa-solid fa-circle"></i> Status</span>
                    <span class="info-value">
                        @php
                            $statusClass = match($booking->status) {
                                'confirmed' => 'status-confirmed',
                                'pending' => 'status-pending',
                                'cancelled' => 'status-cancelled',
                                default => 'status-default',
                            };
                        @endphp
                        <span class="status-badge {{ $statusClass }}">
                            <span class="status-dot"></span> {{ $booking->status ?? 'Unknown' }}
                        </span>
                    </span>
                </div>

                <div class="total-box">
                    <span class="total-label">Total Price</span>
                    <span class="total-value">{{ number_format($booking->total_price, 2) }}<small>EGP</small></span>
                </div>

            </div>
        </div>

        {{-- RIGHT: CUSTOMER + TICKETS --}}
        <div>
            <div class="card" style="margin-bottom: 20px;">
                <div class="card-header">
                    <div class="card-header-icon"><i class="fa-solid fa-user"></i></div>
                    <h3>Customer</h3>
                </div>
                <div class="card-body">
                    <div class="user-cell">
                        <div class="user-avatar">{{ strtoupper(substr($booking->user?->name ?? 'U', 0, 1)) }}</div>
                        <div class="user-info">
                            <strong>{{ $booking->user?->name ?? 'Unknown User' }}</strong>
                            <span>{{ $booking->user?->email ?? 'No email' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <div class="card-header-icon"><i class="fa-solid fa-chair"></i></div>
                    <h3>Tickets ({{ $booking->tickets_count }})</h3>
                </div>
                <div class="card-body" style="padding: 10px 22px 18px;">
                    @if($booking->tickets->count())
                        <table class="tickets-table">
                            <thead>
                                <tr>
                                    <th>Seat</th>
                                    <th>Type</th>
                                    <th style="text-align: right;">Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($booking->tickets as $ticket)
                                    <tr>
                                        <td><span class="seat-badge">{{ $ticket->seat_number }}</span></td>
                                        <td>{{ str_starts_with($ticket->seat_number, 'E') ? 'VIP' : 'Regular' }}</td>
                                        <td style="text-align: right; color: #fff; font-weight: 700;">{{ number_format($ticket->price, 2) }} <small style="color:#555;">EGP</small></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p style="color: #555; font-size: 10px; text-align: center; padding: 20px;">No ticket records for this booking.</p>
                    @endif
                </div>
            </div>
        </div>

    </div>

</div>

@endsection
