@extends('layouts.admin')

@section('title', 'Bookings — CINEVERSE')

@section('content')

<style>
    /* =====================================================
       BOOKINGS INDEX PAGE
    ===================================================== */

    .bookings-page {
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

    .add-btn {
        height: 40px;
        padding: 0 16px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border-radius: 7px;
        background: var(--red);
        color: #fff;
        text-decoration: none;
        font-size: 9px;
        font-weight: 700;
        transition: .25s;
        box-shadow: 0 8px 20px rgba(229, 9, 20, .15);
    }

    .add-btn:hover {
        background: var(--red-dark);
        transform: translateY(-1px);
    }

    /* =====================================================
       STAT CARDS
    ===================================================== */

    .booking-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
        margin-bottom: 20px;
    }

    .stat-card {
        padding: 18px;
        border: 1px solid var(--border);
        border-radius: 10px;
        background: var(--surface);
    }

    .stat-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 12px;
    }

    .stat-icon {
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

    .stat-label {
        color: #555;
        font-size: 8px;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .stat-value {
        color: #fff;
        font-size: 21px;
        font-weight: 700;
    }

    /* =====================================================
       FILTER CARD
    ===================================================== */

    .filter-card {
        margin-bottom: 20px;
        padding: 16px;
        border: 1px solid var(--border);
        border-radius: 10px;
        background: var(--surface);
    }

    .filter-form {
        display: grid;
        grid-template-columns: 1.5fr 1fr 1fr auto;
        gap: 12px;
        align-items: end;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .filter-label {
        color: #666;
        font-size: 8px;
        font-weight: 600;
    }

    .filter-control {
        width: 100%;
        height: 38px;
        padding: 0 12px;
        border: 1px solid var(--border);
        border-radius: 7px;
        outline: none;
        background: rgba(255,255,255,.035);
        color: #ddd;
        font-family: 'Inter', 'Cairo', sans-serif;
        font-size: 9px;
        box-sizing: border-box;
    }

    .filter-control:focus {
        border-color: rgba(229,9,20,.45);
    }

    .filter-control option {
        background: #111;
        color: #fff;
    }

    .filter-btn {
        height: 38px;
        padding: 0 16px;
        border: 1px solid var(--border);
        border-radius: 7px;
        background: rgba(255,255,255,.05);
        color: #aaa;
        font-size: 9px;
        font-weight: 600;
        cursor: pointer;
        transition: .25s;
    }

    .filter-btn:hover {
        color: #fff;
        background: rgba(255,255,255,.08);
    }

    /* =====================================================
       TABLE CARD
    ===================================================== */

    .table-card {
        border: 1px solid var(--border);
        border-radius: 10px;
        background: var(--surface);
        overflow: hidden;
    }

    .table-header {
        min-height: 63px;
        padding: 0 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid var(--border);
    }

    .table-title {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .table-title-icon {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
        color: var(--red);
        background: rgba(229,9,20,.09);
        font-size: 11px;
    }

    .table-title h3 {
        color: #fff;
        font-size: 12px;
        font-weight: 700;
    }

    .table-title p {
        color: #555;
        font-size: 8px;
        margin-top: 3px;
    }

    .booking-count {
        color: #555;
        font-size: 8px;
    }

    /* =====================================================
       TABLE
    ===================================================== */

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .bookings-table {
        width: 100%;
        min-width: 1050px;
        border-collapse: collapse;
    }

    .bookings-table th {
        padding: 13px 15px;
        text-align: left;
        color: #555;
        background: rgba(255,255,255,.018);
        border-bottom: 1px solid var(--border);
        font-size: 8px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
        white-space: nowrap;
    }

    .bookings-table td {
        padding: 15px;
        color: #aaa;
        border-bottom: 1px solid rgba(255,255,255,.045);
        font-size: 9px;
        vertical-align: middle;
    }

    .bookings-table tbody tr {
        transition: .2s;
    }

    .bookings-table tbody tr:hover {
        background: rgba(255,255,255,.018);
    }

    .bookings-table tbody tr:last-child td {
        border-bottom: none;
    }

    /* =====================================================
       BOOKING ID
    ===================================================== */

    .booking-id {
        color: #fff;
        font-weight: 700;
        white-space: nowrap;
    }

    .booking-id small {
        display: block;
        margin-top: 4px;
        color: #444;
        font-size: 7px;
    }

    /* =====================================================
       USER
    ===================================================== */

    .user-cell {
        display: flex;
        align-items: center;
        gap: 9px;
        min-width: 150px;
    }

    .user-avatar {
        width: 30px;
        height: 30px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: rgba(255,255,255,.06);
        color: #aaa;
        font-size: 9px;
        font-weight: 700;
    }

    .user-info strong {
        display: block;
        color: #ccc;
        font-size: 9px;
    }

    .user-info span {
        display: block;
        margin-top: 3px;
        color: #444;
        font-size: 7px;
    }

    /* =====================================================
       MOVIE
    ===================================================== */

    .movie-cell {
        min-width: 170px;
    }

    .movie-name {
        color: #ccc;
        font-size: 9px;
        font-weight: 600;
    }

    .movie-hall {
        margin-top: 4px;
        color: #444;
        font-size: 7px;
    }

    /* =====================================================
       SHOWTIME
    ===================================================== */

    .showtime-cell {
        min-width: 120px;
    }

    .showtime-date {
        color: #bbb;
        font-size: 9px;
        font-weight: 600;
    }

    .showtime-time {
        margin-top: 4px;
        color: #555;
        font-size: 8px;
    }

    /* =====================================================
       TICKETS
    ===================================================== */

    .tickets-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 8px;
        border-radius: 5px;
        color: #aaa;
        background: rgba(255,255,255,.045);
        font-size: 8px;
        white-space: nowrap;
    }

    .tickets-badge i {
        color: var(--red);
        font-size: 8px;
    }

    /* =====================================================
       PRICE
    ===================================================== */

    .price {
        color: #fff;
        font-size: 9px;
        font-weight: 700;
        white-space: nowrap;
    }

    .currency {
        color: #555;
        font-size: 7px;
        margin-left: 2px;
    }

    /* =====================================================
       PAYMENT
    ===================================================== */

    .payment-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: #888;
        font-size: 8px;
        text-transform: capitalize;
        white-space: nowrap;
    }

    .payment-badge i {
        color: #555;
    }

    /* =====================================================
       STATUS
    ===================================================== */

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 9px;
        border-radius: 5px;
        font-size: 7px;
        font-weight: 700;
        text-transform: capitalize;
        white-space: nowrap;
    }

    .status-dot {
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: currentColor;
    }

    .status-confirmed {
        color: #22c55e;
        background: rgba(34,197,94,.08);
    }

    .status-pending {
        color: #f59e0b;
        background: rgba(245,158,11,.08);
    }

    .status-cancelled {
        color: #ef4444;
        background: rgba(239,68,68,.08);
    }

    .status-completed {
        color: #60a5fa;
        background: rgba(96,165,250,.08);
    }

    .status-default {
        color: #888;
        background: rgba(255,255,255,.05);
    }

    /* =====================================================
       ACTIONS
    ===================================================== */

    .actions {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .action-btn {
        width: 30px;
        height: 30px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--border);
        border-radius: 6px;
        background: rgba(255,255,255,.025);
        color: #666;
        text-decoration: none;
        font-size: 9px;
        cursor: pointer;
        transition: .2s;
    }

    .action-btn:hover {
        color: #fff;
        background: rgba(255,255,255,.07);
    }

    .action-btn.delete:hover {
        color: #ef4444;
        border-color: rgba(239,68,68,.3);
    }

    /* =====================================================
       EMPTY STATE
    ===================================================== */

    .empty-state {
        padding: 70px 20px;
        text-align: center;
    }

    .empty-icon {
        width: 55px;
        height: 55px;
        margin: 0 auto 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        color: #444;
        background: rgba(255,255,255,.035);
        font-size: 18px;
    }

    .empty-state h3 {
        color: #777;
        font-size: 12px;
        margin-bottom: 6px;
    }

    .empty-state p {
        color: #444;
        font-size: 8px;
    }

    /* =====================================================
       PAGINATION
    ===================================================== */

    .pagination-wrapper {
        padding: 18px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-top: 1px solid var(--border);
    }

    .pagination-info {
        color: #555;
        font-size: 8px;
    }

    .pagination {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .pagination a,
    .pagination span {
        min-width: 28px;
        height: 28px;
        padding: 0 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--border);
        border-radius: 6px;
        color: #666;
        background: rgba(255,255,255,.025);
        text-decoration: none;
        font-size: 8px;
        box-sizing: border-box;
    }

    .pagination a:hover {
        color: #fff;
        background: rgba(255,255,255,.06);
    }

    .pagination .active {
        color: #fff;
        background: var(--red);
        border-color: var(--red);
    }

    /* =====================================================
       RESPONSIVE
    ===================================================== */

    @media(max-width: 1100px) {
        .booking-stats {
            grid-template-columns: repeat(2, 1fr);
        }

        .filter-form {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media(max-width: 700px) {
        .bookings-page {
            padding: 20px 15px;
        }

        .page-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .add-btn {
            width: 100%;
        }

        .booking-stats {
            grid-template-columns: 1fr;
        }

        .filter-form {
            grid-template-columns: 1fr;
        }

        .pagination-wrapper {
            flex-direction: column;
            gap: 15px;
            align-items: flex-start;
        }
    }
</style>


<div class="bookings-page">

    {{-- =====================================================
         PAGE HEADER
    ====================================================== --}}

    <div class="page-header">

        <div class="page-header-left">

            <h2>
                Bookings
            </h2>

            <p>
                Manage and monitor all cinema ticket bookings
            </p>

        </div>

    </div>


    {{-- =====================================================
         STATISTICS
    ====================================================== --}}

    <div class="booking-stats">

        <div class="stat-card">

            <div class="stat-card-top">

                <div class="stat-label">
                    Total Bookings
                </div>

                <div class="stat-icon">
                    <i class="fa-solid fa-ticket"></i>
                </div>

            </div>

            <div class="stat-value">
                {{ $bookings->total() }}
            </div>

        </div>


        <div class="stat-card">

            <div class="stat-card-top">

                <div class="stat-label">
                    Confirmed
                </div>

                <div class="stat-icon">
                    <i class="fa-solid fa-circle-check"></i>
                </div>

            </div>

            <div class="stat-value">
                {{ $bookings->where('status', 'confirmed')->count() }}
            </div>

        </div>


        <div class="stat-card">

            <div class="stat-card-top">

                <div class="stat-label">
                    Pending
                </div>

                <div class="stat-icon">
                    <i class="fa-solid fa-clock"></i>
                </div>

            </div>

            <div class="stat-value">
                {{ $bookings->where('status', 'pending')->count() }}
            </div>

        </div>


        <div class="stat-card">

            <div class="stat-card-top">

                <div class="stat-label">
                    Revenue
                </div>

                <div class="stat-icon">
                    <i class="fa-solid fa-money-bill-wave"></i>
                </div>

            </div>

            <div class="stat-value">
                {{ number_format($bookings->sum('total_price'), 2) }}
            </div>

        </div>

    </div>


    {{-- =====================================================
         FILTERS
    ====================================================== --}}

    <div class="filter-card">

        <form
            action="{{ route('admin.bookings.index') }}"
            method="GET"
            class="filter-form"
        >

            <div class="filter-group">

                <label class="filter-label">
                    Search
                </label>

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    class="filter-control"
                    placeholder="Booking ID, customer name..."
                >

            </div>


            <div class="filter-group">

                <label class="filter-label">
                    Status
                </label>

                <select
                    name="status"
                    class="filter-control"
                >

                    <option value="">
                        All Statuses
                    </option>

                    <option
                        value="pending"
                        {{ request('status') == 'pending' ? 'selected' : '' }}
                    >
                        Pending
                    </option>

                    <option
                        value="confirmed"
                        {{ request('status') == 'confirmed' ? 'selected' : '' }}
                    >
                        Confirmed
                    </option>

                    <option
                        value="completed"
                        {{ request('status') == 'completed' ? 'selected' : '' }}
                    >
                        Completed
                    </option>

                    <option
                        value="cancelled"
                        {{ request('status') == 'cancelled' ? 'selected' : '' }}
                    >
                        Cancelled
                    </option>

                </select>

            </div>


            <div class="filter-group">

                <label class="filter-label">
                    Payment Method
                </label>

                <select
                    name="payment_method"
                    class="filter-control"
                >

                    <option value="">
                        All Methods
                    </option>

                    <option
                        value="cash"
                        {{ request('payment_method') == 'cash' ? 'selected' : '' }}
                    >
                        Cash
                    </option>

                    <option
                        value="card"
                        {{ request('payment_method') == 'card' ? 'selected' : '' }}
                    >
                        Card
                    </option>

                    <option
                        value="online"
                        {{ request('payment_method') == 'online' ? 'selected' : '' }}
                    >
                        Online
                    </option>

                </select>

            </div>


            <button
                type="submit"
                class="filter-btn"
            >

                <i class="fa-solid fa-filter"></i>

                Filter

            </button>

        </form>

    </div>


    {{-- =====================================================
         BOOKINGS TABLE
    ====================================================== --}}

    <div class="table-card">

        <div class="table-header">

            <div class="table-title">

                <div class="table-title-icon">
                    <i class="fa-solid fa-ticket"></i>
                </div>

                <div>

                    <h3>
                        All Bookings
                    </h3>

                    <p>
                        Booking records and ticket information
                    </p>

                </div>

            </div>

            <div class="booking-count">
                {{ $bookings->total() }} bookings
            </div>

        </div>


        @if($bookings->count())

            <div class="table-wrapper">

                <table class="bookings-table">

                    <thead>

                        <tr>

                            <th>
                                Booking
                            </th>

                            <th>
                                Customer
                            </th>

                            <th>
                                Movie / Hall
                            </th>

                            <th>
                                Showtime
                            </th>

                            <th>
                                Tickets
                            </th>

                            <th>
                                Total
                            </th>

                            <th>
                                Payment
                            </th>

                            <th>
                                Status
                            </th>

                            <th>
                                Actions
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @foreach($bookings as $booking)

                            <tr>

                                {{-- BOOKING --}}

                                <td>

                                    <div class="booking-id">

                                        #{{ $booking->id }}

                                        <small>
                                            {{ $booking->created_at?->format('M d, Y') }}
                                        </small>

                                    </div>

                                </td>


                                {{-- CUSTOMER --}}

                                <td>

                                    <div class="user-cell">

                                        <div class="user-avatar">

                                            {{ strtoupper(
                                                substr(
                                                    $booking->user?->name ?? 'U',
                                                    0,
                                                    1
                                                )
                                            ) }}

                                        </div>

                                        <div class="user-info">

                                            <strong>
                                                {{ $booking->user?->name ?? 'Unknown User' }}
                                            </strong>

                                            <span>
                                                {{ $booking->user?->email ?? 'No email' }}
                                            </span>

                                        </div>

                                    </div>

                                </td>


                                {{-- MOVIE / HALL --}}

                                <td>

                                    <div class="movie-cell">

                                        <div class="movie-name">

                                            {{ $booking->showtime?->movie?->title ?? 'Unknown Movie' }}

                                        </div>

                                        <div class="movie-hall">

                                            <i class="fa-solid fa-building"></i>

                                            {{ $booking->showtime?->hall?->name ?? 'Unknown Hall' }}

                                        </div>

                                    </div>

                                </td>


                                {{-- SHOWTIME --}}

                                <td>

                                    <div class="showtime-cell">

                                        <div class="showtime-date">

                                            {{ $booking->showtime?->date
                                                ? \Carbon\Carbon::parse($booking->showtime->date)->format('M d, Y')
                                                : 'N/A'
                                            }}

                                        </div>

                                        <div class="showtime-time">

                                            {{ $booking->showtime?->start_time ?? '--:--' }}

                                            →

                                            {{ $booking->showtime?->end_time ?? '--:--' }}

                                        </div>

                                    </div>

                                </td>


                                {{-- TICKETS --}}

                                <td>

                                    <span class="tickets-badge">

                                        <i class="fa-solid fa-ticket"></i>

                                        {{ $booking->tickets_count }}

                                        {{ $booking->tickets_count == 1 ? 'Ticket' : 'Tickets' }}

                                    </span>

                                </td>


                                {{-- TOTAL PRICE --}}

                                <td>

                                    <div class="price">

                                        {{ number_format($booking->total_price, 2) }}

                                        <span class="currency">
                                            EGP
                                        </span>

                                    </div>

                                </td>


                                {{-- PAYMENT --}}

                                <td>

                                    <span class="payment-badge">

                                        @if($booking->payment_method === 'cash')

                                            <i class="fa-solid fa-money-bill"></i>

                                        @elseif($booking->payment_method === 'card')

                                            <i class="fa-solid fa-credit-card"></i>

                                        @else

                                            <i class="fa-solid fa-globe"></i>

                                        @endif

                                        {{ $booking->payment_method ?? 'N/A' }}

                                    </span>

                                </td>


                                {{-- STATUS --}}

                                <td>

                                    @php

                                        $statusClass = match($booking->status) {

                                            'confirmed' => 'status-confirmed',

                                            'pending' => 'status-pending',

                                            'cancelled' => 'status-cancelled',

                                            'completed' => 'status-completed',

                                            default => 'status-default',

                                        };

                                    @endphp

                                    <span class="status-badge {{ $statusClass }}">

                                        <span class="status-dot"></span>

                                        {{ $booking->status ?? 'Unknown' }}

                                    </span>

                                </td>


                                {{-- ACTIONS --}}

                                <td>

                                    <div class="actions">

                                        @if($booking->status === 'pending')
                                            <form action="{{ route('admin.bookings.update', $booking) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status" value="confirmed">
                                                <button type="submit" class="action-btn" title="Confirm Booking" style="color: #22c55e; border-color: rgba(34,197,94,0.3);" onmouseover="this.style.background='rgba(34,197,94,0.1)'" onmouseout="this.style.background='rgba(255,255,255,.025)'">
                                                    <i class="fa-solid fa-check"></i>
                                                </button>
                                            </form>
                                        @endif

                                        <form
                                            action="{{ route('admin.bookings.destroy', $booking) }}"
                                            method="POST"
                                            onsubmit="return swalConfirm(this, event, { title: 'Delete this booking?', html: 'Are you sure you want to delete this booking? This action cannot be undone.' })"
                                            style="display:inline;"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="action-btn delete"
                                                title="Delete"
                                            >
                                                <i class="fa-solid fa-trash"></i>
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>


            {{-- PAGINATION --}}

            <div class="pagination-wrapper">

                <div class="pagination-info">

                    Showing
                    {{ $bookings->firstItem() ?? 0 }}
                    –
                    {{ $bookings->lastItem() ?? 0 }}
                    of
                    {{ $bookings->total() }}
                    bookings

                </div>


                <div class="pagination">

                    {{ $bookings->withQueryString()->links() }}

                </div>

            </div>

        @else

            <div class="empty-state">

                <div class="empty-icon">

                    <i class="fa-solid fa-ticket"></i>

                </div>

                <h3>
                    No Bookings Found
                </h3>

                <p>
                    There are no bookings matching your current filters.
                </p>

            </div>

        @endif

    </div>

</div>

@endsection

