<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CINEVERSE — Your Cinema Experience</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Cairo:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @include('partials.swal-head')
    @include('partials.scrollbar')

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --bg: #080808;
            --card: #111111;
            --red: #e50914;
            --red-dark: #b20710;
            --text: #ffffff;
            --muted: #999999;
            --border: rgba(255,255,255,.08);
        }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'Inter', 'Cairo', sans-serif;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* ================= NAVBAR ================= */

        nav {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 85px;

            display: flex;
            align-items: center;
            justify-content: space-between;

            padding: 0 7%;
            z-index: 100;

            background: linear-gradient(
                to bottom,
                rgba(0,0,0,.8),
                transparent
            );
        }

        .logo {
            font-size: 25px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .logo span {
            color: var(--red);
        }

        .nav-links {
            display: flex;
            gap: 35px;
            list-style: none;
        }

        .nav-links a {
            color: #ddd;
            font-size: 14px;
            transition: .3s;
        }

        .nav-links a:hover {
            color: white;
        }

        .login-btn {
            padding: 12px 25px;
            border-radius: 7px;
            background: var(--red);
            color: white;
            font-size: 14px;
            font-weight: 700;

            transition: .3s;
        }

        .login-btn:hover {
            background: var(--red-dark);
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(229,9,20,.25);
        }

        /* ================= HERO ================= */

        .hero {
            min-height: 100vh;
            position: relative;

            display: flex;
            align-items: center;

            padding: 0 7%;

            background:
                linear-gradient(
                    90deg,
                    rgba(0,0,0,.98) 0%,
                    rgba(0,0,0,.82) 35%,
                    rgba(0,0,0,.3) 75%,
                    rgba(0,0,0,.8) 100%
                ),
                linear-gradient(
                    to top,
                    #080808 0%,
                    transparent 30%
                ),
                url('https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?auto=format&fit=crop&w=2000&q=90');

            background-size: cover;
            background-position: center;
        }

        .hero-content {
            max-width: 650px;
            padding-top: 50px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;

            padding: 8px 14px;
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 50px;

            color: #ddd;
            font-size: 12px;
            margin-bottom: 25px;

            backdrop-filter: blur(10px);
            background: rgba(255,255,255,.05);
        }

        .badge::before {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--red);
            box-shadow: 0 0 12px var(--red);
        }

        .hero h1 {
            font-family: 'Playfair Display', 'Cairo', serif;

            font-size: clamp(55px, 7vw, 95px);
            line-height: .95;

            margin-bottom: 25px;
        }

        .hero h1 span {
            color: var(--red);
        }

        .hero p {
            color: #c4c4c4;
            font-size: 17px;
            line-height: 1.8;
            max-width: 540px;
            margin-bottom: 35px;
        }

        .hero-buttons {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .primary-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;

            padding: 15px 28px;

            background: var(--red);
            border-radius: 7px;

            font-weight: 700;
            font-size: 14px;

            transition: .3s;
        }

        .primary-btn:hover {
            background: var(--red-dark);
            transform: translateY(-3px);
        }

        .secondary-btn {
            padding: 15px 28px;

            border: 1px solid rgba(255,255,255,.2);
            border-radius: 7px;

            color: white;
            font-weight: 600;
            font-size: 14px;

            transition: .3s;
        }

        .secondary-btn:hover {
            background: rgba(255,255,255,.08);
        }

        /* ================= MOVIES ================= */

        .movies-section {
            padding: 100px 7%;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: end;

            margin-bottom: 40px;
        }

        .section-label {
            color: var(--red);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;

            margin-bottom: 10px;
        }

        .section-title {
            font-family: 'Playfair Display', 'Cairo', serif;
            font-size: 42px;
        }

        .view-all {
            color: #aaa;
            font-size: 13px;
        }

        .view-all:hover {
            color: white;
        }

        .movies-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 22px;
        }

        .movie-card {
            position: relative;
            overflow: hidden;

            border-radius: 10px;
            background: var(--card);

            border: 1px solid var(--border);

            transition: .4s;
        }

        .movie-card:hover {
            transform: translateY(-8px);
            border-color: rgba(229,9,20,.4);
        }

        .movie-image {
            height: 370px;
            overflow: hidden;
        }

        .movie-image img {
            width: 100%;
            height: 100%;

            object-fit: cover;

            transition: .5s;
        }

        .movie-card:hover img {
            transform: scale(1.08);
        }

        .movie-info {
            padding: 18px;
        }

        .movie-info h3 {
            font-size: 17px;
            margin-bottom: 8px;
        }

        .movie-meta {
            display: flex;
            justify-content: space-between;

            color: #888;
            font-size: 12px;
        }

        .rating {
            color: #ffc107;
        }

        /* ================= CTA ================= */

        .cta {
            margin: 40px 7% 100px;

            padding: 70px;

            border-radius: 15px;

            background:
                linear-gradient(
                    90deg,
                    rgba(229,9,20,.95),
                    rgba(150,0,8,.9)
                );

            position: relative;
            overflow: hidden;
        }

        .cta::after {
            content: "CINEMA";

            position: absolute;
            right: -30px;
            bottom: -70px;

            font-size: 180px;
            font-weight: 900;

            color: rgba(255,255,255,.05);
        }

        .cta h2 {
            font-family: 'Playfair Display', 'Cairo', serif;
            font-size: 45px;
            margin-bottom: 15px;
        }

        .cta p {
            color: rgba(255,255,255,.8);
            max-width: 550px;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .cta-btn {
            display: inline-block;

            padding: 14px 25px;

            background: white;
            color: #111;

            border-radius: 6px;

            font-size: 14px;
            font-weight: 700;

            transition: .3s;
        }

        .cta-btn:hover {
            transform: translateY(-3px);
        }

        /* ================= FOOTER ================= */

        footer {
            border-top: 1px solid var(--border);

            padding: 35px 7%;

            display: flex;
            justify-content: space-between;
            align-items: center;

            color: #777;
            font-size: 12px;
        }

        footer strong {
            color: white;
        }

        /* ================= RESPONSIVE ================= */

        @media(max-width: 1000px) {

            .movies-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .nav-links {
                display: none;
            }
        }

        @media(max-width: 600px) {

            nav {
                padding: 0 5%;
            }

            .hero {
                padding: 0 5%;

                background-position: 60% center;
            }

            .hero h1 {
                font-size: 55px;
            }

            .hero p {
                font-size: 14px;
            }

            .hero-buttons {
                flex-direction: column;
                align-items: flex-start;
            }

            .movies-section {
                padding: 70px 5%;
            }

            .movies-grid {
                grid-template-columns: 1fr;
            }

            .section-title {
                font-size: 34px;
            }

            .cta {
                margin: 20px 5% 70px;
                padding: 40px 25px;
            }

            .cta h2 {
                font-size: 35px;
            }

            footer {
                flex-direction: column;
                gap: 15px;
            }
        }
    </style>
</head>

<body>

<!-- ================= NAVBAR ================= -->

<nav>

    <a href="/" class="logo">
        CINE<span>VERSE</span>
    </a>

    <ul class="nav-links">
        <li><a href="#home">Home</a></li>
        <li><a href="#movies">Movies</a></li>
<li><a href="#about">About</a></li>
    </ul>

    <div style="display: flex; align-items: center; gap: 12px;">
        @if(auth()->check())
            <a href="{{ auth()->user()->role === 'admin' ? '/admin' : '/visitor' }}" class="login-btn">
                Dashboard
            </a>
        @else
            <a href="/login" class="login-btn">
                Login
            </a>
        @endif
    </div>

</nav>


<!-- ================= HERO ================= -->

<section class="hero" id="home">

    <div class="hero-content">

        <div class="badge">
            YOUR MOVIE EXPERIENCE
        </div>

        <h1>
            Where Stories<br>
            Come <span>Alive.</span>
        </h1>

        <p>
            Discover the latest blockbusters, timeless classics,
            and unforgettable stories. Your next cinematic
            experience starts here.
        </p>

        <div class="hero-buttons">

            <a href="#movies" class="primary-btn">
                Explore Movies
                <span>→</span>
            </a>

            <button onclick="openMagicModal()" class="secondary-btn" style="background: linear-gradient(45deg, #9C27B0, #E50914); border: none; cursor: pointer; color: white;">
                <i class="fa-solid fa-wand-magic-sparkles"></i> Magic Suggestion
            </button>

        </div>

    </div>

</section>


<!-- ================= MOVIES ================= -->

<!-- ================= SHOWTIMES ================= -->
<section class="movies-section" id="movies">
    <div class="section-header">
        <div>
            <div class="section-label">Book Now</div>
            <h2 class="section-title">Upcoming Showtimes</h2>
        </div>
        <a href="#schedule" class="view-all">View Schedule →</a>
    </div>

    <div class="movies-grid">
        @forelse($showtimes as $showtime)
            <div class="movie-card">

                <div class="movie-image" style="position: relative;">
                    @if($showtime->movie && $showtime->movie->poster)
                        <img src="{{ asset('storage/' . $showtime->movie->poster) }}" alt="{{ $showtime->movie->title }}">
                    @else
                        <i class="fa-solid fa-film" style="font-size: 50px; color: #444;"></i>
                    @endif

                    <div style="position: absolute; top: 12px; right: 12px; background: rgba(229,9,20,0.9); color: white; padding: 6px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; backdrop-filter: blur(4px); box-shadow: 0 4px 10px rgba(0,0,0,0.5);">
                        {{ \Carbon\Carbon::parse($showtime->start_time)->format('h:i A') }}
                    </div>
                </div>

                <div class="movie-info">
                    <h3>{{ $showtime->movie->title ?? 'Unknown Movie' }}</h3>

                    <div class="movie-meta" style="flex-direction: column; gap: 8px; margin-top: 10px;">

                        <span style="display: flex; align-items: center; gap: 6px;">
                            <i class="fa-solid fa-calendar-day" style="color: var(--red);"></i>
                            {{ \Carbon\Carbon::parse($showtime->date)->format('l, d M Y') }}
                        </span>

                        <span style="display: flex; align-items: center; gap: 6px;">
                            <i class="fa-solid fa-location-dot" style="color: var(--red);"></i>
                            {{ $showtime->hall->name ?? 'Unknown Hall' }}
                        </span>

                    </div>

                    <div style="display: flex; align-items: center; justify-content: space-between; margin-top: 15px; padding-top: 15px; border-top: 1px solid rgba(255,255,255,0.05);">
                        <div style="color: #fff; font-size: 14px; font-weight: 700;">
                            {{ number_format($showtime->ticket_price, 2) }} <small style="color: #888; font-size: 9px;">EGP</small>
                        </div>

<a href="{{ route('visitor.booking.create', $showtime->id) }}" style="background: rgba(255,255,255,0.05); color: #fff; padding: 6px 12px; border-radius: 5px; font-size: 10px; font-weight: 600; border: 1px solid rgba(255,255,255,0.1); transition: 0.3s; text-decoration: none; display: inline-flex; align-items: center; gap: 5px;" onmouseover="this.style.background='var(--red)'; this.style.borderColor='var(--red)';" onmouseout="this.style.background='rgba(255,255,255,0.05)'; this.style.borderColor='rgba(255,255,255,0.1)';">
                            Book Tickets <i class="fa-solid fa-arrow-right" style="font-size: 9px;"></i>
                        </a>
                    </div>

                </div>
            </div>
        @empty
            <div style="grid-column: 1 / -1; text-align: center; color: #666; padding: 40px 0;">
                <i class="fa-solid fa-calendar-xmark" style="font-size: 30px; margin-bottom: 15px;"></i>
                <p>No upcoming showtimes at the moment. Please check back later.</p>
            </div>
        @endforelse
    </div>
</section>


<!-- ================= SCHEDULE ================= -->
<section class="movies-section" id="schedule">
    <div class="section-header">
        <div>
            <div class="section-label">Book Now</div>
            <h2 class="section-title">Full Schedule</h2>
        </div>
    </div>

    <style>
        #schedule .sched-row {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(0, 1.2fr) minmax(0, 1fr) minmax(0, 1fr) auto;
            align-items: center;
            gap: 15px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 14px 18px;
            margin-bottom: 12px;
            transition: border-color .3s, transform .3s;
        }
        #schedule .sched-row:hover {
            border-color: rgba(229, 9, 20, .5);
            transform: translateY(-2px);
        }
        #schedule .sched-movie {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }
        #schedule .sched-thumb {
            width: 52px;
            height: 72px;
            object-fit: cover;
            border-radius: 6px;
            background: rgba(255,255,255,.05);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            overflow: hidden;
        }
        #schedule .sched-thumb img { width: 100%; height: 100%; object-fit: cover; }
        #schedule .sched-title {
            font-weight: 700;
            font-size: 15px;
            color: #fff;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        #schedule .sched-cell { font-size: 13px; color: #ccc; }
        #schedule .sched-cell i { color: var(--red); margin-right: 6px; width: 16px; }
        #schedule .sched-date { color: var(--muted); font-size: 12px; display: block; margin-top: 3px; }
        #schedule .sched-book {
            background: var(--red);
            color: #fff;
            padding: 9px 18px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            transition: .3s;
            white-space: nowrap;
        }
        #schedule .sched-book:hover { background: var(--red-dark); }
        #schedule .empty { grid-column: 1 / -1; text-align: center; color: #666; padding: 40px 0; }
        #schedule .sched-filters {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            margin-bottom: 22px;
        }
        #schedule .sched-filters input,
        #schedule .sched-filters select {
            background: var(--card);
            color: #fff;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 13px;
            font-family: inherit;
            outline: none;
            transition: border-color .3s;
        }
        #schedule .sched-filters input:focus,
        #schedule .sched-filters select:focus { border-color: rgba(229, 9, 20, .6); }
        #schedule .sched-filters input { flex: 1; min-width: 180px; }
        #schedule .sched-filters select option { background: #111; color: #fff; }
        #schedule .sched-count {
            margin-left: auto;
            color: var(--muted);
            font-size: 12px;
            white-space: nowrap;
        }
        #schedule .sched-empty {
            grid-column: 1 / -1;
            text-align: center;
            color: #666;
            padding: 40px 0;
        }
        @media (max-width: 820px) {
            #schedule .sched-row {
                grid-template-columns: 1fr;
                gap: 10px;
                padding: 16px;
            }
        }
    </style>

    <div class="sched-filters">
        <input type="text" id="schedSearch" placeholder="Search movie...">
        <select id="schedGenre">
            <option value="">All Genres</option>
            @foreach($genres as $genre)
                <option value="{{ $genre }}">{{ $genre }}</option>
            @endforeach
        </select>
        <select id="schedCountry">
            <option value="">All Countries</option>
            @foreach($countries as $country)
                <option value="{{ $country }}">{{ $country }}</option>
            @endforeach
        </select>
        <select id="schedHall">
            <option value="">All Halls</option>
            @foreach($halls as $hall)
                <option value="{{ $hall }}">{{ $hall }}</option>
            @endforeach
        </select>
        <span class="sched-count" id="schedCount"></span>
    </div>

    <div id="schedList">
        @forelse($schedule as $showtime)
            <div class="sched-row"
                data-movie="{{ $showtime->movie->title ?? '' }}"
                data-genre="{{ $showtime->movie->genre ?? '' }}"
                data-country="{{ $showtime->movie->country ?? '' }}"
                data-hall="{{ $showtime->hall->name ?? '' }}">
                <div class="sched-movie">
                    <div class="sched-thumb">
                        @if($showtime->movie && $showtime->movie->poster)
                            <img src="{{ asset('storage/' . $showtime->movie->poster) }}" alt="{{ $showtime->movie->title }}">
                        @else
                            <i class="fa-solid fa-film" style="font-size: 20px; color: #444;"></i>
                        @endif
                    </div>
                    <div style="min-width: 0;">
                        <div class="sched-title">{{ $showtime->movie->title ?? 'Unknown Movie' }}</div>
                        <span class="sched-date">{{ $showtime->movie->genre ?? '' }}</span>
                    </div>
                </div>
                <div class="sched-cell">
                    <i class="fa-solid fa-calendar-day"></i>{{ \Carbon\Carbon::parse($showtime->date)->format('d M Y') }}
                </div>
                <div class="sched-cell">
                    <i class="fa-solid fa-clock"></i>{{ \Carbon\Carbon::parse($showtime->start_time)->format('h:i A') }}
                </div>
                <div class="sched-cell">
                    <i class="fa-solid fa-location-dot"></i>{{ $showtime->hall->name ?? 'Unknown Hall' }}
                </div>
                <a href="{{ route('visitor.booking.create', $showtime->id) }}" class="sched-book">
                    Book — {{ number_format($showtime->ticket_price, 2) }} EGP
                </a>
            </div>
        @empty
            <div class="empty">
                <i class="fa-solid fa-calendar-xmark" style="font-size: 30px; margin-bottom: 15px;"></i>
                <p>No upcoming showtimes at the moment. Please check back later.</p>
            </div>
        @endforelse
        <div class="sched-empty" id="schedEmpty" style="display: none;">
            <i class="fa-solid fa-filter-circle-xmark" style="font-size: 30px; margin-bottom: 15px;"></i>
            <p>No showtimes match your filters.</p>
        </div>
    </div>

    <script>
        (function () {
            var list = document.getElementById('schedList');
            if (!list) return;
            var rows = list.querySelectorAll('.sched-row');
            var search = document.getElementById('schedSearch');
            var genre = document.getElementById('schedGenre');
            var country = document.getElementById('schedCountry');
            var hall = document.getElementById('schedHall');
            var count = document.getElementById('schedCount');
            var emptyBox = document.getElementById('schedEmpty');

            function apply() {
                var q = (search.value || '').toLowerCase().trim();
                var g = genre.value, c = country.value, h = hall.value;
                var visible = 0;

                rows.forEach(function (r) {
                    var ok = (!q || String(r.dataset.movie).toLowerCase().indexOf(q) !== -1)
                        && (!g || r.dataset.genre === g)
                        && (!c || r.dataset.country === c)
                        && (!h || r.dataset.hall === h);
                    r.style.display = ok ? '' : 'none';
                    if (ok) visible++;
                });

                if (rows.length) {
                    emptyBox.style.display = visible === 0 ? 'block' : 'none';
                    count.textContent = visible + ' of ' + rows.length + ' showtimes';
                }
            }

            search.addEventListener('input', apply);
            genre.addEventListener('change', apply);
            country.addEventListener('change', apply);
            hall.addEventListener('change', apply);
            apply();
        })();
    </script>
