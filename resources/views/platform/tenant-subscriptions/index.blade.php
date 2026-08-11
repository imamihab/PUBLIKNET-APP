@extends('layouts.app')

@section('title', 'Tenant Subscriptions')

@section('content')

<section class="tenant-subscription-hero">

    <div class="tenant-subscription-hero-content">

        <div>

            <div class="tenant-subscription-badge">
                <i class="bi bi-arrow-repeat"></i>
                Platform Management
            </div>

            <h1 class="tenant-subscription-title">
                Tenant Subscriptions
            </h1>

            <p class="tenant-subscription-subtitle">
                Kelola paket subscription seluruh tenant,
                status pembayaran, periode aktif, limit, dan lifecycle layanan.
            </p>

        </div>

        <div class="tenant-subscription-hero-stats">

            <div class="tenant-subscription-hero-stat">

                <div class="tenant-subscription-hero-stat-icon">
                    <i class="bi bi-collection"></i>
                </div>

                <div>
                    <span>Total Subscription</span>
                    <strong>{{ $totalSubscriptions }}</strong>
                </div>

            </div>

            <div class="tenant-subscription-hero-stat">

                <div class="tenant-subscription-hero-stat-icon">
                    <i class="bi bi-hourglass-split"></i>
                </div>

                <div>
                    <span>Pending Payment</span>
                    <strong>{{ $pendingSubscriptions ?? 0 }}</strong>
                </div>

            </div>

            <div class="tenant-subscription-hero-stat">

                <div class="tenant-subscription-hero-stat-icon">
                    <i class="bi bi-check-circle"></i>
                </div>

                <div>
                    <span>Active</span>
                    <strong>{{ $activeSubscriptions }}</strong>
                </div>

            </div>

            <div class="tenant-subscription-hero-stat">

                <div class="tenant-subscription-hero-stat-icon">
                    <i class="bi bi-calendar-x"></i>
                </div>

                <div>
                    <span>Expired</span>
                    <strong>{{ $expiredSubscriptions }}</strong>
                </div>

            </div>

        </div>

    </div>

    <div class="tenant-subscription-hero-actions">

        <a
            href="{{ route('platform.tenant-subscriptions.create') }}"
            class="tenant-subscription-add-btn"
        >
            <i class="bi bi-plus-circle"></i>
            Assign Subscription
        </a>

    </div>

</section>

@if(session('success'))

    <div class="tenant-subscription-alert success">
        <i class="bi bi-check-circle-fill"></i>
        <span>{{ session('success') }}</span>
    </div>

@endif

@if(session('error'))

    <div class="tenant-subscription-alert danger">
        <i class="bi bi-exclamation-octagon-fill"></i>
        <span>{{ session('error') }}</span>
    </div>

@endif

<div class="content-card tenant-subscription-filter-card mb-4">

    <div class="content-card-header">
        Filter Subscription
    </div>

    <div class="content-card-body">

        <form
            method="GET"
            action="{{ route('platform.tenant-subscriptions.index') }}"
        >

            <div class="row g-3">

                <div class="col-lg-3">

                    <label class="form-label">
                        Search
                    </label>

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        value="{{ request('search') }}"
                        placeholder="Tenant atau paket"
                    >

                </div>

                <div class="col-lg-3">

                    <label class="form-label">
                        Tenant
                    </label>

                    <select
                        name="account_id"
                        class="form-select"
                    >

                        <option value="">
                            Semua Tenant
                        </option>

                        @foreach($accounts as $account)

                            <option
                                value="{{ $account->id }}"
                                @selected(
                                    (string) request('account_id')
                                    ===
                                    (string) $account->id
                                )
                            >
                                {{ $account->name }}
                                ({{ $account->code }})
                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-lg-2">

                    <label class="form-label">
                        Plan
                    </label>

                    <select
                        name="subscription_plan_id"
                        class="form-select"
                    >

                        <option value="">
                            Semua Plan
                        </option>

                        @foreach($plans as $plan)

                            <option
                                value="{{ $plan->id }}"
                                @selected(
                                    (string) request(
                                        'subscription_plan_id'
                                    )
                                    ===
                                    (string) $plan->id
                                )
                            >
                                {{ $plan->name }}
                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-lg-2">

                    <label class="form-label">
                        Status
                    </label>

                    <select
                        name="status"
                        class="form-select"
                    >

                        <option value="">
                            Semua Status
                        </option>

                        @foreach([
                            'PENDING_PAYMENT',
                            'TRIAL',
                            'ACTIVE',
                            'OVERDUE',
                            'EXPIRED',
                            'SUSPENDED',
                            'CANCELLED',
                        ] as $status)

                            <option
                                value="{{ $status }}"
                                @selected(
                                    request('status')
                                    ===
                                    $status
                                )
                            >
                                {{ $status }}
                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-lg-2 d-flex align-items-end gap-2">

                    <button
                        type="submit"
                        class="btn btn-primary w-100"
                    >
                        Filter
                    </button>

                    <a
                        href="{{ route('platform.tenant-subscriptions.index') }}"
                        class="btn btn-light"
                        title="Reset filter"
                    >
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>

                </div>

            </div>

        </form>

    </div>

</div>

<div class="content-card tenant-subscription-list-card">

    <div class="content-card-header tenant-subscription-list-header">

        <div class="tenant-subscription-list-heading">

            <div class="tenant-subscription-list-icon">
                <i class="bi bi-list-check"></i>
            </div>

            <div>
                <strong>Subscription List</strong>
                <small>
                    Daftar subscription tenant dan status layanannya.
                </small>
            </div>

        </div>

        <span class="tenant-subscription-list-count">
            {{ $subscriptions->total() }} Subscription
        </span>

    </div>

    <div class="content-card-body">

        <div class="table-responsive">

            <table class="table tenant-subscription-table align-middle mb-0">

                <thead>

                    <tr>
                        <th>Tenant</th>
                        <th>Plan</th>
                        <th>Price</th>
                        <th>Period</th>
                        <th>Limits</th>
                        <th>Status</th>
                        <th width="250">Action</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($subscriptions as $subscription)

                        @php
                            $badgeClass = match(
                                $subscription->status
                            ) {
                                'PENDING_PAYMENT' =>
                                    'bg-warning text-dark',

                                'ACTIVE' =>
                                    'bg-success',

                                'TRIAL' =>
                                    'bg-info text-dark',

                                'OVERDUE' =>
                                    'bg-warning text-dark',

                                'EXPIRED' =>
                                    'bg-danger',

                                'SUSPENDED' =>
                                    'bg-dark',

                                'CANCELLED' =>
                                    'bg-secondary',

                                default =>
                                    'bg-secondary',
                            };
                        @endphp

                        <tr>

                            <td>

                                <div class="tenant-subscription-tenant">

                                    <span class="tenant-subscription-avatar">
                                        {{
                                            strtoupper(
                                                mb_substr(
                                                    trim(
                                                        $subscription
                                                            ->account?->name
                                                        ?? '?'
                                                    ),
                                                    0,
                                                    1
                                                )
                                            )
                                        }}
                                    </span>

                                    <div>
                                        <strong>
                                            {{ $subscription->account?->name }}
                                        </strong>

                                        <small>
                                            {{ $subscription->account?->code }}
                                        </small>
                                    </div>

                                </div>

                            </td>

                            <td>

                                <div class="tenant-subscription-plan">
                                    <strong>
                                        {{ $subscription->plan?->name }}
                                    </strong>

                                    <small>
                                        {{ $subscription->plan?->code }}
                                    </small>
                                </div>

                            </td>

                            <td>

                                <span class="tenant-subscription-price">
                                    Rp {{ number_format(
                                        $subscription->price,
                                        0,
                                        ',',
                                        '.'
                                    ) }}
                                </span>

                            </td>

                            <td>

                                @if(
                                    $subscription->started_at
                                    &&
                                    $subscription->expires_at
                                )

                                    <div>
                                        {{ $subscription
                                            ->started_at
                                            ->format('d M Y') }}
                                    </div>

                                    <small class="text-muted">
                                        s/d
                                        {{ $subscription
                                            ->expires_at
                                            ->format('d M Y') }}
                                    </small>

                                @else

                                    <span class="text-muted">
                                        Menunggu pembayaran
                                    </span>

                                @endif

                            </td>

                            <td>

                                <div class="tenant-subscription-limits">

                                    <span>
                                        <i class="bi bi-people"></i>
                                        Customer:
                                        <strong>
                                            {{ $subscription->max_customers
                                                ?? 'Unlimited' }}
                                        </strong>
                                    </span>

                                    <span>
                                        <i class="bi bi-person-gear"></i>
                                        User:
                                        <strong>
                                            {{ $subscription->max_users
                                                ?? 'Unlimited' }}
                                        </strong>
                                    </span>

                                </div>

                            </td>

                            <td>

                                <span class="badge {{ $badgeClass }}">
                                    {{ $subscription->status }}
                                </span>

                                @if(
                                    $subscription->status
                                    ===
                                    'PENDING_PAYMENT'
                                )

                                    <div class="small text-muted mt-1">
                                        Belum aktif
                                    </div>

                                @endif

                            </td>

                            <td>

                                <div class="tenant-subscription-action-group">

                                    <a
                                        href="{{ route(
                                            'platform.tenant-subscriptions.show',
                                            $subscription
                                        ) }}"
                                        class="btn btn-sm btn-dark"
                                    >
                                        <i class="bi bi-eye"></i>
                                        Detail
                                    </a>

                                    <a
                                        href="{{ route(
                                            'platform.tenant-subscriptions.edit',
                                            $subscription
                                        ) }}"
                                        class="btn btn-sm btn-primary"
                                    >
                                        <i class="bi bi-pencil-square"></i>
                                        Edit
                                    </a>

                                    <form
                                        method="POST"
                                        action="{{ route(
                                            'platform.tenant-subscriptions.destroy',
                                            $subscription
                                        ) }}"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm(
                                                'Hapus subscription tenant ini?'
                                            )"
                                        >
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="7"
                                class="tenant-subscription-empty"
                            >

                                <div class="tenant-subscription-empty-icon">
                                    <i class="bi bi-arrow-repeat"></i>
                                </div>

                                <h3>
                                    Belum ada subscription tenant
                                </h3>

                                <p>
                                    Assign paket subscription pertama
                                    untuk mulai mengelola layanan tenant.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-3">
            {{ $subscriptions->links() }}
        </div>

    </div>

</div>


<style>
    .tenant-subscription-hero {
        position: relative;
        overflow: hidden;
        margin-bottom: 22px;
        padding: 28px;
        border-radius: 22px;
        background: linear-gradient(135deg, #172554 0%, #1e3a8a 50%, #2563eb 100%);
        color: #ffffff;
        box-shadow: 0 18px 40px rgba(37, 99, 235, .22);
    }

    .tenant-subscription-hero::before,
    .tenant-subscription-hero::after {
        position: absolute;
        border-radius: 50%;
        background: rgba(255,255,255,.08);
        content: "";
    }

    .tenant-subscription-hero::before {
        top: -100px;
        right: 170px;
        width: 250px;
        height: 250px;
    }

    .tenant-subscription-hero::after {
        right: -70px;
        bottom: -150px;
        width: 330px;
        height: 330px;
    }

    .tenant-subscription-hero-content {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .tenant-subscription-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 11px;
        padding: 6px 10px;
        border: 1px solid rgba(255,255,255,.18);
        border-radius: 999px;
        background: rgba(255,255,255,.10);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .05em;
        text-transform: uppercase;
    }

    .tenant-subscription-title {
        margin: 0 0 7px;
        color: #ffffff;
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .tenant-subscription-subtitle {
        max-width: 650px;
        margin: 0;
        color: rgba(255,255,255,.76);
        font-size: 13px;
        line-height: 1.7;
    }

    .tenant-subscription-hero-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(125px, 1fr));
        gap: 9px;
        min-width: 620px;
    }

    .tenant-subscription-hero-stat {
        display: flex;
        align-items: center;
        gap: 9px;
        min-height: 78px;
        padding: 12px 13px;
        border: 1px solid rgba(255,255,255,.18);
        border-radius: 15px;
        background: rgba(255,255,255,.12);
        backdrop-filter: blur(10px);
    }

    .tenant-subscription-hero-stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        min-width: 34px;
        height: 34px;
        border-radius: 10px;
        background: rgba(255,255,255,.14);
        font-size: 14px;
    }

    .tenant-subscription-hero-stat span {
        display: block;
        margin-bottom: 3px;
        color: rgba(255,255,255,.70);
        font-size: 8px;
        font-weight: 700;
    }

    .tenant-subscription-hero-stat strong {
        display: block;
        color: #ffffff;
        font-size: 18px;
        font-weight: 800;
        line-height: 1;
    }

    .tenant-subscription-hero-actions {
        position: relative;
        z-index: 2;
        display: flex;
        margin-top: 20px;
        padding-top: 18px;
        border-top: 1px solid rgba(255,255,255,.13);
    }

    .tenant-subscription-add-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 0 16px;
        border: 1px solid rgba(255,255,255,.18);
        border-radius: 11px;
        background: rgba(255,255,255,.14);
        color: #ffffff;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
    }

    .tenant-subscription-add-btn:hover {
        border-color: #ffffff;
        background: #ffffff;
        color: #1d4ed8;
    }

    .tenant-subscription-alert {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 16px;
        padding: 13px 15px;
        border-radius: 13px;
        font-size: 11px;
        font-weight: 700;
    }

    .tenant-subscription-alert.success {
        border: 1px solid #bbf7d0;
        background: #f0fdf4;
        color: #15803d;
    }

    .tenant-subscription-alert.danger {
        border: 1px solid #fecaca;
        background: #fff7f7;
        color: #b91c1c;
    }

    .tenant-subscription-filter-card,
    .tenant-subscription-list-card {
        overflow: hidden;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(15,23,42,.05);
    }

    .tenant-subscription-filter-card .content-card-header,
    .tenant-subscription-list-header {
        padding: 17px 20px;
        background: linear-gradient(135deg, #f8fafc, #ffffff);
    }

    .tenant-subscription-filter-card .content-card-body,
    .tenant-subscription-list-card .content-card-body {
        padding: 20px;
    }

    .tenant-subscription-filter-card .form-label {
        margin-bottom: 7px;
        color: #334155;
        font-size: 10px;
        font-weight: 800;
    }

    .tenant-subscription-filter-card .form-control,
    .tenant-subscription-filter-card .form-select {
        min-height: 44px;
        border-radius: 11px;
        background: #f8fafc;
        font-size: 11px;
    }

    .tenant-subscription-list-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
    }

    .tenant-subscription-list-heading {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .tenant-subscription-list-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        min-width: 42px;
        height: 42px;
        border-radius: 13px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 18px;
    }

    .tenant-subscription-list-heading strong,
    .tenant-subscription-list-heading small {
        display: block;
    }

    .tenant-subscription-list-heading strong {
        color: #0f172a;
        font-size: 14px;
        font-weight: 800;
    }

    .tenant-subscription-list-heading small {
        margin-top: 2px;
        color: #94a3b8;
        font-size: 10px;
    }

    .tenant-subscription-list-count {
        display: inline-flex;
        align-items: center;
        padding: 7px 10px;
        border-radius: 999px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 10px;
        font-weight: 800;
    }

    .tenant-subscription-table thead th {
        padding: 12px 13px;
        background: #f8fafc;
        color: #64748b;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .05em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .tenant-subscription-table tbody td {
        padding: 13px;
        border-color: #eef2f7;
        color: #334155;
        font-size: 11px;
        vertical-align: middle;
    }

    .tenant-subscription-table tbody tr:hover {
        background: #fbfdff;
    }

    .tenant-subscription-tenant {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 190px;
    }

    .tenant-subscription-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        min-width: 36px;
        height: 36px;
        border-radius: 11px;
        background: linear-gradient(135deg, #2563eb, #7c3aed);
        color: #ffffff;
        font-size: 12px;
        font-weight: 800;
    }

    .tenant-subscription-tenant strong,
    .tenant-subscription-tenant small,
    .tenant-subscription-plan strong,
    .tenant-subscription-plan small {
        display: block;
    }

    .tenant-subscription-tenant strong,
    .tenant-subscription-plan strong {
        color: #0f172a;
        font-size: 11px;
        font-weight: 800;
    }

    .tenant-subscription-tenant small,
    .tenant-subscription-plan small {
        margin-top: 2px;
        color: #94a3b8;
        font-size: 9px;
    }

    .tenant-subscription-price {
        color: #0f172a;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .tenant-subscription-limits {
        display: grid;
        gap: 5px;
        min-width: 150px;
    }

    .tenant-subscription-limits span {
        display: flex;
        align-items: center;
        gap: 6px;
        color: #64748b;
        font-size: 9px;
    }

    .tenant-subscription-limits strong {
        margin-left: auto;
        color: #0f172a;
        font-size: 9px;
    }

    .tenant-subscription-action-group {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
    }

    .tenant-subscription-action-group .btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        min-height: 32px;
        border-radius: 8px;
        font-size: 9px;
        font-weight: 800;
    }

    .tenant-subscription-empty {
        padding: 50px 20px !important;
        text-align: center;
    }

    .tenant-subscription-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 62px;
        height: 62px;
        margin: 0 auto 14px;
        border-radius: 17px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 25px;
    }

    .tenant-subscription-empty h3 {
        margin: 0 0 5px;
        color: #0f172a;
        font-size: 15px;
        font-weight: 800;
    }

    .tenant-subscription-empty p {
        margin: 0;
        color: #94a3b8;
        font-size: 11px;
    }

    @media (max-width: 1199.98px) {
        .tenant-subscription-hero-content {
            align-items: stretch;
            flex-direction: column;
        }

        .tenant-subscription-hero-stats {
            width: 100%;
            min-width: 0;
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }

    @media (max-width: 767.98px) {
        .tenant-subscription-hero {
            padding: 22px;
        }

        .tenant-subscription-title {
            font-size: 24px;
        }

        .tenant-subscription-hero-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .tenant-subscription-add-btn {
            width: 100%;
        }

        .tenant-subscription-list-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .tenant-subscription-filter-card .content-card-body,
        .tenant-subscription-list-card .content-card-body {
            padding: 16px;
        }
    }

    @media (max-width: 480px) {
        .tenant-subscription-hero-stats {
            grid-template-columns: 1fr;
        }
    }
</style>

@endsection