@extends('layouts.admin')

@section('title', 'Add Showtime — CINEVERSE')

@section('content')

<style>

    /* =====================================================
       CREATE SHOWTIME PAGE
    ===================================================== */

    .create-showtime-page {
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

    .back-btn {
        height: 40px;
        padding: 0 15px;

        display: inline-flex;
        align-items: center;
        gap: 8px;

        border: 1px solid var(--border);
        border-radius: 7px;

        background: rgba(255,255,255,.035);
        color: #777;

        font-size: 9px;
        font-weight: 600;

        text-decoration: none;

        transition: .25s;
    }

    .back-btn:hover {
        color: #fff;
        background: rgba(255,255,255,.07);
        border-color: rgba(255,255,255,.15);
    }


    /* =====================================================
       FORM LAYOUT
    ===================================================== */

    .showtime-form {
        display: grid;
        grid-template-columns: minmax(0, 1.5fr) minmax(280px, .8fr);
        gap: 20px;
        align-items: start;
    }


    /* =====================================================
       CARD
    ===================================================== */

    .form-card {
        margin-bottom: 20px;

        border: 1px solid var(--border);
        border-radius: 11px;

        background: var(--surface);

        overflow: hidden;
    }

    .form-card:last-child {
        margin-bottom: 0;
    }

    .form-card-header {
        min-height: 63px;
        padding: 0 20px;

        display: flex;
        align-items: center;
        gap: 11px;

        border-bottom: 1px solid var(--border);
    }

    .form-card-icon {
        width: 32px;
        height: 32px;

        display: flex;
        align-items: center;
        justify-content: center;

        flex-shrink: 0;

        border-radius: 7px;

        color: var(--red);
        background: rgba(229,9,20,.09);

        font-size: 11px;
    }

    .form-card-header h3 {
        color: #fff;
        font-size: 12px;
        font-weight: 700;
    }

    .form-card-header p {
        color: #555;
        font-size: 8px;
        margin-top: 3px;
    }

    .form-card-body {
        padding: 22px;
    }


    /* =====================================================
       FORM GRID
    ===================================================== */

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 18px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-label {
        color: #aaa;
        font-size: 9px;
        font-weight: 600;
    }

    .form-label span {
        color: var(--red);
        margin-left: 2px;
    }


    /* =====================================================
       INPUTS
    ===================================================== */

    .form-control {
        width: 100%;
        height: 42px;

        padding: 0 13px;

        border: 1px solid var(--border);
        border-radius: 7px;

        outline: none;

        background: rgba(255,255,255,.035);
        color: #ddd;

        font-family: 'Inter', 'Cairo', sans-serif;
        font-size: 10px;

        transition: .25s;

        box-sizing: border-box;
    }

    .form-control::placeholder {
        color: #444;
    }

    .form-control:focus {
        border-color: rgba(229,9,20,.45);

        background: rgba(255,255,255,.05);

        box-shadow:
            0 0 0 3px rgba(229,9,20,.04);
    }

    select.form-control {
        cursor: pointer;
    }

    select.form-control option {
        background: #111;
        color: #fff;
    }

    .input-wrapper {
        position: relative;
    }

    .input-wrapper .form-control {
        padding-left: 38px;
    }

    .input-icon {
        position: absolute;

        left: 13px;
        top: 50%;

        transform: translateY(-50%);

        color: #555;

        font-size: 10px;

        pointer-events: none;

        z-index: 2;
    }


    /* =====================================================
       ERROR
    ===================================================== */

    .input-error {
        color: #ef4444;
        font-size: 8px;
        margin-top: -3px;
    }

    .has-error {
        border-color: rgba(239,68,68,.6) !important;
    }


    /* =====================================================
       MOVIE PREVIEW
    ===================================================== */

    .movie-preview {
        display: none;

        overflow: hidden;

        border: 1px solid rgba(255,255,255,.07);
        border-radius: 9px;

        background: rgba(255,255,255,.025);
    }

    .movie-preview.show {
        display: block;
    }

    .movie-preview-poster {
        width: 100%;
        height: 210px;

        object-fit: cover;

        display: block;

        background: #111;
    }

    .movie-preview-content {
        padding: 15px;
    }

    .movie-preview-title {
        color: #fff;

        font-size: 12px;
        font-weight: 700;

        margin-bottom: 7px;
    }

    .movie-preview-meta {
        display: flex;
        flex-wrap: wrap;

        gap: 7px;
    }

    .movie-meta {
        padding: 5px 8px;

        border-radius: 5px;

        color: #777;

        background: rgba(255,255,255,.04);

        font-size: 7px;
    }


    /* =====================================================
       HALL INFO
    ===================================================== */

    .hall-info {
        padding: 15px;

        border: 1px solid rgba(255,255,255,.06);
        border-radius: 8px;

        background: rgba(255,255,255,.025);
    }

    .hall-info-title {
        display: flex;
        align-items: center;
        gap: 8px;

        color: #aaa;

        font-size: 9px;
        font-weight: 700;

        margin-bottom: 12px;
    }

    .hall-info-title i {
        color: var(--red);
    }

    .hall-details {
        display: grid;
        gap: 10px;
    }

    .hall-detail {
        display: flex;
        align-items: center;
        justify-content: space-between;

        padding-bottom: 9px;

        border-bottom: 1px solid rgba(255,255,255,.045);
    }

    .hall-detail:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .hall-detail span {
        color: #555;
        font-size: 8px;
    }

    .hall-detail strong {
        color: #bbb;
        font-size: 8px;
    }


    /* =====================================================
       TIME PREVIEW
    ===================================================== */

    .time-preview {
        padding: 18px;

        display: flex;
        align-items: center;
        justify-content: center;

        gap: 18px;

        border: 1px dashed rgba(255,255,255,.09);
        border-radius: 9px;

        background: rgba(255,255,255,.018);
    }

    .time-box {
        text-align: center;
    }

    .time-label {
        color: #555;

        font-size: 7px;

        text-transform: uppercase;

        letter-spacing: 1px;

        margin-bottom: 6px;
    }

    .time-value {
        color: #fff;

        font-size: 18px;

        font-weight: 700;
    }

    .time-arrow {
        color: var(--red);

        font-size: 12px;
    }


    /* =====================================================
       INFO BOX
    ===================================================== */

    .info-box {
        padding: 15px;

        border: 1px solid rgba(255,255,255,.06);
        border-radius: 8px;

        background: rgba(255,255,255,.025);
    }

    .info-box-title {
        display: flex;
        align-items: center;
        gap: 8px;

        color: #aaa;

        font-size: 9px;
        font-weight: 700;

        margin-bottom: 10px;
    }

    .info-box-title i {
        color: var(--red);
    }

    .info-box p {
        color: #555;

        font-size: 8px;

        line-height: 1.8;
    }


    /* =====================================================
       SUMMARY
    ===================================================== */

    .summary-list {
        display: flex;
        flex-direction: column;
    }

    .summary-item {
        padding: 13px 0;

        display: flex;
        align-items: center;
        justify-content: space-between;

        border-bottom: 1px solid rgba(255,255,255,.045);
    }

    .summary-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .summary-item span {
        color: #555;
        font-size: 8px;
    }

    .summary-item strong {
        color: #bbb;
        font-size: 9px;

        text-align: right;

        max-width: 60%;
    }


    /* =====================================================
       FORM ACTIONS
    ===================================================== */

    .form-actions {
        display: flex;

        align-items: center;
        justify-content: flex-end;

        gap: 10px;

        padding: 18px 20px;

        border-top: 1px solid var(--border);

        background: rgba(255,255,255,.015);
    }

    .cancel-btn {
        height: 40px;

        padding: 0 19px;

        display: inline-flex;

        align-items: center;
        justify-content: center;

        border: 1px solid var(--border);

        border-radius: 7px;

        background: transparent;

        color: #777;

        font-size: 9px;
        font-weight: 600;

        text-decoration: none;

        transition: .25s;
    }

    .cancel-btn:hover {
        color: #fff;

        background: rgba(255,255,255,.05);
    }

    .save-btn {
        height: 40px;

        padding: 0 21px;

        display: inline-flex;

        align-items: center;
        justify-content: center;

        gap: 8px;

        border: none;

        border-radius: 7px;

        background: var(--red);

        color: #fff;

        font-size: 9px;

        font-weight: 700;

        cursor: pointer;

        transition: .25s;

        box-shadow: 0 8px 20px rgba(229,9,20,.15);
    }

    .save-btn:hover {
        background: var(--red-dark);

        transform: translateY(-1px);

        box-shadow: 0 10px 25px rgba(229,9,20,.25);
    }


    /* =====================================================
       RESPONSIVE
    ===================================================== */

    @media(max-width: 1000px) {

        .showtime-form {
            grid-template-columns: 1fr;
        }

    }


    @media(max-width: 650px) {

        .page-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .back-btn {
            width: 100%;
            justify-content: center;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-group.full {
            grid-column: auto;
        }

        .form-card-body {
            padding: 17px;
        }

        .time-preview {
            flex-direction: column;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .cancel-btn,
        .save-btn {
            width: 100%;
        }

    }

</style>


<div class="create-showtime-page">


    <!-- =====================================================
         PAGE HEADER
    ====================================================== -->

    <div class="page-header">

        <div class="page-header-left">

            <h2>
                Add New Showtime
            </h2>

            <p>
                Schedule a movie screening in one of your cinema halls
            </p>

        </div>


        <a
            href="{{ route('admin.showtimes.index') }}"
            class="back-btn"
        >

            <i class="fa-solid fa-arrow-left"></i>

            Back to Showtimes

        </a>

    </div>



    <!-- =====================================================
         FORM
    ====================================================== -->

    <form
        action="{{ route('admin.showtimes.store') }}"
        method="POST"
        class="showtime-form"
        id="showtimeForm"
    >

        @csrf


        <!-- =================================================
             LEFT COLUMN
        ================================================== -->

        <div>


            <!-- =================================================
                 SHOWTIME INFORMATION
            ================================================== -->

            <div class="form-card">

                <div class="form-card-header">

                    <div class="form-card-icon">

                        <i class="fa-solid fa-calendar-plus"></i>

                    </div>


                    <div>

                        <h3>
                            Showtime Information
                        </h3>

                        <p>
                            Select the movie, hall and screening schedule
                        </p>

                    </div>

                </div>


                <div class="form-card-body">

                    <div class="form-grid">


                        <!-- MOVIE -->

                        <div class="form-group full">

                            <label class="form-label">

                                Movie <span>*</span>

                            </label>


                            <div class="input-wrapper">

                                <i class="fa-solid fa-film input-icon"></i>


                                <select
                                    name="movie_id"
                                    id="movie_id"
                                    class="form-control @error('movie_id') has-error @enderror"
                                    required
                                >

                                    <option value="">
                                        Select movie
                                    </option>


                                    @foreach($movies as $movie)

                                        <option
                                            value="{{ $movie->id }}"
                                            data-title="{{ $movie->title }}"
                                            data-poster="{{ $movie->poster ? asset('storage/' . $movie->poster) : '' }}"
                                            data-duration="{{ $movie->duration ?? 'N/A' }}"
                                            {{ old('movie_id') == $movie->id ? 'selected' : '' }}
                                        >

                                            {{ $movie->title }}

                                        </option>

                                    @endforeach

                                </select>

                            </div>


                            @error('movie_id')

                                <div class="input-error">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>



                        <!-- HALL -->

                        <div class="form-group full">

                            <label class="form-label">

                                Cinema Hall <span>*</span>

                            </label>


                            <div class="input-wrapper">

                                <i class="fa-solid fa-building input-icon"></i>


                                <select
                                    name="hall_id"
                                    id="hall_id"
                                    class="form-control @error('hall_id') has-error @enderror"
                                    required
                                >

                                    <option value="">
                                        Select hall
                                    </option>


                                    @foreach($halls as $hall)

                                        <option
                                            value="{{ $hall->id }}"
                                            data-name="{{ $hall->name }}"
                                            data-type="{{ ucfirst($hall->type ?? 'Standard') }}"
                                            data-capacity="{{ $hall->capacity ?? 0 }}"
                                            data-screen="{{ $hall->screen_type ?? 'N/A' }}"
                                            data-sound="{{ $hall->sound_system ?? 'N/A' }}"
                                            {{ old('hall_id') == $hall->id ? 'selected' : '' }}
                                        >

                                            {{ $hall->name }}

                                            @if($hall->type)
                                                — {{ ucfirst($hall->type) }}
                                            @endif

                                        </option>

                                    @endforeach

                                </select>

                            </div>


                            @error('hall_id')

                                <div class="input-error">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>



                        <!-- DATE -->

                        <div class="form-group">

                            <label class="form-label">

                                Showtime Date <span>*</span>

                            </label>


                            <div class="input-wrapper">

                                <i class="fa-solid fa-calendar-day input-icon"></i>


                                <input
                                    type="date"
                                    name="date"
                                    id="date"
                                    value="{{ old('date') }}"
                                    class="form-control @error('date') has-error @enderror"
                                    min="{{ date('Y-m-d') }}"
                                    required
                                >

                            </div>


                            @error('date')

                                <div class="input-error">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>



                        <!-- TICKET PRICE -->

                        <div class="form-group">

                            <label class="form-label">

                                Ticket Price <span>*</span>

                            </label>


                            <div class="input-wrapper">

                                <i class="fa-solid fa-money-bill-wave input-icon"></i>


                                <input
                                    type="number"
                                    name="ticket_price"
                                    value="{{ old('ticket_price') }}"
                                    class="form-control @error('ticket_price') has-error @enderror"
                                    placeholder="e.g. 150"
                                    min="0"
                                    step="0.01"
                                    required
                                >

                            </div>


                            @error('ticket_price')

                                <div class="input-error">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>



                        <!-- START TIME -->

                        <div class="form-group">

                            <label class="form-label">

                                Start Time <span>*</span>

                            </label>


                            <div class="input-wrapper">

                                <i class="fa-solid fa-clock input-icon"></i>


                                <input
                                    type="time"
                                    name="start_time"
                                    id="start_time"
                                    value="{{ old('start_time') }}"
                                    class="form-control @error('start_time') has-error @enderror"
                                    required
                                >

                            </div>


                            @error('start_time')

                                <div class="input-error">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>



                        <!-- END TIME -->

                        <div class="form-group">

                            <label class="form-label">

                                End Time <span>*</span>

                            </label>


                            <div class="input-wrapper">

                                <i class="fa-solid fa-clock input-icon"></i>


                                <input
                                    type="time"
                                    name="end_time"
                                    id="end_time"
                                    value="{{ old('end_time') }}"
                                    class="form-control @error('end_time') has-error @enderror"
                                    required
                                >

                            </div>


                            @error('end_time')

                                <div class="input-error">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>


                    </div>

                </div>

            </div>



            <!-- =================================================
                 SCREENING TIME
            ================================================== -->

            <div class="form-card">

                <div class="form-card-header">

                    <div class="form-card-icon">

                        <i class="fa-solid fa-clock"></i>

                    </div>


                    <div>

                        <h3>
                            Screening Schedule
                        </h3>

                        <p>
                            Review the duration of the scheduled screening
                        </p>

                    </div>

                </div>


                <div class="form-card-body">

                    <div class="time-preview">

                        <div class="time-box">

                            <div class="time-label">
                                Starts
                            </div>

                            <div
                                class="time-value"
                                id="previewStart"
                            >
                                --:--
                            </div>

                        </div>


                        <div class="time-arrow">

                            <i class="fa-solid fa-arrow-right"></i>

                        </div>


                        <div class="time-box">

                            <div class="time-label">
                                Ends
                            </div>

                            <div
                                class="time-value"
                                id="previewEnd"
                            >
                                --:--
                            </div>

                        </div>

                    </div>


                    <div
                        class="info-box"
                        style="margin-top: 15px;"
                    >

                        <div class="info-box-title">

                            <i class="fa-solid fa-circle-info"></i>

                            Scheduling Tip

                        </div>


                        <p>

                            Make sure the selected hall is available during
                            this time and that the screening does not overlap
                            with another showtime in the same hall.

                        </p>

                    </div>

                </div>

            </div>


        </div>



        <!-- =================================================
             RIGHT COLUMN
        ================================================== -->

        <div>


            <!-- =================================================
                 MOVIE PREVIEW
            ================================================== -->

            <div class="form-card">

                <div class="form-card-header">

                    <div class="form-card-icon">

                        <i class="fa-solid fa-film"></i>

                    </div>


                    <div>

                        <h3>
                            Movie Preview
                        </h3>

                        <p>
                            Selected movie information
                        </p>

                    </div>

                </div>


                <div class="form-card-body">


                    <div
                        class="movie-preview"
                        id="moviePreview"
                    >

                        <img
                            src=""
                            id="moviePoster"
                            class="movie-preview-poster"
                            alt="Movie Poster"
                        >


                        <div class="movie-preview-content">

                            <div
                                class="movie-preview-title"
                                id="movieTitle"
                            >
                                Movie Title
                            </div>


                            <div class="movie-preview-meta">

                                <span
                                    class="movie-meta"
                                    id="movieDuration"
                                >
                                    Duration
                                </span>

                                <span
                                    class="movie-meta"
                                    id="movieDate"
                                >
                                    Date
                                </span>

                            </div>

                        </div>

                    </div>


                    <div
                        class="info-box"
                        id="movieEmpty"
                    >

                        <div class="info-box-title">

                            <i class="fa-solid fa-film"></i>

                            No Movie Selected

                        </div>


                        <p>
                            Select a movie from the form to see its information here.
                        </p>

                    </div>


                </div>

            </div>



            <!-- =================================================
                 HALL INFORMATION
            ================================================== -->

            <div class="form-card">

                <div class="form-card-header">

                    <div class="form-card-icon">

                        <i class="fa-solid fa-building"></i>

                    </div>


                    <div>

                        <h3>
                            Hall Information
                        </h3>

                        <p>
                            Selected cinema hall details
                        </p>

                    </div>

                </div>


                <div class="form-card-body">


                    <div
                        class="hall-info"
                        id="hallInfo"
                    >

                        <div class="hall-info-title">

                            <i class="fa-solid fa-circle-info"></i>

                            Hall Details

                        </div>


                        <div class="hall-details">

                            <div class="hall-detail">

                                <span>
                                    Hall
                                </span>

                                <strong id="hallName">
                                    Not selected
                                </strong>

                            </div>


                            <div class="hall-detail">

                                <span>
                                    Type
                                </span>

                                <strong id="hallType">
                                    —
                                </strong>

                            </div>


                            <div class="hall-detail">

                                <span>
                                    Capacity
                                </span>

                                <strong id="hallCapacity">
                                    —
                                </strong>

                            </div>


                            <div class="hall-detail">

                                <span>
                                    Screen
                                </span>

                                <strong id="hallScreen">
                                    —
                                </strong>

                            </div>


                            <div class="hall-detail">

                                <span>
                                    Sound
                                </span>

                                <strong id="hallSound">
                                    —
                                </strong>

                            </div>

                        </div>

                    </div>


                </div>

            </div>



            <!-- =================================================
                 QUICK SUMMARY
            ================================================== -->

            <div class="form-card">

                <div class="form-card-header">

                    <div class="form-card-icon">

                        <i class="fa-solid fa-clipboard-check"></i>

                    </div>


                    <div>

                        <h3>
                            Quick Summary
                        </h3>

                        <p>
                            Showtime configuration overview
                        </p>

                    </div>

                </div>


                <div class="form-card-body">


                    <div class="summary-list">


                        <div class="summary-item">

                            <span>
                                Movie
                            </span>

                            <strong id="summaryMovie">
                                Not selected
                            </strong>

                        </div>


                        <div class="summary-item">

                            <span>
                                Hall
                            </span>

                            <strong id="summaryHall">
                                Not selected
                            </strong>

                        </div>


                        <div class="summary-item">

                            <span>
                                Date
                            </span>

                            <strong id="summaryDate">
                                Not selected
                            </strong>

                        </div>


                        <div class="summary-item">

                            <span>
                                Time
                            </span>

                            <strong id="summaryTime">
                                --:--
                            </strong>

                        </div>


                        <div class="summary-item">

                            <span>
                                Ticket
                            </span>

                            <strong id="summaryPrice">
                                0.00
                            </strong>

                        </div>


                    </div>

                </div>

            </div>


        </div>



        <!-- =================================================
             FORM ACTIONS
        ================================================== -->

        <div
            class="form-card"
            style="grid-column: 1 / -1; margin-bottom: 0;"
        >

            <div class="form-actions">


                <a
                    href="{{ route('admin.showtimes.index') }}"
                    class="cancel-btn"
                >

                    Cancel

                </a>


                <button
                    type="submit"
                    class="save-btn"
                >

                    <i class="fa-solid fa-calendar-check"></i>

                    Create Showtime

                </button>


            </div>

        </div>


    </form>

</div>



<script>

    /* =====================================================
       ELEMENTS
    ===================================================== */

    const movieSelect =
        document.getElementById('movie_id');

    const hallSelect =
        document.getElementById('hall_id');

    const dateInput =
        document.getElementById('date');

    const startTime =
        document.getElementById('start_time');

    const endTime =
        document.getElementById('end_time');

    const ticketPrice =
        document.querySelector(
            'input[name="ticket_price"]'
        );


    /* =====================================================
       MOVIE PREVIEW
    ===================================================== */

    function updateMovie() {

        const option =
            movieSelect.options[
                movieSelect.selectedIndex
            ];

        if (!movieSelect.value) {

            document
                .getElementById('moviePreview')
                .classList.remove('show');

            document
                .getElementById('movieEmpty')
                .style.display = 'block';

            document
                .getElementById('summaryMovie')
                .textContent = 'Not selected';

            return;
        }


        const title =
            option.dataset.title || option.textContent.trim();

        const poster =
            option.dataset.poster;

        const duration =
            option.dataset.duration || 'N/A';


        document
            .getElementById('moviePreview')
            .classList.add('show');


        document
            .getElementById('movieEmpty')
            .style.display = 'none';


        document
            .getElementById('movieTitle')
            .textContent = title;


        document
            .getElementById('movieDuration')
            .textContent =
                duration !== 'N/A'
                    ? duration + ' min'
                    : 'Duration N/A';


        document
            .getElementById('summaryMovie')
            .textContent = title;


        const posterElement =
            document.getElementById('moviePoster');


        if (poster) {

            posterElement.src = poster;

            posterElement.style.display =
                'block';

        } else {

            posterElement.style.display =
                'none';

        }

    }


    /* =====================================================
       HALL PREVIEW
    ===================================================== */

    function updateHall() {

        const option =
            hallSelect.options[
                hallSelect.selectedIndex
            ];


        if (!hallSelect.value) {

            document
                .getElementById('hallName')
                .textContent = 'Not selected';

            document
                .getElementById('hallType')
                .textContent = '—';

            document
                .getElementById('hallCapacity')
                .textContent = '—';

            document
                .getElementById('hallScreen')
                .textContent = '—';

            document
                .getElementById('hallSound')
                .textContent = '—';

            document
                .getElementById('summaryHall')
                .textContent = 'Not selected';

            return;
        }


        const name =
            option.dataset.name || option.textContent.trim();

        const type =
            option.dataset.type || 'N/A';

        const capacity =
            option.dataset.capacity || '0';

        const screen =
            option.dataset.screen || 'N/A';

        const sound =
            option.dataset.sound || 'N/A';


        document
            .getElementById('hallName')
            .textContent = name;


        document
            .getElementById('hallType')
            .textContent = type;


        document
            .getElementById('hallCapacity')
            .textContent =
                capacity + ' seats';


        document
            .getElementById('hallScreen')
            .textContent = screen;


        document
            .getElementById('hallSound')
            .textContent = sound;


        document
            .getElementById('summaryHall')
            .textContent = name;

    }


    /* =====================================================
       TIME PREVIEW
    ===================================================== */

    function updateTime() {

        const start =
            startTime.value || '--:--';

        const end =
            endTime.value || '--:--';


        document
            .getElementById('previewStart')
            .textContent = start;


        document
            .getElementById('previewEnd')
            .textContent = end;


        if (
            startTime.value &&
            endTime.value
        ) {

            document
                .getElementById('summaryTime')
                .textContent =
                    start + ' → ' + end;

        } else {

            document
                .getElementById('summaryTime')
                .textContent =
                    '--:--';

        }

    }


    /* =====================================================
       DATE
    ===================================================== */

    function updateDate() {

        if (!dateInput.value) {

            document
                .getElementById('summaryDate')
                .textContent =
                    'Not selected';

            return;
        }


        const date =
            new Date(
                dateInput.value + 'T00:00:00'
            );


        document
            .getElementById('summaryDate')
            .textContent =
                date.toLocaleDateString(
                    'en-US',
                    {
                        month: 'short',
                        day: 'numeric',
                        year: 'numeric'
                    }
                );

    }


    /* =====================================================
       PRICE
    ===================================================== */

    function updatePrice() {

        const price =
            parseFloat(
                ticketPrice.value
            );


        document
            .getElementById('summaryPrice')
            .textContent =
                !isNaN(price)
                    ? price.toFixed(2)
                    : '0.00';

    }


    /* =====================================================
       EVENTS
    ===================================================== */

    movieSelect.addEventListener(
        'change',
        updateMovie
    );

    hallSelect.addEventListener(
        'change',
        updateHall
    );

    dateInput.addEventListener(
        'change',
        updateDate
    );

    startTime.addEventListener(
        'input',
        updateTime
    );

    endTime.addEventListener(
        'input',
        updateTime
    );

    ticketPrice.addEventListener(
        'input',
        updatePrice
    );


    /* =====================================================
       INITIALIZE
    ===================================================== */

    updateMovie();

    updateHall();

    updateDate();

    updateTime();

    updatePrice();

</script>

@endsection

