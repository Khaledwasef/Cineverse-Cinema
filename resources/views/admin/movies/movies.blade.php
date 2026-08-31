@extends('layouts.admin')

@section('title', 'Movies — CINEVERSE')

@section('content')

<style>
    /* =====================================================
       MOVIES PAGE
    ===================================================== */

    .movies-page {
        width: 100%;
        padding: 30px 40px;
    }


    /* =====================================================
       PAGE HEADER
    ===================================================== */

    .movies-header {

        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 20px;

        margin-bottom: 28px;
    }


    .movies-title h2 {

        font-family: 'Playfair Display', 'Cairo', serif;

        font-size: 30px;

        margin-bottom: 6px;

        color: white;
    }


    .movies-title p {

        color: #666;

        font-size: 10px;
    }


    /* =====================================================
       ADD BUTTON
    ===================================================== */

    .add-movie-btn {

        height: 43px;

        padding: 0 18px;

        display: inline-flex;

        align-items: center;

        gap: 9px;

        border: none;

        border-radius: 7px;

        background: var(--red);

        color: white;

        font-family: 'Inter', 'Cairo', sans-serif;

        font-size: 10px;

        font-weight: 700;

        cursor: pointer;

        text-decoration: none;

        transition: .3s;

        box-shadow:
            0 10px 25px rgba(229, 9, 20, .15);
    }


    .add-movie-btn:hover {

        background: var(--red-dark);

        transform: translateY(-2px);

        box-shadow:
            0 14px 30px rgba(229, 9, 20, .25);
    }


    .add-movie-btn i {

        font-size: 11px;
    }


    /* =====================================================
       STATISTICS
    ===================================================== */

    .movie-stats {

        display: grid;

        grid-template-columns:
            repeat(4, 1fr);

        gap: 15px;

        margin-bottom: 25px;
    }


    .movie-stat {

        position: relative;

        padding: 18px;

        min-height: 105px;

        border: 1px solid var(--border);

        border-radius: 10px;

        background: var(--surface);

        overflow: hidden;

        transition: .3s;
    }


    .movie-stat:hover {

        transform: translateY(-2px);

        border-color:
            rgba(255, 255, 255, .13);
    }


    .movie-stat-top {

        display: flex;

        align-items: center;

        justify-content: space-between;

        margin-bottom: 13px;
    }


    .movie-stat-icon {

        width: 32px;

        height: 32px;

        display: flex;

        align-items: center;

        justify-content: center;

        border-radius: 7px;

        background:
            rgba(229, 9, 20, .09);

        color: var(--red);

        font-size: 11px;
    }


    .movie-stat-icon.green {

        color: #22c55e;

        background:
            rgba(34, 197, 94, .08);
    }


    .movie-stat-icon.yellow {

        color: #f59e0b;

        background:
            rgba(245, 158, 11, .08);
    }


    .movie-stat-icon.blue {

        color: #3b82f6;

        background:
            rgba(59, 130, 246, .08);
    }


    .movie-stat h3 {

        font-size: 20px;

        margin-bottom: 4px;
    }


    .movie-stat p {

        color: #666;

        font-size: 9px;
    }


    /* =====================================================
       FILTER BAR
    ===================================================== */

    .filter-card {

        padding: 16px;

        border: 1px solid var(--border);

        border-radius: 10px;

        background: var(--surface);

        margin-bottom: 18px;
    }


    .filter-form {

        display: grid;

        grid-template-columns:
            1.5fr 1fr 1fr auto;

        gap: 10px;

        align-items: center;
    }


    .filter-input {

        position: relative;
    }


    .filter-input i {

        position: absolute;

        left: 13px;

        top: 50%;

        transform: translateY(-50%);

        color: #555;

        font-size: 10px;

        pointer-events: none;
    }


    .filter-control {

        width: 100%;

        height: 40px;

        padding: 0 12px;

        border: 1px solid var(--border);

        border-radius: 7px;

        outline: none;

        background:
            rgba(255, 255, 255, .035);

        color: #ddd;

        font-family: 'Inter', 'Cairo', sans-serif;

        font-size: 10px;

        transition: .25s;
    }


    .filter-input .filter-control {

        padding-left: 34px;
    }


    .filter-control:focus {

        border-color:
            rgba(229, 9, 20, .4);

        background:
            rgba(255, 255, 255, .05);
    }


    .filter-control option {

        background: #111;

        color: white;
    }


    .filter-btn {

        height: 40px;

        padding: 0 17px;

        border: 1px solid var(--border);

        border-radius: 7px;

        background:
            rgba(255, 255, 255, .045);

        color: #aaa;

        cursor: pointer;

        font-size: 10px;

        font-weight: 600;

        transition: .25s;
    }


    .filter-btn:hover {

        color: white;

        border-color:
            rgba(255, 255, 255, .15);

        background:
            rgba(255, 255, 255, .07);
    }


    /* =====================================================
       TABLE CARD
    ===================================================== */

    .movies-card {

        border: 1px solid var(--border);

        border-radius: 11px;

        background: var(--surface);

        overflow: hidden;
    }


    .movies-card-header {

        min-height: 65px;

        padding: 0 20px;

        display: flex;

        align-items: center;

        justify-content: space-between;

        border-bottom: 1px solid var(--border);
    }


    .movies-card-header-left {

        display: flex;

        align-items: center;

        gap: 10px;
    }


    .movies-card-header h3 {

        font-size: 13px;

        font-weight: 700;
    }


    .movies-count {

        padding: 4px 8px;

        border-radius: 20px;

        color: #aaa;

        background:
            rgba(255, 255, 255, .05);

        font-size: 8px;
    }


    .view-options {

        display: flex;

        gap: 5px;
    }


    .view-btn {

        width: 30px;

        height: 30px;

        border: 1px solid var(--border);

        border-radius: 6px;

        display: flex;

        align-items: center;

        justify-content: center;

        background: transparent;

        color: #555;

        cursor: pointer;

        transition: .2s;
    }


    .view-btn.active,
    .view-btn:hover {

        color: white;

        background:
            rgba(255, 255, 255, .06);
    }


    /* =====================================================
       TABLE
    ===================================================== */

    .movies-table-wrapper {

        overflow-x: auto;
    }


    .movies-table {

        width: 100%;

        border-collapse: collapse;

        min-width: 800px;
    }


    .movies-table th {

        padding: 13px 20px;

        text-align: left;

        color: #555;

        font-size: 8px;

        font-weight: 700;

        letter-spacing: .7px;

        text-transform: uppercase;

        white-space: nowrap;
    }


    .movies-table td {

        padding: 14px 20px;

        border-top:
            1px solid rgba(255, 255, 255, .045);

        color: #aaa;

        font-size: 10px;

        vertical-align: middle;
    }


    .movies-table tbody tr {

        transition: .2s;
    }


    .movies-table tbody tr:hover {

        background:
            rgba(255, 255, 255, .018);
    }


    /* =====================================================
       MOVIE
    ===================================================== */

    .movie-info {

        display: flex;

        align-items: center;

        gap: 12px;

        min-width: 220px;
    }


    .movie-poster {

        width: 42px;

        height: 55px;

        border-radius: 5px;

        object-fit: cover;

        background: #1a1a1a;

        flex-shrink: 0;
    }


    .movie-details strong {

        display: block;

        color: white;

        font-size: 10px;

        margin-bottom: 5px;
    }


    .movie-details span {

        color: #555;

        font-size: 8px;
    }


    /* =====================================================
       GENRE
    ===================================================== */

    .genre {

        display: inline-block;

        padding: 5px 8px;

        border-radius: 4px;

        color: #aaa;

        background:
            rgba(255, 255, 255, .04);

        font-size: 8px;
    }


    /* =====================================================
       RATING
    ===================================================== */

    .rating {

        display: flex;

        align-items: center;

        gap: 5px;

        color: #fbbf24;

        font-weight: 700;
    }


    .rating i {

        font-size: 8px;
    }


    .rating span {

        color: #999;

        font-size: 9px;
    }


    /* =====================================================
       STATUS
    ===================================================== */

    .movie-status {

        display: inline-flex;

        align-items: center;

        gap: 5px;

        padding: 5px 9px;

        border-radius: 20px;

        font-size: 8px;
    }


    .movie-status::before {

        content: "";

        width: 5px;

        height: 5px;

        border-radius: 50%;
    }


    .movie-status.showing {

        color: #22c55e;

        background:
            rgba(34, 197, 94, .08);
    }


    .movie-status.showing::before {

        background: #22c55e;
    }


    .movie-status.coming {

        color: #f59e0b;

        background:
            rgba(245, 158, 11, .08);
    }


    .movie-status.coming::before {

        background: #f59e0b;
    }


    .movie-status.ended {

        color: #777;

        background:
            rgba(255, 255, 255, .05);
    }


    .movie-status.ended::before {

        background: #666;
    }


    /* =====================================================
       ACTIONS
    ===================================================== */

    .movie-actions {

        display: flex;

        align-items: center;

        gap: 5px;
    }


    .action-btn {

        width: 30px;

        height: 30px;

        display: flex;

        align-items: center;

        justify-content: center;

        border: 1px solid transparent;

        border-radius: 6px;

        background: transparent;

        color: #555;

        cursor: pointer;

        transition: .2s;
    }


    .action-btn:hover {

        color: white;

        background:
            rgba(255, 255, 255, .05);

        border-color: var(--border);
    }


    .action-btn.edit:hover {

        color: #3b82f6;
    }


    .action-btn.delete:hover {

        color: var(--red);
    }


    /* =====================================================
       PAGINATION
    ===================================================== */

    .pagination-wrapper {

        min-height: 65px;

        padding: 0 20px;

        display: flex;

        align-items: center;

        justify-content: space-between;

        border-top: 1px solid var(--border);
    }


    .pagination-info {

        color: #555;

        font-size: 9px;
    }


    .pagination {

        display: flex;

        align-items: center;

        gap: 5px;
    }


    .page-btn {

        min-width: 30px;

        height: 30px;

        padding: 0 8px;

        display: flex;

        align-items: center;

        justify-content: center;

        border: 1px solid var(--border);

        border-radius: 6px;

        background: transparent;

        color: #666;

        font-size: 9px;

        cursor: pointer;

        transition: .2s;
    }


    .page-btn:hover {

        color: white;

        background:
            rgba(255, 255, 255, .05);
    }


    .page-btn.active {

        color: white;

        border-color: var(--red);

        background: var(--red);
    }


    /* =====================================================
       ALERTS
    ===================================================== */
    .success-alert {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 15px 20px;
        margin-bottom: 25px;
        border: 1px solid rgba(34, 197, 94, 0.2);
        border-radius: 8px;
        background: rgba(34, 197, 94, 0.08);
        color: #22c55e;
        font-family: 'Inter', 'Cairo', sans-serif;
        font-size: 12px;
        font-weight: 600;
    }

    .success-alert i {
        font-size: 16px;
    }

    .delete-alert {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 15px 20px;
        margin-bottom: 25px;
        border: 1px solid rgba(229, 9, 20, 0.2);
        border-radius: 8px;
        background: rgba(229, 9, 20, 0.08);
        color: #e50914;
        font-family: 'Inter', 'Cairo', sans-serif;
        font-size: 12px;
        font-weight: 600;
    }
    .delete-alert i {
        font-size: 16px;
    }

    .update-alert {
        display: flex;

        align-items: center;

        gap: 10px;

        padding: 15px 20px;

        margin-bottom: 25px;

        border: 1px solid rgba(59, 130, 246, 0.2);

        border-radius: 8px;

        background: rgba(59, 130, 246, 0.08);

        color: #3b82f6;

        font-family: 'Inter', 'Cairo', sans-serif;

        font-size: 12px;

        font-weight: 600;
    }

    .update-alert i {
        font-size: 16px;
    }


    /* =====================================================
       RESPONSIVE
    ===================================================== */

    @media(max-width: 1000px) {

        .movie-stats {

            grid-template-columns:
                repeat(2, 1fr);
        }


        .filter-form {

            grid-template-columns:
                1fr 1fr;
        }

    }


    @media(max-width: 650px) {

        .movies-header {

            align-items: flex-start;

            flex-direction: column;
        }


        .add-movie-btn {

            width: 100%;

            justify-content: center;
        }


        .movie-stats {

            grid-template-columns: 1fr 1fr;

            gap: 10px;
        }


        .filter-form {

            grid-template-columns: 1fr;
        }


        .filter-btn {

            width: 100%;
        }


        .pagination-wrapper {

            flex-direction: column;

            gap: 12px;

            padding: 15px;
        }

    }


    @media(max-width: 400px) {

        .movie-stats {

            grid-template-columns: 1fr;
        }

    }