</section>


<!-- ================= CTA ================= -->

<section class="cta" id="about">

    <h2>Ready for your next movie?</h2>

    <p>
        Join our cinema community and discover movies
        you'll never forget.
    </p>

    <a href="/register" class="cta-btn">
        Get Started →
    </a>

</section>


<!-- ================= FOOTER ================= -->

<footer>

    <div>
        © 2026 <strong>CINEVERSE</strong>. All rights reserved.
    </div>

    <div>
        Your Cinema. Your Stories.
    </div>

</footer>

<!-- Include Marked.js for Markdown parsing -->
<script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>

<!-- Magic Suggestion Modal -->
<div id="magicModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.85); z-index: 9999; align-items: center; justify-content: center; backdrop-filter: blur(8px);">
    <div style="position: relative; width: 90%; max-width: 450px; background: #111; border-radius: 16px; padding: 35px; text-align: center; border: 1px solid rgba(255,255,255,0.1); box-shadow: 0 20px 50px rgba(156, 39, 176, 0.3);">
        <button onclick="closeMagicModal()" style="position: absolute; top: 15px; right: 20px; background: none; border: none; color: #888; font-size: 24px; cursor: pointer; transition: .3s;" onmouseover="this.style.color='#fff';" onmouseout="this.style.color='#888';">&times;</button>
        
        <i class="fa-solid fa-wand-magic-sparkles" style="font-size: 40px; color: #E50914; margin-bottom: 15px; text-shadow: 0 0 15px rgba(229,9,20,0.5);"></i>
        <h2 style="font-family: 'Playfair Display', 'Cairo', serif; font-size: 26px; margin-bottom: 10px;">Magic Suggestion</h2>
        <p style="color: #aaa; font-size: 14px; margin-bottom: 25px;">Tell me how you are feeling today or what kind of vibe you want, and I'll find the perfect movie for you!</p>

        <input type="text" id="magicInput" placeholder="e.g. I had a long day and want to laugh..." style="width: 100%; box-sizing: border-box; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.2); padding: 15px; border-radius: 8px; color: white; margin-bottom: 20px; outline: none; font-size: 14px; transition: .3s;" onfocus="this.style.borderColor='#9C27B0'" onblur="this.style.borderColor='rgba(255,255,255,0.2)'">
        
        <button id="magicBtn" onclick="getMagicSuggestion()" style="width: 100%; background: linear-gradient(45deg, #9C27B0, #E50914); color: white; border: none; padding: 15px; border-radius: 8px; font-weight: bold; cursor: pointer; transition: .3s; font-size: 15px; box-shadow: 0 5px 15px rgba(229,9,20,0.3);">Ask AI ✨</button>

        <!-- Result Box -->
        <div id="magicResult" dir="auto" style="display: none; margin-top: 25px; padding: 20px; border-radius: 12px; background: linear-gradient(135deg, rgba(156,39,176,0.1), rgba(229,9,20,0.1)); border: 1px solid rgba(255,255,255,0.05); text-align: start; font-size: 14px; line-height: 1.7; color: #eee; max-height: 250px; overflow-y: auto; text-shadow: 0 1px 2px rgba(0,0,0,0.8);">
        </div>
    </div>
