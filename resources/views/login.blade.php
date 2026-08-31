<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login — CINEVERSE</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Cairo:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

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

        .login-container {
            width: 100%;
            max-width: 1050px;

            min-height: 600px;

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

        /* ================= LEFT ================= */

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

        /* ================= RIGHT ================= */

        .right-side {
            padding: 55px 65px;

            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-header {
            margin-bottom: 32px;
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
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;

            margin-bottom: 8px;

            color: #ddd;

            font-size: 11px;

            font-weight: 700;

            letter-spacing: .3px;
        }

        .input-box {
            position: relative;
        }

        .input-box > i {
            position: absolute;

            left: 16px;
            top: 50%;

            transform: translateY(-50%);

            color: #666;

            font-size: 13px;

            transition: .3s;

            pointer-events: none;
        }

        .form-control {
            width: 100%;

            height: 50px;

            padding: 0 45px;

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

        /* ================= PASSWORD TOGGLE ================= */

        .password-toggle {
            position: absolute;

            right: 15px;
            top: 50%;

            transform: translateY(-50%);

            border: none;

            background: transparent;

            color: #666;

            cursor: pointer;

            font-size: 13px;

            transition: .2s;
        }

        .password-toggle:hover {
            color: white;
        }

        /* ================= OPTIONS ================= */

        .form-options {
            display: flex;

            align-items: center;

            justify-content: space-between;

            margin: 5px 0 25px;
        }

        .remember {
            display: flex;

            align-items: center;

            gap: 8px;

            color: #707070;

            font-size: 10px;

            cursor: pointer;
        }

        .remember input {
            width: 13px;
            height: 13px;

            accent-color: var(--red);

            cursor: pointer;
        }

        .forgot-password {
            color: #aaa;

            font-size: 10px;

            text-decoration: none;

            transition: .2s;
        }

        .forgot-password:hover {
            color: var(--red);
        }

        /* ================= BUTTON ================= */

        .login-btn {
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

        .login-btn i {
            margin-left: 8px;
        }

        .login-btn:hover {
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

            margin: 25px 0;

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

        /* ================= REGISTER ================= */

        .register-link {
            text-align: center;

            color: #777;

            font-size: 11px;
        }

        .register-link a {
            color: white;

            font-weight: 700;

            text-decoration: none;

            transition: .2s;
        }

        .register-link a:hover {
            color: var(--red);
        }

        /* ================= ERRORS ================= */

        .error {
            display: block;

            margin-top: 6px;

            color: #ff4d57;

            font-size: 10px;
        }

        .session-message {
            padding: 11px 14px;

            margin-bottom: 20px;

            border-radius: 7px;

            background: rgba(229,9,20,.08);

            border: 1px solid rgba(229,9,20,.20);

            color: #ff7379;

            font-size: 11px;
        }

        /* ================= RESPONSIVE ================= */

        @media(max-width: 850px) {

            .login-container {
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

            .form-options {
                align-items: flex-start;
                gap: 15px;
            }
        }

    </style>
</head>

<body>

<div class="page">

    <div class="login-container">

        <!-- ================= LEFT SIDE ================= -->

        <div class="left-side">

            <a href="{{ url('/') }}" class="logo">
                CINE<span>VERSE</span>
            </a>

            <div class="left-content">

                <div class="eyebrow">
                    <i class="fa-solid fa-circle"></i>
                    Welcome Back
                </div>

                <h2>
                    Continue<br>
                    Your <span>Story.</span>
                </h2>

                <p>
                    Step back into your cinematic world.
                    Sign in to discover movies, explore stories,
                    and continue your journey with CINEVERSE.
                </p>

            </div>

        </div>


        <!-- ================= RIGHT SIDE ================= -->

        <div class="right-side">

            <div class="form-header">

                <h1>Welcome Back</h1>

                <p>
                    Sign in to your CINEVERSE account.
                </p>

</div>


            <form method="POST" action="login">

                @csrf


                <!-- EMAIL -->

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
                            autofocus
                            autocomplete="username"
                        >

                    </div>

                    @error('email')

                        <span class="error">
                            {{ $message }}
                        </span>

                    @enderror

                </div>


                <!-- PASSWORD -->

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
                            placeholder="Enter your password"
                            required
                            autocomplete="current-password"
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            onclick="togglePassword()"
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


                <!-- OPTIONS -->

                <div class="form-options">

                    <label class="remember">

                        <input
                            type="checkbox"
                            name="remember"
                        >

                        Remember me

                    </label>




                        <a
                            href=""
                            class="forgot-password"
                        >
                            Forgot password?
                        </a>



                </div>


                <!-- LOGIN -->

                <button
                    type="submit"
                    class="login-btn"
                >
                    SIGN IN

                    <i class="fa-solid fa-arrow-right"></i>
                </button>

            </form>


            <!-- DIVIDER -->

            <div class="divider">
                New to Cineverse?
            </div>


            <!-- REGISTER -->

            <div class="register-link">

                Don't have an account?

                <a href="register">
                    Create Account
                </a>

            </div>

        </div>

    </div>

</div>


<script>

    function togglePassword() {

        const input = document.getElementById('password');

        const button = document.querySelector('.password-toggle');

        const icon = button.querySelector('i');

        if (input.type === 'password') {

            input.type = 'text';

            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');

        } else {

            input.type = 'password';

            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');

        }

}

</script>

@include('partials.swal-init')

</body>
</html>



