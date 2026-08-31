<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard — CINEVERSE</title>

    <!-- Google Fonts -->

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com">

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Cairo:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap"
        rel="stylesheet">

    <!-- Font Awesome -->

<link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

@include('partials.swal-head')


    @include('partials.scrollbar')


    <style>
        /* =====================================================
           RESET
        ===================================================== */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }


        /* =====================================================
           VARIABLES
        ===================================================== */

        :root {

            --bg: #080808;

            --sidebar: #0d0d0d;

            --surface: #111111;

            --surface-light: #161616;

            --red: #e50914;

            --red-dark: #b20710;

            --white: #ffffff;

            --text: #dddddd;

            --muted: #777777;

            --border: rgba(255, 255, 255, .08);

            --green: #22c55e;

            --yellow: #f59e0b;

            --blue: #3b82f6;
        }


        /* =====================================================
           BODY
        ===================================================== */

        body {

            min-height: 100vh;

            background: var(--bg);

            color: var(--white);

            font-family: 'Inter', 'Cairo', sans-serif;
        }


        a {
            text-decoration: none;
            color: inherit;
        }


        button {
            font-family: inherit;
        }


        /* =====================================================
           LAYOUT
        ===================================================== */

        .dashboard {

            display: flex;

            min-height: 100vh;
        }


        /* =====================================================
           SIDEBAR
        ===================================================== */

        .sidebar {

            position: fixed;

            left: 0;
            top: 0;
            bottom: 0;

            width: 255px;

            background:

                linear-gradient(180deg,
                    #101010,
                    #090909);

            border-right: 1px solid var(--border);

            display: flex;

            flex-direction: column;

            z-index: 1000;
        }


        /* =====================================================
           LOGO
        ===================================================== */

        .sidebar-logo {

            height: 85px;

            padding: 0 28px;

            display: flex;

            align-items: center;

            border-bottom: 1px solid var(--border);
        }


        .logo {

            font-size: 22px;

            font-weight: 800;

            letter-spacing: 2px;
        }


        .logo span {

            color: var(--red);
        }


        /* =====================================================
           SIDEBAR NAV
        ===================================================== */

        .sidebar-nav {

            padding: 25px 15px;

            flex: 1;

            overflow-y: auto;
        }


        .nav-title {

            color: #444;

            font-size: 9px;

            font-weight: 800;

            letter-spacing: 2px;

            text-transform: uppercase;

            padding: 0 13px;

            margin-bottom: 12px;
        }


        .nav-item {

            position: relative;

            display: flex;

            align-items: center;

            gap: 13px;

            padding: 12px 13px;

            margin-bottom: 5px;

            border-radius: 7px;

            color: #777;

            font-size: 12px;

            transition: .25s;
        }


        .nav-item i {

            width: 18px;

            text-align: center;

            font-size: 13px;
        }


        .nav-item:hover {

            color: white;

            background: rgba(255, 255, 255, .045);
        }


        .nav-item.active {

            color: white;

            background: rgba(229, 9, 20, .10);
        }


        .nav-item.active::before {

            content: "";

            position: absolute;

            left: 0;

            top: 8px;
            bottom: 8px;

            width: 3px;

            border-radius: 0 3px 3px 0;

            background: var(--red);

            box-shadow:
                0 0 12px rgba(229, 9, 20, .6);
        }


        .nav-item.active i {

            color: var(--red);
        }


        /* =====================================================
           SIDEBAR BOTTOM
        ===================================================== */

        .sidebar-bottom {

            padding: 15px;

            border-top: 1px solid var(--border);
        }


        .admin-profile {

            display: flex;

            align-items: center;

            gap: 11px;

            padding: 10px;

            border-radius: 8px;

            background: rgba(255, 255, 255, .035);
        }


        .admin-avatar {

            width: 35px;
            height: 35px;

            border-radius: 50%;

            display: flex;

            align-items: center;

            justify-content: center;

            background: var(--red);

            font-size: 12px;

            font-weight: 800;
        }


        .admin-info {

            flex: 1;
        }


        .admin-info strong {

            display: block;

            font-size: 11px;

            color: white;

            margin-bottom: 3px;
        }


        .admin-info span {

            color: #666;

            font-size: 9px;
        }


        .logout-btn {

            border: none;

            background: transparent;

            color: #666;

            cursor: pointer;

            transition: .2s;
        }


        .logout-btn:hover {

            color: var(--red);
        }


        /* =====================================================
           MAIN
        ===================================================== */

.main {

            width: calc(100% - 255px);

            margin-left: 255px;

            min-height: 100vh;
        }


        /* Mobile top bar (shown only on small screens) */

        .mobile-bar {

            display: none;
        }

        body.no-scroll {

            overflow: hidden;
        }


        /* =====================================================
           TOPBAR
        ===================================================== */

        .topbar {

            height: 85px;

            padding: 0 35px;

            display: flex;

            align-items: center;

            justify-content: space-between;

            border-bottom: 1px solid var(--border);

            background: rgba(8, 8, 8, .85);

            backdrop-filter: blur(15px);

            position: sticky;

            top: 0;

            z-index: 500;
        }


        .page-title h1 {

            font-family: 'Playfair Display', 'Cairo', serif;

            font-size: 25px;

            margin-bottom: 3px;
        }


        .page-title p {

            color: #666;

            font-size: 10px;
        }


        .topbar-right {

            display: flex;

            align-items: center;

            gap: 15px;
        }


        /* Search */

        .search {

            position: relative;
        }


        .search i {

            position: absolute;

            left: 13px;

            top: 50%;

            transform: translateY(-50%);

            color: #555;

            font-size: 11px;
        }


        .search input {

            width: 210px;

            height: 37px;

            padding: 0 12px 0 35px;

            border-radius: 7px;

            border: 1px solid var(--border);

            background: rgba(255, 255, 255, .035);

            color: white;

            outline: none;

            font-size: 10px;

            font-family: inherit;

            transition: .3s;
        }


        .search input:focus {

            border-color: rgba(229, 9, 20, .4);
        }


        /* Notification */

        .notification {

            position: relative;

            width: 37px;
            height: 37px;

            border-radius: 7px;

            display: flex;

            align-items: center;

            justify-content: center;

            background: rgba(255, 255, 255, .035);

            color: #777;

            cursor: pointer;
        }


        .notification:hover {

            color: white;
        }


        .notification .dot {

            position: absolute;

            top: 8px;
            right: 8px;

            width: 6px;
            height: 6px;

            border-radius: 50%;

            background: var(--red);

            border: 1px solid #080808;
        }


        /* =====================================================
           CONTENT
        ===================================================== */

        .content {

            padding: 32px 35px 50px;
        }


        /* =====================================================
           WELCOME BANNER
        ===================================================== */

        .welcome {

            position: relative;

            min-height: 170px;

            padding: 35px;

            border-radius: 13px;

            overflow: hidden;

            display: flex;

            align-items: center;

            margin-bottom: 28px;

            background:

                linear-gradient(90deg,
                    rgba(229, 9, 20, .95),
                    rgba(130, 0, 8, .90));
        }


        .welcome::after {

            content: "CINEVERSE";

            position: absolute;

            right: -35px;

            bottom: -50px;

            font-size: 130px;

            font-weight: 800;

            color: rgba(255, 255, 255, .055);
        }


        .welcome-content {

            position: relative;

            z-index: 2;
        }


        .welcome-content small {

            display: block;

            margin-bottom: 8px;

            color: rgba(255, 255, 255, .7);

            font-size: 10px;

            letter-spacing: 2px;

            text-transform: uppercase;
        }


        .welcome-content h2 {

            font-family: 'Playfair Display', 'Cairo', serif;

            font-size: 34px;

            margin-bottom: 8px;
        }


        .welcome-content p {

            color: rgba(255, 255, 255, .75);

            font-size: 11px;
        }


        /* =====================================================
           STAT CARDS
        ===================================================== */

        .stats-grid {

            display: grid;

            grid-template-columns:
                repeat(4, 1fr);

            gap: 16px;

            margin-bottom: 30px;
        }


        .stat-card {

            position: relative;

            padding: 22px;

            min-height: 135px;

            border-radius: 11px;

            border: 1px solid var(--border);

            background: var(--surface);

            overflow: hidden;

            transition: .3s;
        }


        .stat-card:hover {

            transform: translateY(-3px);

            border-color:
                rgba(255, 255, 255, .13);
        }


        .stat-top {

            display: flex;

            align-items: center;

            justify-content: space-between;

            margin-bottom: 18px;
        }


        .stat-icon {

            width: 37px;
            height: 37px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 8px;

            font-size: 13px;
        }


        .icon-red {

            color: var(--red);

            background: rgba(229, 9, 20, .10);
        }


        .icon-green {

            color: var(--green);

            background: rgba(34, 197, 94, .10);
        }


        .icon-yellow {

            color: var(--yellow);

            background: rgba(245, 158, 11, .10);
        }


        .icon-blue {

            color: var(--blue);

            background: rgba(59, 130, 246, .10);
        }


        .stat-change {

            font-size: 9px;

            color: var(--green);

            background: rgba(34, 197, 94, .08);

            padding: 4px 7px;

            border-radius: 20px;
        }


        .stat-card h3 {

            font-size: 24px;

            margin-bottom: 5px;
        }


        .stat-card p {

            color: #666;

            font-size: 10px;
        }


        /* =====================================================
           GRID
        ===================================================== */

        .dashboard-grid {

            display: grid;

            grid-template-columns:
                minmax(0, 1.7fr) minmax(300px, 1fr);

            gap: 20px;
        }


        .card {

            border: 1px solid var(--border);

            border-radius: 11px;

            background: var(--surface);

            overflow: hidden;
        }


        .card-header {

            height: 65px;

            padding: 0 20px;

            display: flex;

            align-items: center;

            justify-content: space-between;

            border-bottom: 1px solid var(--border);
        }


        .card-header h3 {

            font-size: 13px;

            font-weight: 700;
        }


        .card-header a {

            color: #666;

            font-size: 9px;

            transition: .2s;
        }


        .card-header a:hover {

            color: white;
        }


        /* =====================================================
           MOVIES TABLE
        ===================================================== */

        .table-wrapper {

            overflow-x: auto;
        }


        table {

            width: 100%;

            border-collapse: collapse;
        }


        th {

            padding: 13px 20px;

            text-align: left;

            color: #555;

            font-size: 9px;

            font-weight: 600;

            text-transform: uppercase;

            letter-spacing: .5px;
        }


        td {

            padding: 13px 20px;

            border-top: 1px solid rgba(255, 255, 255, .045);

            font-size: 10px;

            color: #bbb;
        }


        .movie-cell {

            display: flex;

            align-items: center;

            gap: 10px;
        }


        .movie-poster {

            width: 34px;
            height: 45px;

            border-radius: 4px;

            object-fit: cover;
        }


        .movie-name {

            color: white;

            font-weight: 600;

            margin-bottom: 3px;
        }


        .movie-type {

            color: #555;

            font-size: 8px;
        }


        .status {

            display: inline-flex;

            align-items: center;

            gap: 5px;

            padding: 5px 8px;

            border-radius: 20px;

            font-size: 8px;
        }


        .status::before {

            content: "";

            width: 5px;
            height: 5px;

            border-radius: 50%;
        }


        .status.active {

            color: var(--green);

            background: rgba(34, 197, 94, .08);
        }


        .status.active::before {

            background: var(--green);
        }


        .status.soon {

            color: var(--yellow);

            background: rgba(245, 158, 11, .08);
        }


        .status.soon::before {

            background: var(--yellow);
        }


        .rating {

            color: #fbbf24;
        }


        /* =====================================================
           RECENT BOOKINGS
        ===================================================== */

        .booking-list {

            padding: 5px 20px 15px;
        }


        .booking {

            display: flex;

            align-items: center;

            justify-content: space-between;

            padding: 14px 0;

            border-bottom: 1px solid rgba(255, 255, 255, .05);
        }


        .booking:last-child {

            border-bottom: none;
        }


        .booking-left {

            display: flex;

            align-items: center;

            gap: 10px;
        }


        .booking-avatar {

            width: 34px;
            height: 34px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 50%;

            background: rgba(255, 255, 255, .07);

            color: #aaa;

            font-size: 10px;
        }


        .booking-info strong {

            display: block;

            color: #ddd;

            font-size: 10px;

            margin-bottom: 4px;
        }


        .booking-info span {

            color: #555;

            font-size: 8px;
        }


        .booking-price {

            color: white;

            font-size: 10px;

            font-weight: 700;
        }


        /* =====================================================
           QUICK ACTIONS
        ===================================================== */

        .quick-actions {

            margin-top: 20px;

            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 12px;
        }


        .action {

            padding: 18px;

            border: 1px solid var(--border);

            border-radius: 9px;

            background: var(--surface);

            transition: .3s;
        }


        .action:hover {

            background: var(--surface-light);

            transform: translateY(-2px);
        }


        .action i {

            color: var(--red);

            font-size: 16px;

            margin-bottom: 12px;
        }


        .action strong {

            display: block;

            color: white;

            font-size: 10px;

            margin-bottom: 5px;
        }


        .action span {

            color: #555;

            font-size: 8px;
        }


        /* =====================================================
           RESPONSIVE
        ===================================================== */

        @media(max-width: 1200px) {

            .stats-grid {

                grid-template-columns:
                    repeat(2, 1fr);
            }

            .dashboard-grid {

                grid-template-columns: 1fr;
            }
        }


@media(max-width: 900px) {

            /* ---- Mobile top bar ---- */

            .mobile-bar {

                display: flex;
                align-items: center;
                gap: 14px;
                height: 58px;
                padding: 0 18px;
                border-bottom: 1px solid var(--border);
                background: rgba(8, 8, 8, .85);
                backdrop-filter: blur(15px);
                position: sticky;
                top: 0;
                z-index: 900;
            }

            .sidebar-toggle {

                background: rgba(255, 255, 255, .05);
                border: 1px solid var(--border);
                color: #ccc;
                width: 36px;
                height: 36px;
                border-radius: 8px;
                font-size: 14px;
                cursor: pointer;
                transition: .25s;
            }

            .sidebar-toggle:hover {

                color: #fff;
                border-color: rgba(229, 9, 20, .4);
            }

            .mobile-brand {

                font-size: 17px;
                font-weight: 800;
                letter-spacing: 2px;
            }

            .mobile-brand span {

                color: var(--red);
            }

            /* ---- Off-canvas drawer ---- */

            .sidebar {

                width: 255px;
                transform: translateX(-115%);
                transition: transform .3s ease;
                box-shadow: 20px 0 60px rgba(0, 0, 0, .5);
            }

            .sidebar.open {

                transform: translateX(0);
            }

            .sidebar-overlay {

                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, .55);
                opacity: 0;
                pointer-events: none;
                transition: opacity .3s;
                z-index: 950;
            }

            .sidebar-overlay.show {

                opacity: 1;
                pointer-events: auto;
            }

            .main {

                width: 100%;
                margin-left: 0;
            }

            .nav-item {

                justify-content: flex-start;
            }

            .nav-item.active::before {

                display: block;
            }

            .admin-profile {

                justify-content: flex-start;
            }
        }


        @media(max-width: 650px) {

            .topbar {

                padding: 0 18px;
            }

            .search {

                display: none;
            }

            .content {

                padding: 22px 18px 40px;
            }

            .welcome {

                padding: 25px;

                min-height: 150px;
            }

            .welcome-content h2 {

                font-size: 27px;
            }

            .stats-grid {

                grid-template-columns: 1fr 1fr;

                gap: 10px;
            }

            .stat-card {

                padding: 16px;
            }

            .quick-actions {

                grid-template-columns: 1fr;
            }
        }


        @media(max-width: 430px) {

            .stats-grid {

                grid-template-columns: 1fr;
            }

            .notification {

                display: none;
            }
        }
    </style>

