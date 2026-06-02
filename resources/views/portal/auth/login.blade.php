<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        PublikNet Customer Portal
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <style>

        body {

            margin: 0;

            min-height: 100vh;

            display: flex;

            align-items: center;

            justify-content: center;

            background:
                linear-gradient(
                    135deg,
                    #0f172a,
                    #1e3a8a,
                    #2563eb
                );

            overflow: hidden;

            font-family: Inter, sans-serif;

        }

        .bg-circle {

            position: absolute;

            border-radius: 50%;

            filter: blur(80px);

            opacity: .35;

        }

        .circle-1 {

            width: 350px;

            height: 350px;

            background: #3b82f6;

            top: -120px;

            left: -120px;

        }

        .circle-2 {

            width: 350px;

            height: 350px;

            background: #60a5fa;

            bottom: -120px;

            right: -120px;

        }

        .login-card {

            position: relative;

            width: 420px;

            border-radius: 32px;

            padding: 45px;

            background:
                rgba(255,255,255,.12);

            backdrop-filter: blur(18px);

            border:
                1px solid rgba(255,255,255,.15);

            box-shadow:
                0 25px 60px rgba(0,0,0,.25);

            z-index: 10;

        }

        .portal-logo {

            width: 180px;

            margin-bottom: 20px;

        }

        .portal-title {

            font-size: 28px;

            font-weight: 700;

            color: white;

        }

        .portal-subtitle {

            color:
                rgba(255,255,255,.75);

            margin-top: 8px;

            margin-bottom: 35px;

            font-size: 14px;

        }

        .form-control {

            height: 56px;

            border-radius: 18px;

            border: none;

            background:
                rgba(255,255,255,.12);

            color: white;

            padding-left: 18px;

        }

        .form-control:focus {

            background:
                rgba(255,255,255,.18);

            color: white;

            box-shadow: none;

            border:
                1px solid rgba(255,255,255,.25);

        }

        .form-control::placeholder {

            color:
                rgba(255,255,255,.55);

        }

        .login-btn {

            height: 56px;

            border-radius: 18px;

            border: none;

            background:
                linear-gradient(
                    135deg,
                    #2563eb,
                    #3b82f6
                );

            color: white;

            font-weight: 600;

            transition: .3s;

        }

        .login-btn:hover {

            transform:
                translateY(-2px);

            box-shadow:
                0 10px 25px rgba(37,99,235,.35);

        }

        .footer-text {

            margin-top: 25px;

            text-align: center;

            color:
                rgba(255,255,255,.55);

            font-size: 13px;

        }

        .alert {

            border-radius: 18px;

        }

        @media(max-width:768px)
        {

            .login-card {

                width: 92%;

                padding: 30px;

            }

        }

    </style>

</head>

<body>

    <div class="bg-circle circle-1"></div>

    <div class="bg-circle circle-2"></div>

    <div class="login-card">

        <div class="text-center">

            <img
                src="{{ asset('images/logo.png') }}"
                class="portal-logo"
            >

            <div class="portal-title">

                Customer Portal

            </div>

            <div class="portal-subtitle">

                Login to access your internet service dashboard

            </div>

        </div>

        @if(session('error'))

            <div class="alert alert-danger">

                {{ session('error') }}

            </div>

        @endif

        <form
            method="POST"
            action="/portal/login"
        >

            @csrf

            <div class="mb-3">

                <input
                    type="text"
                    name="customer_code"
                    class="form-control"
                    placeholder="Customer ID"
                    required
                >

            </div>

            <div class="mb-4">

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Password"
                    required
                >

            </div>

            <button
                class="btn login-btn w-100"
            >

                <i class="bi bi-box-arrow-in-right"></i>

                Login Portal

            </button>

        </form>

        <div class="footer-text">

            Powered by PublikNet OSS/BSS Platform

        </div>

    </div>

</body>

</html>