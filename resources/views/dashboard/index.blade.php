@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    {{-- PAGE HEADER --}}

    <section class="dashboard-hero mb-4">

        <div>

            <div class="dashboard-hero-badge">
                <i class="bi bi-stars"></i>

                @if(auth()->user()->role === 'SUPER_ADMIN')
                    Platform Dashboard
                @else
                    Tenant Dashboard
                @endif
            </div>

            <h1 class="dashboard-hero-title">
                Welcome, {{ auth()->user()->name }}
            </h1>

            <p class="dashboard-hero-subtitle">

                @if(auth()->user()->role === 'SUPER_ADMIN')

                    Monitor platform performance, customer activity,
                    billing, and operational data from one dashboard.

                @else

                    Monitor customer services, billing activity,
                    network sessions, and operational data from one dashboard.

                @endif

            </p>

        </div>

        <div class="dashboard-hero-account">

            <span>
                @if(auth()->user()->role === 'SUPER_ADMIN')
                    Scope
                @else
                    Tenant
                @endif
            </span>

            <strong>

                @if(auth()->user()->role === 'SUPER_ADMIN')

                    GLOBAL PLATFORM

                @else

                    {{ auth()->user()->account?->name ?? 'TENANT' }}

                @endif

            </strong>

        </div>

    </section>

    {{-- ALERT --}}


    {{-- STATISTICS --}}

    <div class="row g-4 mb-4">

        {{-- TOTAL CUSTOMER --}}

        <div class="col-xl-3 col-md-6">

            <div class="dashboard-card h-100">

                <div class="d-flex justify-content-between gap-3">

                    <div>

                        <div class="dashboard-label">
                            Total Customer
                        </div>

                        <div class="dashboard-value">
                            {{ number_format($totalCustomer) }}
                        </div>

                        <div class="dashboard-growth text-success">

                            <i class="bi bi-arrow-up-right me-1"></i>

                            +{{ number_format($newCustomerThisMonth ?? 0) }}
                            this month

                        </div>

                    </div>

                    <div
                        class="dashboard-icon bg-primary-subtle text-primary"
                    >

                        <i class="bi bi-people-fill"></i>

                    </div>

                </div>

            </div>

        </div>

        {{-- ONLINE PPP --}}

        <div class="col-xl-3 col-md-6">

            <div class="dashboard-card h-100">

                <div class="d-flex justify-content-between gap-3">

                    <div>

                        <div class="dashboard-label">
                            Online PPP
                        </div>

                        <div class="dashboard-value">
                            {{ number_format($onlinePPP) }}
                        </div>

                        <div class="dashboard-growth text-success">

                            <i class="bi bi-circle-fill dashboard-small-dot"></i>

                            Active Session

                        </div>

                    </div>

                    <div
                        class="dashboard-icon bg-success-subtle text-success"
                    >

                        <i class="bi bi-wifi"></i>

                    </div>

                </div>

            </div>

        </div>

        {{-- MONTHLY REVENUE --}}

        <div class="col-xl-3 col-md-6">

            <div class="dashboard-card h-100">

                <div class="d-flex justify-content-between gap-3">

                    <div>

                        <div class="dashboard-label">
                            Monthly Revenue
                        </div>

                        <div class="dashboard-value dashboard-value-money">

                            Rp
                            {{
                                number_format(
                                    $monthlyRevenue ?? 0,
                                    0,
                                    ',',
                                    '.'
                                )
                            }}

                        </div>

                        <div class="dashboard-growth text-primary">

                            <i class="bi bi-calendar3 me-1"></i>

                            {{ now()->translatedFormat('F Y') }}

                        </div>

                    </div>

                    <div
                        class="dashboard-icon bg-info-subtle text-info"
                    >

                        <i class="bi bi-cash-stack"></i>

                    </div>

                </div>

            </div>

        </div>

        {{-- UNPAID INVOICE --}}

        <div class="col-xl-3 col-md-6">

            <div class="dashboard-card h-100">

                <div class="d-flex justify-content-between gap-3">

                    <div>

                        <div class="dashboard-label">
                            Unpaid Invoice
                        </div>

                        <div class="dashboard-value">
                            {{ number_format($unpaidInvoice) }}
                        </div>

                        <div class="dashboard-growth text-danger">

                            <i class="bi bi-exclamation-circle me-1"></i>

                            Need Follow Up

                        </div>

                    </div>

                    <div
                        class="dashboard-icon bg-danger-subtle text-danger"
                    >

                        <i class="bi bi-receipt"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- SECOND ROW --}}

    <div class="row g-4 mb-4">

        {{-- REVENUE CHART --}}

        <div class="col-xl-8">

            <div class="content-card h-100">

                <div
                    class="content-card-header d-flex flex-wrap justify-content-between align-items-center gap-3"
                >

                    <div>

                        <div class="fw-bold">
                            Revenue Overview
                        </div>

                        <small class="text-muted">
                            Paid invoice revenue for the last six months
                        </small>

                    </div>

                    <span
                        class="badge bg-primary-subtle text-primary px-3 py-2"
                    >

                        Last 6 Months

                    </span>

                </div>

                <div class="content-card-body">

                    @if(
                        collect($revenueValues ?? [])
                            ->sum() > 0
                    )

                        <div class="chart-wrapper">

                            <canvas id="revenueChart"></canvas>

                        </div>

                    @else

                        <div class="chart-empty-state">

                            <div class="chart-empty-icon">

                                <i class="bi bi-bar-chart-line"></i>

                            </div>

                            <h5 class="mt-3 mb-1">
                                No Revenue Data
                            </h5>

                            <p class="text-muted mb-0">

                                Belum ada invoice berstatus PAID
                                pada enam bulan terakhir.

                            </p>

                        </div>

                    @endif

                </div>

            </div>

        </div>

        {{-- SYSTEM INFORMATION --}}

        <div class="col-xl-4">

            <div class="content-card h-100">

                <div class="content-card-header">

                    <div class="fw-bold">
                        System Information
                    </div>

                    <small class="text-muted">
                        Application module overview
                    </small>

                </div>

                <div class="content-card-body">

                    <div class="status-item">

                        <div class="status-icon bg-success-subtle text-success">

                            <i class="bi bi-wifi"></i>

                        </div>

                        <div>

                            <div class="fw-semibold">
                                Radius Session
                            </div>

                            <small class="text-muted">
                                Online PPP customers
                            </small>

                        </div>

                        <span class="ms-auto status-value text-success">

                            {{ number_format($onlinePPP) }}

                        </span>

                    </div>

                    <div class="status-item">

                        <div class="status-icon bg-primary-subtle text-primary">

                            <i class="bi bi-people"></i>

                        </div>

                        <div>

                            <div class="fw-semibold">
                                Customer Services
                            </div>

                            <small class="text-muted">
                                Registered services
                            </small>

                        </div>

                        <span class="ms-auto status-value text-primary">

                            {{ number_format($totalCustomer) }}

                        </span>

                    </div>

                    <div class="status-item">

                        <div class="status-icon bg-warning-subtle text-warning">

                            <i class="bi bi-receipt"></i>

                        </div>

                        <div>

                            <div class="fw-semibold">
                                Pending Billing
                            </div>

                            <small class="text-muted">
                                Unpaid invoices
                            </small>

                        </div>

                        <span class="ms-auto status-value text-warning">

                            {{ number_format($unpaidInvoice) }}

                        </span>

                    </div>

                    <div class="status-item">

                        <div class="status-icon bg-info-subtle text-info">

                            <i class="bi bi-building"></i>

                        </div>

                        <div>

                            <div class="fw-semibold">
                                Tenant Scope
                            </div>

                            <small class="text-muted">
                                Current dashboard data
                            </small>

                        </div>

                        <span class="ms-auto tenant-scope-badge">

                            @if(auth()->user()->role === 'SUPER_ADMIN')

                                GLOBAL

                            @else

                                TENANT

                            @endif

                        </span>

                    </div>

                    <div class="system-note">

                        <i class="bi bi-info-circle me-2"></i>

                        Status di atas berasal dari data aplikasi.
                        Pemeriksaan koneksi gateway dan server secara langsung
                        dapat ditambahkan pada tahap monitoring.

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- THIRD ROW --}}

    <div class="row g-4">

        {{-- RECENT TRANSACTIONS --}}

        <div class="col-xl-6">

            <div class="content-card h-100">

                <div
                    class="content-card-header d-flex justify-content-between align-items-center"
                >

                    <div>

                        <div class="fw-bold">
                            Recent Transactions
                        </div>

                        <small class="text-muted">
                            Latest customer payment activity
                        </small>

                    </div>

                    <a
                        href="{{ url('/billing/transactions') }}"
                        class="btn btn-sm btn-light dashboard-view-all"
                    >
                        View All
                    </a>

                </div>

                <div class="content-card-body">

                    @forelse($recentTransactions as $trx)

                        <div class="recent-item">

                            <div class="d-flex align-items-center gap-3">

                                <div class="recent-icon transaction-icon">

                                    <i class="bi bi-cash-coin"></i>

                                </div>

                                <div>

                                    <div class="fw-semibold text-dark">

                                        {{
                                            optional(
                                                $trx->invoice
                                            )->invoice_number ?? '-'
                                        }}

                                    </div>

                                    <small class="text-muted">

                                        {{
                                            optional(
                                                $trx->customer
                                            )->full_name ?? '-'
                                        }}

                                    </small>

                                    <small class="text-muted d-block">

                                        {{
                                            optional(
                                                $trx->created_at
                                            )->format('d M Y H:i') ?? '-'
                                        }}

                                    </small>

                                </div>

                            </div>

                            <div class="text-end">

                                <div class="fw-bold text-success">

                                    Rp
                                    {{
                                        number_format(
                                            $trx->amount ?? 0,
                                            0,
                                            ',',
                                            '.'
                                        )
                                    }}

                                </div>

                                @php
                                    $transactionStatus =
                                        strtoupper(
                                            $trx->status ?? '-'
                                        );
                                @endphp

                                <span
                                    class="transaction-status
                                    @if(
                                        in_array(
                                            $transactionStatus,
                                            ['PAID', 'SUCCESS', 'COMPLETED']
                                        )
                                    )
                                        transaction-status-success
                                    @elseif(
                                        in_array(
                                            $transactionStatus,
                                            ['FAILED', 'CANCELLED']
                                        )
                                    )
                                        transaction-status-danger
                                    @else
                                        transaction-status-warning
                                    @endif"
                                >

                                    {{ $transactionStatus }}

                                </span>

                            </div>

                        </div>

                    @empty

                        <div class="empty-state">

                            <div class="empty-state-icon">

                                <i class="bi bi-cash-stack"></i>

                            </div>

                            <h6 class="mt-3 mb-1">
                                No transaction found
                            </h6>

                            <small class="text-muted">
                                Belum ada transaksi pada tenant ini.
                            </small>

                        </div>

                    @endforelse

                </div>

            </div>

        </div>

        {{-- NEW CUSTOMERS --}}

        <div class="col-xl-6">

            <div class="content-card h-100">

                <div
                    class="content-card-header d-flex justify-content-between align-items-center"
                >

                    <div>

                        <div class="fw-bold">
                            New Customers
                        </div>

                        <small class="text-muted">
                            Latest registered customer services
                        </small>

                    </div>

                    <a
                        href="{{ url('/billing/members') }}"
                        class="btn btn-sm btn-light dashboard-view-all"
                    >
                        View All
                    </a>

                </div>

                <div class="content-card-body">

                    @forelse($newCustomers as $service)

                        <div class="recent-item">

                            <div class="d-flex align-items-center gap-3">

                                <div class="recent-icon customer-icon">

                                    <i class="bi bi-person"></i>

                                </div>

                                <div>

                                    <div class="fw-semibold text-dark">

                                        {{
                                            optional(
                                                $service->customer
                                            )->full_name ?? '-'
                                        }}

                                    </div>

                                    <small class="text-muted">

                                        {{
                                            $service->package_name
                                            ?? optional(
                                                $service->package
                                            )->name
                                            ?? '-'
                                        }}

                                    </small>

                                    @if($service->username)

                                        <small class="text-muted d-block">

                                            PPPoE:
                                            {{ $service->username }}

                                        </small>

                                    @endif

                                </div>

                            </div>

                            <div class="text-end">

                                @php
                                    $memberStatus =
                                        strtoupper(
                                            $service->member_status
                                            ?? 'NEW'
                                        );
                                @endphp

                                <span
                                    class="customer-status
                                    @if($memberStatus === 'ACTIVE')
                                        customer-status-active
                                    @elseif($memberStatus === 'SUSPEND')
                                        customer-status-suspend
                                    @else
                                        customer-status-new
                                    @endif"
                                >

                                    {{ $memberStatus }}

                                </span>

                                <small class="text-muted d-block mt-2">

                                    {{
                                        optional(
                                            $service->created_at
                                        )->format('d M Y') ?? '-'
                                    }}

                                </small>

                            </div>

                        </div>

                    @empty

                        <div class="empty-state">

                            <div class="empty-state-icon">

                                <i class="bi bi-people"></i>

                            </div>

                            <h6 class="mt-3 mb-1">
                                No customer found
                            </h6>

                            <small class="text-muted">
                                Belum ada customer service pada tenant ini.
                            </small>

                        </div>

                    @endforelse

                </div>

            </div>

        </div>

    </div>