</style>


<div class="movies-page">

<!-- =====================================================
         PAGE HEADER
    ====================================================== -->
    <div class="movies-header">

        <div class="movies-title">

            <h2>
                Movies
            </h2>

            <p>
                Manage your cinema movie collection
            </p>

        </div>


        <a
            href="{{ route('admin.movies.create') }}"
            class="add-movie-btn">

            <i class="fa-solid fa-plus"></i>

            Add New Movie

        </a>

    </div>


    <!-- =====================================================
         STATISTICS
    ====================================================== -->

    <div class="movie-stats">


        <div class="movie-stat">

            <div class="movie-stat-top">

                <div class="movie-stat-icon">

                    <i class="fa-solid fa-film"></i>

                </div>

            </div>

            <h3>
                {{$totalMovies}}
            </h3>

            <p>
                Total Movies
            </p>

        </div>


        <div class="movie-stat">

            <div class="movie-stat-top">

                <div class="movie-stat-icon green">

                    <i class="fa-solid fa-circle-play"></i>

                </div>

            </div>

            <h3>
                {{$showingCount}}
            </h3>

            <p>
                Currently Showing
            </p>

        </div>


        <div class="movie-stat">

            <div class="movie-stat-top">

                <div class="movie-stat-icon yellow">

                    <i class="fa-solid fa-clock"></i>

                </div>

            </div>

            <h3>
                {{$comingCount}}
            </h3>

            <p>
                Coming Soon
            </p>

        </div>


        <div class="movie-stat">

            <div class="movie-stat-top">

                <div class="movie-stat-icon blue">

                    <i class="fa-solid fa-star"></i>

                </div>

            </div>

            <h3>
                {{number_format($avgRating, 1)}}
            </h3>

            <p>
                Average Rating
            </p>

        </div>


    </div>


    <!-- =====================================================
         FILTER
    ====================================================== -->

    <div class="filter-card">

        <form
            method="GET"
            action=""
            class="filter-form">


            <!-- SEARCH -->

            <div class="filter-input">

                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    class="filter-control"
                    placeholder="Search movies...">

            </div>


            <!-- GENRE -->

            <select
                name="genre"
                class="filter-control">

                <option value="">
                    All Genres
                </option>

                <option value="action">
                    Action
                </option>

                <option value="comedy">
                    Comedy
                </option>

                <option value="drama">
                    Drama
                </option>

                <option value="horror">
                    Horror
                </option>

                <option value="sci-fi">
                    Sci-Fi
                </option>

                <option value="thriller">
                    Thriller
                </option>

            </select>


            <!-- STATUS -->

            <select
                name="status"
                class="filter-control">

                <option value="">
                    All Status
                </option>

                <option value="showing">
                    Showing
                </option>

                <option value="coming">
                    Coming Soon
                </option>

                <option value="ended">
                    Ended
                </option>

            </select>


            <!-- FILTER -->

            <button
                type="submit"
                class="filter-btn">

                <i class="fa-solid fa-filter"></i>

                Filter

            </button>


        </form>

    </div>


    <!-- =====================================================
         MOVIES TABLE
    ====================================================== -->

    <div class="movies-card">


        <!-- HEADER -->

        <div class="movies-card-header">

            <div class="movies-card-header-left">

                <h3>
                    All Movies
                </h3>

                <span class="movies-count">
                    {{$movies->total()}} movies
                </span>

            </div>


            <div class="view-options">

                <button
                    class="view-btn active"
                    title="Table View">

                    <i class="fa-solid fa-list"></i>

                </button>


                <button
                    class="view-btn"
                    title="Grid View">

                    <i class="fa-solid fa-grip"></i>

                </button>

            </div>

        </div>


        <!-- TABLE -->

        <div class="movies-table-wrapper">

            <table class="movies-table">


                <thead>

                    <tr>

                        <th>
                            Movie
                        </th>

                        <th>
                            Genre
                        </th>

                        <th>
                            Duration
                        </th>

                        <th>
                            Rating
                        </th>

                        <th>
                            Status
                        </th>

                        <th>
                            Actions
                        </th>

                    </tr>

                </thead>


                <tbody>
                    @forelse($movies as $movie)
                    <tr>
                        <td>
                            <div class="movie-info">
