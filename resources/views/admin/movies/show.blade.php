@extends('layouts.admin')

@section('title', $movie->title . ' — CINEVERSE')

@section('content')

<style>
    /* =====================================================
       SHOW MOVIE PAGE
    ===================================================== */
    .show-movie-page {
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
        display: inline-flex;
        align-items: center;
        gap: 8px;
        height: 38px;
        padding: 0 14px;
        border: 1px solid var(--border);
        border-radius: 7px;
        background: rgba(255, 255, 255, .035);
        color: #777;
        font-size: 10px;
        transition: .25s;
    }

    .back-btn:hover {
        color: #fff;
        background: rgba(255, 255, 255, .06);
        border-color: rgba(255, 255, 255, .14);
    }

    /* =====================================================
       LAYOUT GRID
    ===================================================== */
    .movie-details-grid {
        display: grid;
        grid-template-columns: 300px minmax(0, 1fr);
        gap: 25px;
        align-items: start;
    }

    /* =====================================================
       POSTER COLUMN (SIDEBAR)
    ===================================================== */
    .poster-card {
        border: 1px solid var(--border);
        border-radius: 11px;
        background: var(--surface);
        padding: 20px;
        text-align: center;
    }

    .movie-poster-large {
        width: 100%;
        border-radius: 9px;
        object-fit: cover;
        margin-bottom: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
    }

    .status-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        justify-content: center;
        margin-bottom: 20px;
    }

    .badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .badge.published { color: var(--green); background: rgba(34, 197, 94, .1); border: 1px solid rgba(34, 197, 94, .2); }
    .badge.draft { color: var(--muted); background: rgba(255, 255, 255, .05); border: 1px solid rgba(255, 255, 255, .1); }
    .badge.featured { color: var(--yellow); background: rgba(245, 158, 11, .1); border: 1px solid rgba(245, 158, 11, .2); }

    .action-buttons {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .btn-edit, .btn-delete {
        width: 100%;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border-radius: 7px;
        font-size: 10px;
        font-weight: 600;
        cursor: pointer;
        transition: .25s;
    }

    .btn-edit {
        background: rgba(255, 255, 255, .05);
        color: white;
        border: 1px solid var(--border);
    }

    .btn-edit:hover {
        background: rgba(255, 255, 255, .1);
    }

    .btn-delete {
        background: transparent;
        color: var(--red);
        border: 1px solid rgba(229, 9, 20, 0.3);
    }

    .btn-delete:hover {
        background: var(--red);
        color: white;
    }

    /* =====================================================
       DETAILS COLUMN (MAIN)
    ===================================================== */
    .detail-card {
        border: 1px solid var(--border);
        border-radius: 11px;
        background: var(--surface);
        margin-bottom: 20px;
        overflow: hidden;
    }

    .detail-header {
        padding: 18px 22px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .detail-header i {
        color: var(--red);
        font-size: 14px;
    }

    .detail-header h3 {
        font-size: 13px;
        color: #fff;
    }

    .detail-body {
        padding: 22px;
    }

    .info-group {
        margin-bottom: 20px;
    }

    .info-group:last-child {
        margin-bottom: 0;
    }

    .info-label {
        color: var(--muted);
        font-size: 9px;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 6px;
    }

    .info-value {
        color: #ddd;
        font-size: 12px;
        line-height: 1.6;
    }

    .specs-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .trailer-box {
        width: 100%;
        padding: 15px;
        border: 1px dashed var(--border);
        border-radius: 8px;
        background: rgba(255, 255, 255, .02);
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .trailer-box a {
        color: var(--blue);
        font-size: 11px;
        word-break: break-all;
    }

    /* =====================================================
       RESPONSIVE
    ===================================================== */
    @media(max-width: 900px) {
        .movie-details-grid {
            grid-template-columns: 1fr;
        }

        .movie-poster-large {
            max-width: 300px;
            margin: 0 auto 20px;
            display: block;
        }

        .specs-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width: 500px) {
        .specs-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="show-movie-page">

    <!-- HEADER -->
    <div class="page-header">
        <div class="page-header-left">
            <h2>Movie Details</h2>
            <p>Viewing details for: {{ $movie->title }}</p>
        </div>
        <a href="{{ route('admin.movies') }}" class="back-btn">
            <i class="fa-solid fa-arrow-left"></i> Back to Movies
        </a>
    </div>

    <!-- MAIN CONTENT GRID -->
    <div class="movie-details-grid">

        <!-- ================= LEFT: POSTER & ACTIONS ================= -->
        <div>
            <div class="poster-card">
                @if($movie->poster)
                    <img src="{{ asset('storage/' . $movie->poster) }}" alt="{{ $movie->title }}" class="movie-poster-large">
                @else
                    <div class="movie-poster-large" style="height: 420px; background: #1a1a1a; display:flex; align-items:center; justify-content:center; color:#555;">
                        <i class="fa-solid fa-image fa-3x"></i>
                    </div>
                @endif

                <div class="status-badges">
                    <!-- Status -->
                    <span class="badge {{ $movie->status == 'showing' ? 'published' : 'draft' }}">
                        <i class="fa-solid fa-clapperboard"></i>
                        {{ ucfirst(str_replace('_', ' ', $movie->status)) }}
                    </span>
                    <!-- Published -->
                    @if($movie->is_published)
                        <span class="badge published"><i class="fa-solid fa-globe"></i> Published</span>
                    @else
                        <span class="badge draft"><i class="fa-solid fa-eye-slash"></i> Hidden</span>
                    @endif
                    <!-- Featured -->
                    @if($movie->is_featured)
                        <span class="badge featured"><i class="fa-solid fa-star"></i> Featured</span>
                    @endif
                </div>

                <div class="action-buttons">
                    <a href="{{ route('admin.movies.edit', $movie->id) }}" class="btn-edit">
                        <i class="fa-solid fa-pen"></i> Edit Movie
                    </a>

                    <form action="{{ route('admin.movies.destroy', $movie->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete" onclick="return swalConfirm(this.closest('form'), event, { title: 'Delete this movie?', html: 'Are you sure you want to delete this movie? This action cannot be undone.' });">
                            <i class="fa-regular fa-trash-can"></i> Delete Movie
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- ================= RIGHT: DATA CARDS ================= -->
        <div>

            <!-- OVERVIEW CARD -->
            <div class="detail-card">
                <div class="detail-header">
                    <i class="fa-solid fa-circle-info"></i>
                    <h3>Overview</h3>
                </div>
                <div class="detail-body">
                    <div class="info-group">
                        <div class="info-label">Title</div>
                        <div class="info-value" style="font-size: 20px; font-weight: 700; color: white;">
                            {{ $movie->title }}
                        </div>
                    </div>

                    @if($movie->original_title)
                    <div class="info-group">
                        <div class="info-label">Original Title</div>
                        <div class="info-value">{{ $movie->original_title }}</div>
                    </div>
                    @endif

                    <div class="info-group">
                        <div class="info-label">Description</div>
                        <div class="info-value">{{ $movie->description }}</div>
                    </div>
                </div>
            </div>

            <!-- SPECIFICATIONS CARD -->
            <div class="detail-card">
                <div class="detail-header">
                    <i class="fa-solid fa-sliders"></i>
                    <h3>Specifications</h3>
                </div>
                <div class="detail-body">
                    <div class="specs-grid">
                        <div class="info-group">
                            <div class="info-label">Genre</div>
                            <div class="info-value">{{ ucfirst($movie->genre) ?? 'N/A' }}</div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">Duration</div>
                            <div class="info-value">{{ $movie->duration ? $movie->duration . ' mins' : 'N/A' }}</div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">Release Date</div>
                            <div class="info-value">
                                {{ $movie->release_date ? \Carbon\Carbon::parse($movie->release_date)->format('d M, Y') : 'N/A' }}
                            </div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">Language</div>
                            <div class="info-value">{{ $movie->language ?? 'N/A' }}</div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">Rating</div>
                            <div class="info-value" style="color: var(--yellow); font-weight: 700;">
                                <i class="fa-solid fa-star"></i> {{ $movie->rating ?? '0.0' }} / 10
                            </div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">Age Rating</div>
                            <div class="info-value">{{ $movie->age_rating ?? 'N/A' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CAST & CREW CARD -->
            <div class="detail-card">
                <div class="detail-header">
                    <i class="fa-solid fa-users"></i>
                    <h3>Cast & Crew</h3>
                </div>
                <div class="detail-body">
                    <div class="specs-grid">
                        <div class="info-group">
                            <div class="info-label">Director</div>
                            <div class="info-value">{{ $movie->director ?? 'N/A' }}</div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">Country</div>
                            <div class="info-value">{{ $movie->country ?? 'N/A' }}</div>
                        </div>
                        <div class="info-group" style="grid-column: 1 / -1;">
                            <div class="info-label">Cast</div>
                            <div class="info-value">{{ $movie->cast ?? 'N/A' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TRAILER CARD -->
            @if($movie->trailer_url)
            <div class="detail-card">
                <div class="detail-header">
                    <i class="fa-brands fa-youtube"></i>
                    <h3>Trailer</h3>
                </div>
                <div class="detail-body">
                    <div class="trailer-box">
                        <i class="fa-solid fa-link" style="color: var(--muted); font-size: 16px;"></i>
                        <a href="{{ $movie->trailer_url }}" target="_blank">{{ $movie->trailer_url }}</a>
                    </div>
                </div>
            </div>
            @endif

        </div>
    </div>
</div>

@endsection

