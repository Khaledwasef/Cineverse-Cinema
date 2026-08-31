@extends('layouts.visitor')

@section('title', 'CINEVERSE — My Tickets')

@section('content')


<section style="padding: 120px 7% 100px; min-height: 80vh;">
    <div style="margin-bottom: 40px; border-bottom: 1px solid var(--border); padding-bottom: 20px;">
        <h1 style="font-family: 'Playfair Display', 'Cairo', serif; font-size: 40px;">My Tickets <i class="fa-solid fa-ticket" style="color: var(--red); margin-left: 10px;"></i></h1>
        <p style="color: #888; margin-top: 10px;">Manage and view your upcoming and past bookings.</p>
    </div>

    @if($bookings->count() > 0)
        <div style="display: flex; flex-direction: column; gap: 20px;">
            @foreach($bookings as $booking)
                <div style="display: flex; background: var(--card); border: 1px solid var(--border); border-radius: 12px; overflow: hidden; position: relative; max-width: 900px;">

                    <div style="width: 5px; background: {{ $booking->status == 'confirmed' ? '#4CAF50' : ($booking->status == 'cancelled' ? '#f44336' : '#FFC107') }};"></div>

                    <div style="width: 150px; flex-shrink: 0;">
                        <img src="{{ $booking->showtime->movie->poster ? asset('storage/' . $booking->showtime->movie->poster) : asset('images/movie-placeholder.svg') }}" alt="{{ $booking->showtime->movie->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>

                    <div style="padding: 25px; flex: 1; display: flex; flex-direction: column; justify-content: center;">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px;">
                            <div>
                                <h3 style="font-size: 22px; font-family: 'Playfair Display', 'Cairo', serif; margin-bottom: 5px;">{{ $booking->showtime->movie->title }}</h3>
                                <p style="color: #aaa; font-size: 13px;">Booking ID: #CNV-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</p>
                            </div>

                            <span style="padding: 6px 12px; border-radius: 50px; font-size: 12px; font-weight: 700; text-transform: uppercase;
                                background: {{ $booking->status == 'confirmed' ? 'rgba(76, 175, 80, 0.1)' : ($booking->status == 'cancelled' ? 'rgba(244, 67, 54, 0.1)' : 'rgba(255, 193, 7, 0.1)') }};
                                color: {{ $booking->status == 'confirmed' ? '#4CAF50' : ($booking->status == 'cancelled' ? '#f44336' : '#FFC107') }}; border: 1px solid currentColor;">
                                {{ $booking->status }}
                            </span>
                        </div>

                        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; background: rgba(255,255,255,0.03); padding: 15px; border-radius: 8px; border: 1px dashed rgba(255,255,255,0.1);">

                            <div>
                                <span style="display: block; color: #777; font-size: 11px; text-transform: uppercase; margin-bottom: 4px;">Date & Time</span>
                                <strong style="font-size: 14px;">{{ \Carbon\Carbon::parse($booking->showtime->date)->format('d M Y') }} - {{ \Carbon\Carbon::parse($booking->showtime->start_time)->format('h:i A') }}</strong>
                            </div>

                            <div>
                                <span style="display: block; color: #777; font-size: 11px; text-transform: uppercase; margin-bottom: 4px;">Hall & Seats</span>
                                <strong style="font-size: 14px;">{{ $booking->showtime->hall->name ?? 'Main Hall' }} <span style="color: var(--red);">({{ $booking->seat_numbers }})</span></strong>
                            </div>

                            <div>
                                <span style="display: block; color: #777; font-size: 11px; text-transform: uppercase; margin-bottom: 4px;">Total Paid</span>
                                <strong style="font-size: 14px; color: #4CAF50;">{{ $booking->total_price }} EGP</strong>
                            </div>
                        </div>
                    </div>

                    <div style="width: 100px; border-left: 2px dashed rgba(255,255,255,0.1); display: flex; flex-direction: column; align-items: center; justify-content: center; background: rgba(0,0,0,0.2); cursor: pointer; transition: .3s;" onmouseover="this.style.background='rgba(229,9,20,0.1)';" onmouseout="this.style.background='rgba(0,0,0,0.2)';" onclick="openTicketModal('CNV-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}', '{{ $booking->showtime->movie->title }}', '{{ \Carbon\Carbon::parse($booking->showtime->date)->format('d M Y') }}', '{{ \Carbon\Carbon::parse($booking->showtime->start_time)->format('h:i A') }}', '{{ $booking->showtime->hall->name ?? 'Main Hall' }}', '{{ $booking->seat_numbers }}', '{{ $booking->showtime->movie->poster ? asset('storage/' . $booking->showtime->movie->poster) : asset('images/movie-placeholder.svg') }}', '{{ $booking->id }}')">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=80x80&data=CINEVERSE-TICKET-{{ $booking->id }}&color=ffffff&bgcolor=111111" style="width: 50px; margin-bottom: 5px; border-radius: 4px;">
                        <span style="font-size: 9px; color: #aaa; text-transform: uppercase; letter-spacing: 1px;">View Pass</span>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div style="text-align: center; padding: 80px 0; background: rgba(255,255,255,0.02); border-radius: 12px; border: 1px dashed rgba(255,255,255,0.1);">
            <i class="fa-solid fa-ticket-simple" style="font-size: 50px; color: #444; margin-bottom: 20px;"></i>
            <h3 style="color: #ccc; margin-bottom: 10px;">No Tickets Found</h3>
            <p style="color: #666; font-size: 14px; margin-bottom: 20px;">You haven't booked any movies yet.</p>
            <a href="{{ route('visitor.index') }}" style="background: var(--red); color: white; padding: 10px 20px; border-radius: 6px; font-size: 14px; font-weight: 600;">Book a Ticket Now</a>
        </div>
    @endif
</section>

<!-- Digital Ticket Modal -->
<div id="ticketModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.85); z-index: 9999; align-items: center; justify-content: center; backdrop-filter: blur(5px);">
    <div style="position: relative; width: 350px; background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 20px 50px rgba(229,9,20,0.4);">
        <button onclick="closeTicketModal()" style="position: absolute; top: 15px; right: 15px; background: rgba(0,0,0,0.5); border: none; color: white; width: 30px; height: 30px; border-radius: 50%; font-size: 16px; cursor: pointer; display: flex; align-items: center; justify-content: center; z-index: 10;">&times;</button>
        
        <!-- Ticket Header (Poster) -->
        <div style="width: 100%; height: 180px; position: relative;">
            <img id="modalPoster" src="" style="width: 100%; height: 100%; object-fit: cover;">
            <div style="position: absolute; bottom: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to top, rgba(0,0,0,0.9), transparent);"></div>
            <h2 id="modalMovieName" style="position: absolute; bottom: 15px; left: 20px; color: white; font-family: 'Playfair Display', 'Cairo', serif; font-size: 22px; margin: 0; text-shadow: 0 2px 5px rgba(0,0,0,0.8);">Movie Name</h2>
        </div>

        <!-- Ticket Details -->
        <div style="padding: 25px 20px; background: #fff; color: #111;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 20px;">
                <div>
                    <span style="display: block; color: #888; font-size: 10px; text-transform: uppercase; font-weight: 700; letter-spacing: 1px;">Date</span>
                    <strong id="modalDate" style="font-size: 15px; color: #000;">12 Oct 2023</strong>
                </div>
                <div style="text-align: right;">
                    <span style="display: block; color: #888; font-size: 10px; text-transform: uppercase; font-weight: 700; letter-spacing: 1px;">Time</span>
                    <strong id="modalTime" style="font-size: 15px; color: #000;">09:00 PM</strong>
                </div>
            </div>

            <div style="display: flex; justify-content: space-between; margin-bottom: 25px;">
                <div>
                    <span style="display: block; color: #888; font-size: 10px; text-transform: uppercase; font-weight: 700; letter-spacing: 1px;">Hall</span>
                    <strong id="modalHall" style="font-size: 15px; color: #000;">VIP Hall</strong>
                </div>
                <div style="text-align: right;">
                    <span style="display: block; color: #888; font-size: 10px; text-transform: uppercase; font-weight: 700; letter-spacing: 1px;">Seats</span>
                    <strong id="modalSeats" style="font-size: 15px; color: var(--red);">A1, A2</strong>
                </div>
            </div>

            <!-- Dotted Line -->
            <div style="border-top: 2px dashed #ccc; margin: 0 -20px 25px; position: relative;">
                <div style="position: absolute; top: -10px; left: -10px; width: 20px; height: 20px; background: #1a1a1a; border-radius: 50%;"></div>
                <div style="position: absolute; top: -10px; right: -10px; width: 20px; height: 20px; background: #1a1a1a; border-radius: 50%;"></div>
            </div>

            <!-- QR Code Section -->
            <div style="text-align: center;">
                <img id="modalQR" src="" style="width: 120px; margin-bottom: 10px;">
                <p id="modalId" style="font-family: monospace; font-size: 12px; color: #555; margin: 0; letter-spacing: 2px;">CNV-00000</p>
                <div style="margin-top: 15px; font-size: 11px; color: #888; font-weight: 600;">SCAN AT ENTRANCE</div>
            </div>

            <!-- Download PDF Button -->
            <div style="text-align: center; margin-top: 20px;">
                <a id="modalDownloadBtn" href="#" style="display: inline-block; background: var(--red); color: white; padding: 10px 20px; border-radius: 6px; font-size: 13px; font-weight: 600; text-decoration: none;">
                    <i class="fa-solid fa-file-pdf"></i> Download PDF
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function openTicketModal(id, movie, date, time, hall, seats, posterUrl, rawId) {
    document.getElementById('modalPoster').src = posterUrl;
    document.getElementById('modalMovieName').innerText = movie;
    document.getElementById('modalDate').innerText = date;
    document.getElementById('modalTime').innerText = time;
    document.getElementById('modalHall').innerText = hall;
    document.getElementById('modalSeats').innerText = seats;
    document.getElementById('modalId').innerText = id;
    
    // Generate QR Code dynamically
    const qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=" + id + "&color=000000&bgcolor=ffffff";
    document.getElementById('modalQR').src = qrUrl;

    // Set Download URL
    const downloadUrl = `/my-tickets/${rawId}/pdf`;
    document.getElementById('modalDownloadBtn').href = downloadUrl;

    document.getElementById('ticketModal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeTicketModal() {
    document.getElementById('ticketModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}
</script>

@endsection

