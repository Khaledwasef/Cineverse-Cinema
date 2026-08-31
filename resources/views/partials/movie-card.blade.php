<div style="position: relative; overflow: hidden; border-radius: 10px; background: var(--card); border: 1px solid var(--border); transition: .4s;">
    <div style="height: 350px; background: #1a1a1a; display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden;">
        @if($movie->poster)
            <img src="{{ asset('storage/' . $movie->poster) }}" alt="{{ $movie->title }}" style="width: 100%; height: 100%; object-fit: cover;">
        @else
            <i class="fa-solid fa-film" style="font-size: 40px; color: #444;"></i>
        @endif
    </div>

    <div style="padding: 18px;">
        <h3 style="font-size: 16px; margin-bottom: 10px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $movie->title }}</h3>
        <p style="color: var(--muted); font-size: 12px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; margin-bottom: 10px;">
            {{ $movie->description ?? 'No description available.' }}
        </p>
        <a href="{{ route('visitor.movies.show', $movie->id) }}" style="display: block; width: 100%; text-align: center; background: var(--red); color: white; padding: 10px; border-radius: 6px; font-size: 13px; font-weight: 600; margin-top: 15px;">View Details & Book</a>
    </div>
</div>