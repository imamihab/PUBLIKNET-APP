@extends('layouts.app')

@section('title', 'Subscription Plans')

@section('content')

<div class="subscription-plan-page">

    <section class="subscription-plan-hero">

        <div class="subscription-plan-hero-content">

            <div>

                <div class="subscription-plan-badge">
                    <i class="bi bi-box-seam"></i>
                    Platform Management
                </div>

                <h1 class="subscription-plan-title">
                    Subscription Plans
                </h1>

                <p class="subscription-plan-subtitle">
                    Kelola paket, harga, billing cycle, limit,
                    fitur unggulan, dan status subscription tenant.
                </p>

            </div>

            <div class="subscription-plan-hero-stats">

                <div class="subscription-plan-hero-stat">

                    <div class="subscription-plan-hero-stat-icon">
                        <i class="bi bi-boxes"></i>
                    </div>

                    <div>
                        <span>Total Plans</span>
                        <strong>{{ $totalPlans }}</strong>
                    </div>

                </div>

                <div class="subscription-plan-hero-stat">

                    <div class="subscription-plan-hero-stat-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>

                    <div>
                        <span>Active Plans</span>
                        <strong>{{ $activePlans }}</strong>
                    </div>

                </div>

                <div class="subscription-plan-hero-stat">

                    <div class="subscription-plan-hero-stat-icon">
                        <i class="bi bi-slash-circle"></i>
                    </div>

                    <div>
                        <span>Inactive Plans</span>
                        <strong>{{ $inactivePlans }}</strong>
                    </div>

                </div>

                <div class="subscription-plan-hero-stat">

                    <div class="subscription-plan-hero-stat-icon">
                        <i class="bi bi-buildings"></i>
                    </div>

                    <div>
                        <span>Total Subscriptions</span>
                        <strong>
                            {{ $plans->getCollection()->sum('subscriptions_count') }}
                        </strong>
                    </div>

                </div>

            </div>

        </div>

        <div class="subscription-plan-hero-actions">

            <a
                href="{{ route('platform.subscription-plans.create') }}"
                class="subscription-plan-add-btn"
            >
                <i class="bi bi-plus-circle"></i>
                Add Plan
            </a>

        </div>

    </section>

    <section class="content-card subscription-filter-card mb-4">

        <div class="content-card-header">
            Filter Plan
        </div>

        <div class="content-card-body">

            <form
                method="GET"
                action="{{ route('platform.subscription-plans.index') }}"
            >

                <div class="row g-3">

                    <div class="col-lg-5">

                        <label class="form-label">
                            Search
                        </label>

                        <div class="input-group subscription-filter-input">

                            <span class="input-group-text">
                                <i class="bi bi-search"></i>
                            </span>

                            <input
                                type="text"
                                name="search"
                                class="form-control"
                                value="{{ request('search') }}"
                                placeholder="Nama, kode, atau deskripsi"
                            >

                        </div>

                    </div>

                    <div class="col-lg-3">

                        <label class="form-label">
                            Billing Cycle
                        </label>

                        <select
                            name="billing_cycle"
                            class="form-select"
                        >

                            <option value="">
                                Semua Siklus
                            </option>

                            @foreach([
                                'MONTHLY',
                                'QUARTERLY',
                                'SEMIANNUAL',
                                'YEARLY',
                            ] as $cycle)

                                <option
                                    value="{{ $cycle }}"
                                    @selected(request('billing_cycle') === $cycle)
                                >
                                    {{ $cycle }}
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
                                Semua
                            </option>

                            <option
                                value="ACTIVE"
                                @selected(request('status') === 'ACTIVE')
                            >
                                ACTIVE
                            </option>

                            <option
                                value="INACTIVE"
                                @selected(request('status') === 'INACTIVE')
                            >
                                INACTIVE
                            </option>

                        </select>

                    </div>

                    <div class="col-lg-2 d-flex align-items-end gap-2">

                        <button
                            type="submit"
                            class="subscription-filter-btn"
                        >
                            <i class="bi bi-funnel"></i>
                            Filter
                        </button>

                        <a
                            href="{{ route('platform.subscription-plans.index') }}"
                            class="subscription-reset-btn"
                            title="Reset filter"
                        >
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>

                    </div>

                </div>

            </form>

        </div>

    </section>

    <section class="content-card subscription-list-card">

        <div class="content-card-header subscription-list-header">

            <div class="subscription-list-heading">

                <div class="subscription-list-icon">
                    <i class="bi bi-grid-3x3-gap"></i>
                </div>

                <div>
                    <strong>Plan List</strong>
                    <small>
                        Daftar paket subscription dan kapasitas tenant.
                    </small>
                </div>

            </div>

            <span class="subscription-list-count">
                {{ $plans->total() }} Plan
            </span>

        </div>

        <div class="content-card-body">

            <div class="table-responsive">

                <table class="table subscription-plan-table mb-0">

                    <thead>

                        <tr>
                            <th>Plan</th>
                            <th>Price</th>
                            <th>Cycle</th>
                            <th>Limits</th>
                            <th>Tenants</th>
                            <th>Status</th>
                            <th width="280">Action</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($plans as $plan)

                            <tr>

                                <td>

                                    <div class="subscription-plan-info">

                                        <span class="subscription-plan-avatar">
                                            <i class="bi bi-box-seam"></i>
                                        </span>

                                        <div>

                                            <div class="subscription-plan-name">

                                                <strong>
                                                    {{ $plan->name }}
                                                </strong>

                                                @if($plan->is_featured)

                                                    <span class="subscription-featured-badge">
                                                        <i class="bi bi-star-fill"></i>
                                                        FEATURED
                                                    </span>

                                                @endif

                                            </div>

                                            <small>
                                                {{ $plan->code }}
                                            </small>

                                        </div>

                                    </div>

                                </td>

                                <td>

                                    <div class="subscription-price">
                                        Rp {{ number_format($plan->price, 0, ',', '.') }}
                                    </div>

                                </td>

                                <td>

                                    <span class="subscription-cycle-badge">
                                        {{ $plan->billing_cycle }}
                                    </span>

                                    <small class="subscription-cycle-duration">
                                        {{ $plan->duration_months }} bulan
                                    </small>

                                </td>

                                <td>

                                    <div class="subscription-limit-list">

                                        <span>
                                            <i class="bi bi-people"></i>
                                            Customer:
                                            <strong>
                                                {{ $plan->max_customers ?? 'Unlimited' }}
                                            </strong>
                                        </span>

                                        <span>
                                            <i class="bi bi-person-gear"></i>
                                            User:
                                            <strong>
                                                {{ $plan->max_users ?? 'Unlimited' }}
                                            </strong>
                                        </span>

                                    </div>

                                </td>

                                <td>

                                    <span class="subscription-tenant-count">
                                        <i class="bi bi-buildings"></i>
                                        {{ $plan->subscriptions_count }}
                                    </span>

                                </td>

                                <td>

                                    @if($plan->status === 'ACTIVE')

                                        <span class="subscription-status active">
                                            ACTIVE
                                        </span>

                                    @else

                                        <span class="subscription-status inactive">
                                            INACTIVE
                                        </span>

                                    @endif

                                </td>

                                <td>

                                    <div class="subscription-action-group">

                                        <a
                                            href="{{ route('platform.subscription-plans.edit', $plan) }}"
                                            class="btn btn-sm btn-primary"
                                        >
                                            <i class="bi bi-pencil-square"></i>
                                            Edit
                                        </a>

                                        <form
                                            method="POST"
                                            action="{{ route('platform.subscription-plans.toggle-status', $plan) }}"
                                        >

                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="btn btn-sm {{
                                                    $plan->status === 'ACTIVE'
                                                        ? 'btn-warning'
                                                        : 'btn-success'
                                                }}"
                                            >
                                                <i class="bi bi-power"></i>

                                                {{
                                                    $plan->status === 'ACTIVE'
                                                        ? 'Disable'
                                                        : 'Enable'
                                                }}

                                            </button>

                                        </form>

                                        <form
                                            method="POST"
                                            action="{{ route('platform.subscription-plans.destroy', $plan) }}"
                                        >

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-danger"
                                                onclick="return confirm('Hapus paket {{ addslashes($plan->name) }}?')"
                                            >
                                                <i class="bi bi-trash"></i>
                                                Delete
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="7"
                                    class="subscription-empty-state"
                                >

                                    <div class="subscription-empty-icon">
                                        <i class="bi bi-box-seam"></i>
                                    </div>

                                    <h3>
                                        Subscription plan belum tersedia
                                    </h3>

                                    <p>
                                        Tambahkan paket pertama untuk mulai
                                        mengatur subscription tenant.
                                    </p>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3">
                {{ $plans->links() }}
            </div>

        </div>

    </section>

</div>

<style>
    .subscription-plan-page {
        padding-bottom: 28px;
    }

    .subscription-plan-hero {
        position: relative;
        overflow: hidden;
        margin-bottom: 22px;
        padding: 28px;
        border-radius: 22px;
        background:
            linear-gradient(
                135deg,
                #172554 0%,
                #1e3a8a 50%,
                #2563eb 100%
            );
        color: #ffffff;
        box-shadow:
            0 18px 40px rgba(37, 99, 235, .22);
    }

    .subscription-plan-hero::before,
    .subscription-plan-hero::after {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, .08);
        content: "";
    }

    .subscription-plan-hero::before {
        top: -100px;
        right: 170px;
        width: 250px;
        height: 250px;
    }

    .subscription-plan-hero::after {
        right: -70px;
        bottom: -150px;
        width: 330px;
        height: 330px;
    }

    .subscription-plan-hero-content {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .subscription-plan-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 11px;
        padding: 6px 10px;
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 999px;
        background: rgba(255, 255, 255, .10);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .05em;
        text-transform: uppercase;
    }

    .subscription-plan-title {
        margin: 0 0 7px;
        color: #ffffff;
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .subscription-plan-subtitle {
        max-width: 650px;
        margin: 0;
        color: rgba(255, 255, 255, .76);
        font-size: 13px;
        line-height: 1.7;
    }

    .subscription-plan-hero-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(125px, 1fr));
        gap: 9px;
        min-width: 620px;
    }

    .subscription-plan-hero-stat {
        display: flex;
        align-items: center;
        gap: 9px;
        min-height: 78px;
        padding: 12px 13px;
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 15px;
        background: rgba(255, 255, 255, .12);
        backdrop-filter: blur(10px);
    }

    .subscription-plan-hero-stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        min-width: 34px;
        height: 34px;
        border-radius: 10px;
        background: rgba(255, 255, 255, .14);
        font-size: 14px;
    }

    .subscription-plan-hero-stat span {
        display: block;
        margin-bottom: 3px;
        color: rgba(255, 255, 255, .70);
        font-size: 8px;
        font-weight: 700;
    }

    .subscription-plan-hero-stat strong {
        display: block;
        color: #ffffff;
        font-size: 18px;
        font-weight: 800;
        line-height: 1;
    }

    .subscription-plan-hero-actions {
        position: relative;
        z-index: 2;
        display: flex;
        margin-top: 20px;
        padding-top: 18px;
        border-top: 1px solid rgba(255, 255, 255, .13);
    }

    .subscription-plan-add-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 0 16px;
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 11px;
        background: rgba(255, 255, 255, .14);
        color: #ffffff;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
    }

    .subscription-plan-add-btn:hover {
        border-color: #ffffff;
        background: #ffffff;
        color: #1d4ed8;
    }

    .subscription-filter-card,
    .subscription-list-card {
        overflow: hidden;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, .05);
    }

    .subscription-filter-card .content-card-header,
    .subscription-list-header {
        padding: 17px 20px;
        background: linear-gradient(135deg, #f8fafc, #ffffff);
    }

    .subscription-filter-card .content-card-body,
    .subscription-list-card .content-card-body {
        padding: 20px;
    }

    .subscription-filter-card .form-label {
        margin-bottom: 7px;
        color: #334155;
        font-size: 10px;
        font-weight: 800;
    }

    .subscription-filter-card .form-control,
    .subscription-filter-card .form-select {
        min-height: 44px;
        border-radius: 11px;
        background: #f8fafc;
        font-size: 11px;
    }

    .subscription-filter-input .input-group-text {
        border-radius: 11px 0 0 11px;
        background: #eff6ff;
        color: #2563eb;
    }

    .subscription-filter-input .form-control {
        border-left: 0;
        border-radius: 0 11px 11px 0;
    }

    .subscription-filter-btn,
    .subscription-reset-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 44px;
        border-radius: 11px;
        font-size: 10px;
        font-weight: 800;
    }

    .subscription-filter-btn {
        flex: 1;
        gap: 7px;
        border: 0;
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #ffffff;
    }

    .subscription-reset-btn {
        width: 44px;
        border: 1px solid #dbe3ee;
        background: #ffffff;
        color: #64748b;
        text-decoration: none;
    }

    .subscription-list-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
    }

    .subscription-list-heading {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .subscription-list-icon {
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

    .subscription-list-heading strong,
    .subscription-list-heading small {
        display: block;
    }

    .subscription-list-heading strong {
        color: #0f172a;
        font-size: 14px;
        font-weight: 800;
    }

    .subscription-list-heading small {
        margin-top: 2px;
        color: #94a3b8;
        font-size: 10px;
    }

    .subscription-list-count {
        display: inline-flex;
        align-items: center;
        padding: 7px 10px;
        border-radius: 999px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 10px;
        font-weight: 800;
    }

    .subscription-plan-table thead th {
        padding: 12px 13px;
        background: #f8fafc;
        color: #64748b;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .05em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .subscription-plan-table tbody td {
        padding: 13px;
        border-color: #eef2f7;
        color: #334155;
        font-size: 11px;
        vertical-align: middle;
    }

    .subscription-plan-table tbody tr:hover {
        background: #fbfdff;
    }

    .subscription-plan-info {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 210px;
    }

    .subscription-plan-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        min-width: 36px;
        height: 36px;
        border-radius: 11px;
        background: linear-gradient(135deg, #2563eb, #7c3aed);
        color: #ffffff;
        font-size: 14px;
    }

    .subscription-plan-name {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
    }

    .subscription-plan-info strong,
    .subscription-plan-info small {
        display: block;
    }

    .subscription-plan-info strong {
        color: #0f172a;
        font-size: 11px;
        font-weight: 800;
    }

    .subscription-plan-info small {
        margin-top: 2px;
        color: #94a3b8;
        font-size: 9px;
    }

    .subscription-featured-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 6px;
        border-radius: 999px;
        background: #fef3c7;
        color: #b45309;
        font-size: 7px;
        font-weight: 800;
    }

    .subscription-price {
        color: #0f172a;
        font-size: 12px;
        font-weight: 800;
        white-space: nowrap;
    }

    .subscription-cycle-badge {
        display: inline-flex;
        padding: 6px 8px;
        border-radius: 8px;
        background: #ede9fe;
        color: #7c3aed;
        font-size: 8px;
        font-weight: 800;
    }

    .subscription-cycle-duration {
        display: block;
        margin-top: 4px;
        color: #94a3b8;
        font-size: 9px;
    }

    .subscription-limit-list {
        display: grid;
        gap: 5px;
        min-width: 150px;
    }

    .subscription-limit-list span {
        display: flex;
        align-items: center;
        gap: 6px;
        color: #64748b;
        font-size: 9px;
    }

    .subscription-limit-list strong {
        margin-left: auto;
        color: #0f172a;
        font-size: 9px;
    }

    .subscription-tenant-count {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 9px;
        border-radius: 9px;
        background: #dbeafe;
        color: #1d4ed8;
        font-size: 9px;
        font-weight: 800;
    }

    .subscription-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 9px;
        border-radius: 999px;
        font-size: 8px;
        font-weight: 800;
    }

    .subscription-status::before {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
        content: "";
    }

    .subscription-status.active {
        background: #dcfce7;
        color: #15803d;
    }

    .subscription-status.inactive {
        background: #e2e8f0;
        color: #64748b;
    }

    .subscription-action-group {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
    }

    .subscription-action-group .btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        min-height: 32px;
        border-radius: 8px;
        font-size: 9px;
        font-weight: 800;
    }

    .subscription-empty-state {
        padding: 50px 20px !important;
        text-align: center;
    }

    .subscription-empty-icon {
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

    .subscription-empty-state h3 {
        margin: 0 0 5px;
        color: #0f172a;
        font-size: 15px;
        font-weight: 800;
    }

    .subscription-empty-state p {
        margin: 0;
        color: #94a3b8;
        font-size: 11px;
    }

    @media (max-width: 1199.98px) {
        .subscription-plan-hero-content {
            align-items: stretch;
            flex-direction: column;
        }

        .subscription-plan-hero-stats {
            width: 100%;
            min-width: 0;
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }

    @media (max-width: 767.98px) {
        .subscription-plan-hero {
            padding: 22px;
        }

        .subscription-plan-title {
            font-size: 24px;
        }

        .subscription-plan-hero-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .subscription-plan-add-btn {
            width: 100%;
        }

        .subscription-list-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .subscription-filter-card .content-card-body,
        .subscription-list-card .content-card-body {
            padding: 16px;
        }
    }

    @media (max-width: 480px) {
        .subscription-plan-hero-stats {
            grid-template-columns: 1fr;
        }
    }
</style>

@endsection