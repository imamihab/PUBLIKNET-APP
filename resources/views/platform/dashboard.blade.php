@extends('layouts.app')

@section('title', 'Platform Dashboard')

@section('content')

@php
    /*
     * Statistik finansial pada dashboard Super Admin
     * hanya menghitung pemasukan platform dari tenant.
     *
     * Tidak menggunakan revenue pelanggan tenant.
     */
    $platformRevenueValue =
        $platformRevenue
        ?? 0;

    $platformInvoiceTotal =
        $totalPlatformInvoices
        ?? 0;

    $platformInvoicePaid =
        $paidPlatformInvoices
        ?? 0;

    $platformInvoiceUnpaid =
        $unpaidPlatformInvoices
        ?? 0;
@endphp

<div class="platform-dashboard">

    {{-- BLUE HERO HEADER --}}

    <section class="platform-hero">

        <div class="platform-hero-content">

            <div class="platform-hero-copy">

                <div class="platform-hero-eyebrow">
                    <i class="bi bi-grid-1x2-fill"></i>
                    PublikNet Platform
                </div>

                <h1>
                    Platform Dashboard
                </h1>

                <p>
                    Ringkasan tenant, status langganan, serta pemasukan platform
                    dari pembayaran invoice tenant.
                </p>

            </div>

            <div class="platform-hero-summary">

                <div class="platform-hero-summary-label">
                    Platform Revenue
                </div>

                <div class="platform-hero-summary-value">
                    Rp {{
                        number_format(
                            (float) $platformRevenueValue,
                            0,
                            ',',
                            '.'
                        )
                    }}
                </div>

                <div class="platform-hero-summary-note">
                    Akumulasi invoice tenant berstatus PAID
                </div>

            </div>

        </div>

        <div class="platform-hero-shape platform-hero-shape-one"></div>
        <div class="platform-hero-shape platform-hero-shape-two"></div>

    </section>

    {{-- TENANT STATISTICS --}}

    <div class="row g-3 mb-4">

        <div class="col-xl-3 col-md-6">

            <div class="platform-stat-card">

                <div>

                    <div class="platform-stat-label">
                        Total Tenant
                    </div>

                    <div class="platform-stat-value">
                        {{ $totalTenants }}
                    </div>

                    <div class="platform-stat-note">
                        Tenant terdaftar
                    </div>

                </div>

                <div class="platform-stat-icon platform-icon-blue">
                    <i class="bi bi-buildings"></i>
                </div>

            </div>

        </div>

        <div class="col-xl-3 col-md-6">

            <div class="platform-stat-card">

                <div>

                    <div class="platform-stat-label">
                        Tenant Active
                    </div>

                    <div class="platform-stat-value">
                        {{ $activeTenants }}
                    </div>

                    <div class="platform-stat-note text-success">
                        Langganan aktif
                    </div>

                </div>

                <div class="platform-stat-icon platform-icon-green">
                    <i class="bi bi-check-circle"></i>
                </div>

            </div>

        </div>

        <div class="col-xl-3 col-md-6">

            <div class="platform-stat-card">

                <div>

                    <div class="platform-stat-label">
                        Tenant Inactive
                    </div>

                    <div class="platform-stat-value">
                        {{ $inactiveTenants }}
                    </div>

                    <div class="platform-stat-note text-danger">
                        Perlu tindak lanjut
                    </div>

                </div>

                <div class="platform-stat-icon platform-icon-red">
                    <i class="bi bi-pause-circle"></i>
                </div>

            </div>

        </div>

        <div class="col-xl-3 col-md-6">

            <div class="platform-stat-card">

                <div>

                    <div class="platform-stat-label">
                        Tenant Users
                    </div>

                    <div class="platform-stat-value">
                        {{ $totalTenantUsers }}
                    </div>

                    <div class="platform-stat-note">
                        Pengguna aplikasi tenant
                    </div>

                </div>

                <div class="platform-stat-icon platform-icon-purple">
                    <i class="bi bi-people"></i>
                </div>

            </div>

        </div>

    </div>

    {{-- PLATFORM BILLING STATISTICS --}}

    <div class="row g-3 mb-4">

        <div class="col-xl-3 col-md-6">

            <div class="platform-stat-card">

                <div>

                    <div class="platform-stat-label">
                        Subscription Invoices
                    </div>

                    <div class="platform-stat-value">
                        {{ $platformInvoiceTotal }}
                    </div>

                    <div class="platform-stat-note">
                        Total invoice tenant
                    </div>

                </div>

                <div class="platform-stat-icon platform-icon-cyan">
                    <i class="bi bi-receipt"></i>
                </div>

            </div>

        </div>

        <div class="col-xl-3 col-md-6">

            <div class="platform-stat-card">

                <div>

                    <div class="platform-stat-label">
                        Paid Invoices
                    </div>

                    <div class="platform-stat-value">
                        {{ $platformInvoicePaid }}
                    </div>

                    <div class="platform-stat-note text-success">
                        Pembayaran diterima
                    </div>

                </div>

                <div class="platform-stat-icon platform-icon-green">
                    <i class="bi bi-check2-circle"></i>
                </div>

            </div>

        </div>

        <div class="col-xl-3 col-md-6">

            <div class="platform-stat-card">

                <div>

                    <div class="platform-stat-label">
                        Unpaid Invoices
                    </div>

                    <div class="platform-stat-value">
                        {{ $platformInvoiceUnpaid }}
                    </div>

                    <div class="platform-stat-note text-warning">
                        Menunggu pembayaran tenant
                    </div>

                </div>

                <div class="platform-stat-icon platform-icon-amber">
                    <i class="bi bi-clock-history"></i>
                </div>

            </div>

        </div>

        <div class="col-xl-3 col-md-6">

            <div class="platform-stat-card platform-revenue-card">

                <div>

                    <div class="platform-stat-label">
                        Platform Revenue
                    </div>

                    <div class="platform-stat-value platform-revenue-value">
                        Rp {{
                            number_format(
                                (float) $platformRevenueValue,
                                0,
                                ',',
                                '.'
                            )
                        }}
                    </div>

                    <div class="platform-stat-note">
                        Revenue dari pembayaran tenant
                    </div>

                </div>

                <div class="platform-stat-icon platform-icon-money">
                    <i class="bi bi-cash-stack"></i>
                </div>

            </div>

        </div>

    </div>

    {{-- RECENT TENANTS --}}

    <section class="platform-card">

        <div class="platform-card-header">

            <div>

                <h2>
                    Recent Tenants
                </h2>

                <p>
                    Tenant terbaru yang terdaftar pada platform PublikNet.
                </p>

            </div>

            <a
                href="{{ route('platform.tenants.index') }}"
                class="platform-view-all"
            >
                View All
                <i class="bi bi-arrow-right"></i>
            </a>

        </div>

        <div class="platform-card-body p-0">

            <div class="table-responsive">

                <table class="table platform-table align-middle mb-0">

                    <thead>

                        <tr>
                            <th>Tenant</th>
                            <th>Code</th>
                            <th>Users</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th class="text-end">Action</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($recentTenants as $tenant)

                            <tr>

                                <td>

                                    <div class="platform-tenant-cell">

                                        <div class="platform-tenant-avatar">
                                            {{
                                                strtoupper(
                                                    mb_substr(
                                                        trim(
                                                            $tenant->name
                                                            ?? 'T'
                                                        ),
                                                        0,
                                                        1
                                                    )
                                                )
                                            }}
                                        </div>

                                        <div>

                                            <div class="platform-tenant-name">
                                                {{ $tenant->name }}
                                            </div>

                                            <div class="platform-tenant-subtitle">
                                                Tenant account
                                            </div>

                                        </div>

                                    </div>

                                </td>

                                <td>
                                    <span class="platform-code">
                                        {{ $tenant->code }}
                                    </span>
                                </td>

                                <td>
                                    {{ $tenant->users_count }}
                                </td>

                                <td>

                                    @if($tenant->status === 'ACTIVE')

                                        <span class="platform-status platform-status-active">
                                            <i class="bi bi-circle-fill"></i>
                                            ACTIVE
                                        </span>

                                    @else

                                        <span class="platform-status platform-status-inactive">
                                            <i class="bi bi-circle-fill"></i>
                                            INACTIVE
                                        </span>

                                    @endif

                                </td>

                                <td>
                                    {{
                                        $tenant->created_at
                                            ?->format(
                                                'd M Y H:i'
                                            )
                                        ?? '-'
                                    }}
                                </td>

                                <td class="text-end">

                                    <a
                                        href="{{ route('platform.tenants.show', $tenant) }}"
                                        class="platform-detail-btn"
                                    >
                                        Detail
                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6">

                                    <div class="platform-empty-state">

                                        <div class="platform-empty-icon">
                                            <i class="bi bi-buildings"></i>
                                        </div>

                                        <strong>
                                            Belum ada tenant
                                        </strong>

                                        <span>
                                            Tenant baru akan muncul di sini.
                                        </span>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </section>

