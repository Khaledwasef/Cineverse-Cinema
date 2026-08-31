@extends('layouts.visitor')

@section('title', 'CINEVERSE — Home')

@section('content')

<!-- HERO -->
<section style="min-height: 75vh; position: relative; display: flex; align-items: center; padding: 0 7%; background: linear-gradient(90deg, rgba(0,0,0,.95) 0%, rgba(0,0,0,.75) 40%, rgba(0,0,0,.3) 75%), url('https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?auto=format&fit=crop&w=2000&q=90'); background-size: cover; background-position: center;">
    <div style="max-width: 650px; padding-top: 80px;">
        <div style="display: inline-flex; align-items: center; gap: 8px; padding: 8px 14px; border: 1px solid rgba(255,255,255,.15); border-radius: 50px; color: #ddd; font-size: 12px; margin-bottom: 20px; background: rgba(255,255,255,.05);">
            <span style="width: 7px; height: 7px; border-radius: 50%; background: var(--red); box-shadow: 0 0 12px var(--red);"></span> WELCOME BACK, CINEPHILE
        </div>
        <h1 style="font-family: 'Playfair Display', 'Cairo', serif; font-size: clamp(45px, 6vw, 80px); line-height: 1; margin-bottom: 20px;">Book Your Seat, <br>Enjoy the <span>Show.</span></h1>
        <p style="color: #c4c4c4; font-size: 16px; line-height: 1.7; max-width: 500px; margin-bottom: 30px;">Explore the newest cinematic masterpieces playing now. Pick your favorite movie and book your tickets instantly.</p>
    </div>
</section>

