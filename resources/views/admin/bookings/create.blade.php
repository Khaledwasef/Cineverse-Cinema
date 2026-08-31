@extends('layouts.admin')

@section('title', 'Book Tickets (POS) — CINEVERSE')

@section('toastErrors', '1')

@section('content')

<style>
    /* =====================================================
       CREATE BOOKING PAGE (POS)
    ===================================================== */
    .create-booking-page {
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
        background: rgba(255, 255, 255, .035);
        color: #777;
        font-size: 9px;
        font-weight: 600;
        text-decoration: none;
        transition: .25s;
    }

    .back-btn:hover {
        color: #fff;
        background: rgba(255, 255, 255, .07);
    }

    /* =====================================================
       LAYOUT
    ===================================================== */
    .booking-form {
        display: grid;
        grid-template-columns: minmax(0, 1.5fr) minmax(300px, .8fr);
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
        background: rgba(229, 9, 20, .09);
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
       FORM
    ===================================================== */
    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-bottom: 18px;
    }

    .form-label {
        color: #aaa;
        font-size: 9px;
        font-weight: 600;
    }

    .form-label span {
        color: var(--red);
    }

    .input-wrapper {
        position: relative;
    }

    .input-icon {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: #555;
        font-size: 10px;
        pointer-events: none;
    }

    .form-control {
        width: 100%;
        height: 42px;
        padding: 0 13px 0 38px;
        border: 1px solid var(--border);
        border-radius: 7px;
        outline: none;
        background: rgba(255, 255, 255, .035);
        color: #ddd;
        font-family: 'Inter', 'Cairo', sans-serif;
        font-size: 10px;
        box-sizing: border-box;
        transition: .25s;
    }

    .form-control:focus {
        border-color: rgba(229, 9, 20, .45);
        background: rgba(255, 255, 255, .05);
        box-shadow: 0 0 0 3px rgba(229, 9, 20, .04);
    }

    select.form-control option {
        background: #111;
        color: #fff;
    }

    .has-error {
        border-color: #ef4444 !important;
    }

    .input-error {
        color: #ef4444;
        font-size: 8px;
    }

    /* =====================================================
       SHOWTIME INFO (Static)
    ===================================================== */
    .showtime-movie {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
        padding-bottom: 16px;
        border-bottom: 1px solid rgba(255, 255, 255, .05);
    }

    .showtime-movie-icon {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: rgba(229, 9, 20, .1);
        color: var(--red);
        font-size: 13px;
    }

    .showtime-movie-title {
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .showtime-movie-subtitle {
        color: #555;
        font-size: 8px;
    }

    .showtime-details {
        display: grid;
        gap: 11px;
    }

    .showtime-detail {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding-bottom: 10px;
        border-bottom: 1px solid rgba(255, 255, 255, .04);
    }

    .showtime-detail:last-child {
        padding-bottom: 0;
        border-bottom: none;
    }

    .showtime-detail span {
        color: #555;
        font-size: 8px;
    }

    .showtime-detail strong {
        color: #bbb;
        font-size: 9px;
        text-align: right;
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
        gap: 15px;
        border-bottom: 1px solid rgba(255, 255, 255, .045);
    }

    .summary-item:last-child {
        border-bottom: none;
    }

    .summary-item span {
        color: #555;
        font-size: 8px;
    }

    .summary-item strong {
        color: #bbb;
        font-size: 9px;
        text-align: right;
    }

    .total-row {
        margin-top: 12px;
        padding: 15px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-radius: 8px;
        background: rgba(229, 9, 20, .08);
        border: 1px solid rgba(229, 9, 20, .15);
    }

    .total-row span {
        color: #aaa;
        font-size: 9px;
        font-weight: 600;
    }

    .total-row strong {
        color: #fff;
        font-size: 16px;
    }

    /* =====================================================
       LIVE HALL LAYOUT (CANVAS)
    ===================================================== */
    .layout-viewport {
        width: 100%;
        height: 500px;
        overflow: auto;
        position: relative;
        background:
            linear-gradient(rgba(255, 255, 255, .025) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255, 255, 255, .025) 1px, transparent 1px);
        background-size: 25px 25px;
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
        cursor: pointer;
        /* Clickable */
        transition: 0.2s;
    }

    .layout-seat:hover:not(.booked) {
        transform: scale(1.05);
        box-shadow: 0 0 10px rgba(255, 255, 255, 0.1);
    }

    /* Selected State */
    .layout-seat.selected {
        border-color: #4ade80;
        background: linear-gradient(145deg, #166534, #14532d);
    }

    .layout-seat.selected span {
        color: #fff;
    }

    /* Booked State (Disabled) */
    .layout-seat.booked {
        border-color: var(--red);
        background: linear-gradient(145deg, #7f1d1d, #450a0a);
        cursor: not-allowed;
        opacity: 0.7;
    }

    .layout-seat.booked span {
        color: #fca5a5;
        text-decoration: line-through;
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

    .layout-seat.selected::before {
        background: #22c55e;
    }

    .layout-seat.booked::before {
        background: #b91c1c;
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
        pointer-events: none;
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

    .legend-dot.selected {
        background: #166534;
        border: 1px solid #4ade80;
    }

    .legend-dot.booked {
        background: #7f1d1d;
        border: 1px solid var(--red);
    }

    /* =====================================================
       ACTIONS
    ===================================================== */
    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding: 18px 20px;
        border-top: 1px solid var(--border);
        background: rgba(255, 255, 255, .015);
    }

    .cancel-btn,
    .save-btn {
        height: 40px;
        padding: 0 20px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border-radius: 7px;
        font-size: 9px;
        font-weight: 700;
        transition: .25s;
        cursor: pointer;
    }

    .cancel-btn {
        border: 1px solid var(--border);
        background: transparent;
        color: #777;
        text-decoration: none;
    }

    .cancel-btn:hover {
        color: #fff;
        background: rgba(255, 255, 255, .05);
    }

    .save-btn {
        border: none;
        background: var(--red);
        color: #fff;
        box-shadow: 0 8px 20px rgba(229, 9, 20, .15);
    }

    .save-btn:hover {
        background: var(--red-dark);
        transform: translateY(-1px);
    }

    .save-btn:disabled {
        background: #555;
        cursor: not-allowed;
        box-shadow: none;
        transform: none;
    }
</style>

<div class="create-booking-page">

    {{-- PAGE HEADER --}}
    <div class="page-header">
        <div class="page-header-left">
            <h2>Point of Sale (POS)</h2>
            <p>Book tickets for {{ $showtime->movie->title }}</p>
        </div>

        <a href="{{ route('admin.showtimes.index') }}" class="back-btn">
            <i class="fa-solid fa-arrow-left"></i>
            Back to Showtimes
        </a>
    </div>

<form action="{{ route('admin.bookings.store') }}" method="POST" class="booking-form" id="bookingForm">
        @csrf

        <!-- Hidden Inputs for logic -->
        <input type="hidden" name="showtime_id" value="{{ $showtime->id }}">
        <input type="hidden" name="seats" id="selectedSeatsInput" value="">
        <input type="hidden" name="total_price" id="totalPriceInput" value="0">

        {{-- LEFT COLUMN: SEAT MAP --}}
        <div class="form-card" style="grid-column: 1 / 2; margin-bottom: 0;">
            <div class="form-card-header">
                <div class="form-card-icon"><i class="fa-solid fa-couch"></i></div>
                <div>
                    <h3>Select Seats</h3>
                    <p>Click on available seats to add them to the booking</p>
                </div>
            </div>

            <div class="layout-viewport">
                <div class="showtime-canvas" id="showtimeCanvas">
                    @php
                    $layoutData = $showtime->hall->layout;
                    if (is_string($layoutData)) { $layoutData = json_decode($layoutData, true); }
                    if (is_string($layoutData)) { $layoutData = json_decode($layoutData, true); }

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

                    {{-- SEATS --}}
                    @foreach($elements as $element)
                    @if(($element['type'] ?? '') === 'aisle')
                    <div class="aisle-element" style="left: {{ $element['x'] ?? 0 }}px; top: {{ $element['y'] ?? 0 }}px;">AISLE</div>
                    @else
                    @php
                    $seatNum = $element['seat_number'] ?? '';
                    $isBooked = in_array($seatNum, $bookedSeats);
                    @endphp
                    <div
                        class="layout-seat {{ $element['type'] ?? 'seat' }} {{ $isBooked ? 'booked' : '' }}"
                        style="left: {{ $element['x'] ?? 0 }}px; top: {{ $element['y'] ?? 0 }}px;"
                        data-seat="{{ $seatNum }}">
                        <span>{{ $seatNum }}</span>
                    </div>
                    @endif
                    @endforeach
                    @endif
                </div>
            </div>

            {{-- LEGEND --}}
            <div class="legend">
                <div class="legend-item"><span class="legend-dot"></span> Available</div>
                <div class="legend-item"><span class="legend-dot selected"></span> Selected</div>
                <div class="legend-item"><span class="legend-dot booked"></span> Booked</div>
            </div>
        </div>

        {{-- RIGHT COLUMN: CHECKOUT --}}
        <div>

            {{-- SHOWTIME INFO --}}
            <div class="form-card">
                <div class="form-card-header">
                    <div class="form-card-icon"><i class="fa-solid fa-film"></i></div>
                    <div>
                        <h3>Showtime Info</h3>
                        <p>Currently selected screening</p>
                    </div>
                </div>
                <div class="form-card-body">
                    <div class="showtime-movie">
                        <div class="showtime-movie-icon"><i class="fa-solid fa-film"></i></div>
                        <div>
                            <div class="showtime-movie-title">{{ $showtime->movie->title }}</div>
                            <div class="showtime-movie-subtitle">{{ $showtime->hall->name }}</div>
                        </div>
                    </div>
                    <div class="showtime-details">
                        <div class="showtime-detail">
                            <span>Date</span>
                            <strong>{{ \Carbon\Carbon::parse($showtime->date)->format('d M Y') }}</strong>
                        </div>
                        <div class="showtime-detail">
                            <span>Time</span>
                            <strong>{{ \Carbon\Carbon::parse($showtime->start_time)->format('h:i A') }} → {{ \Carbon\Carbon::parse($showtime->end_time)->format('h:i A') }}</strong>
                        </div>
                        <div class="showtime-detail">
                            <span>Ticket Price</span>
                            <strong id="basePrice" data-price="{{ $showtime->ticket_price }}">{{ number_format($showtime->ticket_price, 2) }} EGP</strong>
                        </div>
                    </div>
                </div>
            </div>

            {{-- PAYMENT METHOD --}}
            <div class="form-card">
                <div class="form-card-body">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Payment Method <span>*</span></label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-credit-card input-icon"></i>
                            <select name="payment_method" class="form-control" required>
                                <option value="cash">Cash (POS)</option>
                                <option value="card">Credit Card Terminal</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            {{-- SUMMARY & CHECKOUT --}}
            <div class="form-card">
                <div class="form-card-header">
                    <div class="form-card-icon"><i class="fa-solid fa-receipt"></i></div>
                    <div>
                        <h3>Checkout</h3>
                        <p>Finalize the booking</p>
                    </div>
                </div>
                <div class="form-card-body">
                    <div class="summary-list">
                        <div class="summary-item">
                            <span>Selected Seats</span>
                            <strong id="selectedSeatsList">None</strong>
                        </div>
                        <div class="summary-item">
                            <span>Tickets Count</span>
                            <strong id="summaryTicketsCount">0</strong>
                        </div>
                    </div>

                    <div class="total-row">
                        <span>Total Amount</span>
                        <strong id="summaryTotal">0.00 EGP</strong>
                    </div>

                    <button type="submit" class="save-btn" id="submitBtn" style="width: 100%; margin-top: 15px; height: 45px; font-size: 11px;" disabled>
                        <i class="fa-solid fa-check-circle"></i> Confirm Booking
                    </button>
                </div>
            </div>

        </div>

    </form>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const seats = document.querySelectorAll('.layout-seat:not(.booked)');
        const selectedSeatsInput = document.getElementById('selectedSeatsInput');
        const totalPriceInput = document.getElementById('totalPriceInput');
        const submitBtn = document.getElementById('submitBtn');

        const selectedSeatsList = document.getElementById('selectedSeatsList');
        const summaryTicketsCount = document.getElementById('summaryTicketsCount');
        const summaryTotal = document.getElementById('summaryTotal');

        const basePrice = parseFloat(document.getElementById('basePrice').dataset.price);

        let selectedSeats = [];

        seats.forEach(seat => {
            seat.addEventListener('click', function() {
                const seatNum = this.dataset.seat;

                if (this.classList.contains('selected')) {
                    // Deselect
                    this.classList.remove('selected');
                    selectedSeats = selectedSeats.filter(s => s !== seatNum);
                } else {
                    // Select
                    this.classList.add('selected');
                    selectedSeats.push(seatNum);
                }

                updateCheckout();
            });
        });

        function updateCheckout() {
            const count = selectedSeats.length;
            const total = count * basePrice;

            // Update UI
            selectedSeatsList.textContent = count > 0 ? selectedSeats.join(', ') : 'None';
            summaryTicketsCount.textContent = count;
            summaryTotal.textContent = total.toFixed(2) + ' EGP';

            // Update Hidden Inputs for Form Submission
            selectedSeatsInput.value = selectedSeats.join(',');
            totalPriceInput.value = total;

            // Enable/Disable Submit Button
            submitBtn.disabled = count === 0;
        }
    });
</script>

@endsection
