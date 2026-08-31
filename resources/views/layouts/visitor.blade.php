<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>@yield('title', 'CINEVERSE')</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Cairo:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap"
    rel="stylesheet">

<link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

@include('partials.swal-head')

@include('partials.scrollbar')

<!-- Markdown -->
<script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>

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
        --border: rgba(255, 255, 255, .08);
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

    /* =========================
       NAVBAR
    ========================= */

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
            rgba(0, 0, 0, .85),
            transparent
        );

        border-bottom: 1px solid var(--border);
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
        gap: 30px;
        list-style: none;
        align-items: center;
    }

    .nav-links a {
        color: #ddd;
        font-size: 14px;
        transition: .3s;
    }

    .nav-links a:hover {
        color: white;
    }

    .user-menu {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .username {
        font-weight: 600;
        font-size: 14px;
        color: #fff;

        background: rgba(255, 255, 255, .07);

        padding: 8px 15px;
        border-radius: 6px;

        border: 1px solid var(--border);
    }

    .logout-btn {
        background: transparent;
        border: 1px solid var(--red);

        color: var(--red);

        padding: 8px 16px;
        border-radius: 6px;

        font-size: 13px;
        font-weight: 600;

        cursor: pointer;
        transition: .3s;
    }

    .logout-btn:hover {
        background: var(--red);
        color: white;
    }

    /* =========================
       FOOTER
    ========================= */

    footer {
        border-top: 1px solid var(--border);

        padding: 30px 7%;

        display: flex;
        justify-content: space-between;
        align-items: center;

        color: #777;
        font-size: 12px;
    }

    footer strong {
        color: white;
    }

    /* =========================
       MOBILE
    ========================= */

    @media(max-width: 600px) {

        .nav-links {
            display: none;
        }

        .user-menu {
            gap: 8px;
        }

        .username {
            display: none;
        }
    }
</style>

@stack('styles')

</head>

<body>

<!-- =========================
     NAVBAR
========================= -->

<nav>

    <a href="{{ route('visitor.index') }}" class="logo">
        CINE<span>VERSE</span>
    </a>

    <ul class="nav-links">

        <li>
            <a href="{{ route('visitor.index') }}">
                Home
            </a>
        </li>

        <li>
            <a href="{{ route('visitor.index') }}#movies">
                Movies
            </a>
        </li>

        @auth
            <li>
                <a href="{{ route('tickets.index') }}"
                    style="color: var(--red); font-weight: 600;">
                    My Tickets
                </a>
            </li>

            <li>
                <a href="{{ route('visitor.watchlists.index') }}">
                    My Watchlist
                </a>
            </li>
        @endauth

    </ul>

    <div class="user-menu">

        @auth
            <span class="username">

                <i class="fa-solid fa-user"
                    style="color: var(--red); margin-right: 6px;">
                </i>

                {{ Auth::user()->name }}

            </span>

            <form action="{{ route('logout') }}"
                method="POST"
                style="display:inline;">

                @csrf

                <button type="submit" class="logout-btn">
                    Logout
                </button>

            </form>
        @endauth

        @guest
            <a href="{{ route('login') }}"
                style="background: var(--red); color: #fff; padding: 9px 22px; border-radius: 7px; font-size: 13px; font-weight: 700; transition: .3s;">
                Login
            </a>
        @endguest

    </div>

</nav>


<!-- =========================
     MAIN CONTENT
========================= -->

@yield('content')


<!-- =========================
     FOOTER
========================= -->

<footer>

    <div>
        © {{ date('Y') }}

        <strong>
            CINEVERSE
        </strong>

        . All rights reserved.
    </div>

    <div>
        Member Portal
    </div>

</footer>


@include('partials.assistant')

@stack('scripts')

@include('partials.swal-init')

</body>

</html>
