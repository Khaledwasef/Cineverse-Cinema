
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Account — CINEVERSE</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Cairo:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap"
        rel="stylesheet"
    >

<!-- Font Awesome -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >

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
            --surface: #101010;
            --red: #e50914;
            --red-dark: #b20710;
            --white: #ffffff;
            --muted: #8c8c8c;
            --border: rgba(255,255,255,.10);
        }

        /* ================= BODY ================= */

        body {
            min-height: 100vh;

            font-family: 'Inter', 'Cairo', sans-serif;

            color: var(--white);

            background:
                linear-gradient(
                    90deg,
                    rgba(0,0,0,.96),
                    rgba(0,0,0,.72),
                    rgba(0,0,0,.94)
                ),
                url('https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?auto=format&fit=crop&w=2200&q=90');

            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        /* ================= BACKGROUND GLOW ================= */

        body::before {
            content: "";

            position: fixed;

            width: 500px;
            height: 500px;

            top: -200px;
            left: -150px;

            border-radius: 50%;

            background: rgba(229, 9, 20, .12);

            filter: blur(130px);

            pointer-events: none;
        }

        body::after {
            content: "";

            position: fixed;

            width: 500px;
            height: 500px;

            right: -200px;
            bottom: -200px;

            border-radius: 50%;

            background: rgba(229, 9, 20, .08);

            filter: blur(130px);

            pointer-events: none;
        }

        /* ================= PAGE ================= */

        .page {
            min-height: 100vh;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 35px 20px;
        }

        /* ================= CONTAINER ================= */

        .register-container {
            width: 100%;
            max-width: 1050px;

            min-height: 650px;

            display: grid;

            grid-template-columns: 45% 55%;

            overflow: hidden;

            border-radius: 22px;

            border: 1px solid var(--border);

            background: rgba(10,10,10,.72);

            backdrop-filter: blur(22px);

            box-shadow:
                0 35px 100px rgba(0,0,0,.75);
        }

        /* ================= LEFT SIDE ================= */

        .left-side {
            position: relative;

            padding: 50px;

            display: flex;
            flex-direction: column;
            justify-content: space-between;

            overflow: hidden;

            background:
                linear-gradient(
                    to bottom,
                    rgba(0,0,0,.10),
                    rgba(0,0,0,.95)
                ),
                url('https://images.unsplash.com/photo-1517604931442-7e0c8ed2963c?auto=format&fit=crop&w=1200&q=90');

            background-size: cover;
            background-position: center;
        }

        .left-side::before {
            content: "";

            position: absolute;

            inset: 0;

            background:
                linear-gradient(
                    135deg,
                    rgba(229,9,20,.20),
                    transparent 45%
                );
        }

        /* ================= LOGO ================= */

        .logo {
            position: relative;

            z-index: 2;

            color: white;

            text-decoration: none;

            font-size: 24px;

            font-weight: 800;

            letter-spacing: 2px;
        }

        .logo span {
            color: var(--red);
        }

        /* ================= LEFT CONTENT ================= */

        .left-content {
            position: relative;

            z-index: 2;
        }

        .eyebrow {
            display: flex;

            align-items: center;

            gap: 9px;

            margin-bottom: 18px;

            color: var(--red);

            font-size: 11px;

            font-weight: 800;

            letter-spacing: 3px;

            text-transform: uppercase;
        }

        .eyebrow i {
            font-size: 8px;

            filter: drop-shadow(0 0 7px var(--red));
        }

        .left-content h2 {
            font-family: 'Playfair Display', 'Cairo', serif;

            font-size: clamp(42px, 4vw, 64px);

            line-height: .98;

            margin-bottom: 22px;
        }

        .left-content h2 span {
            color: var(--red);
        }

        .left-content p {
            max-width: 390px;

            color: rgba(255,255,255,.68);

            font-size: 13px;

            line-height: 1.9;
        }

        /* ================= RIGHT SIDE ================= */

        .right-side {
            padding: 50px 65px;

            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        /* ================= HEADER ================= */

        .form-header {
            margin-bottom: 28px;
        }

        .form-header h1 {
            font-family: 'Playfair Display', 'Cairo', serif;

            font-size: 42px;

            margin-bottom: 10px;
        }

        .form-header p {
            color: var(--muted);

            font-size: 13px;

            line-height: 1.6;
        }

        /* ================= FORM ================= */

        .form-group {
            margin-bottom: 17px;
        }

        .form-group label {
            display: block;

            margin-bottom: 8px;

            color: #ddd;

            font-size: 11px;

            font-weight: 700;

            letter-spacing: .3px;
        }

        /* ================= INPUT BOX ================= */

        .input-box {
            position: relative;

            width: 100%;
        }

        /* LEFT ICON */

        .input-box > i {
            position: absolute;

            left: 16px;
            top: 0;

            width: 18px;
            height: 50px;

            display: flex;

            align-items: center;
            justify-content: center;

            color: #666;

            font-size: 13px;

            transition: .3s;

            pointer-events: none;

            z-index: 3;
        }

        /* ================= INPUT ================= */

        .form-control {
            width: 100%;

            height: 50px;

            padding: 0 48px 0 45px;

            border-radius: 8px;

            border: 1px solid var(--border);

            outline: none;

            background: rgba(255,255,255,.04);

            color: white;

            font-family: 'Inter', 'Cairo', sans-serif;

            font-size: 12px;

            transition: .3s;
        }

        .form-control::placeholder {
            color: #5f5f5f;
        }

        .form-control:hover {
            border-color: rgba(255,255,255,.16);
        }

        .form-control:focus {
            border-color: rgba(229,9,20,.65);

            background: rgba(255,255,255,.055);

            box-shadow:
                0 0 0 3px rgba(229,9,20,.07);
        }

        .input-box:focus-within > i {
            color: var(--red);
        }

        /* ================= PASSWORD EYE ================= */

        .password-toggle {
            position: absolute;

            right: 0;
            top: 0;

            width: 48px;
            height: 50px;

            display: flex;

            align-items: center;
            justify-content: center;

            border: none;

            outline: none;

            background: transparent;

            color: #666;

            cursor: pointer;

            font-size: 13px;

            transition: .2s;

            z-index: 5;
        }

        .password-toggle:hover {
            color: white;
        }

        /* ================= TERMS ================= */

        .terms {
            display: flex;

            align-items: flex-start;

            gap: 9px;

            margin: 7px 0 23px;

            color: #707070;

            font-size: 10px;

            line-height: 1.6;
        }

        .terms input {
            width: 13px;
            height: 13px;

            margin-top: 3px;

            accent-color: var(--red);

            cursor: pointer;

            flex-shrink: 0;
        }

        .terms label {
            cursor: pointer;
        }

        .terms a {
            color: #aaa;

            text-decoration: none;

            transition: .2s;
        }

        .terms a:hover {
            color: var(--red);
        }

        /* ================= BUTTON ================= */

        .register-btn {
            width: 100%;

            height: 52px;

            border: none;

            border-radius: 8px;

            background: var(--red);

            color: white;

            font-family: 'Inter', 'Cairo', sans-serif;

            font-size: 12px;

            font-weight: 800;

            letter-spacing: .5px;

            cursor: pointer;

            transition: .3s;

            box-shadow:
                0 12px 30px rgba(229,9,20,.17);
        }

        .register-btn i {
            margin-left: 8px;
        }

        .register-btn:hover {
            background: var(--red-dark);

            transform: translateY(-2px);

            box-shadow:
                0 16px 35px rgba(229,9,20,.27);
        }

        /* ================= DIVIDER ================= */

        .divider {
            display: flex;

            align-items: center;

            gap: 14px;

            margin: 23px 0;

            color: #555;

            font-size: 9px;

            letter-spacing: 1px;

            text-transform: uppercase;
        }

        .divider::before,
        .divider::after {
            content: "";

            flex: 1;

            height: 1px;

            background: var(--border);
        }

        /* ================= LOGIN ================= */

        .login-link {
            text-align: center;

            color: #777;

            font-size: 11px;
        }

        .login-link a {
            color: white;

            font-weight: 700;

            text-decoration: none;

            transition: .2s;
        }

        .login-link a:hover {
            color: var(--red);
        }

        /* ================= ERRORS ================= */

        .error {
            display: block;

            margin-top: 6px;

            color: #ff4d57;

            font-size: 10px;
        }

        /* ================= RESPONSIVE ================= */

        @media(max-width: 850px) {

            .register-container {
                grid-template-columns: 1fr;

                max-width: 520px;
            }

            .left-side {
                min-height: 300px;

                padding: 35px;
            }

            .left-content h2 {
                font-size: 43px;
            }

            .right-side {
                padding: 40px 35px;
            }
        }

        @media(max-width: 500px) {

            .page {
                padding: 15px;
            }

            .left-side {
                min-height: 260px;

                padding: 25px;
            }

            .left-content h2 {
                font-size: 36px;
            }

            .right-side {
                padding: 35px 22px;
            }

            .form-header h1 {
                font-size: 34px;
            }
        }

    </style>
</head>

<body>

<div class="page">

    <div class="register-container">

        <!-- ================= LEFT SIDE ================= -->

        <div class="left-side">

            <a href="{{ url('/') }}" class="logo">
                CINE<span>VERSE</span>
            </a>

            <div class="left-content">

                <div class="eyebrow">

                    <i class="fa-solid fa-circle"></i>

                    Welcome to Cineverse

                </div>

                <h2>
                    Your Story<br>
                    Starts <span>Here.</span>
                </h2>

                <p>
                    Create your account and step into a world
                    where every movie has a story and every
                    story deserves to be experienced.
                </p>

            </div>

        </div>


        <!-- ================= RIGHT SIDE ================= -->

        <div class="right-side">

            <div class="form-header">

                <h1>Create Account</h1>

                <p>
                    Join CINEVERSE and start your cinematic journey.
                </p>

            </div>


            <form method="POST" action="">

                @csrf


                <!-- ================= NAME ================= -->

                <div class="form-group">

                    <label for="name">
                        Full Name
                    </label>

                    <div class="input-box">

                        <i class="fa-regular fa-user"></i>

                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            class="form-control"
                            placeholder="Enter your full name"
                            required
                            autofocus
                            autocomplete="name"
                        >

                    </div>

                    @error('name')

                        <span class="error">
                            {{ $message }}
                        </span>

                    @enderror

                </div>


                <!-- ================= EMAIL ================= -->

                <div class="form-group">

                    <label for="email">
                        Email Address
                    </label>

                    <div class="input-box">

                        <i class="fa-regular fa-envelope"></i>

                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="form-control"
                            placeholder="you@example.com"
                            required
                            autocomplete="username"
                        >

                    </div>

                    @error('email')

                        <span class="error">
                            {{ $message }}
                        </span>

                    @enderror

                </div>


                <!-- ================= PASSWORD ================= -->

                <div class="form-group">

                    <label for="password">
                        Password
                    </label>

                    <div class="input-box">

                        <i class="fa-solid fa-lock"></i>

                        <input
                            id="password"
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Create a strong password"
                            required
                            autocomplete="new-password"
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            onclick="togglePassword('password', this)"
                            aria-label="Show password"
                        >

                            <i class="fa-regular fa-eye"></i>

                        </button>

                    </div>

                    @error('password')

                        <span class="error">
                            {{ $message }}
                        </span>

                    @enderror

                </div>


                <!-- ================= CONFIRM PASSWORD ================= -->

                <div class="form-group">

                    <label for="password_confirmation">
                        Confirm Password
                    </label>

                    <div class="input-box">

                        <i class="fa-solid fa-shield-halved"></i>

                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            class="form-control"
                            placeholder="Confirm your password"
                            required
                            autocomplete="new-password"
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            onclick="togglePassword('password_confirmation', this)"
                            aria-label="Show password"
                        >

                            <i class="fa-regular fa-eye"></i>

                        </button>

                    </div>

                    @error('password_confirmation')

                        <span class="error">
                            {{ $message }}
                        </span>

                    @enderror

                </div>


                <!-- ================= TERMS ================= -->

                <div class="terms">

                    <input
                        type="checkbox"
                        id="terms"
                        required
                    >

                    <label for="terms">

                        I agree to the
                        <a href="#">Terms of Service</a>
                        and
                        <a href="#">Privacy Policy</a>.

                    </label>

                </div>


                <!-- ================= SUBMIT ================= -->

                <button
                    type="submit"
                    class="register-btn"
                >

                    CREATE ACCOUNT

                    <i class="fa-solid fa-arrow-right"></i>

                </button>

            </form>


            <!-- ================= DIVIDER ================= -->

            <div class="divider">
                Already a member?
            </div>


            <!-- ================= LOGIN ================= -->

            <div class="login-link">

                Already have an account?

                <a href="login">
                    Sign In
                </a>

            </div>

        </div>

    </div>

</div>


<!-- ================= JAVASCRIPT ================= -->

<script>

    function togglePassword(inputId, button) {

        const input = document.getElementById(inputId);

        const icon = button.querySelector('i');

        if (input.type === "password") {

            input.type = "text";

            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');

        } else {

            input.type = "password";

            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');

        }

}

</script>

@include('partials.swal-init')

</body>
</html>


