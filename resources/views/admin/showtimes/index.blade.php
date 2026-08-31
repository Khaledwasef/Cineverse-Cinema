@extends('layouts.admin')

@section('title', 'Showtimes — CINEVERSE')

@section('content')

<style>
    /* =====================================================
       SHOWTIMES PAGE
    ===================================================== */

    .showtimes-page {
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


    /* =====================================================
       ADD BUTTON
    ===================================================== */

    .add-btn {
        height: 40px;
        padding: 0 17px;

        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;

        border-radius: 7px;
        border: none;

        background: var(--red);
        color: #fff;

        font-size: 9px;
        font-weight: 700;

        text-decoration: none;

        transition: .25s;
        box-shadow: 0 8px 20px rgba(229, 9, 20, .15);
    }

    .add-btn:hover {
        background: var(--red-dark);
        transform: translateY(-1px);
        box-shadow: 0 10px 25px rgba(229, 9, 20, .25);
    }


    /* =====================================================
       FILTER CARD
    ===================================================== */

    .filter-card {
        border: 1px solid var(--border);
        border-radius: 11px;

        background: var(--surface);

        margin-bottom: 20px;
        overflow: hidden;
    }

    .filter-body {
        padding: 18px;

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
        color: #777;
        font-size: 8px;
        font-weight: 600;
    }

    .filter-control {
        width: 100%;
        height: 39px;

        padding: 0 12px;

        border: 1px solid var(--border);
        border-radius: 7px;

        background: rgba(255, 255, 255, .035);
        color: #ddd;

        outline: none;

        font-family: 'Inter', 'Cairo', sans-serif;
        font-size: 9px;

        transition: .25s;
    }

    .filter-control:focus {
        border-color: rgba(229, 9, 20, .45);
        background: rgba(255, 255, 255, .05);
    }

    .filter-control::placeholder {
        color: #444;
    }

    select.filter-control option {
        background: #111;
        color: #fff;
    }

    .filter-btn {
        height: 39px;
        padding: 0 17px;

        border: 1px solid var(--border);
        border-radius: 7px;

        background: rgba(255, 255, 255, .035);
        color: #aaa;

        font-size: 9px;
        font-weight: 600;

        cursor: pointer;

        transition: .25s;
    }

    .filter-btn:hover {
        color: #fff;
        background: rgba(255, 255, 255, .07);
    }


    /* =====================================================
       TABLE CARD
    ===================================================== */

    .table-card {
        border: 1px solid var(--border);
        border-radius: 11px;

        background: var(--surface);

        overflow: hidden;
    }

    .table-header {
        min-height: 62px;
        padding: 0 20px;

        display: flex;
        align-items: center;
        justify-content: space-between;

        border-bottom: 1px solid var(--border);
    }

    .table-header-left {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .table-icon {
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

    .table-header h3 {
        color: #fff;
        font-size: 12px;
        font-weight: 700;
    }

    .table-header p {
        color: #555;
        font-size: 8px;
        margin-top: 3px;
    }

    .showtime-count {
        color: #666;
        font-size: 8px;
    }


    /* =====================================================
       TABLE
    ===================================================== */

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .showtimes-table {
        width: 100%;
        min-width: 900px;

        border-collapse: collapse;
    }

    .showtimes-table thead {
        background: rgba(255, 255, 255, .018);
    }

    .showtimes-table th {
        padding: 13px 18px;

        color: #555;

        font-size: 8px;
        font-weight: 700;

        text-align: left;

        border-bottom: 1px solid var(--border);

        white-space: nowrap;
    }

    .showtimes-table td {
        padding: 15px 18px;

        color: #aaa;

        font-size: 9px;

        border-bottom: 1px solid rgba(255, 255, 255, .04);

        vertical-align: middle;
    }

    .showtimes-table tbody tr {
        transition: .2s;
    }

    .showtimes-table tbody tr:hover {
        background: rgba(255, 255, 255, .018);
    }

    .showtimes-table tbody tr:last-child td {
        border-bottom: none;
    }


    /* =====================================================
       MOVIE
    ===================================================== */

    .movie-cell {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .movie-poster {
        width: 38px;
        height: 48px;

        flex-shrink: 0;

        border-radius: 5px;

        object-fit: cover;

        background: rgba(255, 255, 255, .04);
    }

    .movie-placeholder {
        width: 38px;
        height: 48px;

        display: flex;
        align-items: center;
        justify-content: center;

        flex-shrink: 0;

        border-radius: 5px;

        background: rgba(255, 255, 255, .04);

        color: #444;

        font-size: 11px;
    }

    .movie-info strong {
        display: block;

        max-width: 190px;

        color: #ddd;

        font-size: 9px;
        font-weight: 700;

        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .movie-info span {
        display: block;

        color: #555;

        font-size: 7px;

        margin-top: 4px;
    }


    /* =====================================================
       HALL
    ===================================================== */

    .hall-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;

        padding: 6px 9px;

        border-radius: 6px;

        background: rgba(255, 255, 255, .035);

        color: #aaa;

        font-size: 8px;
        font-weight: 600;
    }

    .hall-badge i {
        color: var(--red);
        font-size: 8px;
    }


    /* =====================================================
       DATE
    ===================================================== */

    .date-cell strong {
        display: block;

        color: #bbb;

        font-size: 9px;
    }

    .date-cell span {
        display: block;

        color: #555;

        font-size: 7px;

        margin-top: 4px;
    }


    /* =====================================================
       TIME
    ===================================================== */

    .time-cell {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .time-box {
        padding: 6px 8px;

        border-radius: 5px;

        background: rgba(255, 255, 255, .035);

        color: #bbb;

        font-size: 8px;
        font-weight: 600;
    }

    .time-arrow {
        color: #444;
        font-size: 7px;
    }


    /* =====================================================
       PRICE
    ===================================================== */

    .price {
        color: #ddd;

        font-size: 9px;
        font-weight: 700;
    }

    .price small {
        color: #555;
        font-size: 7px;
        font-weight: 400;
    }


    /* =====================================================
       STATUS
    ===================================================== */

    .status {
        display: inline-flex;
        align-items: center;
        gap: 6px;

        padding: 6px 9px;

        border-radius: 20px;

        font-size: 7px;
        font-weight: 700;
    }

    .status-dot {
        width: 5px;
        height: 5px;

        border-radius: 50%;
    }

    .status-upcoming {
        color: #60a5fa;
        background: rgba(59, 130, 246, .08);
    }

    .status-upcoming .status-dot {
        background: #60a5fa;
    }

    .status-live {
        color: #4ade80;
        background: rgba(34, 197, 94, .08);
    }

    .status-live .status-dot {
        background: #4ade80;
        box-shadow: 0 0 7px rgba(74, 222, 128, .7);
    }

    .status-ended {
        color: #666;
        background: rgba(255, 255, 255, .04);
    }

    .status-ended .status-dot {
        background: #555;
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
        width: 29px;
        height: 29px;

        display: inline-flex;
        align-items: center;
        justify-content: center;

        border: 1px solid var(--border);
        border-radius: 6px;

        background: rgba(255, 255, 255, .025);

        color: #666;

        font-size: 8px;

        text-decoration: none;

        cursor: pointer;

        transition: .2s;
    }

    .action-btn:hover {
        color: #fff;
        background: rgba(255, 255, 255, .07);
    }

    .action-btn.edit:hover {
        color: #60a5fa;
        border-color: rgba(96, 165, 250, .25);
    }

    .action-btn.delete:hover {
        color: #ef4444;
        border-color: rgba(239, 68, 68, .25);
    }


    /* =====================================================
       EMPTY STATE
    ===================================================== */

    .empty-state {
        padding: 65px 20px;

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

        color: #555;

        background: rgba(255, 255, 255, .035);

        font-size: 18px;
    }

    .empty-state h3 {
        color: #aaa;

        font-size: 12px;

        margin-bottom: 6px;
    }

    .empty-state p {
        color: #555;

        font-size: 8px;

        margin-bottom: 18px;
    }


    /* =====================================================
       PAGINATION
    ===================================================== */

    .pagination-wrapper {
        padding: 16px 20px;

        border-top: 1px solid var(--border);

        display: flex;
        justify-content: flex-end;
    }

    /*
       Laravel pagination inherits your application's
       pagination styles.
    */

    .pagination-wrapper nav {
        font-size: 9px;
    }


    /* =====================================================
       RESPONSIVE
    ===================================================== */

    @media(max-width: 900px) {

        .filter-body {
            grid-template-columns: 1fr 1fr;
        }

    }


    @media(max-width: 650px) {

        .page-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .add-btn {
            width: 100%;
        }

        .filter-body {
            grid-template-columns: 1fr;
        }

        .filter-btn {
            width: 100%;
        }

    }
</style>


<div class="showtimes-page">


    <!-- =====================================================
         PAGE HEADER
    ====================================================== -->

    <div class="page-header">

        <div class="page-header-left">

            <h2>
                Showtimes
            </h2>

            <p>
                Manage movie schedules and cinema screenings
            </p>

        </div>


        <a
            href="{{ route('admin.showtimes.create') }}"
            class="add-btn">

            <i class="fa-solid fa-plus"></i>

            Add Showtime

        </a>

    </div>


    <!-- =====================================================
         FILTERS
    ====================================================== -->

    <div class="filter-card">

        <form
            action="{{ route('admin.showtimes.index') }}"
            method="GET"
            class="filter-body">

            <!-- SEARCH -->

            <div class="filter-group">

                <label class="filter-label">
                    Search
                </label>

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    class="filter-control"
                    placeholder="Search movie or hall...">

            </div>


            <!-- MOVIE -->

            <div class="filter-group">

                <label class="filter-label">
                    Movie
                </label>

                <select
                    name="movie_id"
                    class="filter-control">

                    <option value="">
                        All Movies
                    </option>

                    @foreach($movies as $movie)

                    <option
                        value="{{ $movie->id }}"
                        {{ request('movie_id') == $movie->id ? 'selected' : '' }}>
                        {{ $movie->title }}
                    </option>

                    @endforeach

                </select>

            </div>


            <!-- HALL -->

            <div class="filter-group">

                <label class="filter-label">
                    Hall
                </label>

                <select
                    name="hall_id"
                    class="filter-control">

                    <option value="">
                        All Halls
                    </option>

                    @foreach($halls as $hall)

                    <option
                        value="{{ $hall->id }}"
                        {{ request('hall_id') == $hall->id ? 'selected' : '' }}>
                        {{ $hall->name }}
                    </option>

                    @endforeach

                </select>

            </div>


            <button
                type="submit"
                class="filter-btn">

                <i class="fa-solid fa-filter"></i>

                Filter

            </button>

        </form>

    </div>


    <!-- =====================================================
         TABLE
    ====================================================== -->

    <div class="table-card">


        <!-- TABLE HEADER -->

        <div class="table-header">

            <div class="table-header-left">

                <div class="table-icon">

                    <i class="fa-solid fa-calendar-days"></i>

                </div>


                <div>

                    <h3>
                        All Showtimes
                    </h3>

                    <p>
                        Scheduled movie screenings
                    </p>

                </div>

            </div>


            <div class="showtime-count">

                {{ $showtimes->total() }} showtimes

            </div>

        </div>


        @if($showtimes->count())


        <!-- =================================================
                 TABLE
            ================================================== -->

        <div class="table-wrapper">

            <table class="showtimes-table">

                <thead>

                    <tr>

                        <th>
                            MOVIE
                        </th>

                        <th>
                            HALL
                        </th>

                        <th>
                            DATE
                        </th>

                        <th>
                            TIME
                        </th>

                        <th>
                            PRICE
                        </th>

                        <th>
                            STATUS
                        </th>

                        <th>
                            ACTIONS
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @foreach($showtimes as $showtime)

                    @php
                    $start = \Carbon\Carbon::parse(
                        $showtime->date . ' ' . $showtime->start_time
                    );

                    $end = \Carbon\Carbon::parse(
                        $showtime->date . ' ' . $showtime->end_time
                    );

                    if ($end->lt($start)) {
                        $end->addDay();
                    }

                    if(now()->lt($start)) {
                        $status = 'upcoming';
                    } elseif(now()->between($start, $end)) {
                        $status = 'live';
                    } else {
                        $status = 'ended';
                    }
                    @endphp


                    <tr>


                        <!-- MOVIE -->

                        <td>

                            <div class="movie-cell">

                                @if($showtime->movie->poster)

                                <img
                                    src="{{ asset('storage/' . $showtime->movie->poster) }}"
                                    alt="{{ $showtime->movie->title }}"
                                    class="movie-poster">

                                @else

                                <div class="movie-placeholder">

                                    <i class="fa-solid fa-film"></i>

                                </div>

                                @endif


                                <div class="movie-info">

                                    <strong>
                                        {{ $showtime->movie->title }}
                                    </strong>

                                    <span>
                                        ID #{{ $showtime->movie->id }}
                                    </span>

                                </div>

                            </div>

                        </td>


                        <!-- HALL -->

                        <td>

                            <span class="hall-badge">

                                <i class="fa-solid fa-chair"></i>

                                {{ $showtime->hall->name }}

                            </span>

                        </td>


                        <!-- DATE -->

                        <td>

                            <div class="date-cell">

                                <strong>

                                    {{ \Carbon\Carbon::parse($showtime->date)->format('d M Y') }}

                                </strong>

                                <span>

                                    {{ \Carbon\Carbon::parse($showtime->date)->format('l') }}

                                </span>

                            </div>

                        </td>


                        <!-- TIME -->

                        <td>

                            <div class="time-cell">

                                <span class="time-box">

                                    {{ \Carbon\Carbon::parse($showtime->start_time)->format('h:i A') }}

                                </span>

                                <span class="time-arrow">

                                    <i class="fa-solid fa-arrow-right"></i>

                                </span>

                                <span class="time-box">

                                    {{ \Carbon\Carbon::parse($showtime->end_time)->format('h:i A') }}

                                </span>

                            </div>

                        </td>


                        <!-- PRICE -->

                        <td>

                            <span class="price">

                                {{ number_format($showtime->ticket_price, 2) }}

                                <small>EGP</small>

                            </span>

                        </td>


                        <!-- STATUS -->

                        <td>

                            @if($status === 'upcoming')

                            <span class="status status-upcoming">

                                <span class="status-dot"></span>

                                Upcoming

                            </span>

                            @elseif($status === 'live')

                            <span class="status status-live">

                                <span class="status-dot"></span>

                                Now Showing

                            </span>

                            @else

                            <span class="status status-ended">

                                <span class="status-dot"></span>

                                Ended

                            </span>

                            @endif

                        </td>


                        <!-- ACTIONS -->

                        <td>

                            <div class="actions">

                            @if($status === 'upcoming' || $status === 'live')

                                <!-- BOOK TICKETS (POS) -->
                                <a href="{{ route('admin.bookings.create', $showtime) }}"
                                    class="action-btn"
                                    style="color: var(--red); border-color: rgba(229, 9, 20, 0.25);"
                                    title="Book Tickets">
                                    <i class="fa-solid fa-ticket"></i>
                                </a>

                                @endif


                                <!-- VIEW -->

                                <a
                                    href="{{ route('admin.showtimes.show', $showtime) }}"
                                    class="action-btn"
                                    title="View">

                                    <i class="fa-solid fa-eye"></i>

                                </a>


                                <!-- EDIT -->

                                <a
                                    href="{{ route('admin.showtimes.edit', $showtime) }}"
                                    class="action-btn edit"
                                    title="Edit">

                                    <i class="fa-solid fa-pen"></i>

                                </a>


                                <!-- DELETE -->

                                <form
                                    action="{{ route('admin.showtimes.destroy', $showtime) }}"
                                    method="POST"
                                    onsubmit="return swalConfirm(this, event, { title: 'Delete this showtime?', html: 'Are you sure you want to delete this showtime? This action cannot be undone.' })"
                                    style="display:inline;">

                                    @csrf

                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="action-btn delete"
                                        title="Delete">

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


        <!-- =================================================
                 PAGINATION
            ================================================== -->

        <div class="pagination-wrapper">

            {{ $showtimes->withQueryString()->links() }}

        </div>


        @else


        <!-- =================================================
                 EMPTY STATE
            ================================================== -->

        <div class="empty-state">

            <div class="empty-icon">

                <i class="fa-solid fa-calendar-xmark"></i>

            </div>


            <h3>
                No Showtimes Found
            </h3>


            <p>
                There are no showtimes matching your current filters.
            </p>


            <a
                href="{{ route('admin.showtimes.create') }}"
                class="add-btn">

                <i class="fa-solid fa-plus"></i>

                Create First Showtime

            </a>

        </div>

        @endif


    </div>


</div>

@endsection

