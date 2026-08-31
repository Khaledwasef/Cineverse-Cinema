@extends('layouts.admin')

@section('title', 'Edit Booking — CINEVERSE')

@section('content')

<style>
    .booking-edit-page {
        width: 100%;
        padding: 30px 40px;
        max-width: 860px;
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
        padding: 24px;
    }

    .summary-box {
        padding: 16px;
        border-radius: 9px;
        background: rgba(255, 255, 255, .03);
        border: 1px solid var(--border);
        margin-bottom: 22px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        padding: 7px 0;
        font-size: 10px;
    }

    .summary-row .label {
        color: #666;
    }

    .summary-row .value {
        color: #ddd;
        font-weight: 600;
        text-align: right;
    }

    .summary-row .value strong {
        color: #fff;
        font-size: 13px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        color: #999;
        font-size: 9px;
        font-weight: 600;
        margin-bottom: 8px;
        display: block;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .form-control {
        width: 100%;
        height: 42px;
        padding: 0 13px;
        border: 1px solid var(--border);
        border-radius: 8px;
        background: rgba(255, 255, 255, .035);
        color: #ddd;
        outline: none;
        font-family: 'Inter', 'Cairo', sans-serif;
        font-size: 10px;
        transition: .25s;
    }

    .form-control:focus {
        border-color: rgba(229, 9, 20, .5);
        background: rgba(255, 255, 255, .05);
    }

    .form-control option {
        background: #111;
        color: #fff;
    }

    .radio-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
    }

    .radio-card {
        padding: 15px;
        border: 1px solid var(--border);
        border-radius: 9px;
        cursor: pointer;
        transition: .2s;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .radio-card:hover {
        border-color: rgba(255, 255, 255, .15);
        background: rgba(255, 255, 255, .02);
    }

    .radio-card input {
        accent-color: var(--red);
    }

    .radio-card-label {
        display: flex;
        flex-direction: column;
        gap: 3px;
    }

    .radio-card-label strong {
        color: #ddd;
        font-size: 10px;
        text-transform: capitalize;
    }

    .radio-card-label small {
        color: #555;
        font-size: 8px;
    }

    .radio-card:has(input:checked) {
        border-color: var(--red);
        background: rgba(229, 9, 20, .06);
    }

    .actions-row {
        margin-top: 24px;
        display: flex;
        gap: 12px;
        align-items: center;
        justify-content: flex-end;
    }

    .btn {
        height: 42px;
        padding: 0 20px;
        border-radius: 8px;
        font-size: 10px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: .25s;
        border: none;
        font-family: 'Inter', 'Cairo', sans-serif;
    }

    .btn-primary {
        background: var(--red);
        color: #fff;
        box-shadow: 0 8px 20px rgba(229, 9, 20, .2);
    }

    .btn-primary:hover {
        background: var(--red-dark);
    }

    .btn-ghost {
        background: rgba(255, 255, 255, .04);
        border: 1px solid var(--border);
        color: #aaa;
    }

    .btn-ghost:hover {
        color: #fff;
        background: rgba(255, 255, 255, .08);
    }

    @media(max-width: 700px) {
        .booking-edit-page { padding: 20px 15px; }
        .radio-grid { grid-template-columns: 1fr; }
        .actions-row { flex-direction: column; align-items: stretch; }
        .actions-row .btn { justify-content: center; }
    }
</style>

<div class="booking-edit-page">

    <div class="page-header">
        <div class="page-header-left">
            <h2>Edit Booking #{{ $booking->id }}</h2>
            <p>Update the status of this booking</p>
        </div>
        <a href="{{ route('admin.bookings.show', $booking) }}" class="back-btn">
            <i class="fa-solid fa-arrow-left"></i> View Details
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-header-icon"><i class="fa-solid fa-pen-to-square"></i></div>
            <h3>Booking Status</h3>
        </div>

        <div class="card-body">

            <div class="summary-box">
                <div class="summary-row">
                    <span class="label">Movie</span>
                    <span class="value">{{ $booking->showtime?->movie?->title ?? 'N/A' }}</span>
                </div>
                <div class="summary-row">
                    <span class="label">Showtime</span>
                    <span class="value">{{ $booking->showtime?->date }} · {{ $booking->showtime?->start_time }}</span>
                </div>
                <div class="summary-row">
                    <span class="label">Customer</span>
                    <span class="value">{{ $booking->user?->name ?? 'Unknown' }}</span>
                </div>
                <div class="summary-row">
                    <span class="label">Seats</span>
                    <span class="value">{{ $booking->seat_numbers ?? 'N/A' }}</span>
                </div>
                <div class="summary-row">
                    <span class="label">Total Price</span>
                    <span class="value"><strong>{{ number_format($booking->total_price, 2) }} EGP</strong></span>
                </div>
            </div>

            <form
                action="{{ route('admin.bookings.update', $booking) }}"
                method="POST"
            >
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label">Booking Status</label>
                    <div class="radio-grid">
                        <label class="radio-card">
                            <input
                                type="radio"
                                name="status"
                                value="pending"
                                {{ $booking->status === 'pending' ? 'checked' : '' }}
                            >
                            <span class="radio-card-label">
                                <strong>Pending</strong>
                                <small style="color: #f59e0b;">Awaiting confirmation</small>
                            </span>
                        </label>

                        <label class="radio-card">
                            <input
                                type="radio"
                                name="status"
                                value="confirmed"
                                {{ $booking->status === 'confirmed' ? 'checked' : '' }}
                            >
                            <span class="radio-card-label">
                                <strong>Confirmed</strong>
                                <small style="color: #22c55e;">Booking is active</small>
                            </span>
                        </label>

                        <label class="radio-card">
                            <input
                                type="radio"
                                name="status"
                                value="cancelled"
                                {{ $booking->status === 'cancelled' ? 'checked' : '' }}
                            >
                            <span class="radio-card-label">
                                <strong>Cancelled</strong>
                                <small style="color: #ef4444;">Booking voided</small>
                            </span>
                        </label>
                    </div>
                </div>

                @error('status')
                    <p style="color: #ef4444; font-size: 9px; margin: 8px 0;">{{ $message }}</p>
                @enderror

                <div class="actions-row">
                    <a href="{{ route('admin.bookings.index') }}" class="btn btn-ghost">
                        <i class="fa-solid fa-xmark"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-check"></i> Save Changes
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection
