<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >

    <title>
        @yield('title', 'PublikNet')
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
        :root {
            --sidebar-width: 252px;
            --sidebar-compact-width: 78px;
            --primary-color: #2563eb;
            --primary-hover: #1d4ed8;
            --background-color: #f4f7fb;
            --surface-color: #ffffff;
            --border-color: #e6ebf2;
            --text-primary: #0f172a;
            --text-secondary: #64748b;
            --text-soft: #94a3b8;
            --sidebar-bg: #ffffff;
            --sidebar-bg-soft: #f8fafc;
            --shadow-soft: 0 8px 24px rgba(15, 23, 42, .05);
            --shadow-medium: 0 14px 34px rgba(15, 23, 42, .08);
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            min-height: 100vh;
            margin: 0;
            overflow-x: hidden;
            background: var(--background-color);
            color: var(--text-primary);
            font-family:
                Inter,
                system-ui,
                -apple-system,
                BlinkMacSystemFont,
                "Segoe UI",
                sans-serif;
        }

        a,
        button,
        input,
        select,
        textarea {
            transition:
                color .18s ease,
                background-color .18s ease,
                border-color .18s ease,
                box-shadow .18s ease,
                transform .18s ease;
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 1040;
            display: flex;
            flex-direction: column;
            width: var(--sidebar-width);
            height: 100vh;
            overflow-x: hidden;
            overflow-y: auto;
            background:
                linear-gradient(
                    180deg,
                    var(--sidebar-bg),
                    var(--sidebar-bg-soft)
                );
            border-right: 1px solid var(--border-color);
            box-shadow: 8px 0 24px rgba(15, 23, 42, .04);
        }

        .sidebar-brand {
            position: sticky;
            top: 0;
            z-index: 20;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 86px;
            padding: 14px 18px;
            margin-bottom: 8px;
            background: rgba(255, 255, 255, .96);
            border-bottom: 1px solid #eef2f7;
            backdrop-filter: blur(12px);
        }

        .sidebar-brand img {
            width: 190px;
            max-width: 100%;
            height: auto;
            object-fit: contain;
        }

        .sidebar-menu {
            flex: 1 1 auto;
            padding: 0 14px 24px;
        }

        .sidebar-title {
            padding: 10px 11px 8px;
            margin-top: 13px;
            color: #94a3b8;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .11em;
            text-transform: uppercase;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 11px;
            min-height: 43px;
            padding: 0 12px;
            margin-bottom: 6px;
            border-radius: 11px;
            color: #334155;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
        }

        .sidebar-menu a i {
            width: 20px;
            min-width: 20px;
            font-size: 15px;
            text-align: center;
        }

        .sidebar-menu a:hover {
            background: #eff6ff;
            color: var(--primary-color);
            transform: translateX(2px);
        }

        .sidebar-menu a.active {
            background:
                linear-gradient(
                    135deg,
                    var(--primary-color),
                    var(--primary-hover)
                );
            color: #ffffff;
            box-shadow: 0 10px 22px rgba(37, 99, 235, .25);
        }

        .sidebar-menu a.active i {
            color: #ffffff;
        }

        .sidebar-menu a:hover i {
            color: var(--primary-color);
        }

        .sidebar-menu a.active:hover i {
            color: #ffffff;
        }

        .sidebar .alert {
            border: 1px solid #fde68a;
            background: #fffbeb;
            color: #b45309;
            font-size: 10px;
        }

        .sidebar {
            scrollbar-width: thin;
            scrollbar-color: transparent transparent;
        }

        .sidebar.is-scrolling {
            scrollbar-color: #cbd5e1 transparent;
        }

        .sidebar::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar::-webkit-scrollbar-thumb {
            border-radius: 999px;
            background: transparent;
            transition: background-color .2s ease;
        }

        .sidebar.is-scrolling::-webkit-scrollbar-thumb {
            background: #cbd5e1;
        }

        .sidebar.is-scrolling::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }


        /*
        |--------------------------------------------------------------------------
        | DESKTOP SIDEBAR STATES
        |--------------------------------------------------------------------------
        */

        @media (min-width: 992px) {
            .sidebar,
            .main-wrapper {
                transition:
                    width .22s ease,
                    margin-left .22s ease,
                    transform .22s ease;
            }

            body.sidebar-compact .sidebar {
                width: var(--sidebar-compact-width);
            }

            body.sidebar-compact .main-wrapper {
                margin-left: var(--sidebar-compact-width);
            }

            body.sidebar-compact .sidebar-brand {
                min-height: 76px;
                padding-right: 10px;
                padding-left: 10px;
            }

            body.sidebar-compact .sidebar-brand img {
                width: 46px;
                max-height: 46px;
                object-fit: contain;
            }

            body.sidebar-compact .sidebar-menu {
                padding-right: 10px;
                padding-left: 10px;
            }

            body.sidebar-compact .sidebar-title,
            body.sidebar-compact .sidebar-menu a span,
            body.sidebar-compact .sidebar .alert {
                display: none;
            }

            body.sidebar-compact .sidebar-menu a {
                justify-content: center;
                gap: 0;
                min-height: 46px;
                padding: 0;
            }

            body.sidebar-compact .sidebar-menu a i {
                width: auto;
                min-width: 0;
                font-size: 18px;
            }

            body.sidebar-compact .sidebar-menu a:hover {
                transform: none;
            }

            body.sidebar-hidden .sidebar {
                transform: translateX(-100%);
            }

            body.sidebar-hidden .main-wrapper {
                margin-left: 0;
            }
        }

        .sidebar-control-group {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .sidebar-compact-toggle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            min-width: 40px;
            height: 40px;
            padding: 0;
            border: 1px solid var(--border-color);
            border-radius: 11px;
            background: #ffffff;
            color: #334155;
        }

        .sidebar-toggle:hover,
        .sidebar-compact-toggle:hover {
            border-color: #bfdbfe;
            background: #eff6ff;
            color: var(--primary-color);
        }

        .sidebar-toggle.is-active,
        .sidebar-compact-toggle.is-active {
            border-color: #bfdbfe;
            background: #dbeafe;
            color: var(--primary-color);
        }

        .sidebar-overlay {
            position: fixed;
            inset: 0;
            z-index: 1035;
            display: none;
            background: rgba(15, 23, 42, .48);
            backdrop-filter: blur(2px);
        }

        .sidebar-overlay.show {
            display: block;
        }

        .main-wrapper {
            min-height: 100vh;
            margin-left: var(--sidebar-width);
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 1030;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            min-height: 72px;
            padding: 12px 24px;
            border-bottom: 1px solid rgba(230, 235, 242, .94);
            background: rgba(255, 255, 255, .90);
            backdrop-filter: blur(14px);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 13px;
            min-width: 0;
            flex: 1 1 auto;
        }

        .sidebar-toggle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            min-width: 40px;
            height: 40px;
            padding: 0;
            border: 1px solid var(--border-color);
            border-radius: 11px;
            background: #ffffff;
            color: #334155;
        }

        .topbar-search {
            width: min(100%, 360px);
        }

        .topbar-search .input-group {
            border-radius: 11px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, .03);
        }

        .topbar-search .input-group-text {
            border: 1px solid #dbe3ee;
            border-right: 0;
            border-radius: 11px 0 0 11px;
            background: #ffffff;
            color: #94a3b8;
            font-size: 12px;
        }

        .topbar-search input {
            min-height: 40px;
            padding: 9px 13px;
            border: 1px solid #dbe3ee;
            border-left: 0;
            border-radius: 0 11px 11px 0;
            background: #ffffff;
            color: #0f172a;
            font-size: 12px;
        }

        .topbar-search input:focus {
            border-color: #dbe3ee;
            box-shadow: none;
        }

        .topbar-search input::placeholder {
            color: #94a3b8;
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .topbar-user-card {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
            padding: 6px 9px 6px 7px;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            background: #ffffff;
            box-shadow: 0 4px 14px rgba(15, 23, 42, .04);
        }

        .topbar-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            min-width: 36px;
            height: 36px;
            border-radius: 10px;
            background:
                linear-gradient(
                    135deg,
                    var(--primary-color),
                    #7c3aed
                );
            color: #ffffff;
            font-size: 13px;
            font-weight: 800;
        }

        .topbar-user-info {
            min-width: 0;
            line-height: 1.25;
        }

        .topbar-user-name {
            display: block;
            overflow: hidden;
            max-width: 180px;
            color: var(--text-primary);
            font-size: 11px;
            font-weight: 800;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .topbar-user-meta {
            display: block;
            overflow: hidden;
            max-width: 210px;
            margin-top: 2px;
            color: #94a3b8;
            font-size: 8px;
            font-weight: 700;
            text-overflow: ellipsis;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .topbar-logout {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 38px;
            padding: 0 12px;
            border: 1px solid #fecaca;
            border-radius: 10px;
            background: #fff7f7;
            color: #dc2626;
            font-size: 10px;
            font-weight: 800;
        }

        .topbar-logout:hover {
            border-color: #dc2626;
            background: #dc2626;
            color: #ffffff;
        }

        .page-content {
            width: 100%;
            max-width: 1680px;
            margin: 0 auto;
            padding: 24px;
        }

        .global-alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 14px;
            padding: 12px 14px;
            border-radius: 12px;
            font-size: 11px;
            line-height: 1.6;
            box-shadow: 0 6px 18px rgba(15, 23, 42, .04);
        }

        .global-alert > i {
            margin-top: 1px;
            font-size: 13px;
        }

        .global-alert-success {
            border: 1px solid #bbf7d0;
            background: #f0fdf4;
            color: #15803d;
        }

        .global-alert-warning {
            border: 1px solid #fde68a;
            background: #fffbeb;
            color: #b45309;
        }

        .global-alert-danger {
            border: 1px solid #fecaca;
            background: #fff7f7;
            color: #b91c1c;
        }

        .global-alert .btn-close {
            margin-left: auto;
            padding: .65rem;
            font-size: 9px;
        }

        .stat-card,
        .content-card {
            border: 1px solid var(--border-color);
            background: var(--surface-color);
            box-shadow: var(--shadow-soft);
        }

        .stat-card {
            height: 100%;
            padding: 18px;
            border-radius: 16px;
        }

        .stat-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 43px;
            height: 43px;
            border-radius: 13px;
            background: #dbeafe;
            color: var(--primary-color);
            font-size: 18px;
        }

        .card-title-small {
            margin-bottom: 5px;
            color: var(--text-secondary);
            font-size: 10px;
            font-weight: 700;
        }

        .card-value {
            color: var(--text-primary);
            font-size: 24px;
            font-weight: 800;
        }

        .content-card {
            overflow: hidden;
            border-radius: 17px;
        }

        .content-card-header {
            padding: 16px 19px;
            border-bottom: 1px solid #eef2f7;
            color: var(--text-primary);
            font-size: 13px;
            font-weight: 800;
        }

        .content-card-body {
            padding: 19px;
        }

        .table {
            --bs-table-bg: transparent;
        }

        .table thead th {
            padding: 11px 10px;
            border-bottom: 1px solid #e6ebf2;
            background: #f8fafc;
            color: var(--text-secondary);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .04em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 12px 10px;
            border-color: #eef2f7;
            color: #334155;
            font-size: 11px;
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background: #fbfdff;
        }

        .badge-online {
            display: inline-flex;
            align-items: center;
            padding: 6px 10px;
            border-radius: 999px;
            background: #dcfce7;
            color: #15803d;
            font-size: 9px;
            font-weight: 800;
        }

        .btn-primary-custom {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 40px;
            padding: 0 14px;
            border: 0;
            border-radius: 10px;
            background: var(--primary-color);
            color: #ffffff;
            font-size: 11px;
            font-weight: 800;
            text-decoration: none;
            box-shadow: 0 8px 20px rgba(37, 99, 235, .18);
        }

        .btn-primary-custom:hover {
            background: var(--primary-hover);
            color: #ffffff;
            transform: translateY(-1px);
        }

        .form-control,
        .form-select {
            border-color: #dbe3ee;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #93c5fd;
            box-shadow: 0 0 0 .2rem rgba(37, 99, 235, .10);
        }

        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform .22s ease;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-wrapper {
                margin-left: 0;
            }

            .sidebar-toggle {
                display: inline-flex;
            }

            .sidebar-compact-toggle {
                display: none;
            }

            .topbar {
                padding: 11px 16px;
            }

            .page-content {
                padding: 18px 16px 26px;
            }
        }

        @media (max-width: 575.98px) {
            .topbar-search {
                display: none;
            }

            .topbar-user-info {
                display: none;
            }

            .topbar-user-card {
                padding: 5px;
            }

            .topbar-avatar {
                width: 34px;
                min-width: 34px;
                height: 34px;
            }

            .topbar-logout span {
                display: none;
            }

            .topbar-logout {
                width: 38px;
                min-width: 38px;
                padding: 0;
            }

            .page-content {
                padding: 15px 13px 24px;
            }
        }
    </style>


    @stack('styles')

</head>

<body>

@php
    $authUser = auth()->user();

    /*
    |--------------------------------------------------------------------------
    | ROLE
    |--------------------------------------------------------------------------
    */
    $userRole = $authUser?->role;

    $isSuperAdmin =
        $authUser?->hasRole('SUPER_ADMIN')
        || $userRole === 'SUPER_ADMIN';

    $isAdmin =
        $authUser?->hasRole('ADMIN')
        || $userRole === 'ADMIN';

    $isCustomerCare =
        $authUser?->hasRole('CUSTOMER_CARE')
        || $userRole === 'CUSTOMER_CARE';

    $isTechnician =
        $authUser?->hasRole('TECHNICIAN')
        || $userRole === 'TECHNICIAN';

    /*
    |--------------------------------------------------------------------------
    | TENANT SUBSCRIPTION
    |--------------------------------------------------------------------------
    */
    $tenantSubscription = null;

    if (
        $authUser
        && !$isSuperAdmin
        && $authUser->account_id
    ) {
        $tenantSubscription =
            \App\Models\TenantSubscription::query()
                ->where(
                    'account_id',
                    $authUser->account_id
                )
                ->latest('id')
                ->first();
    }

    $hasOperationalAccess =
        $isSuperAdmin
        || (
            $tenantSubscription
            && in_array(
                $tenantSubscription->status,
                [
                    'ACTIVE',
                    'TRIAL',
                    'OVERDUE',
                ],
                true
            )
        );

    $canAccessTenantModules =
        $isAdmin
        && $hasOperationalAccess;

    $canAccessCustomerCare =
        in_array(
            $userRole,
            [
                'ADMIN',
                'CUSTOMER_CARE',
            ],
            true
        )
        && $hasOperationalAccess;

    $canAccessTechnician =
        $isTechnician
        && $hasOperationalAccess;

    $isSubscriptionLocked =
        !$isSuperAdmin
        && !$hasOperationalAccess;

    /*
    |--------------------------------------------------------------------------
    | OPTIONAL ROUTES
    |--------------------------------------------------------------------------
    |
    | Beberapa nama route payment gateway tenant mungkin berbeda pada project.
    | Sistem akan mengambil route pertama yang tersedia agar layout tidak error.
    |
    */
    $tenantPaymentGatewayRoute = collect([
        'tenant.payment-gateways.index',
        'tenant.payment-gateway.index',
        'settings.tenant-payment-gateways.index',
        'settings.payment-gateways.index',
    ])->first(
        fn (string $routeName): bool =>
            \Illuminate\Support\Facades\Route::has($routeName)
    );
