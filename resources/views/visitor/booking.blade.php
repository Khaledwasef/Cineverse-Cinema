@extends('layouts.visitor')

@section('title', 'CINEVERSE — Book Tickets')

@section('toastErrors', '1')

@push('styles')
<style>
    .cinema-screen { height: 70px; background: white; width: 100%; transform: perspective(200px) rotateX(-5deg); box-shadow: 0 20px 50px rgba(255,255,255,0.3); margin-bottom: 50px; border-radius: 4px; }
    .seats-grid { display: flex; flex-direction: column; gap: 15px; align-items: center; margin-bottom: 40px; }
    .seat-row { display: flex; gap: 10px; justify-content: center; }

    .seat-checkbox { display: none; }
    .seat-label { width: 35px; height: 35px; background: #333; border-radius: 6px 6px 2px 2px; cursor: pointer; transition: .3s; display: flex; align-items: center; justify-content: center; font-size: 10px; color: transparent; border-bottom: 3px solid #111; }
    .seat-label:hover { background: #555; }

    /* VIP Seat Styles */
    .vip-label { background: #b8860b; border-bottom: 3px solid #8a6306; }
    .vip-label:hover { background: #d4af37; }

    .seat-checkbox:checked + .seat-label { background: var(--red); color: white; border-bottom-color: var(--red-dark); }
    .seat-checkbox:checked + .vip-label { background: #ffdf00; color: black; border-bottom-color: #b8860b; }

    .seat-checkbox:disabled + .seat-label { background: #1a1a1a; cursor: not-allowed; border-bottom-color: #000; color: #444; }
    
    .booking-summary { background: var(--card); padding: 25px; border-radius: 12px; border: 1px solid var(--border); }
</style>
@endpush

@section('content')
<section style="padding: 120px 7% 100px; display: grid; grid-template-columns: 2fr 1fr; gap: 40px;">

    <div>
        <h2 style="font-family: 'Playfair Display'; font-size: 28px; margin-bottom: 30px;">Select Your Seats</h2>

        <div style="background: #111; padding: 40px; border-radius: 12px; border: 1px solid var(--border); text-align: center;">
            <div class="cinema-screen"></div>

            <form id="bookingForm" action="{{ route('visitor.booking.store', $showtime->id) }}" method="POST">
                @csrf
                <div class="seats-grid">
                    @php $rows = ['A', 'B', 'C', 'D', 'E']; $cols = 8; @endphp

                    @foreach($rows as $row)
                        <div class="seat-row">
                            <span style="width: 20px; color: #666; display: flex; align-items: center; justify-content: center;">{{ $row }}</span>
                            @for($i = 1; $i <= $cols; $i++)
                                @php
                                    $seatId = $row . $i;
                                    $isBooked = in_array($seatId, $bookedSeats);
                                    $isVip = $row == 'E';
                                @endphp

                                <div>
                                    <input type="checkbox" name="seats[]" value="{{ $seatId }}" id="seat-{{ $seatId }}" class="seat-checkbox {{ $isVip ? 'vip-checkbox' : 'standard-checkbox' }}" {{ $isBooked ? 'disabled' : '' }} data-price="{{ $isVip ? ($showtime->ticket_price * 1.5) : $showtime->ticket_price }}">
                                    <label for="seat-{{ $seatId }}" class="seat-label {{ $isVip ? 'vip-label' : '' }}">
                                        @if($isBooked) <i class="fa-solid fa-xmark"></i> @else {{ $seatId }} @endif
                                    </label>
                                </div>
                            @endfor
                        </div>
                    @endforeach
                </div>

                <div style="display: flex; justify-content: center; gap: 20px; font-size: 13px; color: #aaa; margin-top: 20px;">
                    <div style="display: flex; align-items: center; gap: 8px;"><div style="width: 15px; height: 15px; background: #333; border-radius: 3px;"></div> Standard</div>
                    <div style="display: flex; align-items: center; gap: 8px;"><div style="width: 15px; height: 15px; background: #b8860b; border-radius: 3px;"></div> VIP (Row E)</div>
                    <div style="display: flex; align-items: center; gap: 8px;"><div style="width: 15px; height: 15px; background: var(--red); border-radius: 3px;"></div> Selected</div>
                    <div style="display: flex; align-items: center; gap: 8px;"><div style="width: 15px; height: 15px; background: #1a1a1a; border-radius: 3px;"></div> Booked</div>
                </div>
            </form>
        </div>
    </div>

    <div>
        <div class="booking-summary">
            <img src="{{ $showtime->movie->poster ? asset('storage/' . $showtime->movie->poster) : asset('images/movie-placeholder.svg') }}" style="width: 100px; border-radius: 8px; margin-bottom: 20px;">
            <h3 style="font-size: 20px; margin-bottom: 10px;">{{ $showtime->movie->title }}</h3>
            <p style="color: #888; font-size: 13px; margin-bottom: 20px;"><i class="fa-regular fa-clock"></i> {{ \Carbon\Carbon::parse($showtime->date)->format('d M Y') }} at {{ \Carbon\Carbon::parse($showtime->start_time)->format('h:i A') }}</p>

            <div style="border-top: 1px solid var(--border); border-bottom: 1px solid var(--border); padding: 15px 0; margin-bottom: 20px;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                    <span style="color: #aaa;">Standard Ticket</span>
                    <strong>{{ $showtime->ticket_price }} EGP</strong>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                    <span style="color: #d4af37;">VIP Ticket (1.5x)</span>
                    <strong style="color: #d4af37;">{{ $showtime->ticket_price * 1.5 }} EGP</strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #aaa;">Selected Seats</span>
                    <strong id="selectedCount">0</strong>
                </div>
            </div>

            <div style="display: flex; justify-content: space-between; font-size: 22px; margin-bottom: 25px;">
                <span>Total</span>
                <strong style="color: #4CAF50;"><span id="totalPrice">0</span> EGP</strong>
            </div>

            <button type="button" onclick="document.getElementById('bookingForm').submit();" style="width: 100%; background: var(--red); color: white; padding: 15px; border-radius: 8px; font-size: 16px; font-weight: 700; border: none; cursor: pointer; transition: .3s;">
                Confirm Booking
            </button>
        </div>
    </div>
</section>

@push('scripts')
<script>
    const checkboxes = document.querySelectorAll('.seat-checkbox:not(:disabled)');
    const countDisplay = document.getElementById('selectedCount');
    const totalDisplay = document.getElementById('totalPrice');

    checkboxes.forEach(box => {
        box.addEventListener('change', () => {
            let total = 0;
            let count = 0;
            document.querySelectorAll('.seat-checkbox:checked').forEach(checkedBox => {
                total += parseFloat(checkedBox.getAttribute('data-price'));
                count++;
            });
            countDisplay.innerText = count;
            totalDisplay.innerText = total.toFixed(2);
        });
    });
</script>
@endpush
@endsection
