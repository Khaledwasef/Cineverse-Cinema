@extends('layouts.admin')
@section('content')

<!-- =====================================================
         MAIN
    ====================================================== -->

<!-- TOPBAR -->
<header class="topbar">
    <div class="page-title">
        <h1>Dashboard</h1>
        <p>Manage your cinema experience</p>
    </div>

    <div class="topbar-right">
        <!-- SEARCH -->
        <div class="search">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" placeholder="Search anything...">
        </div>

        <!-- NOTIFICATION -->
        <div class="notification">
            <i class="fa-regular fa-bell"></i>
            <span class="dot"></span>
        </div>
    </div>
</header>

<!-- CONTENT -->
<div class="content">

    <!-- =================================================
                 WELCOME
            ================================================== -->
    <section class="welcome">
        <div class="welcome-content">
            <small>CINEVERSE ADMINISTRATION</small>
            <h2>Welcome back, {{ auth()->user()->name ?? 'Admin' }}.</h2>
            <p>Here's what's happening in your cinema today.</p>
        </div>
    </section>

    <!-- =================================================
                 STATISTICS
            ================================================== -->
    <section class="stats-grid">

        <!-- REVENUE -->
        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon icon-green">
                    <i class="fa-solid fa-sack-dollar"></i>
                </div>
                <!-- نسبة التغير مقارنة بالفترة السابقة -->
                <span class="stat-change" style="visibility: hidden;">+12.5%</span>
            </div>
            <h3>{{ number_format($totalRevenue, 2) }} <small style="font-size: 14px;">EGP</small></h3>
            <p>Total Revenue</p>
        </div>

        <!-- BOOKINGS -->
        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon icon-red">
                    <i class="fa-solid fa-ticket"></i>
                </div>
            </div>
            <h3>{{ number_format($totalBookings) }}</h3>
            <p>Total Bookings</p>
        </div>

        <!-- CUSTOMERS -->
        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon icon-blue">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>
            <h3>{{ number_format($totalCustomers) }}</h3>
            <p>Total Customers</p>
        </div>

        <!-- MOVIES -->
        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon icon-yellow">
                    <i class="fa-solid fa-film"></i>
                </div>
            </div>
            <h3>{{ $totalMovies }}</h3>
            <p>Total Movies</p>
        </div>

    </section>

    <!-- =================================================
                 CHARTS
            ================================================== -->
    <section class="dashboard-grid" style="margin-bottom: 25px;">
        <div class="card">
            <div class="card-header">
                <h3>Revenue (Last 7 Days)</h3>
            </div>
            <div style="padding: 20px; height: 300px;">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>Top Selling Movies</h3>
            </div>
            <div style="padding: 20px; height: 300px; display: flex; justify-content: center;">
                <canvas id="moviesChart"></canvas>
            </div>
        </div>
    </section>

    <!-- Include Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Revenue Line Chart
            const ctxRev = document.getElementById('revenueChart').getContext('2d');
            new Chart(ctxRev, {
                type: 'line',
                data: {
                    labels: {!! json_encode($chartDates) !!},
                    datasets: [{
                        label: 'Revenue (EGP)',
                        data: {!! json_encode($chartRevenues) !!},
                        borderColor: '#E50914',
                        backgroundColor: 'rgba(229, 9, 20, 0.1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: '#E50914'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: { 
                            beginAtZero: true,
                            grid: { color: 'rgba(255, 255, 255, 0.05)' },
                            ticks: { color: '#888' }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { color: '#888' }
                        }
                    }
                }
            });

            // Top Movies Doughnut Chart
            const ctxMov = document.getElementById('moviesChart').getContext('2d');
            new Chart(ctxMov, {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode($topMovieLabels) !!},
                    datasets: [{
                        data: {!! json_encode($topMovieSales) !!},
                        backgroundColor: [
                            '#E50914',
                            '#4CAF50',
                            '#2196F3',
                            '#FF9800',
                            '#9C27B0'
                        ],
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { 
                            position: 'bottom',
                            labels: { color: '#ccc', font: { size: 10 } }
                        }
                    },
                    cutout: '70%'
                }
            });
        });
    </script>

    <!-- =================================================
                 MAIN DASHBOARD GRID
            ================================================== -->
    <section class="dashboard-grid">

        <!-- =================================================
                         LATEST MOVIES
                ================================================== -->
        <div class="card">
            <div class="card-header">
                <h3>Latest Movies</h3>
                <a href="{{ route('admin.movies') }}">View All &rarr;</a>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Movie</th>
                            <th>Genre</th>
                            <th>Rating</th>
                            <!-- <th>Status</th> -->
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($latestMovies as $movie)
                        <tr>
                            <td>
                                <div class="movie-cell">
                                    @if($movie->poster)
                                        <img class="movie-poster" src="{{ asset('storage/' . $movie->poster) }}" alt="{{ $movie->title }}">
                                    @else
                                        <div style="width: 38px; height: 48px; background: rgba(255,255,255,.04); border-radius: 5px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;"><i class="fa-solid fa-film"></i></div>
                                    @endif
                                    <div>
                                        <div class="movie-name" style="color:#fff; font-size:11px; font-weight:bold; margin-bottom:4px;">
                                            {{ Str::limit($movie->title, 20) }}
                                        </div>
                                        <div class="movie-type" style="color:#666; font-size:9px;">
                                            {{ $movie->duration }} min
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td style="color:#aaa; font-size:10px;">{{ $movie->genre ?? 'N/A' }}</td>
                            <td class="rating" style="color:#ddd; font-size:10px; font-weight:bold;">
                                ★ {{ $movie->rating ?? 'N/A' }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" style="text-align: center; color: #666; padding: 20px;">No movies found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- =================================================
                         RECENT BOOKINGS
                ================================================== -->
        <div class="card">
            <div class="card-header">
                <h3>Recent Bookings</h3>
                <a href="{{ route('admin.bookings.index') }}">View All &rarr;</a>
            </div>

            <div class="booking-list">
                @forelse($recentBookings as $booking)
                <div class="booking" style="display:flex; justify-content:space-between; align-items:center; padding:15px; border-bottom:1px solid rgba(255,255,255,.05);">
                    <div class="booking-left" style="display:flex; align-items:center; gap:12px;">

                        <!-- Avatar Generation (First letters of name) -->
                        @php
                            $name = $booking->user ? $booking->user->name : 'Walk-in Customer';
                            $words = explode(' ', $name);
                            $initials = '';
                            if(count($words) >= 2){
                                $initials = strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
                            } else {
                                $initials = strtoupper(substr($name, 0, 2));
                            }
                        @endphp

                        <div class="booking-avatar" style="width:36px; height:36px; border-radius:50%; background:rgba(229,9,20,.1); color:var(--red); display:flex; align-items:center; justify-content:center; font-size:11px; font-weight:bold;">
                            {{ $initials }}
                        </div>

                        <div class="booking-info">
                            <strong style="display:block; color:#fff; font-size:11px; margin-bottom:4px;">
                                {{ $name }}
                            </strong>
                            <span style="color:#666; font-size:9px;">
                                {{ $booking->showtime->movie->title ?? 'Deleted Movie' }} (x{{ $booking->tickets_count }})
                            </span>
                        </div>
                    </div>

                    <div class="booking-price" style="color:#ddd; font-weight:bold; font-size:11px;">
                        {{ number_format($booking->total_price, 2) }} <small style="color:#666; font-size:8px;">EGP</small>
                    </div>
                </div>
                @empty
                <div style="text-align: center; color: #666; padding: 30px;">
                    No recent bookings.
                </div>
                @endforelse
            </div>
        </div>

    </section>

    <!-- =================================================
                 QUICK ACTIONS
            ================================================== -->
    <section class="quick-actions">

        <a href="{{ route('admin.movies.create') }}" class="action" style="display:block; background:rgba(255,255,255,.02); border:1px solid rgba(255,255,255,.05); border-radius:10px; padding:20px; text-decoration:none; transition:.3s;">
            <i class="fa-solid fa-plus" style="color:var(--red); font-size:18px; margin-bottom:12px;"></i>
            <strong style="display:block; color:#fff; font-size:12px; margin-bottom:5px;">Add New Movie</strong>
            <span style="color:#666; font-size:9px;">Create a new movie listing</span>
        </a>

        <a href="{{ route('admin.halls.index') }}" class="action" style="display:block; background:rgba(255,255,255,.02); border:1px solid rgba(255,255,255,.05); border-radius:10px; padding:20px; text-decoration:none; transition:.3s;">
            <i class="fa-solid fa-chair" style="color:var(--red); font-size:18px; margin-bottom:12px;"></i>
            <strong style="display:block; color:#fff; font-size:12px; margin-bottom:5px;">Manage Halls</strong>
            <span style="color:#666; font-size:9px;">Configure cinema halls</span>
        </a>

        <a href="{{ route('admin.bookings.index') }}" class="action" style="display:block; background:rgba(255,255,255,.02); border:1px solid rgba(255,255,255,.05); border-radius:10px; padding:20px; text-decoration:none; transition:.3s;">
            <i class="fa-solid fa-ticket" style="color:var(--red); font-size:18px; margin-bottom:12px;"></i>
            <strong style="display:block; color:#fff; font-size:12px; margin-bottom:5px;">View Bookings</strong>
            <span style="color:#666; font-size:9px;">Monitor all ticket sales</span>
        </a>

    </section>

</div>

@endsection