@endphp

<div
    class="sidebar"
    id="sidebar"
>
    <div class="sidebar-brand">
        <img
            src="{{ asset('logo.png') }}"
            alt="PublikNet"
        >
    </div>

    <div class="sidebar-menu">

        {{-- MAIN MENU --}}
        <div class="sidebar-title">
            Main Menu
        </div>

        @if($isSuperAdmin || $hasOperationalAccess)
            <a
                href="{{ url('/dashboard') }}"
                class="{{
                    request()->is('dashboard')
                        ? 'active'
                        : ''
                }}"
            >
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>
        @endif

        {{-- TENANT SUBSCRIPTION --}}
        @if(!$isSuperAdmin)
            <div class="sidebar-title">
                Subscription
            </div>

            <a
                href="{{ route('tenant.subscription.billing') }}"
                class="{{
                    request()->routeIs(
                        'tenant.subscription.billing'
                    )
                        ? 'active'
                        : ''
                }}"
            >
                <i class="bi bi-credit-card"></i>
                <span>Subscription Billing</span>
            </a>

            @if($tenantPaymentGatewayRoute)
                <a
                    href="{{ route($tenantPaymentGatewayRoute) }}"
                    class="{{
                        request()->routeIs(
                            'tenant.payment-gateways.*',
                            'tenant.payment-gateway.*',
                            'settings.tenant-payment-gateways.*',
                            'settings.payment-gateways.*'
                        )
                            ? 'active'
                            : ''
                    }}"
                >
                    <i class="bi bi-credit-card-2-front"></i>
                    <span>Payment Gateway</span>
                </a>
            @endif

            @if($isSubscriptionLocked)
                <div class="alert alert-warning small mx-1 mt-2 mb-3">
                    <div class="fw-semibold mb-1">
                        Akses operasional dikunci
                    </div>

                    <div>
                        Status:
                        {{
                            $tenantSubscription?->status
                            ?? 'NO_SUBSCRIPTION'
                        }}
                    </div>
                </div>
            @endif
        @endif

        {{-- PPP DHCP --}}
        @if($canAccessTenantModules)
            <div class="sidebar-title">
                PPP-DHCP
            </div>

            <a
                href="{{ url('/users') }}"
                class="{{
                    request()->is('users')
                    || request()->is('users/*')
                        ? 'active'
                        : ''
                }}"
            >
                <i class="bi bi-people"></i>
                <span>Users</span>
            </a>

            <a
                href="{{ route('online-users.index') }}"
                class="{{
                    request()->routeIs('online-users.*')
                        ? 'active'
                        : ''
                }}"
            >
                <i class="bi bi-wifi"></i>
                <span>Online Users</span>
            </a>

            <a
                href="{{ url('/packages') }}"
                class="{{
                    request()->is('packages')
                    || request()->is('packages/*')
                        ? 'active'
                        : ''
                }}"
            >
                <i class="bi bi-box-seam"></i>
                <span>Packages Profile</span>
            </a>
        @endif

        {{-- CUSTOMER CARE --}}
        @if($canAccessCustomerCare)
            <div class="sidebar-title">
                Customer Care
            </div>

            <a
                href="{{ route('customer-care.tickets') }}"
                class="{{
                    request()->is('customer-care/tickets')
                    || request()->is('customer-care/tickets/*')
                        ? 'active'
                        : ''
                }}"
            >
                <i class="bi bi-headset"></i>
                <span>Ticket Management</span>
            </a>
        @endif

        {{-- BILLING --}}
        @if($canAccessTenantModules)
            <div class="sidebar-title">
                Billing
            </div>

            <a
                href="{{ url('/billing/member') }}"
                class="{{
                    request()->is('billing/member')
                    || request()->is('billing/member/*')
                        ? 'active'
                        : ''
                }}"
            >
                <i class="bi bi-person-vcard"></i>
                <span>Member</span>
            </a>

            <a
                href="{{ url('/billing/invoice') }}"
                class="{{
                    request()->is('billing/invoice')
                    || request()->is('billing/invoice/*')
                        ? 'active'
                        : ''
                }}"
            >
                <i class="bi bi-receipt"></i>
                <span>Invoice</span>
            </a>

            <a
                href="{{ url('/billing/settings') }}"
                class="{{
                    request()->is('billing/settings')
                    || request()->is('billing/settings/*')
                        ? 'active'
                        : ''
                }}"
            >
                <i class="bi bi-gear"></i>
                <span>Billing Settings</span>
            </a>

            <a
                href="{{ url('/billing/transaction') }}"
                class="{{
                    request()->is('billing/transaction')
                    || request()->is('billing/transaction/*')
                        ? 'active'
                        : ''
                }}"
            >
                <i class="bi bi-cash-stack"></i>
                <span>Transaction</span>
            </a>

            <a
                href="{{ route('billing.company-setting') }}"
                class="{{
                    request()->routeIs(
                        'billing.company-setting*'
                    )
                        ? 'active'
                        : ''
                }}"
            >
                <i class="bi bi-buildings"></i>
                <span>Company Setting</span>
            </a>
        @endif

        {{-- TENANT NETWORK AND VPN --}}
        @if($canAccessTenantModules)
            <div class="sidebar-title">
                Network & VPN
            </div>

            <a
                href="{{ url('/settings/nas') }}"
                class="{{
                    request()->is('settings/nas')
                    || request()->is('settings/nas/*')
                        ? 'active'
                        : ''
                }}"
            >
                <i class="bi bi-router"></i>
                <span>Router NAS</span>
            </a>

            <a
                href="{{ route('platform.vpn-connections.index') }}"
                class="{{
                    request()->routeIs(
                        'platform.vpn-connections.*'
                    )
                        ? 'active'
                        : ''
                }}"
            >
                <i class="bi bi-shield-lock"></i>
                <span>VPN Connections</span>
            </a>
        @endif

        {{-- TECHNICIAN --}}
        @if($canAccessTechnician)
            <div class="sidebar-title">
                Technician
            </div>

            <a
                href="{{ route('technician.tickets.index') }}"
                class="{{
                    request()->routeIs(
                        'technician.tickets.*'
                    )
                        ? 'active'
                        : ''
                }}"
            >
                <i class="bi bi-tools"></i>
                <span>My Assigned Tickets</span>
            </a>
        @endif

        {{-- PLATFORM MANAGEMENT --}}
        @if($isSuperAdmin)
            <div class="sidebar-title">
                Platform Management
            </div>

            <a
                href="{{ route('platform.tenant-subscriptions.index') }}"
                class="{{
                    request()->routeIs(
                        'platform.tenant-subscriptions.*'
                    )
                        ? 'active'
                        : ''
                }}"
            >
                <i class="bi bi-person-badge"></i>
                <span>Tenant Subscriptions</span>
            </a>

            <a
                href="{{ route('platform.subscription-plans.index') }}"
                class="{{
                    request()->routeIs(
                        'platform.subscription-plans.*'
                    )
                        ? 'active'
                        : ''
                }}"
            >
                <i class="bi bi-box-seam"></i>
                <span>Subscription Plans</span>
            </a>

            <a
                href="{{ route('platform.tenants.index') }}"
                class="{{
                    request()->routeIs('platform.tenants.*')
                        ? 'active'
                        : ''
                }}"
            >
                <i class="bi bi-buildings-fill"></i>
                <span>Tenants</span>
            </a>

            <a
                href="{{ route('settings.users.index') }}"
                class="{{
                    request()->routeIs('settings.users.*')
                        ? 'active'
                        : ''
                }}"
            >
                <i class="bi bi-person-gear"></i>
                <span>Tenant Users</span>
            </a>

            <a
                href="{{ route('platform.payment-gateways.index') }}"
                class="{{
                    request()->routeIs(
                        'platform.payment-gateways.*'
                    )
                        ? 'active'
                        : ''
                }}"
            >
                <i class="bi bi-credit-card-2-front"></i>
                <span>Platform Payment Gateways</span>
            </a>

            <a
                href="{{ route('platform.whatsapp.index') }}"
                class="{{
                    request()->routeIs('platform.whatsapp.*')
                        ? 'active'
                        : ''
                }}"
            >
                <i class="bi bi-whatsapp"></i>
                <span>WhatsApp Platform</span>
            </a>

            <div class="sidebar-title">
                VPN Platform
            </div>

            <a
                href="{{ route('platform.vpn-servers.index') }}"
                class="{{
                    request()->routeIs(
                        'platform.vpn-servers.*'
                    )
                        ? 'active'
                        : ''
                }}"
            >
                <i class="bi bi-hdd-network"></i>
                <span>VPN Servers</span>
            </a>

            <a
                href="{{ route('platform.vpn-ip-pools.index') }}"
                class="{{
                    request()->routeIs(
                        'platform.vpn-ip-pools.*'
                    )
                        ? 'active'
                        : ''
                }}"
            >
                <i class="bi bi-diagram-3"></i>
                <span>VPN IP Pools</span>
            </a>

            <a
                href="{{ route('platform.vpn-connections.index') }}"
                class="{{
                    request()->routeIs(
                        'platform.vpn-connections.*'
                    )
                        ? 'active'
                        : ''
                }}"
            >
                <i class="bi bi-shield-lock"></i>
                <span>VPN Connections</span>
            </a>
        @endif

        {{-- TENANT SYSTEM SETTINGS --}}
        @if($canAccessTenantModules)
            <div class="sidebar-title">
                System Settings
            </div>

            <a
                href="{{ route('settings.users.index') }}"
                class="{{
                    request()->routeIs('settings.users.*')
                        ? 'active'
                        : ''
                }}"
            >
                <i class="bi bi-people"></i>
                <span>User Management</span>
            </a>

            <a
                href="{{ url('/settings/whatsapp') }}"
                class="{{
                    request()->is('settings/whatsapp')
                    || request()->is('settings/whatsapp/*')
                        ? 'active'
                        : ''
                }}"
            >
                <i class="bi bi-whatsapp"></i>
                <span>WhatsApp Gateway</span>
            </a>
        @endif

        {{-- INFORMATION & SUPPORT --}}
        <div class="sidebar-title">
            Information & Support
        </div>

        <a
            href="{{ url('/privacy-policy') }}"
            target="_blank"
            rel="noopener noreferrer"
        >
            <i class="bi bi-shield-check"></i>
            <span>Kebijakan Privasi</span>
        </a>

        <a
            href="{{ url('/terms-of-service') }}"
            target="_blank"
            rel="noopener noreferrer"
        >
            <i class="bi bi-file-earmark-text"></i>
            <span>Ketentuan Layanan</span>
        </a>

        <a
            href="{{ url('/about-us') }}"
            target="_blank"
            rel="noopener noreferrer"
        >
            <i class="bi bi-building"></i>
            <span>Tentang Kami</span>
        </a>

        <a
            href="{{ url('/support') }}"
            target="_blank"
            rel="noopener noreferrer"
        >
            <i class="bi bi-headset"></i>
            <span>Kontak Support</span>
        </a>

        {{-- ACCOUNT --}}
        <div class="sidebar-title">
            Account
        </div>

        <a
            href="{{ route('settings.account.index') }}"
            class="{{
                request()->routeIs('settings.account.*')
                    ? 'active'
                    : ''
            }}"
        >
            <i class="bi bi-person-circle"></i>
            <span>My Account</span>
        </a>

    </div>
</div>

<div
    class="sidebar-overlay"
    id="sidebarOverlay"
></div>

<div class="main-wrapper">

    <header class="topbar">

        <div class="topbar-left">

            <div class="sidebar-control-group">

                <button
                    type="button"
                    class="sidebar-toggle"
                    id="sidebarToggle"
                    aria-label="Tampilkan atau sembunyikan sidebar"
                    title="Tampilkan / sembunyikan sidebar"
                >
                    <i class="bi bi-list"></i>
                </button>

                <button
                    type="button"
                    class="sidebar-compact-toggle"
                    id="sidebarCompactToggle"
                    aria-label="Perkecil atau perbesar sidebar"
                    title="Perkecil / perbesar sidebar"
                >
                    <i class="bi bi-layout-sidebar-inset"></i>
                </button>

            </div>

            <div class="topbar-search">

                <div class="input-group">

                    <span class="input-group-text">
                        <i class="bi bi-search"></i>
                    </span>

                    <input
                        type="text"
                        class="form-control"
                        placeholder="Search customer"
                        aria-label="Search customer"
                    >

                </div>

            </div>

        </div>

        <div class="topbar-user">

            <div class="topbar-user-card">

                <div class="topbar-avatar">
                    {{
                        strtoupper(
                            mb_substr(
                                trim($authUser->name ?? 'U'),
                                0,
                                1
                            )
                        )
                    }}
                </div>

                <div class="topbar-user-info">

                    <span class="topbar-user-name">
                        {{ $authUser->name }}
                    </span>

                    <span class="topbar-user-meta">

                        {{ str_replace('_', ' ', $authUser->role) }}

                        @if($authUser->account)

                            · {{ $authUser->account->name }}

                        @elseif($isSuperAdmin)

                            · Platform

                        @endif

                    </span>

                </div>

            </div>

            <form
                method="POST"
                action="/logout"
                class="m-0"
            >
                @csrf

                <button
                    type="submit"
                    class="topbar-logout"
                >
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </button>

            </form>

        </div>

    </header>

    <main class="page-content">

        @yield('content')

    </main>

</div>

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>

<script>
    document.addEventListener(
        'DOMContentLoaded',
        function () {
            const body = document.body;

            const sidebar =
                document.getElementById('sidebar');

            const sidebarToggle =
                document.getElementById('sidebarToggle');

            const sidebarCompactToggle =
                document.getElementById('sidebarCompactToggle');

            const sidebarOverlay =
                document.getElementById('sidebarOverlay');

            const sidebarStateKey =
                'publiknet.sidebar.state';

            const compactStateKey =
                'publiknet.sidebar.compact';

            function isDesktop() {
                return window.innerWidth >= 992;
            }

            function closeMobileSidebar() {
                sidebar?.classList.remove('show');
                sidebarOverlay?.classList.remove('show');
            }

            function updateSidebarControlIcons() {
                const isHidden =
                    body.classList.contains('sidebar-hidden');

                const isCompact =
                    body.classList.contains('sidebar-compact');

                const toggleIcon =
                    sidebarToggle?.querySelector('i');

                const compactIcon =
                    sidebarCompactToggle?.querySelector('i');

                if (toggleIcon) {
                    toggleIcon.className =
                        isDesktop() && isHidden
                            ? 'bi bi-layout-sidebar'
                            : 'bi bi-list';
                }

                if (compactIcon) {
                    compactIcon.className =
                        isCompact
                            ? 'bi bi-layout-sidebar'
                            : 'bi bi-layout-sidebar-inset';
                }

                sidebarToggle?.classList.toggle(
                    'is-active',
                    isDesktop() && !isHidden
                );

                sidebarCompactToggle?.classList.toggle(
                    'is-active',
                    isCompact
                );
            }

            function restoreDesktopSidebarState() {
                if (!isDesktop()) {
                    body.classList.remove(
                        'sidebar-hidden',
                        'sidebar-compact'
                    );

                    updateSidebarControlIcons();
                    return;
                }

                const sidebarState =
                    window.localStorage.getItem(
                        sidebarStateKey
                    );

                const compactState =
                    window.localStorage.getItem(
                        compactStateKey
                    );

                body.classList.toggle(
                    'sidebar-hidden',
                    sidebarState === 'hidden'
                );

                body.classList.toggle(
                    'sidebar-compact',
                    compactState === 'true'
                    && sidebarState !== 'hidden'
                );

                updateSidebarControlIcons();
            }

            function toggleSidebarVisibility() {
                if (!isDesktop()) {
                    sidebar?.classList.toggle('show');
                    sidebarOverlay?.classList.toggle('show');
                    return;
                }

                const willHide =
                    !body.classList.contains(
                        'sidebar-hidden'
                    );

                body.classList.toggle(
                    'sidebar-hidden',
                    willHide
                );

                if (willHide) {
                    body.classList.remove(
                        'sidebar-compact'
                    );
                }

                window.localStorage.setItem(
                    sidebarStateKey,
                    willHide
                        ? 'hidden'
                        : 'visible'
                );

                updateSidebarControlIcons();
            }

            function toggleCompactSidebar() {
                if (!isDesktop()) {
                    return;
                }

                body.classList.remove('sidebar-hidden');

                const isCompact =
                    body.classList.toggle(
                        'sidebar-compact'
                    );

                window.localStorage.setItem(
                    sidebarStateKey,
                    'visible'
                );

                window.localStorage.setItem(
                    compactStateKey,
                    isCompact
                        ? 'true'
                        : 'false'
                );

                updateSidebarControlIcons();
            }

            /*
             * Tooltip native untuk icon menu saat sidebar compact.
             */
            sidebar
                ?.querySelectorAll('.sidebar-menu a')
                .forEach(
                    function (link) {
                        const label =
                            link
                                .querySelector('span')
                                ?.textContent
                                ?.trim();

                        if (label) {
                            link.setAttribute(
                                'title',
                                label
                            );
                        }
                    }
                );

            let sidebarScrollTimer = null;

            sidebar?.addEventListener(
                'scroll',
                function () {
                    sidebar.classList.add(
                        'is-scrolling'
                    );

                    window.clearTimeout(
                        sidebarScrollTimer
                    );

                    sidebarScrollTimer =
                        window.setTimeout(
                            function () {
                                sidebar.classList.remove(
                                    'is-scrolling'
                                );
                            },
                            700
                        );
                },
                {
                    passive: true
                }
            );

            sidebarToggle?.addEventListener(
                'click',
                toggleSidebarVisibility
            );

            sidebarCompactToggle?.addEventListener(
                'click',
                toggleCompactSidebar
            );

            sidebarOverlay?.addEventListener(
                'click',
                closeMobileSidebar
            );

            window.addEventListener(
                'resize',
                function () {
                    closeMobileSidebar();
                    restoreDesktopSidebarState();
                }
            );

            restoreDesktopSidebarState();
        }
    );

</script>

@stack('scripts')

</body>

</html>