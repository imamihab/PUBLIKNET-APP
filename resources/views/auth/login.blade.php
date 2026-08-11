<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        PublikNet Login
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;

            background:
                linear-gradient(
                    135deg,
                    #f1f5f9,
                    #e2e8f0
                );

            display: flex;
            align-items: center;
            justify-content: center;

            font-family:
                'Segoe UI',
                sans-serif;

            padding: 20px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 1180px;
            min-height: 720px;

            background: white;
            border-radius: 32px;
            overflow: hidden;

            box-shadow:
                0 8px 20px
                rgba(30, 58, 138, .25);
        }

        .left-side {
            background: white;
            padding: 70px;

            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .logo {
            width: 200px;
            margin-bottom: 35px;
        }

        .welcome-title {
            font-size: 42px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 10px;
        }

        .welcome-subtitle {
            color: #64748b;
            margin-bottom: 40px;
            font-size: 16px;
        }

        .form-label {
            font-weight: 600;
            color: #334155;
            margin-bottom: 10px;
        }

        .form-control {
            height: 56px;
            border-radius: 16px;
            border: 1px solid #dbe3ee;
            padding-left: 18px;
            font-size: 15px;
        }

        .form-control:focus {
            border-color: #2563eb;
            box-shadow: none;
        }

        .login-btn {
            height: 56px;
            border-radius: 16px;
            border: none;
            background: #1e3a8a;
            color: white;
            font-weight: 700;
            width: 100%;
            transition: .2s;
        }

        .login-btn:hover {
            background: #1e40af;
        }

        .signup-btn {
            height: 56px;
            border-radius: 16px;
            border: 2px solid #1e3a8a;

            background: white;
            color: #1e3a8a;

            font-weight: 700;
            width: 100%;

            display: flex;
            align-items: center;
            justify-content: center;

            text-decoration: none;
            transition: .2s;
        }

        .signup-btn:hover {
            background: #eff6ff;
            color: #1e40af;
            border-color: #1e40af;
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 14px;

            margin: 22px 0;

            color: #94a3b8;
            font-size: 13px;
            font-weight: 600;
        }

        .divider::before,
        .divider::after {
            content: "";
            height: 1px;
            flex: 1;
            background: #e2e8f0;
        }

        .forgot-link {
            color: #ef4444;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .forgot-link:hover {
            color: #dc2626;
        }

        .alert {
            border: none;
            border-radius: 14px;
        }

        .right-side {
            position: relative;
            background: #0f172a;
            overflow: hidden;
        }

        .right-side img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .image-overlay {
            position: absolute;
            inset: 0;

            background:
                linear-gradient(
                    180deg,
                    rgba(15, 23, 42, .05),
                    rgba(15, 23, 42, .2)
                );
        }

        .bottom-text {
            margin-top: 45px;
            color: #94a3b8;
            font-size: 13px;
            text-align: center;
        }

        @media(max-width: 991px) {
            .right-side {
                display: none;
            }

            .left-side {
                padding: 45px;
            }

            .login-wrapper {
                min-height: auto;
            }
        }

        @media(max-width: 576px) {
            body {
                padding: 0;
                background: white;
            }

            .login-wrapper {
                border-radius: 0;
                box-shadow: none;
            }

            .left-side {
                padding: 35px 24px;
            }

            .welcome-title {
                font-size: 34px;
            }

            .logo {
                width: 170px;
            }
        }

    </style>

</head>

<body>

<div class="container-fluid">

    <div class="row login-wrapper mx-auto">

        <!-- LEFT SIDE -->

        <div class="col-lg-5 left-side">

            <div>

                <img
                    src="/logo.png"
                    class="logo"
                    alt="PublikNet"
                >

                <h1 class="welcome-title">
                    Welcome Back!
                </h1>

                <div class="welcome-subtitle">
                    Please login to your account
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger mb-4">
                        {{ $errors->first() }}
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <form
                    method="POST"
                    action="{{ route('login') }}"
                >

                    @csrf

                    <div class="mb-4">

                        <label
                            for="email"
                            class="form-label"
                        >
                            Email Address
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="form-control
                                @error('email') is-invalid @enderror"
                            placeholder="Enter your email"
                            required
                            autofocus
                        >

                    </div>

                    <div class="mb-3">

                        <label
                            for="password"
                            class="form-label"
                        >
                            Password
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control
                                @error('password') is-invalid @enderror"
                            placeholder="Enter your password"
                            required
                        >

                    </div>

                    <div
                        class="d-flex justify-content-between align-items-center mb-4"
                    >

                        <div class="form-check">

                            <input
                                class="form-check-input"
                                type="checkbox"
                                id="remember"
                                name="remember"
                                value="1"
                            >

                            <label
                                class="form-check-label"
                                for="remember"
                            >
                                Remember me
                            </label>

                        </div>

                        <a
                            href="#"
                            class="forgot-link"
                        >
                            Forgot Password?
                        </a>

                    </div>

                    <button
                        type="submit"
                        class="login-btn"
                    >
                        Sign In
                    </button>

                </form>

                <div class="divider">
                    Belum memiliki akun?
                </div>

                <a
                    href="{{ route('tenant.register.create') }}"
                    class="signup-btn"
                >
                    Sign Up Tenant Baru
                </a>

                <div class="bottom-text">
                    © 2026 PublikNet OSS/BSS Platform
                </div>

            </div>

        </div>

        <!-- RIGHT SIDE -->

        <div class="col-lg-7 right-side p-0">

            <img
                src="/login-banner.jpg"
                alt="PublikNet Login"
            >

            <div class="image-overlay"></div>

        </div>

    </div>

</div>

</body>

</html>