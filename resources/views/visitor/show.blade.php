@extends('layouts.visitor')

@section('title', 'CINEVERSE — ' . $movie->title)

@section('content')

@push('styles')
<style>
    .hero-video-frame {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        height: 100vh;
        width: 177.78vh;
        min-width: 100vw;
        max-width: none;
        pointer-events: none;
        border: 0;
    }
    @media (max-width: 900px) {
        .movie-hero-inner {
            flex-direction: column;
            align-items: center;
            text-align: center;
        }
        .movie-poster {
            width: 210px !important;
            height: 315px !important;
        }
    }
</style>
@endpush

@php
    $trailerId = null;
    if ($movie->trailer_url && preg_match('/(?:[?&]v=|\/embed\/|youtu\.be\/|\/shorts\/|\/v\/)([A-Za-z0-9_-]{6,})/', $movie->trailer_url, $tMatch)) {
        $trailerId = $tMatch[1];
    }
@endphp

<section style="padding: 110px 7% 90px; min-height: 80vh; position: relative; overflow: hidden; display: flex; align-items: center;{{ $trailerId ? '' : " background: linear-gradient(to top, var(--bg) 0%, rgba(8,8,8,0.8) 100%), url('" . ($movie->poster ? asset('storage/' . $movie->poster) : 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?auto=format&fit=crop&w=2000&q=90') . "'); background-size: cover; background-position: center;" }}">

    @if($trailerId)
        <div style="position: absolute; inset: 0; z-index: 0;">
            <iframe class="hero-video-frame"
                src="https://www.youtube-nocookie.com/embed/{{ $trailerId }}?autoplay=1&mute=1&controls=0&loop=1&playlist={{ $trailerId }}&playsinline=1&modestbranding=1&rel=0&iv_load_policy=3&disablekb=1&cc_load_policy=0&fs=0"
                title="Trailer background" allow="autoplay; encrypted-media; picture-in-picture"
                allowfullscreen></iframe>
        </div>
        <div style="position: absolute; inset: 0; z-index: 1; background: linear-gradient(90deg, rgba(8,8,8,.96) 0%, rgba(8,8,8,.78) 40%, rgba(8,8,8,.25) 100%), linear-gradient(0deg, var(--bg) 0%, rgba(8,8,8,0) 35%);"></div>
    @endif

    <div class="movie-hero-inner" style="position: relative; z-index: 2; display: flex; gap: 40px; align-items: center; width: 100%;">

    <div class="movie-poster" style="flex-shrink: 0; width: 300px; height: 450px; border-radius: 12px; overflow: hidden; box-shadow: 0 20px 50px rgba(0,0,0,0.8); border: 1px solid var(--border);">
        @if($movie->poster)
        <img src="{{ asset('storage/' . $movie->poster) }}" alt="{{ $movie->title }}" style="width: 100%; height: 100%; object-fit: cover;">
        @else
        <div style="width: 100%; height: 100%; background: #1a1a1a; display: flex; align-items: center; justify-content: center;">
            <i class="fa-solid fa-film" style="font-size: 60px; color: #444;"></i>
        </div>
        @endif
    </div>

    <div style="padding-top: 20px;">
        <h1 style="font-family: 'Playfair Display', 'Cairo', serif; font-size: 48px; margin-bottom: 15px;">{{ $movie->title }}</h1>

        <div style="display: flex; gap: 15px; margin-bottom: 25px; font-size: 13px; color: #ccc;">
            <span style="background: rgba(255,255,255,0.1); padding: 5px 12px; border-radius: 4px;"><i class="fa-regular fa-clock" style="color: var(--red);"></i> 120 Mins</span>
            <span style="background: rgba(255,255,255,0.1); padding: 5px 12px; border-radius: 4px;"><i class="fa-solid fa-language" style="color: var(--red);"></i> Arabic/English</span>
        </div>

        <p style="color: #bbb; line-height: 1.8; font-size: 16px; max-width: 700px; margin-bottom: 30px;">
            {{ $movie->description ?? 'No description available for this movie at the moment. Stay tuned for more updates!' }}
        </p>

        @if($movie->trailer_url)
        <a href="#" onclick="openTrailerModal('{{ $movie->trailer_url }}'); return false;" style="background: transparent; border: 1px solid white; color: white; padding: 12px 25px; border-radius: 6px; font-size: 14px; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; margin-right: 15px; transition: .3s;" onmouseover="this.style.background='white'; this.style.color='black';" onmouseout="this.style.background='transparent'; this.style.color='white';">
            <i class="fa-solid fa-play"></i> Play Trailer
        </a>
        @endif

@auth
        <form id="watchlistForm" action="{{ route('visitor.watchlist') }}" method="POST" style="display: inline-block;">
            @csrf
            <input type="hidden" name="movie_id" value="{{ $movie->id }}">
            <button id="watchlistBtn" type="submit" style="background: {{ $inWatchlist ? 'var(--red)' : 'transparent' }}; border: 1px solid var(--red); color: white; padding: 12px 25px; border-radius: 6px; font-size: 14px; font-weight: 600; cursor: pointer; transition: .3s; display: inline-flex; align-items: center; gap: 8px;" onmouseover="this.style.boxShadow='0 0 15px rgba(229,9,20,0.5)';" onmouseout="this.style.boxShadow='none';">
                @if($inWatchlist)
                <i class="fa-solid fa-heart"></i> Remove from Watchlist
                @else
                <i class="fa-regular fa-heart"></i> Add to Watchlist
                @endif
            </button>
        </form>
        @else
        <a href="{{ route('login') }}" style="background: transparent; border: 1px solid white; color: white; padding: 12px 25px; border-radius: 6px; font-size: 14px; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; transition: .3s;" onmouseover="this.style.background='white'; this.style.color='black';" onmouseout="this.style.background='transparent'; this.style.color='white';">
            <i class="fa-regular fa-heart"></i> Login to Watchlist
        </a>
