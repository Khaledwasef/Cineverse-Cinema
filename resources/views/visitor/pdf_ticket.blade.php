<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>CINEVERSE Ticket</title>
    <style>
        body { font-family: sans-serif; margin: 0; padding: 20px; color: #111; }
        .ticket { border: 2px solid #E50914; border-radius: 10px; width: 100%; max-width: 600px; margin: 0 auto; overflow: hidden; }
        .header { background: #E50914; color: white; padding: 15px; text-align: center; }
        .header h1 { margin: 0; font-size: 24px; }
        .body { padding: 20px; display: table; width: 100%; box-sizing: border-box; }
        .details { display: table-cell; width: 70%; vertical-align: top; }
        .qr-code { display: table-cell; width: 30%; text-align: right; vertical-align: middle; }
        .label { color: #888; font-size: 10px; text-transform: uppercase; margin: 0; }
        .value { font-size: 16px; font-weight: bold; margin: 5px 0 15px 0; }
        .movie-title { font-size: 22px; font-weight: bold; margin-bottom: 20px; color: #000; }
    </style>
</head>
<body>
    <div class="ticket">
        <div class="header">
            <h1>CINEVERSE ADMISSION TICKET</h1>
        </div>
        <div class="body">
            <div class="details">
                <div class="movie-title">{{ $booking->showtime->movie->title }}</div>
                
                <table style="width: 100%;">
                    <tr>
                        <td>
                            <p class="label">Date</p>
                            <p class="value">{{ \Carbon\Carbon::parse($booking->showtime->date)->format('d M Y') }}</p>
                        </td>
                        <td>
                            <p class="label">Time</p>
                            <p class="value">{{ \Carbon\Carbon::parse($booking->showtime->start_time)->format('h:i A') }}</p>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <p class="label">Hall</p>
                            <p class="value">{{ $booking->showtime->hall->name ?? 'Main Hall' }}</p>
                        </td>
                        <td>
                            <p class="label">Seats</p>
                            <p class="value" style="color: #E50914;">{{ $booking->seat_numbers }}</p>
                        </td>
                    </tr>
                </table>

                <p class="label">Booking ID</p>
                <p class="value">CNV-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</p>
                
                <p class="label">Total Paid</p>
                <p class="value">{{ $booking->total_price }} EGP</p>
            </div>
            
            <div class="qr-code">
                <!-- Using a basic QR API for PDF compatibility -->
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data=CINEVERSE-TICKET-{{ $booking->id }}&color=000000&bgcolor=ffffff" width="120" height="120" alt="QR Code">
                <p style="font-size: 10px; color: #666; margin-top: 5px; text-align: center;">SCAN AT ENTRANCE</p>
            </div>
        </div>
    </div>
</body>
</html>