</div>

<style>
    .platform-dashboard {
        padding-bottom: 30px;
    }

    .platform-hero {
        position: relative;
        overflow: hidden;
        margin-bottom: 22px;
        padding: 28px;
        border-radius: 22px;
        background:
            linear-gradient(
                135deg,
                #2563eb 0%,
                #1d4ed8 55%,
                #1e40af 100%
            );
        color: #ffffff;
        box-shadow: 0 16px 34px rgba(37, 99, 235, .23);
    }

    .platform-hero-content {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .platform-hero-copy {
        max-width: 720px;
    }

    .platform-hero-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 10px;
        padding: 6px 10px;
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 999px;
        background: rgba(255, 255, 255, .12);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .06em;
        text-transform: uppercase;
    }

    .platform-hero h1 {
        margin: 0 0 7px;
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .platform-hero p {
        max-width: 680px;
        margin: 0;
        color: rgba(255, 255, 255, .82);
        font-size: 13px;
        line-height: 1.7;
    }

    .platform-hero-summary {
        min-width: 270px;
        padding: 18px 20px;
        border: 1px solid rgba(255, 255, 255, .17);
        border-radius: 16px;
        background: rgba(255, 255, 255, .12);
        backdrop-filter: blur(8px);
    }

    .platform-hero-summary-label {
        margin-bottom: 5px;
        color: rgba(255, 255, 255, .72);
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .platform-hero-summary-value {
        margin-bottom: 5px;
        font-size: 24px;
        font-weight: 800;
    }

    .platform-hero-summary-note {
        color: rgba(255, 255, 255, .72);
        font-size: 9px;
    }

    .platform-hero-shape {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, .08);
    }

    .platform-hero-shape-one {
        top: -70px;
        right: 220px;
        width: 190px;
        height: 190px;
    }

    .platform-hero-shape-two {
        right: -45px;
        bottom: -100px;
        width: 250px;
        height: 250px;
    }

    .platform-stat-card {
        position: relative;
        display: flex;
        min-height: 135px;
        align-items: center;
        justify-content: space-between;
        overflow: hidden;
        padding: 20px;
        border: 1px solid #e6ebf2;
        border-radius: 18px;
        background: #ffffff;
        box-shadow: 0 8px 24px rgba(15, 23, 42, .05);
    }

    .platform-stat-label {
        margin-bottom: 7px;
        color: #64748b;
        font-size: 11px;
        font-weight: 700;
    }

    .platform-stat-value {
        margin-bottom: 4px;
        color: #0f172a;
        font-size: 27px;
        font-weight: 800;
        line-height: 1;
    }

    .platform-stat-note {
        color: #94a3b8;
        font-size: 9px;
    }

    .platform-stat-icon {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        min-width: 48px;
        height: 48px;
        border-radius: 14px;
        font-size: 19px;
    }

    .platform-icon-blue {
        background: #dbeafe;
        color: #2563eb;
    }

    .platform-icon-green {
        background: #dcfce7;
        color: #15803d;
    }

    .platform-icon-red {
        background: #fee2e2;
        color: #dc2626;
    }

    .platform-icon-purple {
        background: #ede9fe;
        color: #7c3aed;
    }

    .platform-icon-cyan {
        background: #cffafe;
        color: #0891b2;
    }

    .platform-icon-amber {
        background: #fef3c7;
        color: #b45309;
    }

    .platform-icon-money {
        background: rgba(255, 255, 255, .15);
        color: #ffffff;
    }

    .platform-revenue-card {
        border-color: transparent;
        background:
            linear-gradient(
                135deg,
                #0f766e,
                #0d9488
            );
    }

    .platform-revenue-card .platform-stat-label,
    .platform-revenue-card .platform-stat-note {
        color: rgba(255, 255, 255, .75);
    }

    .platform-revenue-value {
        color: #ffffff;
        font-size: 21px;
    }

    .platform-card {
        overflow: hidden;
        border: 1px solid #e6ebf2;
        border-radius: 18px;
        background: #ffffff;
        box-shadow: 0 8px 26px rgba(15, 23, 42, .05);
    }

    .platform-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 18px 20px;
        border-bottom: 1px solid #eef2f7;
    }

    .platform-card-header h2 {
        margin: 0 0 3px;
        color: #0f172a;
        font-size: 15px;
        font-weight: 800;
    }

    .platform-card-header p {
        margin: 0;
        color: #94a3b8;
        font-size: 10px;
    }

    .platform-view-all {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 11px;
        border-radius: 9px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 9px;
        font-weight: 800;
        text-decoration: none;
    }

    .platform-view-all:hover {
        background: #2563eb;
        color: #ffffff;
    }

    .platform-table thead th {
        padding: 11px 13px;
        border-bottom: 1px solid #e6ebf2;
        background: #f8fafc;
        color: #64748b;
        font-size: 8px;
        font-weight: 800;
        letter-spacing: .05em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .platform-table tbody td {
        padding: 12px 13px;
        border-color: #eef2f7;
        color: #334155;
        font-size: 10px;
    }

    .platform-tenant-cell {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 180px;
    }

    .platform-tenant-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        min-width: 34px;
        height: 34px;
        border-radius: 10px;
        background: #dbeafe;
        color: #2563eb;
        font-size: 11px;
        font-weight: 800;
    }

    .platform-tenant-name {
        color: #0f172a;
        font-size: 10px;
        font-weight: 800;
    }

    .platform-tenant-subtitle {
        color: #94a3b8;
        font-size: 8px;
    }

    .platform-code {
        display: inline-flex;
        padding: 5px 8px;
        border-radius: 7px;
        background: #f1f5f9;
        color: #475569;
        font-family: monospace;
        font-size: 9px;
        font-weight: 700;
    }

    .platform-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 8px;
        border-radius: 999px;
        font-size: 8px;
        font-weight: 800;
    }

    .platform-status i {
        font-size: 5px;
    }

    .platform-status-active {
        background: #dcfce7;
        color: #15803d;
    }

    .platform-status-inactive {
        background: #e2e8f0;
        color: #475569;
    }

    .platform-detail-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 31px;
        padding: 0 10px;
        border-radius: 8px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 8px;
        font-weight: 800;
        text-decoration: none;
    }

    .platform-detail-btn:hover {
        background: #2563eb;
        color: #ffffff;
    }

    .platform-empty-state {
        display: flex;
        min-height: 250px;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        padding: 30px;
        text-align: center;
    }

    .platform-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 55px;
        height: 55px;
        margin-bottom: 11px;
        border-radius: 15px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 21px;
    }

    .platform-empty-state strong {
        margin-bottom: 4px;
        color: #334155;
        font-size: 12px;
    }

    .platform-empty-state span {
        color: #94a3b8;
        font-size: 9px;
    }

    @media (max-width: 991.98px) {
        .platform-hero-content {
            align-items: flex-start;
            flex-direction: column;
        }

        .platform-hero-summary {
            width: 100%;
            min-width: 0;
        }
    }

    @media (max-width: 767.98px) {
        .platform-hero {
            padding: 22px;
        }

        .platform-card-header {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

@endsection