<img
                                    class="movie-poster"
                                    src="{{ $movie->poster ? asset('storage/' . $movie->poster) : asset('images/movie-placeholder.svg') }}"
                                    alt="{{ $movie->title }}">
                                <div class="movie-details">
                                    <strong>{{ $movie->title }}</strong>
                                    <span>{{ \Carbon\Carbon::parse($movie->release_date)->format('Y') }} • {{ ucfirst($movie->language) }}</span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="genre">{{ ucfirst($movie->genre) }}</span>
                        </td>
                        <td>
                            {{ $movie->duration }}m
                        </td>
                        <td>
                            <div class="rating">
                                <i class="fa-solid fa-star"></i>
                                {{ $movie->rating }}
                                <span>/10</span>
                            </div>
                        </td>
                        <td>
                            <span class="movie-status {{ $movie->status }}">
                                {{ ucfirst(str_replace('_', ' ', $movie->status)) }}
                            </span>
                        </td>
                        <td>
                            <div class="movie-actions">
                                <a href="{{ route('admin.movies.show', $movie->id) }}" class="action-btn" title="View"><i class="fa-regular fa-eye"></i></a>
                                <a href="{{ route('admin.movies.edit', $movie->id) }}" class="action-btn edit" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                <form action="{{ route('admin.movies.destroy', $movie->id) }}" method="POST" style="display:inline;" onsubmit="return swalConfirm(this, event, { title: 'Delete this movie?', html: 'Are you sure you want to delete this movie? This action cannot be undone.' })">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-btn delete" title="Delete">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align: center; color: #777; padding: 30px;">
                            No movies found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>

        </div>


        <!-- =================================================
             PAGINATION
        ================================================== -->

        <div class="pagination-wrapper">
            <div class="pagination-info">
                Showing
                <strong style="color:#aaa;">{{ $movies->firstItem() ?? 0 }}–{{ $movies->lastItem() ?? 0 }}</strong>
                of
                <strong style="color:#aaa;">{{ $movies->total() }}</strong>
                movies
            </div>

            <div class="pagination">
                {{ $movies->withQueryString()->links() }}
            </div>
        </div>


    </div>

</div>





@endsection