@endauth
    </div>

    </div>

    @if($trailerId)
    <div style="position: absolute; bottom: 22px; left: 7%; z-index: 2; background: rgba(229, 9, 20, .85); color: white; font-size: 11px; font-weight: 700; letter-spacing: 1px; padding: 6px 14px; border-radius: 20px; display: inline-flex; align-items: center; gap: 7px; box-shadow: 0 4px 18px rgba(229,9,20,.45);">
        <i class="fa-solid fa-volume-high"></i> Trailer playing in background — hit Play Trailer for sound
    </div>
    @endif
</section>

<section style="padding: 40px 7% 100px;">
    <h2 style="font-family: 'Playfair Display', 'Cairo', serif; font-size: 32px; margin-bottom: 30px; border-bottom: 1px solid var(--border); padding-bottom: 15px;">Available Showtimes</h2>

    @if($showtimes->count() > 0)
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;">
        @foreach($showtimes as $show)
        <div style="background: var(--card); border: 1px solid var(--border); border-radius: 10px; padding: 20px; transition: .3s;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <span style="font-size: 14px; color: #aaa;"><i class="fa-regular fa-calendar" style="color: var(--red);"></i> {{ \Carbon\Carbon::parse($show->date)->format('D, d M Y') }}</span>
                <span style="font-weight: 700; color: white;">{{ \Carbon\Carbon::parse($show->start_time)->format('h:i A') }}</span>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; font-size: 13px;">
                <span style="color: #ddd;"><i class="fa-solid fa-location-dot" style="color: var(--red);"></i> {{ $show->hall->name ?? 'Main Hall' }}</span>
                <span style="color: #4CAF50; font-weight: 700;">{{ $show->ticket_price }} EGP</span>
            </div>

            <a href="{{ route('visitor.booking.create', $show->id) }}" style="display: block; width: 100%; text-align: center; background: var(--red); color: white; padding: 10px; border-radius: 6px; font-size: 14px; font-weight: 600; transition: .3s;">
                Book Ticket
            </a>
        </div>
        @endforeach
    </div>
    @else
    <div style="text-align: center; padding: 50px 0; background: rgba(255,255,255,0.02); border-radius: 10px; border: 1px dashed var(--border);">
        <i class="fa-solid fa-calendar-xmark" style="font-size: 40px; color: #555; margin-bottom: 15px;"></i>
        <h3 style="color: #ddd; margin-bottom: 5px;">No upcoming showtimes</h3>
        <p style="color: #777; font-size: 14px;">Please check back later for new schedules.</p>
    </div>
    @endif
</section>

<!-- Trailer Modal -->
<div id="trailerModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.9); z-index: 9999; align-items: center; justify-content: center;">
    <div style="position: relative; width: 80%; max-width: 900px; aspect-ratio: 16/9; background: #000; border-radius: 8px; box-shadow: 0 0 30px rgba(229,9,20,0.3);">
        <button onclick="closeTrailerModal()" style="position: absolute; top: -40px; right: 0; background: none; border: none; color: white; font-size: 35px; cursor: pointer; transition: .3s;" onmouseover="this.style.color='var(--red)'" onmouseout="this.style.color='white'">&times;</button>
        <iframe id="trailerIframe" width="100%" height="100%" src="" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen style="border-radius: 8px;"></iframe>
    </div>
</div>

<script>
function openTrailerModal(url) {
    let embedUrl = url;
    
    // Auto-convert YouTube standard URLs to Embed URLs
    if (url.includes('watch?v=')) {
        let videoId = new URLSearchParams(url.split('?')[1]).get('v');
        embedUrl = 'https://www.youtube.com/embed/' + videoId;
    } else if (url.includes('youtu.be/')) {
        let videoId = url.split('youtu.be/')[1].split('?')[0];
        embedUrl = 'https://www.youtube.com/embed/' + videoId;
    }
    
    // Force Autoplay
    embedUrl += (embedUrl.includes('?') ? '&' : '?') + 'autoplay=1';

    document.getElementById('trailerIframe').src = embedUrl;
    document.getElementById('trailerModal').style.display = 'flex';
    document.body.style.overflow = 'hidden'; // prevent background scrolling
}

function closeTrailerModal() {
    document.getElementById('trailerModal').style.display = 'none';
    document.getElementById('trailerIframe').src = ''; // kill video
    document.body.style.overflow = 'auto'; // restore scrolling
}

(function () {
    var wlForm = document.getElementById('watchlistForm');
    if (!wlForm) return;

    wlForm.addEventListener('submit', async function (e) {
        e.preventDefault();
        var btn = document.getElementById('watchlistBtn');
        btn.disabled = true;
        btn.style.opacity = '.55';

        try {
            var res = await fetch(wlForm.action, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': wlForm.querySelector('input[name="_token"]').value
                },
                body: JSON.stringify({ movie_id: wlForm.querySelector('input[name="movie_id"]').value })
            });
            var data = await res.json();

            if (data.in_watchlist) {
                btn.style.background = 'var(--red)';
                btn.innerHTML = '<i class="fa-solid fa-heart"></i> Remove from Watchlist';
                cineToast(data.message, 'success');
            } else {
                btn.style.background = 'transparent';
                btn.innerHTML = '<i class="fa-regular fa-heart"></i> Add to Watchlist';
                cineToast(data.message, 'info');
            }
        } catch (err) {
            cineToast('Something went wrong. Please try again.', 'error');
        } finally {
            btn.disabled = false;
            btn.style.opacity = '1';
        }
    });
})();
</script>

@endsection
