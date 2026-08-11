@extends('layouts.app')

@section('title', 'Edit Tenant Subscription')

@push('styles')

<style>

    .subscription-edit-hero {
        position: relative;
        overflow: hidden;
        margin-bottom: 20px;
        padding: 28px;
        border-radius: 22px;
        background:
            linear-gradient(
                135deg,
                #172554 0%,
                #1e3a8a 52%,
                #2563eb 100%
            );
        color: #ffffff;
        box-shadow: 0 18px 40px rgba(37, 99, 235, .22);
    }

    .subscription-edit-hero::before,
    .subscription-edit-hero::after {
        position: absolute;
        border-radius: 50%;
        background: rgba(255,255,255,.08);
        content: "";
    }

    .subscription-edit-hero::before {
        top: -100px;
        right: 150px;
        width: 240px;
        height: 240px;
    }

    .subscription-edit-hero::after {
        right: -65px;
        bottom: -145px;
        width: 320px;
        height: 320px;
    }

    .subscription-edit-hero-content {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .subscription-edit-badge {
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

    .subscription-edit-title {
        margin: 0 0 7px;
        color: #ffffff;
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .subscription-edit-subtitle {
        max-width: 680px;
        margin: 0;
        color: rgba(255,255,255,.76);
        font-size: 13px;
        line-height: 1.7;
    }

    .subscription-edit-summary {
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 310px;
        padding: 16px 18px;
        border: 1px solid rgba(255,255,255,.18);
        border-radius: 17px;
        background: rgba(255,255,255,.12);
        backdrop-filter: blur(10px);
    }

    .subscription-edit-summary-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        min-width: 48px;
        height: 48px;
        border-radius: 14px;
        background: rgba(255,255,255,.16);
        font-size: 18px;
    }

    .subscription-edit-summary span,
    .subscription-edit-summary small {
        display: block;
        color: rgba(255,255,255,.70);
        font-size: 9px;
    }

    .subscription-edit-summary strong {
        display: block;
        max-width: 220px;
        margin: 3px 0;
        overflow: hidden;
        color: #ffffff;
        font-size: 13px;
        font-weight: 800;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .subscription-edit-hero-actions {
        position: relative;
        z-index: 2;
        display: flex;
        margin-top: 20px;
        padding-top: 18px;
        border-top: 1px solid rgba(255,255,255,.13);
    }

    .subscription-edit-back-btn {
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

    .subscription-edit-back-btn:hover {
        border-color: #ffffff;
        background: #ffffff;
        color: #1d4ed8;
    }

    .subscription-form-card {
        overflow: hidden;
        border: 1px solid #e7edf5;
        border-radius: 18px;
        background: #ffffff;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
    }

    .subscription-form-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 18px 22px;
        border-bottom: 1px solid #eef2f7;
        background: #ffffff;
    }

    .subscription-form-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 18px;
    }

    .subscription-form-title {
        margin: 0;
        color: #0f172a;
        font-size: 16px;
        font-weight: 700;
    }

    .subscription-form-subtitle {
        margin: 2px 0 0;
        color: #64748b;
        font-size: 12px;
    }

    .subscription-form-body {
        padding: 22px;
    }

    .field-label {
        margin-bottom: 7px;
        color: #334155;
        font-size: 13px;
        font-weight: 600;
    }

    .field-hint {
        display: block;
        margin-top: 6px;
        color: #64748b;
        font-size: 12px;
    }

    .readonly-info-card {
        height: 100%;
        padding: 15px;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #f8fafc;
    }

    .plan-preview-panel {
        padding: 18px;
        border: 1px solid #bfdbfe;
        border-radius: 16px;
        background: #f8fbff;
    }

    .plan-preview-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
    }

    .plan-preview-card {
        padding: 14px;
        border: 1px solid #dbeafe;
        border-radius: 14px;
        background: #ffffff;
    }

    .plan-preview-label {
        margin-bottom: 5px;
        color: #64748b;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .04em;
    }

    .plan-preview-value {
        color: #0f172a;
        font-size: 15px;
        font-weight: 700;
    }

    .switch-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 15px 16px;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #f8fafc;
        height: 100%;
    }

    .switch-card .form-check {
        margin: 0;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 24px;
        padding-top: 20px;
        border-top: 1px solid #eef2f7;
    }

    .subscription-form-card,
    .subscription-guide-card {
        height: 100%;
        border: 1px solid #e6ebf2;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0 10px 30px rgba(15,23,42,.06);
    }

    .subscription-form-header {
        background: linear-gradient(135deg, #f8fafc, #ffffff);
    }

    .subscription-form-body .form-select,
    .subscription-form-body .form-control {
        min-height: 46px;
        border-radius: 12px;
        background: #f8fafc;
        font-size: 12px;
    }

    .subscription-form-body .form-control:focus,
    .subscription-form-body .form-select:focus {
        border-color: #93c5fd;
        background: #ffffff;
        box-shadow: 0 0 0 .2rem rgba(37,99,235,.10);
    }

    .subscription-guide-card {
        padding: 22px;
    }

    .subscription-guide-profile {
        padding: 18px;
        border-radius: 16px;
        background: linear-gradient(135deg, #f8fafc, #eff6ff);
        text-align: center;
    }

    .subscription-guide-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 60px;
        height: 60px;
        margin: 0 auto 12px;
        border-radius: 16px;
        background: linear-gradient(135deg, #2563eb, #7c3aed);
        color: #ffffff;
        font-size: 22px;
        box-shadow: 0 10px 22px rgba(37,99,235,.18);
    }

    .subscription-guide-profile h2 {
        margin: 0 0 4px;
        color: #0f172a;
        font-size: 15px;
        font-weight: 800;
    }

    .subscription-guide-profile p {
        margin: 0;
        color: #64748b;
        font-size: 10px;
        line-height: 1.6;
    }

    .subscription-guide-list {
        margin-top: 18px;
    }

    .subscription-guide-row {
        display: grid;
        grid-template-columns: 32% minmax(0,1fr);
        gap: 10px;
        padding: 11px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .subscription-guide-row:last-child {
        border-bottom: 0;
    }

    .subscription-guide-row span {
        color: #94a3b8;
        font-size: 9px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .subscription-guide-row strong {
        overflow: hidden;
        color: #0f172a;
        font-size: 10px;
        text-align: right;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .subscription-guide-note {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        margin-top: 18px;
        padding: 13px;
        border-radius: 13px;
        font-size: 9px;
        line-height: 1.6;
    }

    .subscription-guide-note.warning {
        border: 1px solid #fde68a;
        background: #fffbeb;
        color: #b45309;
    }

    .subscription-form-save-btn,
    .subscription-form-cancel-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 42px;
        padding: 0 16px;
        border-radius: 11px;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
    }

    .subscription-form-save-btn {
        border: 0;
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #ffffff;
        box-shadow: 0 10px 22px rgba(37,99,235,.20);
    }

    .subscription-form-cancel-btn {
        border: 1px solid #dbe3ee;
        background: #ffffff;
        color: #64748b;
    }

    @media (max-width: 991.98px) {
        .subscription-edit-hero-content {
            align-items: stretch;
            flex-direction: column;
        }

        .subscription-edit-summary {
            width: 100%;
            min-width: 0;
        }

        .plan-preview-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 575.98px) {
        .plan-preview-grid {
            grid-template-columns: 1fr;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .form-actions .btn,
        .subscription-form-save-btn,
        .subscription-form-cancel-btn,
        .subscription-edit-back-btn {
            width: 100%;
        }
    }

</style>

@endpush

@section('content')

@php
    $currentPlan =
        $plans->firstWhere(
            'id',
            (int) old(
                'subscription_plan_id',
                $tenantSubscription->subscription_plan_id
            )
        );
@endphp

<section class="subscription-edit-hero">

    <div class="subscription-edit-hero-content">

        <div>

            <div class="subscription-edit-badge">
                <i class="bi bi-pencil-square"></i>
                Platform Management
            </div>

            <h1 class="subscription-edit-title">
                Edit Tenant Subscription
            </h1>

            <p class="subscription-edit-subtitle">
                Perbarui paket, periode aktif, status,
                sinkronisasi limit, dan konfigurasi renewal tenant.
            </p>

        </div>

        <div class="subscription-edit-summary">

            <div class="subscription-edit-summary-icon">
                <i class="bi bi-arrow-repeat"></i>
            </div>

            <div>
                <span>Current Subscription</span>
                <strong>
                    {{ $tenantSubscription->account?->name }}
                </strong>
                <small>
                    {{ $tenantSubscription->status }}
                    ·
                    {{ $tenantSubscription->plan?->name }}
                </small>
            </div>

        </div>

    </div>

    <div class="subscription-edit-hero-actions">

        <a
            href="{{
                route(
                    'platform.tenant-subscriptions.show',
                    $tenantSubscription
                )
            }}"
            class="subscription-edit-back-btn"
        >
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>

    </div>

</section>

@if($errors->any())

    <div class="alert alert-danger alert-dismissible fade show">

        <div class="fw-semibold mb-1">
            Data belum dapat disimpan
        </div>

        <ul class="mb-0 ps-3">

            @foreach($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert"
        ></button>

    </div>

@endif

<div class="row g-4">

    <div class="col-xl-8">

        <div class="subscription-form-card">

            <div class="subscription-form-header">

        <div class="subscription-form-icon">
            <i class="bi bi-pencil-square"></i>
        </div>

        <div>

            <h5 class="subscription-form-title">
                Subscription Information
            </h5>

            <p class="subscription-form-subtitle">
                Perubahan pada halaman ini memengaruhi akses dan masa aktif tenant.
            </p>

        </div>

    </div>

    <div class="subscription-form-body">

        <form
            method="POST"
            action="{{
                route(
                    'platform.tenant-subscriptions.update',
                    $tenantSubscription
                )
            }}"
        >

            @csrf
            @method('PUT')

            <div class="row g-3">

                <div class="col-md-6">

                    <div class="readonly-info-card">

                        <label class="field-label">
                            Tenant
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            value="{{
                                $tenantSubscription->account?->name
                            }} ({{
                                $tenantSubscription->account?->code
                            }})"
                            readonly
                        >

                        <small class="field-hint">
                            Tenant tidak dapat diubah dari halaman edit subscription.
                        </small>

                    </div>

                </div>

                <div class="col-md-6">

                    <label class="field-label">
                        Subscription Plan
                    </label>

                    <select
                        name="subscription_plan_id"
                        id="subscription-plan"
                        class="form-select @error('subscription_plan_id') is-invalid @enderror"
                        required
                    >

                        @foreach($plans as $plan)

                            <option
                                value="{{ $plan->id }}"
                                data-name="{{ $plan->name }}"
                                data-code="{{ $plan->code }}"
                                data-price="{{ $plan->price }}"
                                data-duration="{{ $plan->duration_months }}"
                                data-max-customers="{{ $plan->max_customers }}"
                                data-max-users="{{ $plan->max_users }}"
                                @selected(
                                    (string) old(
                                        'subscription_plan_id',
                                        $tenantSubscription->subscription_plan_id
                                    )
                                    ===
                                    (string) $plan->id
                                )
                            >
                                {{ $plan->name }}
                                -
                                Rp {{ number_format($plan->price, 0, ',', '.') }}
                            </option>

                        @endforeach

                    </select>

                    @error('subscription_plan_id')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                    <small class="field-hint">
                        Pilih paket baru bila subscription perlu dipindahkan.
                    </small>

                </div>

                <div class="col-12">

                    <div
                        id="plan-preview"
                        class="plan-preview-panel"
                    >

                        <div class="d-flex align-items-center gap-2 mb-3">

                            <i class="bi bi-eye text-primary"></i>

                            <div class="fw-semibold">
                                Selected Plan Preview
                            </div>

                        </div>

                        <div class="plan-preview-grid">

                            <div class="plan-preview-card">

                                <div class="plan-preview-label">
                                    Harga
                                </div>

                                <div
                                    class="plan-preview-value"
                                    id="preview-price"
                                >
                                    Rp {{ number_format(
                                        $currentPlan?->price ?? 0,
                                        0,
                                        ',',
                                        '.'
                                    ) }}
                                </div>

                            </div>

                            <div class="plan-preview-card">

                                <div class="plan-preview-label">
                                    Durasi
                                </div>

                                <div
                                    class="plan-preview-value"
                                    id="preview-duration"
                                >
                                    {{ $currentPlan?->duration_months ?? '-' }} bulan
                                </div>

                            </div>

                            <div class="plan-preview-card">

                                <div class="plan-preview-label">
                                    Max Customers
                                </div>

                                <div
                                    class="plan-preview-value"
                                    id="preview-customers"
                                >
                                    {{ $currentPlan?->max_customers ?? 'Unlimited' }}
                                </div>

                            </div>

                            <div class="plan-preview-card">

                                <div class="plan-preview-label">
                                    Max Users
                                </div>

                                <div
                                    class="plan-preview-value"
                                    id="preview-users"
                                >
                                    {{ $currentPlan?->max_users ?? 'Unlimited' }}
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <label class="field-label">
                        Status
                    </label>

                    <select
                        name="status"
                        class="form-select @error('status') is-invalid @enderror"
                        required
                    >

                        @foreach([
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
                                    old(
                                        'status',
                                        $tenantSubscription->status
                                    )
                                    ===
                                    $status
                                )
                            >
                                {{ $status }}
                            </option>

                        @endforeach

                    </select>

                    @error('status')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <div class="col-md-4">

                    <label class="field-label">
                        Started At
                    </label>

                    <input
                        type="date"
                        name="started_at"
                        class="form-control @error('started_at') is-invalid @enderror"
                        value="{{
                            old(
                                'started_at',
                                $tenantSubscription
                                    ->started_at
                                    ?->format('Y-m-d')
                            )
                        }}"
                        required
                    >

                    @error('started_at')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                    <small class="field-hint">
                        Tanggal aktivasi pertama subscription.
                    </small>

                </div>

                <div class="col-md-4">

                    <label class="field-label">
                        Expires At
                    </label>

                    <input
                        type="date"
                        name="expires_at"
                        class="form-control @error('expires_at') is-invalid @enderror"
                        value="{{
                            old(
                                'expires_at',
                                $tenantSubscription
                                    ->expires_at
                                    ?->format('Y-m-d')
                            )
                        }}"
                        required
                    >

                    @error('expires_at')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                    <small class="field-hint">
                        Batas masa aktif subscription saat ini.
                    </small>

                </div>

                <div class="col-md-6">

                    <label class="field-label">
                        Trial Ends At
                    </label>

                    <input
                        type="date"
                        name="trial_ends_at"
                        class="form-control @error('trial_ends_at') is-invalid @enderror"
                        value="{{
                            old(
                                'trial_ends_at',
                                $tenantSubscription
                                    ->trial_ends_at
                                    ?->format('Y-m-d')
                            )
                        }}"
                    >

                    @error('trial_ends_at')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <div class="col-md-6">

                    <div class="readonly-info-card">

                        <label class="field-label">
                            Current Price
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            value="Rp {{ number_format(
                                $tenantSubscription->price,
                                0,
                                ',',
                                '.'
                            ) }}"
                            readonly
                        >

                        <small class="field-hint">
                            Centang sinkronisasi untuk mengikuti harga plan terbaru.
                        </small>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="readonly-info-card">

                        <label class="field-label">
                            Current Max Customers
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            value="{{
                                $tenantSubscription->max_customers
                                ?? 'Unlimited'
                            }}"
                            readonly
                        >

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="readonly-info-card">

                        <label class="field-label">
                            Current Max Users
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            value="{{
                                $tenantSubscription->max_users
                                ?? 'Unlimited'
                            }}"
                            readonly
                        >

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="switch-card">

                        <div>

                            <div class="fw-semibold text-dark">
                                Sync Plan Values
                            </div>

                            <div class="small text-muted">
                                Sinkronkan harga dan limit dari plan.
                            </div>

                        </div>

                        <div class="form-check form-switch">

                            <input
                                type="checkbox"
                                name="sync_plan_values"
                                value="1"
                                class="form-check-input"
                                id="sync-plan-values"
                                @checked(
                                    old('sync_plan_values')
                                )
                            >

                            <label
                                class="form-check-label"
                                for="sync-plan-values"
                            >
                                Aktif
                            </label>

                        </div>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="switch-card">

                        <div>

                            <div class="fw-semibold text-dark">
                                Auto Renew
                            </div>

                            <div class="small text-muted">
                                Buat invoice renewal otomatis sesuai siklus.
                            </div>

                        </div>

                        <div class="form-check form-switch">

                            <input
                                type="checkbox"
                                name="auto_renew"
                                value="1"
                                class="form-check-input"
                                id="auto-renew"
                                @checked(
                                    old(
                                        'auto_renew',
                                        $tenantSubscription->auto_renew
                                    )
                                )
                            >

                            <label
                                class="form-check-label"
                                for="auto-renew"
                            >
                                Aktif
                            </label>

                        </div>

                    </div>

                </div>

                <div class="col-12">

                    <label class="field-label">
                        Notes
                    </label>

                    <textarea
                        name="notes"
                        class="form-control @error('notes') is-invalid @enderror"
                        rows="4"
                        placeholder="Tambahkan catatan internal subscription..."
                    >{{ old(
                        'notes',
                        $tenantSubscription->notes
                    ) }}</textarea>

                    @error('notes')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

            </div>

            <div class="form-actions">

                <a
                    href="{{
                        route(
                            'platform.tenant-subscriptions.show',
                            $tenantSubscription
                        )
                    }}"
                    class="subscription-form-cancel-btn"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="subscription-form-save-btn"
                >
                    <i class="bi bi-save"></i>
                    Save Changes
                </button>

            </div>

        </form>

            </div>

        </div>

    </div>

    <div class="col-xl-4">

        <aside class="subscription-guide-card">

            <div class="subscription-guide-profile">

                <div class="subscription-guide-icon">
                    <i class="bi bi-building-check"></i>
                </div>

                <h2>Subscription Overview</h2>

                <p>
                    Ringkasan subscription tenant yang sedang diperbarui.
                </p>

            </div>

            <div class="subscription-guide-list">

                <div class="subscription-guide-row">
                    <span>Tenant</span>
                    <strong>
                        {{ $tenantSubscription->account?->name }}
                    </strong>
                </div>

                <div class="subscription-guide-row">
                    <span>Plan</span>
                    <strong>
                        {{ $tenantSubscription->plan?->name }}
                    </strong>
                </div>

                <div class="subscription-guide-row">
                    <span>Status</span>
                    <strong>
                        {{ $tenantSubscription->status }}
                    </strong>
                </div>

                <div class="subscription-guide-row">
                    <span>Price</span>
                    <strong>
                        Rp {{ number_format(
                            $tenantSubscription->price,
                            0,
                            ',',
                            '.'
                        ) }}
                    </strong>
                </div>

                <div class="subscription-guide-row">
                    <span>Expires</span>
                    <strong>
                        {{
                            $tenantSubscription
                                ->expires_at
                                ?->format('d M Y')
                            ?? '-'
                        }}
                    </strong>
                </div>

            </div>

            <div class="subscription-guide-note warning">

                <i class="bi bi-exclamation-triangle-fill"></i>

                <div>
                    Mengubah status, tanggal aktif, atau sinkronisasi plan
                    dapat memengaruhi akses tenant dan proses billing berikutnya.
                </div>

            </div>

        </aside>

    </div>

