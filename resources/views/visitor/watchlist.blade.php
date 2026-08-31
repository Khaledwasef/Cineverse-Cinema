@extends('layouts.visitor')

@section('title', 'CINEVERSE — My Watchlist')

@section('content')

<section style="padding: 120px 7% 100px; min-height: 80vh;">
    <div style="margin-bottom: 40px; border-bottom: 1px solid var(--border); padding-bottom: 20px;">
        <h1 style="font-family: 'Playfair Display', 'Cairo', serif; font-size: 40px;">My Watchlist <i class="fa-solid fa-heart" style="color: var(--red); font-size: 30px;"></i></h1>
        <p style="color: #888; margin-top: 10px;">Movies you've saved to watch later.</p>
    </div>

    @if($watchlists->count() > 0)
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 24px;">
            @foreach($watchlists as $item)
                @if($item->movie)
                    <div style="position: relative; overflow: hidden; border-radius: 10px; background: var(--card); border: 1px solid var(--border); transition: .4s;">
                        <div style="height: 350px; background: #1a1a1a; overflow: hidden;">
                            @if($item->movie->poster)
                                <img src="{{ asset('storage/' . $item->movie->poster) }}" alt="{{ $item->movie->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;"><i class="fa-solid fa-film" style="font-size: 40px; color: #444;"></i></div>
                            @endif
                        </div>

                        <div style="padding: 18px;">
                            <h3 style="font-size: 16px; margin-bottom: 15px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $item->movie->title }}</h3>

                            <div style="display: flex; gap: 10px;">
                                <a href="{{ route('visitor.movies.show', $item->movie->id) }}" style="flex: 1; text-align: center; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: white; padding: 8px; border-radius: 6px; font-size: 12px; font-weight: 600; transition: .3s;">View</a>

                                <form action="{{ route('visitor.watchlist') }}" method="POST" style="flex: 1;">
                                    @csrf
                                    <input type="hidden" name="movie_id" value="{{ $item->movie->id }}">
                                    <button type="submit" style="width: 100%; background: rgba(229,9,20,0.1); border: 1px solid rgba(229,9,20,0.3); color: var(--red); padding: 8px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; transition: .3s;">Remove</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    @else
        <div style="text-align: center; padding: 80px 0; background: rgba(255,255,255,0.02); border-radius: 12px; border: 1px dashed rgba(255,255,255,0.1);">
            <i class="fa-regular fa-folder-open" style="font-size: 50px; color: #444; margin-bottom: 20px;"></i>
            <h3 style="color: #ccc; margin-bottom: 10px;">Your Watchlist is Empty</h3>
            <p style="color: #666; font-size: 14px; margin-bottom: 20px;">Explore movies and click the heart icon to save them here.</p>
            <a href="{{ route('visitor.index') }}" style="background: var(--red); color: white; padding: 10px 20px; border-radius: 6px; font-size: 14px; font-weight: 600;">Browse Movies</a>
        </div>
    @endif
</section>

@endsection