</head>


<body>


<div class="dashboard">

        <div class="sidebar-overlay" id="sidebarOverlay"></div>


        <!-- =====================================================
         SIDEBAR
    ====================================================== -->

        <aside class="sidebar">


            <!-- LOGO -->

            <div class="sidebar-logo">

                <a
                    href="{{ route('admin.dashboard') }}"
                    class="logo">
                    CINE<span>VERSE</span>
                </a>

            </div>


            <!-- NAVIGATION -->

            <nav class="sidebar-nav">


                <div class="nav-title">
                    Main Menu
                </div>


                <a
                    href="{{ route('admin.dashboard') }}"
                    class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

                    <i class="fa-solid fa-chart-pie"></i>

                    <span>Dashboard</span>

                </a>


                <a
                    href="{{ route('admin.movies') }}"
                    class="nav-item {{ request()->routeIs('admin.movies*') ? 'active' : '' }}">

                    <i class="fa-solid fa-film"></i>

                    <span>Movies</span>

                </a>


                <a
                    href="{{ route('admin.bookings.index') }}"
                    class="nav-item {{ request()->routeIs('admin.bookings*') ? 'active' : '' }}">

                    <i class="fa-solid fa-ticket"></i>

                    <span>Bookings</span>

                </a>
                <a
                    href="{{ route('admin.showtimes.index') }}"
                    class="nav-item {{ request()->routeIs('admin.showtimes*') ? 'active' : '' }}">

                    <i class="fa-solid fa-play"></i>

                    <span>Showtimes</span>

                </a>


                <a
                    href="{{ route('admin.halls.index') }}"
                    class="nav-item {{ request()->routeIs('admin.halls*') ? 'active' : '' }}">

                    <i class="fa-solid fa-chair"></i>

                    <span>Halls</span>

                </a>


                <div class="nav-title" style="margin-top: 25px;">
                    Management
                </div>


                <a
                    href="{{ route('admin.users.index') }}"
                    class="nav-item  {{ request()->routeIs('admin.users*') ? 'active' : '' }}">

                    <i class="fa-solid fa-users"></i>

                    <span>Users</span>

                </a>


                <a
                    href="{{ route('coming-soon') }}"
                    class="nav-item {{ request()->routeIs('admin.coming-soon') ? 'active' : '' }}">

                    <i class="fa-solid fa-tags"></i>

                    <span>Categories</span>

                </a>


                <a
                    href="{{ route('coming-soon') }}"
                    class="nav-item {{ request()->routeIs('admin.coming-soon') ? 'active' : '' }}">
                    

                    <i class="fa-solid fa-chart-line"></i>

                    <span>Reports</span>

                </a>


                <div class="nav-title" style="margin-top: 25px;">
                    System
                </div>


                <a
                    href="{{ route('coming-soon') }}"
                    class="nav-item {{ request()->routeIs('admin.coming-soon') ? 'active' : '' }}">

                    <i class="fa-solid fa-gear"></i>

                    <span>Settings</span>

                </a>


            </nav>


            <!-- ADMIN -->

            <div class="sidebar-bottom">

                <div class="admin-profile">

                    <div class="admin-avatar">

                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}

                    </div>


                    <div class="admin-info">

                        <strong>
                            {{ auth()->user()->name ?? 'Administrator' }}
                        </strong>

                        <span>
                            Cinema Administrator
                        </span>

                    </div>


                    <form
                        method="POST"
                        action="{{ route('logout') }}">

                        @csrf

                        <button
                            type="submit"
                            class="logout-btn"
                            title="Logout">

                            <i class="fa-solid fa-right-from-bracket"></i>

                        </button>

                    </form>

                </div>

            </div>

        </aside>