</div>

@endsection

@push('scripts')

<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {

        const planSelect =
            document.getElementById(
                'subscription-plan'
            );

        const price =
            document.getElementById(
                'preview-price'
            );

        const duration =
            document.getElementById(
                'preview-duration'
            );

        const customers =
            document.getElementById(
                'preview-customers'
            );

        const users =
            document.getElementById(
                'preview-users'
            );

        const updatePreview =
            function () {

                const option =
                    planSelect?.options[
                        planSelect.selectedIndex
                    ];

                if (!option) {
                    return;
                }

                const numericPrice =
                    Number(
                        option.dataset.price
                        || 0
                    );

                if (price) {
                    price.textContent =
                        'Rp '
                        + numericPrice.toLocaleString(
                            'id-ID'
                        );
                }

                if (duration) {
                    duration.textContent =
                        (
                            option.dataset.duration
                            || '-'
                        )
                        + ' bulan';
                }

                if (customers) {
                    customers.textContent =
                        option.dataset.maxCustomers
                        || 'Unlimited';
                }

                if (users) {
                    users.textContent =
                        option.dataset.maxUsers
                        || 'Unlimited';
                }

            };

        planSelect?.addEventListener(
            'change',
            updatePreview
        );

        updatePreview();

    }
);

</script>

@endpush