<!-- MOVIES SECTION -->
@push('styles')
<style>
    #movies-grid { grid-template-columns: repeat(4, 1fr); }
    @media (max-width: 1100px) { #movies-grid { grid-template-columns: repeat(3, 1fr) !important; } }
    @media (max-width: 800px)  { #movies-grid { grid-template-columns: repeat(2, 1fr) !important; } }
    @media (max-width: 520px)  { #movies-grid { grid-template-columns: 1fr !important; } }
</style>
@endpush

<section style="padding: 80px 7%;" id="movies">
    <div style="margin-bottom: 40px; display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 18px;">
        <div>
            <div style="color: var(--red); font-size: 12px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 8px;">Now Showing</div>
            <h2 style="font-family: 'Playfair Display', 'Cairo', serif; font-size: 38px;">Available Movies</h2>
        </div>

        <div style="display: flex; flex-wrap: wrap; gap: 14px; align-items: center;">
            <div style="position: relative; width: 240px; max-width: 100%;">
                <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #888; font-size: 13px; pointer-events: none;"></i>
                <input id="movieSearch" type="text" placeholder="Search movies by title..." autocomplete="off" style="width: 100%; background: var(--card); border: 1px solid var(--border); color: white; padding: 11px 14px 11px 38px; border-radius: 8px; font-size: 14px; outline: none; transition: .3s;" onfocus="this.style.borderColor='var(--red)'" onblur="this.style.borderColor='var(--border)'">
            </div>

            <div style="position: relative;">
                <select id="genreFilter" style="background: var(--card); border: 1px solid var(--border); color: white; padding: 11px 38px 11px 14px; border-radius: 8px; font-size: 14px; outline: none; cursor: pointer; appearance: none; -webkit-appearance: none; transition: .3s;" onfocus="this.style.borderColor='var(--red)'" onblur="this.style.borderColor='var(--border)'">
                    <option value="all" style="background:#141414;">All Genres</option>
                    @foreach($genres as $genre)
                        <option value="{{ $genre }}" style="background:#141414;">{{ $genre }}</option>
                    @endforeach
                </select>
                <i class="fa-solid fa-chevron-down" style="position: absolute; right: 14px; top: 50%; transform: translateY(-50%); color: #888; font-size: 11px; pointer-events: none;"></i>
            </div>

            <div style="position: relative;">
                <select id="countryFilter" style="background: var(--card); border: 1px solid var(--border); color: white; padding: 11px 38px 11px 14px; border-radius: 8px; font-size: 14px; outline: none; cursor: pointer; appearance: none; -webkit-appearance: none; transition: .3s;" onfocus="this.style.borderColor='var(--red)'" onblur="this.style.borderColor='var(--border)'">
                    <option value="all" style="background:#141414;">All Countries</option>
                    @foreach($countries as $country)
                        <option value="{{ $country }}" style="background:#141414;">{{ $country }}</option>
                    @endforeach
                </select>
                <i class="fa-solid fa-chevron-down" style="position: absolute; right: 14px; top: 50%; transform: translateY(-50%); color: #888; font-size: 11px; pointer-events: none;"></i>
            </div>
        </div>
    </div>

    <div style="margin-bottom: 20px; color: var(--muted); font-size: 13px;">Showing <b id="movieCount" style="color: white;">0</b> movies</div>

    <div id="movies-grid" style="display: grid; gap: 24px;">
        @forelse($movies as $movie)
            @include('partials.movie-card', ['movie' => $movie])
        @empty
            <div class="movies-empty" style="grid-column: 1 / -1; text-align: center; color: #666; padding: 40px 0;">
                <i class="fa-solid fa-film" style="font-size: 30px; margin-bottom: 10px;"></i>
                <p>No movies available right now. Check back soon!</p>
            </div>
        @endforelse
    </div>
</section>

@push('scripts')
<script>
    const cinemaGrid = document.getElementById('movies-grid');
    const cinemaSearch = document.getElementById('movieSearch');
    const cinemaGenre  = document.getElementById('genreFilter');
    const cinemaCountry = document.getElementById('countryFilter');
    const cinemaCount  = document.getElementById('movieCount');
    const storageBase  = "{{ asset('storage') }}";
    const movieUrlBase = "{{ url('movie') }}";

    function esc(s) {
        s = (s == null) ? '' : String(s);
        const d = document.createElement('div');
        d.textContent = s;
        return d.innerHTML;
    }

    function movieCard(m) {
        const cover = m.poster
            ? '<img src="' + esc(storageBase + '/' + m.poster) + '" alt="' + esc(m.title) + '" style="width: 100%; height: 100%; object-fit: cover;">'
            : '<img src="/images/movie-placeholder.svg" alt="' + esc(m.title) + '" style="width: 100%; height: 100%; object-fit: cover;">';
        const desc = m.description ? m.description : 'No description available.';
        return '<div style="position: relative; overflow: hidden; border-radius: 10px; background: var(--card); border: 1px solid var(--border); transition: .4s;">' +
            '<div style="height: 350px; background: #1a1a1a; display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden;">' + cover + '</div>' +
            '<div style="padding: 18px;">' +
                '<h3 style="font-size: 16px; margin-bottom: 10px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">' + esc(m.title) + '</h3>' +
                '<p style="color: var(--muted); font-size: 12px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; margin-bottom: 10px;">' + esc(desc) + '</p>' +
                '<a href="' + movieUrlBase + '/' + m.id + '" style="display: block; width: 100%; text-align: center; background: var(--red); color: white; padding: 10px; border-radius: 6px; font-size: 13px; font-weight: 600; margin-top: 15px;">View Details & Book</a>' +
            '</div>' +
        '</div>';
    }

    function renderMovies(movies) {
        if (!movies || !movies.length) {
            cinemaGrid.innerHTML = '<div class="movies-empty" style="grid-column: 1 / -1; text-align: center; color: #666; padding: 60px 0;">' +
                '<i class="fa-solid fa-film" style="font-size: 34px; margin-bottom: 12px;"></i>' +
                '<p style="font-size: 15px;">No movies match your search.</p>' +
                '<p style="color: #444; font-size: 13px; margin-top: 6px;">Try a different keyword or switch genre.</p>' +
                '</div>';
        } else {
            cinemaGrid.innerHTML = movies.map(movieCard).join('');
        }
        cinemaCount.textContent = movies ? movies.length : 0;
    }

    let searchTimer;
    async function loadMovies() {
        const params = new URLSearchParams();
        if (cinemaSearch.value.trim()) params.set('search', cinemaSearch.value.trim());
        if (cinemaGenre.value !== 'all') params.set('genre', cinemaGenre.value);
        if (cinemaCountry.value !== 'all') params.set('country', cinemaCountry.value);

        cinemaGrid.style.opacity = '.45';
        cinemaGrid.style.transition = 'opacity .2s';
        try {
            const res  = await fetch('{{ url("api/movies") }}' + '?' + params.toString());
            const data = await res.json();
            renderMovies(data.movies);
        } catch (e) {
            console.error('Movie search failed', e);
        } finally {
            cinemaGrid.style.opacity = '1';
        }
    }

    cinemaSearch.addEventListener('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(loadMovies, 300);
    });
    cinemaGenre.addEventListener('change', loadMovies);
    cinemaCountry.addEventListener('change', loadMovies);

    document.addEventListener('DOMContentLoaded', loadMovies);
</script>
@endpush

@endsection