</div>

<style>
    /* Styling Markdown Elements inside the result */
    #magicResult h1, #magicResult h2, #magicResult h3 { font-family: 'Playfair Display', 'Cairo', serif; color: #fff; margin-top: 0; }
    #magicResult strong { color: #E50914; }
    #magicResult p { margin: 0 0 10px 0; }
    #magicResult p:last-child { margin-bottom: 0; }
    #magicResult ul { margin-top: 0; padding-left: 20px; }
    #magicResult[dir="rtl"] ul { padding-left: 0; padding-right: 20px; }
</style>

<script>
    function openMagicModal() {
        document.getElementById('magicModal').style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeMagicModal() {
        document.getElementById('magicModal').style.display = 'none';
        document.body.style.overflow = 'auto';
        document.getElementById('magicResult').style.display = 'none';
        document.getElementById('magicResult').innerHTML = '';
        document.getElementById('magicInput').value = '';
    }

    async function getMagicSuggestion() {
        const input = document.getElementById('magicInput').value;
        const btn = document.getElementById('magicBtn');
        const resultBox = document.getElementById('magicResult');

        if (!input.trim()) return;

        btn.innerText = "Consulting the stars... 🔮";
        btn.style.opacity = '0.7';
        btn.disabled = true;

        try {
            const response = await fetch("{{ route('ai.chat') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ message: "Suggest a single movie based on this mood/vibe: " + input + ". Format your response in clean Markdown. Highlight the movie title in bold. Keep it brief and engaging." })
            });

const data = await response.json();

            if (!response.ok || !data.reply) {
                throw new Error(data.reply || data.message || 'AI request failed');
            }

            // Parse Markdown into HTML using marked.js
            resultBox.innerHTML = marked.parse(data.reply);
            resultBox.style.display = 'block';
            
            // Auto-scroll to the bottom of the modal if it's long
            resultBox.scrollTop = 0;
            
        } catch (e) {
            resultBox.innerHTML = "<p style='color: #f44336;'><i class='fa-solid fa-triangle-exclamation'></i> " + (e.message === 'AI request failed' ? 'Sorry, the magic failed. Please try again later.' : e.message) + "</p>";
            resultBox.style.display = 'block';
        } finally {
            btn.innerText = "Ask AI ✨";
            btn.style.opacity = '1';
            btn.disabled = false;
        }
    }
</script>

@include('partials.swal-init')

</body>
</html>