</div>

<style>

    body {
        background: #f4f7fb;
    }


    .dashboard-hero {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        min-height: 168px;
        overflow: hidden;
        padding: 28px;
        border-radius: 22px;
        background:
            linear-gradient(
                135deg,
                #14213d 0%,
                #1e3a8a 55%,
                #2563eb 100%
            );
        color: #ffffff;
        box-shadow: 0 18px 42px rgba(30, 58, 138, .18);
    }

    .dashboard-hero::before,
    .dashboard-hero::after {
        position: absolute;
        border-radius: 50%;
        content: "";
        pointer-events: none;
    }

    .dashboard-hero::before {
        top: -92px;
        right: 10%;
        width: 230px;
        height: 230px;
        background: rgba(96, 165, 250, .18);
    }

    .dashboard-hero::after {
        right: -70px;
        bottom: -120px;
        width: 270px;
        height: 270px;
        background: rgba(255, 255, 255, .08);
    }

    .dashboard-hero > * {
        position: relative;
        z-index: 2;
    }

    .dashboard-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 12px;
        padding: 7px 11px;
        border: 1px solid rgba(255, 255, 255, .15);
        border-radius: 999px;
        background: rgba(255, 255, 255, .09);
        color: rgba(255, 255, 255, .90);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .03em;
        text-transform: uppercase;
    }

    .dashboard-hero-title {
        margin: 0 0 8px;
        color: #ffffff;
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .dashboard-hero-subtitle {
        max-width: 720px;
        margin: 0;
        color: rgba(255, 255, 255, .74);
        font-size: 13px;
        line-height: 1.7;
    }

    .dashboard-hero-account {
        min-width: 190px;
        max-width: 280px;
        padding: 14px 17px;
        border: 1px solid rgba(255, 255, 255, .16);
        border-radius: 15px;
        background: rgba(255, 255, 255, .10);
        backdrop-filter: blur(12px);
    }

    .dashboard-hero-account span,
    .dashboard-hero-account strong {
        display: block;
    }

    .dashboard-hero-account span {
        margin-bottom: 4px;
        color: rgba(255, 255, 255, .66);
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .dashboard-hero-account strong {
        overflow-wrap: anywhere;
        color: #ffffff;
        font-size: 15px;
        font-weight: 800;
        line-height: 1.4;
    }
.dashboard-card {
        padding: 24px;
        background: #ffffff;
        border: 1px solid #edf2f7;
        border-radius: 22px;
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.045);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .dashboard-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 17px 35px rgba(15, 23, 42, 0.075);
    }

    .dashboard-label {
        margin-bottom: 8px;
        color: #64748b;
        font-size: 14px;
        font-weight: 500;
    }

    .dashboard-value {
        color: #0f172a;
        font-size: 34px;
        font-weight: 800;
        line-height: 1.15;
    }

    .dashboard-value-money {
        font-size: 25px;
    }

    .dashboard-growth {
        margin-top: 11px;
        font-size: 13px;
        font-weight: 500;
    }

    .dashboard-small-dot {
        margin-right: 5px;
        font-size: 7px;
        vertical-align: middle;
    }

    .dashboard-icon {
        width: 58px;
        min-width: 58px;
        height: 58px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
    }

    .content-card {
        background: #ffffff;
        border: 1px solid #e8eef6;
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
    }

    .content-card-header {
        padding: 20px 22px;
        border-bottom: 1px solid #edf2f7;
        color: #0f172a;
    }

    .content-card-body {
        padding: 22px;
    }

    .chart-wrapper {
        position: relative;
        width: 100%;
        height: 310px;
    }

    .chart-empty-state {
        min-height: 310px;
        padding: 30px;
        border: 1px dashed #cbd5e1;
        border-radius: 18px;
        background: #f8fafc;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
    }

    .chart-empty-icon,
    .empty-state-icon {
        width: 64px;
        height: 64px;
        border-radius: 18px;
        background: #dbeafe;
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 27px;
    }

    .status-item {
        min-height: 76px;
        padding: 13px 0;
        border-bottom: 1px solid #eef2f7;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .status-item:first-child {
        padding-top: 0;
    }

    .status-item:last-of-type {
        border-bottom: none;
    }

    .status-icon {
        width: 43px;
        min-width: 43px;
        height: 43px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    .status-value {
        font-size: 18px;
        font-weight: 800;
    }

    .tenant-scope-badge {
        padding: 7px 10px;
        border-radius: 10px;
        background: #ede9fe;
        color: #7c3aed;
        font-size: 11px;
        font-weight: 800;
    }

    .system-note {
        margin-top: 16px;
        padding: 13px;
        border-radius: 13px;
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 12px;
        line-height: 1.6;
    }

    .recent-item {
        min-height: 88px;
        padding: 15px 0;
        border-bottom: 1px solid #eef2f7;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
    }

    .recent-item:first-child {
        padding-top: 0;
    }

    .recent-item:last-child {
        padding-bottom: 0;
        border-bottom: none;
    }

    .recent-icon {
        width: 43px;
        min-width: 43px;
        height: 43px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    .transaction-icon {
        background: #dcfce7;
        color: #16a34a;
    }

    .customer-icon {
        background: #dbeafe;
        color: #2563eb;
    }

    .transaction-status,
    .customer-status {
        display: inline-flex;
        padding: 6px 9px;
        border-radius: 9px;
        font-size: 10px;
        font-weight: 800;
    }

    .transaction-status-success,
    .customer-status-active {
        background: #dcfce7;
        color: #15803d;
    }

    .transaction-status-danger,
    .customer-status-suspend {
        background: #fee2e2;
        color: #b91c1c;
    }

    .transaction-status-warning,
    .customer-status-new {
        background: #fef3c7;
        color: #b45309;
    }

    .dashboard-view-all {
        padding: 7px 12px;
        border-radius: 10px;
        font-weight: 600;
    }

    .empty-state {
        min-height: 230px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
    }

    @media (max-width: 767px) {

        .dashboard-hero {
            align-items: flex-start;
            flex-direction: column;
            min-height: auto;
            padding: 22px;
        }

        .dashboard-hero-account {
            width: 100%;
            max-width: none;
        }

        .dashboard-hero-title {
            font-size: 24px;
        }


        .dashboard-value {
            font-size: 30px;
        }

        .dashboard-value-money {
            font-size: 22px;
        }

        .recent-item {
            align-items: flex-start;
        }

        .chart-wrapper {
            height: 270px;
        }

    }

</style>

@endsection

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

    document.addEventListener(
        'DOMContentLoaded',
        function () {

            const revenueChartElement =
                document.getElementById('revenueChart');

            if (!revenueChartElement) {
                return;
            }

            const revenueLabels =
                @json($revenueLabels ?? []);

            const revenueValues =
                @json($revenueValues ?? []);

            new Chart(
                revenueChartElement,
                {
                    type: 'bar',

                    data: {
                        labels: revenueLabels,

                        datasets: [
                            {
                                label: 'Revenue',
                                data: revenueValues,
                                borderWidth: 1,
                                borderRadius: 9,
                                borderSkipped: false
                            }
                        ]
                    },

                    options: {
                        responsive: true,
                        maintainAspectRatio: false,

                        interaction: {
                            mode: 'index',
                            intersect: false
                        },

                        plugins: {
                            legend: {
                                display: false
                            },

                            tooltip: {
                                callbacks: {
                                    label: function (context) {

                                        return 'Revenue: Rp '
                                            + Number(
                                                context.raw
                                            ).toLocaleString(
                                                'id-ID'
                                            );

                                    }
                                }
                            }
                        },

                        scales: {
                            x: {
                                grid: {
                                    display: false
                                },

                                ticks: {
                                    color: '#64748b'
                                }
                            },

                            y: {
                                beginAtZero: true,

                                grid: {
                                    color: '#eef2f7'
                                },

                                ticks: {
                                    color: '#64748b',

                                    callback: function (value) {

                                        if (value >= 1000000000) {

                                            return 'Rp '
                                                + (
                                                    value
                                                    / 1000000000
                                                ).toFixed(1)
                                                + ' M';

                                        }

                                        if (value >= 1000000) {

                                            return 'Rp '
                                                + (
                                                    value
                                                    / 1000000
                                                ).toFixed(1)
                                                + ' Jt';

                                        }

                                        if (value >= 1000) {

                                            return 'Rp '
                                                + (
                                                    value
                                                    / 1000
                                                ).toFixed(0)
                                                + ' Rb';

                                        }

                                        return 'Rp ' + value;

                                    }
                                }
                            }
                        }
                    }
                }
            );

        }
    );

</script>

@endpush