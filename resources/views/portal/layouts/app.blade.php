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

        * {

            margin: 0;

            padding: 0;

            box-sizing: border-box;

        }

        body {

            font-family:
                Inter,
                sans-serif;

            background:
                linear-gradient(
                    135deg,
                    #0f172a,
                    #111827,
                    #1e293b
                );

            min-height: 100vh;

            overflow-x: hidden;

            color: white;

        }

        /*
        |--------------------------------------------------------------------------
        | BACKGROUND EFFECT
        |--------------------------------------------------------------------------
        */

        .bg-orb {

            position: fixed;

            border-radius: 50%;

            filter: blur(90px);

            opacity: .18;

            z-index: 0;

        }

        .orb-1 {

            width: 420px;

            height: 420px;

            background: #2563eb;

            top: -120px;

            left: -120px;

        }

        .orb-2 {

            width: 350px;

            height: 350px;

            background: #7c3aed;

            bottom: -120px;

            right: -120px;

        }

        /*
        |--------------------------------------------------------------------------
        | WRAPPER
        |--------------------------------------------------------------------------
        */

        .portal-wrapper {

            position: relative;

            display: flex;

            z-index: 10;

        }

        /*
        |--------------------------------------------------------------------------
        | SIDEBAR
        |--------------------------------------------------------------------------
        */

        .portal-sidebar {

            width: 280px;

            min-height: 100vh;

            padding: 30px 22px;

            background:
                rgba(15,23,42,.75);

            backdrop-filter:
                blur(18px);

            border-right:
                1px solid rgba(255,255,255,.08);

            position: fixed;

            top: 0;

            left: 0;

            overflow-y: auto;

            box-shadow:
                0 0 40px rgba(0,0,0,.25);

        }

        .portal-logo {

            width: 230px;

            margin-bottom: 40px;

            filter:
                drop-shadow(
                    0 10px 25px rgba(37,99,235,.4)
                );

        }

        .sidebar-title {

            font-size: 12px;

            letter-spacing: 1px;

            text-transform: uppercase;

            color:
                rgba(255,255,255,.45);

            margin-bottom: 15px;

            margin-left: 12px;

        }

        .sidebar-menu {

            display: flex;

            flex-direction: column;

            gap: 10px;

        }

        .sidebar-menu a {

            display: flex;

            align-items: center;

            gap: 14px;

            padding: 15px 18px;

            border-radius: 18px;

            color:
                rgba(255,255,255,.7);

            text-decoration: none;

            font-weight: 500;

            transition: .3s;

        }

        .sidebar-menu a:hover {

            transform:
                translateX(4px);

            background:
                rgba(255,255,255,.08);

            color: white;

        }

        .sidebar-menu a.active {

            background:
                linear-gradient(
                    135deg,
                    #2563eb,
                    #3b82f6
                );

            color: white;

            box-shadow:
                0 10px 30px rgba(37,99,235,.35);

        }

        .sidebar-menu i {

            font-size: 18px;

        }

        /*
        |--------------------------------------------------------------------------
        | CONTENT
        |--------------------------------------------------------------------------
        */

        .portal-content {

            flex: 1;

            margin-left: 280px;

            padding: 30px;

        }

        /*
        |--------------------------------------------------------------------------
        | TOPBAR
        |--------------------------------------------------------------------------
        */

        .topbar {

            background:
                rgba(255,255,255,.06);

            backdrop-filter:
                blur(18px);

            border:
                1px solid rgba(255,255,255,.08);

            border-radius: 28px;

            padding: 22px 28px;

            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 30px;

            box-shadow:
                0 15px 35px rgba(0,0,0,.15);

        }

        .welcome-title {

            font-size: 28px;

            font-weight: 700;

            margin-bottom: 6px;

        }

        .welcome-subtitle {

            color:
                rgba(255,255,255,.6);

        }

        .customer-chip {

            display: flex;

            align-items: center;

            gap: 12px;

            background:
                rgba(255,255,255,.08);

            padding: 12px 18px;

            border-radius: 18px;

        }

        .customer-avatar {

            width: 42px;

            height: 42px;

            border-radius: 50%;

            background:
                linear-gradient(
                    135deg,
                    #2563eb,
                    #7c3aed
                );

            display: flex;

            align-items: center;

            justify-content: center;

            font-weight: 700;

        }

        /*
        |--------------------------------------------------------------------------
        | CARD
        |--------------------------------------------------------------------------
        */

        .dashboard-card {

            background:
                rgba(255,255,255,.06);

            border:
                1px solid rgba(255,255,255,.08);

            backdrop-filter:
                blur(18px);

            border-radius: 28px;

            padding: 28px;

            box-shadow:
                0 15px 35px rgba(0,0,0,.15);

            transition: .3s;

            height: 100%;

        }

        .dashboard-card:hover {

            transform:
                translateY(-4px);

            box-shadow:
                0 20px 40px rgba(0,0,0,.2);

        }

        .card-label {

            color:
                rgba(255,255,255,.6);

            margin-bottom: 15px;

            font-size: 14px;

        }

        .card-value {

            font-size: 34px;

            font-weight: 700;

        }

        .status-online {

            color: #22c55e;

        }

        /*
        |--------------------------------------------------------------------------
        | BUTTON
        |--------------------------------------------------------------------------
        */

        .quick-btn {

            display: inline-flex;

            align-items: center;

            gap: 10px;

            padding: 14px 22px;

            border-radius: 18px;

            border: none;

            background:
                linear-gradient(
                    135deg,
                    #2563eb,
                    #3b82f6
                );

            color: white;

            text-decoration: none;

            font-weight: 600;

            transition: .3s;

            box-shadow:
                0 10px 25px rgba(37,99,235,.25);

        }

        .quick-btn:hover {

            transform:
                translateY(-3px);

            box-shadow:
                0 15px 30px rgba(37,99,235,.4);

        }

        /*
        |--------------------------------------------------------------------------
        | MOBILE
        |--------------------------------------------------------------------------
        */

        @media(max-width:768px)
        {

            .portal-sidebar {

                width: 100%;

                min-height: auto;

                position: relative;

            }

            .portal-content {

                margin-left: 0;

                padding: 20px;

            }

            .portal-wrapper {

                flex-direction: column;

            }

            .topbar {

                flex-direction: column;

                gap: 20px;

                align-items: flex-start;

            }

        }

    </style>