<main class="main">

            <div class="mobile-bar">

                <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle menu">
                    <i class="fa-solid fa-bars"></i>
                </button>

                <span class="mobile-brand">CINE<span>VERSE</span></span>

            </div>

            @yield('content')
        </main>

    </div>

    <script>
        (function () {
            var sidebar = document.querySelector('.sidebar');
            var overlay = document.getElementById('sidebarOverlay');
            var toggle = document.getElementById('sidebarToggle');

            function openSidebar() {
                sidebar.classList.add('open');
                overlay.classList.add('show');
                document.body.classList.add('no-scroll');
            }

            function closeSidebar() {
                sidebar.classList.remove('open');
                overlay.classList.remove('show');
                document.body.classList.remove('no-scroll');
            }

            if (toggle) {
                toggle.addEventListener('click', function () {
                    sidebar.classList.contains('open') ? closeSidebar() : openSidebar();
                });
            }
            if (overlay) {
                overlay.addEventListener('click', closeSidebar);
            }
            if (sidebar) {
                sidebar.addEventListener('click', function (e) {
                    if (e.target.closest('.nav-item')) closeSidebar();
                });
            }
            window.addEventListener('resize', function () {
                if (window.innerWidth > 900) closeSidebar();
            });
        })();
    </script>

    @include('partials.swal-init')
</body>

</html>

