<!DOCTYPE html>
<html>
<head>

    <title>PublikNet</title>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta
     name="csrf-token"
     content="{{ csrf_token() }}"
    >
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
            background: #f4f7fb;
            font-family: Inter, sans-serif;
            overflow-x: hidden;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #ffffff;
            border-right: 1px solid #e9eef5;
            padding-top: 20px;
            z-index: 1000;
        }

       .sidebar-brand {

            padding: 10px 20px 25px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-bottom:
                1px solid #eef2f7;

            margin-bottom: 15px;

            background: white;

            position: sticky;

            top: 0;

            z-index: 20;
        }

        .sidebar-menu {
            padding: 0 15px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 15px;
            margin-bottom: 8px;
            border-radius: 12px;
            text-decoration: none;
            color: #334155;
            transition: 0.2s;
            font-weight: 500;
        }

        .sidebar-menu a:hover {
            background: #eff6ff;
            color: #2563eb;
        }

        .sidebar-menu a.active {
            background: #2563eb;
            color: white;
        }

        .sidebar-title {
            font-size: 12px;
            text-transform: uppercase;
            color: #94a3b8;
            padding: 10px 15px;
            margin-top: 15px;
        }

        .main-wrapper {
            margin-left: 250px;
            min-height: 100vh;
        }

        .topbar {
            background: white;
            padding: 15px 25px;
            border-bottom: 1px solid #e9eef5;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .topbar-search {
            width: 350px;
        }

        .topbar-search input {
            border-radius: 12px;
            border: 1px solid #dbe3ee;
            padding: 10px 15px;
        }

        .page-content {
            padding: 25px;
        }

        .stat-card {
            background: white;
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
            height: 100%;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            background: #dbeafe;
            color: #2563eb;
        }

        .card-title-small {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .card-value {
            font-size: 28px;
            font-weight: 700;
            color: #0f172a;
        }

        .content-card {
            background: white;
            border-radius: 18px;
            box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .content-card-header {
            padding: 18px 22px;
            border-bottom: 1px solid #eef2f7;
            font-weight: 600;
            color: #0f172a;
        }

        .content-card-body {
            padding: 22px;
        }

        .table thead th {
            border-bottom: 1px solid #eef2f7;
            color: #64748b;
            font-size: 13px;
            text-transform: uppercase;
        }

        .table tbody td {
            vertical-align: middle;
            padding: 15px 10px;
        }

        .badge-online {
            background: #dcfce7;
            color: #15803d;
            padding: 7px 12px;
            border-radius: 30px;
            font-size: 12px;
        }

        .btn-primary-custom {
            background: #2563eb;
            border: none;
            border-radius: 12px;
            padding: 10px 18px;
            color: white;
            font-weight: 600;
        }

        .btn-primary-custom:hover {
            background: #1d4ed8;
        }

    </style>

</head>
<body>

<div
    class="sidebar"
    style="
        position: fixed;
        top: 0;
        left: 0;
        bottom: 0;
        width: 260px;
        overflow-y: auto;
    "
>

   <div class="sidebar-brand text-center">

    <img
        src="/logo.png"
        alt="PublikNet"
        style="
            width: 230px;
            height: auto;
            object-fit: contain;
        "
    >

</div>

    <div class="sidebar-menu">

    <!-- MAIN -->

    <div class="sidebar-title">
        Main Menu
    </div>

    <a
        href="/dashboard"
        class="
            {{
                request()->is('dashboard')
                    ? 'active'
                    : ''
            }}
        "
    >

        <i class="bi bi-grid"></i>

        Dashboard

    </a>

    <!-- PPP DHCP -->

    <div class="sidebar-title">
        PPP-DHCP
    </div>

    <a
        href="/users"
        class="
            {{
                request()->is('users*')
                    ? 'active'
                    : ''
            }}
        "
    >

        <i class="bi bi-people"></i>

        Users

    </a>

    <a
        href="{{ route('online-users.index') }}"
        class="
            {{
                request()->is('online-users*')
                    ? 'active'
                    : ''
            }}
        "
    >

        <i class="bi bi-wifi"></i>

        Online Users

    </a>

    <a
        href="/packages"
        class="
            {{
                request()->is('packages*')
                    ? 'active'
                    : ''
            }}
        "
    >

        <i class="bi bi-box-seam"></i>

        Packages Profile

    </a>

    <!-- BILLING -->

    <div class="sidebar-title">
        Billing
    </div>

    <a
        href="/billing/member"
        class="
            {{
                request()->is('billing/member*')
                    ? 'active'
                    : ''
            }}
        "
    >

        <i class="bi bi-people"></i>

        Member

    </a>

    <a
        href="/billing/invoice"
        class="
            {{
                request()->is('billing/invoice*')
                    ? 'active'
                    : ''
            }}
        "
    >

        <i class="bi bi-receipt"></i>

        Invoice

    </a>

    <a
        href="/billing/settings"
        class="
            {{
                request()->is('billing/settings*')
                    ? 'active'
                    : ''
            }}
        "
    >

        <i class="bi bi-gear"></i>

        Settings

    </a>

    <a
        href="/billing/transaction"
        class="
            {{
                request()->is('billing/transaction*')
                    ? 'active'
                    : ''
            }}
        "
    >

        <i class="bi bi-cash-stack"></i>

        Transaction

    </a>

    <a
    href="{{ route('billing.company-setting') }}"
    class="
        {{
            request()->is('billing/company-setting*')
                ? 'active'
                : ''
        }}
    "
    >

        <i class="bi bi-buildings"></i>

        Company Setting

    </a>

    <!-- SYSTEM SETTINGS -->

    <div class="sidebar-title mt-4">
        System Settings
    </div>

    <a
        href="/settings/nas"
        class="
            {{
                request()->is('settings/nas*')
                    ? 'active'
                    : ''
            }}
        "
    >

        <i class="bi bi-router"></i>

        Router NAS

    </a>

    <a
        href="/settings/whatsapp"
        class="
            {{
                request()->is('settings/whatsapp*')
                    ? 'active'
                    : ''
            }}
        "
    >

        <i class="bi bi-whatsapp"></i>

        WhatsApp Gateway

    </a>

</div>
    



    </div>

</div>

<div class="main-wrapper">

    <div class="topbar">

        <div class="topbar-search">

            <input
                type="text"
                class="form-control"
                placeholder="Search customer"
            >

        </div>

        

       <div class="d-flex align-items-center gap-3">

            <div class="text-end">

                <small class="text-muted d-block">

                    Hi,

                    {{ Auth::user()->name }}

                </small>

            </div>

            <form method="POST" action="/logout">

                @csrf

                <button class="btn btn-danger btn-sm">

                    Logout

                </button>

            </form>

        </div>

    </div>

    <div class="page-content">

        @yield('content')

    </div>

</div>
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
 <style>

.sidebar::-webkit-scrollbar {

    width: 6px;
}

.sidebar::-webkit-scrollbar-thumb {

    background: rgba(255,255,255,.2);

    border-radius: 10px;
}

</style>
</body>
</html>