</head>

<body>

    <!-- BACKGROUND -->

    <div class="bg-orb orb-1"></div>

    <div class="bg-orb orb-2"></div>

    <div class="portal-wrapper">

        <!-- SIDEBAR -->

        <div class="portal-sidebar">

            <img
                src="/logo-2.png"
                class="portal-logo"
            >

            <div class="sidebar-title">

                Customer Portal

            </div>

            <div class="sidebar-menu">

                <a
                    href="/portal/dashboard"
                    class="active"
                >

                    <i class="bi bi-grid-fill"></i>

                    Dashboard

                </a>

                <a href="#">

                    <i class="bi bi-receipt"></i>

                    Invoice

                </a>

                <a href="#">

                    <i class="bi bi-headset"></i>

                    Ticketing

                </a>

                <a href="#">

                    <i class="bi bi-person-circle"></i>

                    Profile

                </a>

                <form
                    method="POST"
                    action="{{ route('portal.logout') }}"
                >

                    @csrf

                    <button
                        type="submit"
                        style="
                            width:100%;
                            border:none;
                            background:none;
                        "
                    >

                        <a href="#">

                            <i class="bi bi-box-arrow-right"></i>

                            Logout

                        </a>

                    </button>

                </form>

            </div>

        </div>

        <!-- CONTENT -->

        <div class="portal-content">

            <!-- TOPBAR -->

            <div class="topbar">

                <div>

                    <div class="welcome-title">

                        Welcome Back 

                    </div>

                    <div class="welcome-subtitle">

                        Manage your internet service easily

                    </div>

                </div>

                <div class="customer-chip">

                    <div class="customer-avatar">

                        {{
                            strtoupper(
                                substr(
                                    auth('customer')->user()->full_name,
                                    0,
                                    1
                                )
                            )
                        }}

                    </div>

                    <div>

                        <div class="fw-bold">

                            {{
                                auth('customer')
                                    ->user()
                                    ->full_name
                            }}

                        </div>

                        <div
                            style="
                                color:rgba(255,255,255,.55);
                                font-size:13px;
                            "
                        >

                            Customer Portal

                        </div>

                    </div>

                </div>

            </div>

            @yield('content')

        </div>

    </div>

</body>

</html>