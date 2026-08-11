@extends('layouts.app')

@section('title', 'Subscription Detail')

@push('styles')
<style>
    .subscription-detail-hero {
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

    .subscription-detail-hero::before,
    .subscription-detail-hero::after {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, .08);
        content: "";
    }

    .subscription-detail-hero::before {
        top: -100px;
        right: 170px;
        width: 250px;
        height: 250px;
    }

    .subscription-detail-hero::after {
        right: -70px;
        bottom: -150px;
        width: 330px;
        height: 330px;
    }

    .subscription-detail-hero-content {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .subscription-detail-badge {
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

    .subscription-detail-title {
        margin: 0 0 7px;
        color: #ffffff;
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .subscription-detail-subtitle {
        max-width: 650px;
        margin: 0;
        color: rgba(255,255,255,.76);
        font-size: 13px;
        line-height: 1.7;
    }

    .subscription-detail-hero-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(140px, 1fr));
        gap: 9px;
        min-width: 700px;
    }

    .subscription-detail-hero-stat {
        display: flex;
        align-items: center;
        gap: 9px;
        min-height: 82px;
        padding: 12px 13px;
        border: 1px solid rgba(255,255,255,.18);
        border-radius: 15px;
        background: rgba(255,255,255,.12);
        backdrop-filter: blur(10px);
    }

    .subscription-detail-hero-stat-icon {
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

    .subscription-detail-hero-stat span {
        display: block;
        margin-bottom: 3px;
        color: rgba(255,255,255,.70);
        font-size: 8px;
        font-weight: 700;
    }

    .subscription-detail-hero-stat strong {
        display: block;
        max-width: 165px;
        overflow: hidden;
        color: #ffffff;
        font-size: 12px;
        font-weight: 800;
        line-height: 1.15;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .subscription-detail-hero-actions {
        position: relative;
        z-index: 2;
        display: flex;
        gap: 10px;
        margin-top: 20px;
        padding-top: 18px;
        border-top: 1px solid rgba(255,255,255,.13);
    }

    .subscription-detail-back-btn,
    .subscription-detail-edit-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 0 16px;
        border-radius: 11px;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
    }

    .subscription-detail-back-btn {
        border: 1px solid rgba(255,255,255,.18);
        background: rgba(255,255,255,.14);
        color: #ffffff;
    }

    .subscription-detail-edit-btn {
        border: 1px solid #ffffff;
        background: #ffffff;
        color: #1d4ed8;
    }

    .subscription-summary-card {
        height: 100%;
        padding: 18px;
        border: 1px solid #edf2f7;
        border-radius: 16px;
        background: #ffffff;
    }

    .subscription-summary-label {
        margin-bottom: 6px;
        color: #64748b;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }

    .subscription-summary-value {
        color: #0f172a;
        font-size: 17px;
        font-weight: 700;
    }

    .feature-item {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 8px 0;
        border-bottom: 1px dashed #eef2f7;
    }

    .feature-item:last-child {
        border-bottom: 0;
    }

    .invoice-number {
        color: #0f172a;
        font-weight: 700;
    }

    .invoice-table tbody tr:hover {
        background: #f8fafc;
    }

    .invoice-detail-link {
        color: #1d4ed8;
        font-weight: 700;
    }

    .invoice-detail-link:hover {
        color: #1e3a8a;
        text-decoration: underline !important;
    }

    .transaction-modal .modal-content {
        border: 0;
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 24px 70px rgba(15, 23, 42, 0.22);
    }

    .transaction-modal .modal-header {
        padding: 22px 26px;
        border-bottom: 1px solid #e2e8f0;
        background: linear-gradient(135deg, #0f172a, #1e3a8a);
        color: #ffffff;
    }

    .transaction-modal .modal-body {
        padding: 26px;
        background: #f8fafc;
    }

    .transaction-modal .modal-footer {
        padding: 16px 26px;
        border-top: 1px solid #e2e8f0;
        background: #ffffff;
    }

    .detail-section {
        margin-bottom: 22px;
        padding: 20px;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        background: #ffffff;
    }

    .detail-section:last-child {
        margin-bottom: 0;
    }

    .detail-section-title {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 18px;
        color: #0f172a;
        font-size: 16px;
        font-weight: 800;
    }

    .detail-label {
        margin-bottom: 5px;
        color: #64748b;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .04em;
        text-transform: uppercase;
    }

    .detail-value {
        color: #0f172a;
        font-size: 14px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .transaction-card {
        margin-bottom: 14px;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
        background: #ffffff;
    }

    .transaction-card:last-child {
        margin-bottom: 0;
    }

    .transaction-card-header {
        padding: 15px 18px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }

    .payload-block {
        max-height: 320px;
        margin: 0;
        padding: 16px;
        overflow: auto;
        border-radius: 14px;
        background: #0f172a;
        color: #e2e8f0;
        font-size: 12px;
        line-height: 1.65;
        white-space: pre-wrap;
        word-break: break-word;
    }

    .reference-copy {
        cursor: pointer;
    }


    .subscription-detail-card,
    .subscription-invoice-card {
        overflow: hidden;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(15,23,42,.05);
    }

    .subscription-detail-card-header,
    .subscription-invoice-header {
        display: flex;
        align-items: center;
        gap: 12px;
        background: linear-gradient(135deg, #f8fafc, #ffffff);
    }

    .subscription-detail-card-header strong,
    .subscription-detail-card-header small,
    .subscription-invoice-heading strong,
    .subscription-invoice-heading small {
        display: block;
    }

    .subscription-detail-card-header strong,
    .subscription-invoice-heading strong {
        color: #0f172a;
        font-size: 13px;
        font-weight: 800;
    }

    .subscription-detail-card-header small,
    .subscription-invoice-heading small {
        margin-top: 2px;
        color: #94a3b8;
        font-size: 9px;
    }

    .subscription-detail-header-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        min-width: 40px;
        height: 40px;
        border-radius: 12px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 16px;
    }

    .subscription-detail-header-icon.feature {
        background: #ede9fe;
        color: #7c3aed;
    }

    .subscription-detail-header-icon.invoice {
        background: #fef3c7;
        color: #d97706;
    }

    .subscription-detail-card .content-card-body,
    .subscription-invoice-card .content-card-body {
        padding: 20px;
    }

    .subscription-detail-card .text-muted.small {
        margin-bottom: 5px;
        font-size: 9px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .subscription-detail-card .fw-bold,
    .subscription-detail-card .fw-semibold {
        color: #0f172a;
        font-size: 11px;
    }

    .feature-item {
        border-bottom-style: solid;
    }

    .subscription-invoice-header {
        justify-content: space-between;
    }

    .subscription-invoice-heading {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .subscription-invoice-count {
        display: inline-flex;
        align-items: center;
        padding: 7px 10px;
        border-radius: 999px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 10px;
        font-weight: 800;
    }

    .subscription-invoice-table thead th {
        padding: 12px 13px;
        background: #f8fafc;
        color: #64748b;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .05em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .subscription-invoice-table tbody td {
        padding: 13px;
        border-color: #eef2f7;
        color: #334155;
        font-size: 11px;
        vertical-align: middle;
    }

    .subscription-invoice-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
    }

    .subscription-invoice-actions .btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        min-height: 32px;
        border-radius: 8px;
        font-size: 9px;
        font-weight: 800;
    }

    .subscription-invoice-empty {
        padding: 50px 20px !important;
        text-align: center;
    }

    .subscription-invoice-empty-icon {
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

    .subscription-invoice-empty h3 {
        margin: 0 0 5px;
        color: #0f172a;
        font-size: 15px;
        font-weight: 800;
    }

    .subscription-invoice-empty p {
        margin: 0;
        color: #94a3b8;
        font-size: 11px;
    }

    @media (max-width: 1199.98px) {
        .subscription-detail-hero-content {
            align-items: stretch;
            flex-direction: column;
        }

        .subscription-detail-hero-stats {
            width: 100%;
            min-width: 0;
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }

    @media (max-width: 767.98px) {
        .subscription-detail-hero {
            padding: 22px;
        }

        .subscription-detail-title {
            font-size: 24px;
        }

        .subscription-detail-hero-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .subscription-detail-hero-actions {
            flex-direction: column;
        }

        .subscription-detail-back-btn,
        .subscription-detail-edit-btn {
            width: 100%;
        }

        .subscription-invoice-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .subscription-detail-card .content-card-body,
        .subscription-invoice-card .content-card-body {
            padding: 16px;
        }
    }

    @media (max-width: 480px) {
        .subscription-detail-hero-stats {
            grid-template-columns: 1fr;
        }
    }

</style>
@endpush

@section('content')

@php
    $subscriptionBadge = match(
        $tenantSubscription->status
    ) {
        'PENDING_PAYMENT' => 'bg-warning text-dark',
        'ACTIVE' => 'bg-success',
        'TRIAL' => 'bg-info text-dark',
        'OVERDUE' => 'bg-warning text-dark',
        'EXPIRED' => 'bg-danger',
        'SUSPENDED' => 'bg-dark',
        'CANCELLED' => 'bg-secondary',
        default => 'bg-secondary',
    };

    $lastPaidInvoice =
        $tenantSubscription
            ->invoices
            ->where('status', 'PAID')
            ->whereNotNull('paid_at')
            ->sortByDesc('paid_at')
            ->first();
@endphp


@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert"
        ></button>
    </div>
@endif

@if(session('warning'))
    <div class="alert alert-warning alert-dismissible fade show">
        {{ session('warning') }}

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert"
        ></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert"
        ></button>
    </div>
@endif

<section class="subscription-detail-hero">

    <div class="subscription-detail-hero-content">

        <div>

            <div class="subscription-detail-badge">
                <i class="bi bi-arrow-repeat"></i>
                Subscription Overview
            </div>

            <h1 class="subscription-detail-title">
                {{ $tenantSubscription->plan?->name }}
            </h1>

            <p class="subscription-detail-subtitle">
                {{ $tenantSubscription->account?->name }}
                ·
                {{ $tenantSubscription->plan?->code }}
            </p>

        </div>

        <div class="subscription-detail-hero-stats">

            <div class="subscription-detail-hero-stat">

                <div class="subscription-detail-hero-stat-icon">
                    <i class="bi bi-cash-stack"></i>
                </div>

                <div>
                    <span>Subscription Price</span>
                    <strong>
                        Rp {{ number_format(
                            $tenantSubscription->price,
                            0,
                            ',',
                            '.'
                        ) }}
                    </strong>
                </div>

            </div>

            <div class="subscription-detail-hero-stat">

                <div class="subscription-detail-hero-stat-icon">
                    <i class="bi bi-calendar-check"></i>
                </div>

                <div>
                    <span>Started At</span>
                    <strong>
                        {{
                            $tenantSubscription
                                ->started_at
                                ?->format('d M Y')
                            ?? '-'
                        }}
                    </strong>
                </div>

            </div>

            <div class="subscription-detail-hero-stat">

                <div class="subscription-detail-hero-stat-icon">
                    <i class="bi bi-calendar2-x"></i>
                </div>

                <div>
                    <span>Active Until</span>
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

            <div class="subscription-detail-hero-stat">

                <div class="subscription-detail-hero-stat-icon">
                    <i class="bi bi-receipt"></i>
                </div>

                <div>
                    <span>Last Paid Invoice</span>
                    <strong>
                        {{
                            $lastPaidInvoice
                                ?->invoice_number
                            ?? '-'
                        }}
                    </strong>
                </div>

            </div>

        </div>

    </div>

    <div class="subscription-detail-hero-actions">

        <a
            href="{{ route('platform.tenant-subscriptions.index') }}"
            class="subscription-detail-back-btn"
        >
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>

        <a
            href="{{ route(
                'platform.tenant-subscriptions.edit',
                $tenantSubscription
            ) }}"
            class="subscription-detail-edit-btn"
        >
            <i class="bi bi-pencil-square"></i>
            Edit Subscription
        </a>

    </div>

</section>

<div class="row g-3 mb-4">

    <div class="col-lg-8">

        <div class="content-card subscription-detail-card h-100">

            <div class="content-card-header subscription-detail-card-header">

                <div class="subscription-detail-header-icon">
                    <i class="bi bi-info-circle"></i>
                </div>

                <div>
                    <strong>Subscription Information</strong>
                    <small>Detail paket, limit, status, dan masa aktif.</small>
                </div>

            </div>

            <div class="content-card-body">

                <div class="row g-4">

                    <div class="col-md-4">
                        <div class="text-muted small">Tenant</div>
                        <div class="fw-bold">
                            {{ $tenantSubscription->account?->name }}
                        </div>
                        <div class="small text-muted">
                            {{ $tenantSubscription->account?->code }}
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="text-muted small">Plan</div>
                        <div class="fw-bold">
                            {{ $tenantSubscription->plan?->name }}
                        </div>
                        <div class="small text-muted">
                            {{ $tenantSubscription->plan?->code }}
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="text-muted small">Status</div>
                        <div class="mt-1">
                            <span class="badge {{ $subscriptionBadge }}">
                                {{ $tenantSubscription->status }}
                            </span>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="text-muted small">Max Customers</div>
                        <div class="fw-semibold">
                            {{
                                $tenantSubscription->max_customers
                                ?? 'Unlimited'
                            }}
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="text-muted small">Max Users</div>
                        <div class="fw-semibold">
                            {{
                                $tenantSubscription->max_users
                                ?? 'Unlimited'
                            }}
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="text-muted small">Auto Renew</div>
                        <div class="fw-semibold">
                            {{
                                $tenantSubscription->auto_renew
                                    ? 'YES'
                                    : 'NO'
                            }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="text-muted small">Trial Ends At</div>
                        <div class="fw-semibold">
                            {{
                                $tenantSubscription
                                    ->trial_ends_at
                                    ?->format('d M Y H:i')
                                ?? '-'
                            }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="text-muted small">Notes</div>
                        <div>
                            {{ $tenantSubscription->notes ?: '-' }}
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="col-lg-4">

        <div class="content-card subscription-detail-card h-100">

            <div class="content-card-header subscription-detail-card-header">

                <div class="subscription-detail-header-icon feature">
                    <i class="bi bi-stars"></i>
                </div>

                <div>
                    <strong>Plan Features</strong>
                    <small>Fitur yang tersedia pada paket ini.</small>
                </div>

            </div>

            <div class="content-card-body">

                @forelse(
                    $tenantSubscription
                        ->plan
                        ?->features
                    ?? []
                    as $feature
                )

                    <div class="feature-item">

                        <i class="bi bi-check-circle-fill text-success"></i>

                        <span>
                            {{ $feature }}
                        </span>

                    </div>

                @empty

                    <div class="text-muted">
                        Tidak ada fitur pada paket ini.
                    </div>

                @endforelse

            </div>

        </div>

    </div>

</div>

<div class="content-card subscription-invoice-card">

    <div class="content-card-header subscription-invoice-header">

        <div class="subscription-invoice-heading">

            <div class="subscription-detail-header-icon invoice">
                <i class="bi bi-receipt"></i>
            </div>

            <div>
                <strong>Subscription Invoices</strong>
                <small>Riwayat tagihan dan transaksi subscription.</small>
            </div>

        </div>

        <span class="subscription-invoice-count">
            {{ $tenantSubscription->invoices->count() }} Invoice
        </span>

    </div>

    <div class="content-card-body">

        <div class="table-responsive">

            <table class="table invoice-table subscription-invoice-table align-middle mb-0">

                <thead>
                    <tr>
                        <th>Invoice Number</th>
                        <th>Period</th>
                        <th>Due Date</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Paid At</th>
                        <th width="320">Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse(
                        $tenantSubscription->invoices
                        as $invoice
                    )

                        @php
                            $invoiceBadge = match(
                                $invoice->status
                            ) {
                                'PAID' => 'bg-success',
                                'UNPAID' => 'bg-warning text-dark',
                                'PENDING' => 'bg-info text-dark',
                                'OVERDUE' => 'bg-danger',
                                'FAILED' => 'bg-danger',
                                'CANCELLED' => 'bg-secondary',
                                default => 'bg-secondary',
                            };
                        @endphp

                        <tr>

                            <td>
                                    <button
                                        type="button"
                                        class="btn btn-link p-0 invoice-detail-link text-decoration-none"
                                        data-bs-toggle="modal"
                                        data-bs-target="#invoiceTransactionModal{{ $invoice->id }}"
                                        title="Lihat detail invoice dan transaksi"
                                    >
                                        <i class="bi bi-receipt me-1"></i>

                                        {{ $invoice->invoice_number }}
                                    </button>
                                </td>

                            <td>
                                {{
                                    $invoice
                                        ->period_start
                                        ?->format('d M Y')
                                    ?? '-'
                                }}
                                -
                                {{
                                    $invoice
                                        ->period_end
                                        ?->format('d M Y')
                                    ?? '-'
                                }}
                            </td>

                            <td>
                                {{
                                    $invoice
                                        ->due_date
                                        ?->format('d M Y')
                                    ?? '-'
                                }}
                            </td>

                            <td class="fw-semibold">
                                Rp {{ number_format(
                                    $invoice->amount,
                                    0,
                                    ',',
                                    '.'
                                ) }}
                            </td>

                            <td>
                                <span class="badge {{ $invoiceBadge }}">
                                    {{ $invoice->status }}
                                </span>
                            </td>

                            <td>
                                {{
                                    $invoice
                                        ->paid_at
                                        ?->format('d M Y H:i')
                                    ?? '-'
                                }}
                            </td>

                            <td>

                                <div class="subscription-invoice-actions">

                                    @if(
                                        !in_array(
                                            $invoice->status,
                                            [
                                                'PAID',
                                                'CANCELLED',
                                            ],
                                            true
                                        )
                                        && $invoice->payment_token
                                    )

                                        <a
                                            href="{{
                                                route(
                                                    'public.subscription-payment.create',
                                                    $invoice->payment_token
                                                )
                                            }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="btn btn-sm btn-primary"
                                        >
                                            <i class="bi bi-credit-card"></i>
                                            Payment Link
                                        </a>

                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-primary"
                                            data-payment-link="{{
                                                route(
                                                    'public.subscription-payment.create',
                                                    $invoice->payment_token
                                                )
                                            }}"
                                            onclick="copyPaymentLink(this)"
                                        >
                                            <i class="bi bi-copy"></i>
                                            Copy Link
                                        </button>

                                    @endif

                                    @if(
                                        !in_array(
                                            $invoice->status,
                                            [
                                                'PAID',
                                                'CANCELLED',
                                            ],
                                            true
                                        )
                                    )

                                        <form
                                            method="POST"
                                            action="{{
                                                route(
                                                    'platform.subscription-invoices.mark-paid',
                                                    $invoice
                                                )
                                            }}"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-success"
                                                onclick="return confirm(
                                                    'Tandai invoice sebagai PAID dan perbarui masa aktif tenant?'
                                                )"
                                            >
                                                <i class="bi bi-check-circle"></i>
                                                Mark as Paid
                                            </button>

                                        </form>

                                    @endif

                                    @if(
                                        !in_array(
                                            $invoice->status,
                                            [
                                                'PAID',
                                                'CANCELLED',
                                            ],
                                            true
                                        )
                                    )

                                        <form
                                            method="POST"
                                            action="{{
                                                route(
                                                    'platform.subscription-invoices.cancel',
                                                    $invoice
                                                )
                                            }}"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-warning"
                                                onclick="return confirm(
                                                    'Batalkan invoice ini?'
                                                )"
                                            >
                                                <i class="bi bi-x-circle"></i>
                                                Cancel
                                            </button>

                                        </form>

                                    @endif

                                    @if($invoice->status === 'PAID')

                                        <span class="badge bg-success align-self-center">
                                            PAID
                                        </span>

                                    @endif

                                    <form
                                        method="POST"
                                        action="{{
                                            route(
                                                'platform.subscription-invoices.destroy',
                                                $invoice
                                            )
                                        }}"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm(
                                                'Hapus invoice ini? Masa aktif subscription akan dihitung ulang.'
                                            )"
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
                                class="subscription-invoice-empty"
                            >

                                <div class="subscription-invoice-empty-icon">
                                    <i class="bi bi-receipt"></i>
                                </div>

                                <h3>
                                    Belum ada invoice subscription
                                </h3>

                                <p>
                                    Invoice akan muncul setelah proses billing berjalan.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>


{{-- MODAL DETAIL INVOICE DAN TRANSAKSI --}}
@foreach($tenantSubscription->invoices as $invoice)
    @php
        $latestTransaction = $invoice->latestPaymentTransaction;
        $transactions = $invoice->paymentTransactions
            ->sortByDesc('created_at')
            ->values();

        $invoiceBadgeModal = match($invoice->status) {
            'PAID' => 'bg-success',
            'UNPAID' => 'bg-warning text-dark',
            'PENDING' => 'bg-info text-dark',
            'OVERDUE' => 'bg-danger',
            'FAILED' => 'bg-danger',
            'CANCELLED' => 'bg-secondary',
            default => 'bg-secondary',
        };
    @endphp

    <div
        class="modal fade transaction-modal"
        id="invoiceTransactionModal{{ $invoice->id }}"
        tabindex="-1"
        aria-labelledby="invoiceTransactionModalLabel{{ $invoice->id }}"
        aria-hidden="true"
    >
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">

                <div class="modal-header">
                    <div>
                        <div class="small text-white-50 mb-1">
                            Detail Invoice & Transaksi
                        </div>

                        <h5
                            class="modal-title fw-bold"
                            id="invoiceTransactionModalLabel{{ $invoice->id }}"
                        >
                            {{ $invoice->invoice_number }}
                        </h5>
                    </div>

                    <button
                        type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"
                        aria-label="Close"
                    ></button>
                </div>

                <div class="modal-body">

                    <div class="detail-section">
                        <div class="detail-section-title">
                            <i class="bi bi-receipt"></i>
                            Informasi Invoice
                        </div>

                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="detail-label">Nomor Invoice</div>
                                <div class="detail-value">
                                    {{ $invoice->invoice_number }}
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="detail-label">Status Invoice</div>
                                <div class="detail-value">
                                    <span class="badge {{ $invoiceBadgeModal }}">
                                        {{ $invoice->status }}
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="detail-label">Tenant</div>
                                <div class="detail-value">
                                    {{ $tenantSubscription->account?->name ?? '-' }}
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="detail-label">Periode</div>
                                <div class="detail-value">
                                    {{ $invoice->period_start?->format('d M Y') ?? '-' }}
                                    -
                                    {{ $invoice->period_end?->format('d M Y') ?? '-' }}
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="detail-label">Jatuh Tempo</div>
                                <div class="detail-value">
                                    {{ $invoice->due_date?->format('d M Y') ?? '-' }}
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="detail-label">Dibayar Pada</div>
                                <div class="detail-value">
                                    {{ $invoice->paid_at?->format('d M Y H:i:s') ?? '-' }}
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="detail-label">Subtotal</div>
                                <div class="detail-value">
                                    Rp {{ number_format((float) $invoice->subtotal, 0, ',', '.') }}
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="detail-label">Diskon</div>
                                <div class="detail-value">
                                    Rp {{ number_format((float) $invoice->discount, 0, ',', '.') }}
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="detail-label">Pajak</div>
                                <div class="detail-value">
                                    Rp {{ number_format((float) $invoice->tax, 0, ',', '.') }}
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="detail-label">Total Invoice</div>
                                <div class="detail-value fs-6 text-primary">
                                    Rp {{ number_format((float) $invoice->amount, 0, ',', '.') }}
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="detail-label">Metode Invoice</div>
                                <div class="detail-value">
                                    {{ $invoice->payment_method ?: '-' }}
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="detail-label">Gateway Invoice</div>
                                <div class="detail-value">
                                    {{ $invoice->gateway_name ?: '-' }}
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="detail-label">Reference Invoice</div>
                                <div class="detail-value">
                                    {{ $invoice->payment_reference ?: '-' }}
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="detail-label">Catatan Invoice</div>
                                <div class="detail-value" style="white-space: pre-line;">
                                    {{ $invoice->notes ?: '-' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="detail-section">
                        <div class="detail-section-title">
                            <i class="bi bi-credit-card-2-front"></i>
                            Transaksi Terakhir
                        </div>

                        @if($latestTransaction)
                            @php
                                $transactionBadge = match($latestTransaction->status) {
                                    'PAID' => 'bg-success',
                                    'PENDING' => 'bg-info text-dark',
                                    'UNPAID' => 'bg-warning text-dark',
                                    'FAILED' => 'bg-danger',
                                    'EXPIRED' => 'bg-secondary',
                                    'CANCELLED' => 'bg-dark',
                                    default => 'bg-secondary',
                                };
                            @endphp

                            <div class="row g-3">
                                <div class="col-md-3">
                                    <div class="detail-label">Status Transaksi</div>
                                    <div class="detail-value">
                                        <span class="badge {{ $transactionBadge }}">
                                            {{ $latestTransaction->status }}
                                        </span>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="detail-label">Provider</div>
                                    <div class="detail-value">
                                        {{ $latestTransaction->provider ?: '-' }}
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="detail-label">Environment</div>
                                    <div class="detail-value">
                                        {{ $latestTransaction->environment ?: '-' }}
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="detail-label">Metode Pembayaran</div>
                                    <div class="detail-value">
                                        {{ $latestTransaction->payment_method_name
                                            ?: $latestTransaction->payment_method
                                            ?: '-' }}
                                        @if($latestTransaction->payment_method_name && $latestTransaction->payment_method)
                                            <span class="text-muted">
                                                ({{ $latestTransaction->payment_method }})
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="detail-label">Merchant Reference</div>
                                    <div class="detail-value">
                                        {{ $latestTransaction->merchant_reference ?: '-' }}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="detail-label">Provider Reference</div>
                                    <div class="detail-value">
                                        {{ $latestTransaction->provider_reference ?: '-' }}
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="detail-label">Nominal</div>
                                    <div class="detail-value">
                                        Rp {{ number_format((float) $latestTransaction->amount, 0, ',', '.') }}
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="detail-label">Biaya</div>
                                    <div class="detail-value">
                                        Rp {{ number_format((float) $latestTransaction->fee_amount, 0, ',', '.') }}
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="detail-label">Total Transaksi</div>
                                    <div class="detail-value">
                                        Rp {{ number_format((float) $latestTransaction->total_amount, 0, ',', '.') }}
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="detail-label">Dibuat Pada</div>
                                    <div class="detail-value">
                                        {{ $latestTransaction->created_at?->format('d M Y H:i:s') ?? '-' }}
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="detail-label">Kedaluwarsa</div>
                                    <div class="detail-value">
                                        {{ $latestTransaction->expired_at?->format('d M Y H:i:s') ?? '-' }}
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="detail-label">Paid At</div>
                                    <div class="detail-value">
                                        {{ $latestTransaction->paid_at?->format('d M Y H:i:s') ?? '-' }}
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="detail-label">Cancelled At</div>
                                    <div class="detail-value">
                                        {{ $latestTransaction->cancelled_at?->format('d M Y H:i:s') ?? '-' }}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="detail-label">Pay Code</div>
                                    <div class="detail-value">
                                        {{ $latestTransaction->pay_code ?: '-' }}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="detail-label">Pesan Terakhir</div>
                                    <div class="detail-value">
                                        {{ $latestTransaction->last_message ?: '-' }}
                                    </div>
                                </div>

                                @if($latestTransaction->checkout_url)
                                    <div class="col-12">
                                        <a
                                            href="{{ $latestTransaction->checkout_url }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="btn btn-sm btn-outline-primary"
                                        >
                                            <i class="bi bi-box-arrow-up-right"></i>
                                            Buka Checkout URL
                                        </a>
                                    </div>
                                @endif
                            </div>
                        @else
                            <div class="alert alert-light border mb-0">
                                Belum ada transaksi payment gateway untuk invoice ini.
                                Invoice dapat saja dibayar secara manual oleh Super Admin.
                            </div>
                        @endif
                    </div>

                    <div class="detail-section">
                        <div class="detail-section-title">
                            <i class="bi bi-clock-history"></i>
                            Riwayat Transaksi
                            <span class="badge bg-light text-dark ms-auto">
                                {{ $transactions->count() }} Transaksi
                            </span>
                        </div>

                        @forelse($transactions as $transaction)
                            @php
                                $historyBadge = match($transaction->status) {
                                    'PAID' => 'bg-success',
                                    'PENDING' => 'bg-info text-dark',
                                    'UNPAID' => 'bg-warning text-dark',
                                    'FAILED' => 'bg-danger',
                                    'EXPIRED' => 'bg-secondary',
                                    'CANCELLED' => 'bg-dark',
                                    default => 'bg-secondary',
                                };
                            @endphp

                            <div class="transaction-card">
                                <div class="transaction-card-header">
                                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                                        <div>
                                            <div class="fw-bold">
                                                {{ $transaction->payment_method_name
                                                    ?: $transaction->payment_method
                                                    ?: 'Payment Transaction' }}
                                            </div>

                                            <div class="small text-muted">
                                                {{ $transaction->provider ?: '-' }}
                                                ·
                                                {{ $transaction->environment ?: '-' }}
                                                ·
                                                {{ $transaction->created_at?->format('d M Y H:i:s') ?? '-' }}
                                            </div>
                                        </div>

                                        <span class="badge {{ $historyBadge }}">
                                            {{ $transaction->status }}
                                        </span>
                                    </div>
                                </div>

                                <div class="p-3">
                                    <div class="row g-3 mb-3">
                                        <div class="col-md-6">
                                            <div class="detail-label">Merchant Reference</div>
                                            <div class="detail-value">
                                                {{ $transaction->merchant_reference ?: '-' }}
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="detail-label">Provider Reference</div>
                                            <div class="detail-value">
                                                {{ $transaction->provider_reference ?: '-' }}
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="detail-label">Nominal</div>
                                            <div class="detail-value">
                                                Rp {{ number_format((float) $transaction->amount, 0, ',', '.') }}
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="detail-label">Biaya</div>
                                            <div class="detail-value">
                                                Rp {{ number_format((float) $transaction->fee_amount, 0, ',', '.') }}
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="detail-label">Total</div>
                                            <div class="detail-value">
                                                Rp {{ number_format((float) $transaction->total_amount, 0, ',', '.') }}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="accordion" id="payloadAccordion{{ $invoice->id }}{{ $transaction->id }}">
                                        <div class="accordion-item">
                                            <h2 class="accordion-header">
                                                <button
                                                    class="accordion-button collapsed"
                                                    type="button"
                                                    data-bs-toggle="collapse"
                                                    data-bs-target="#payloadCollapse{{ $invoice->id }}{{ $transaction->id }}"
                                                >
                                                    Payload Request, Response & Callback
                                                </button>
                                            </h2>

                                            <div
                                                id="payloadCollapse{{ $invoice->id }}{{ $transaction->id }}"
                                                class="accordion-collapse collapse"
                                            >
                                                <div class="accordion-body">
                                                    <ul class="nav nav-tabs mb-3" role="tablist">
                                                        <li class="nav-item" role="presentation">
                                                            <button
                                                                class="nav-link active"
                                                                data-bs-toggle="tab"
                                                                data-bs-target="#requestPayload{{ $invoice->id }}{{ $transaction->id }}"
                                                                type="button"
                                                            >
                                                                Request
                                                            </button>
                                                        </li>

                                                        <li class="nav-item" role="presentation">
                                                            <button
                                                                class="nav-link"
                                                                data-bs-toggle="tab"
                                                                data-bs-target="#responsePayload{{ $invoice->id }}{{ $transaction->id }}"
                                                                type="button"
                                                            >
                                                                Response
                                                            </button>
                                                        </li>

                                                        <li class="nav-item" role="presentation">
                                                            <button
                                                                class="nav-link"
                                                                data-bs-toggle="tab"
                                                                data-bs-target="#callbackPayload{{ $invoice->id }}{{ $transaction->id }}"
                                                                type="button"
                                                            >
                                                                Callback
                                                            </button>
                                                        </li>
                                                    </ul>

                                                    <div class="tab-content">
                                                        <div
                                                            class="tab-pane fade show active"
                                                            id="requestPayload{{ $invoice->id }}{{ $transaction->id }}"
                                                        >
                                                            <pre class="payload-block">{{ json_encode($transaction->request_payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: '-' }}</pre>
                                                        </div>

                                                        <div
                                                            class="tab-pane fade"
                                                            id="responsePayload{{ $invoice->id }}{{ $transaction->id }}"
                                                        >
                                                            <pre class="payload-block">{{ json_encode($transaction->response_payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: '-' }}</pre>
                                                        </div>

                                                        <div
                                                            class="tab-pane fade"
                                                            id="callbackPayload{{ $invoice->id }}{{ $transaction->id }}"
                                                        >
                                                            <pre class="payload-block">{{ json_encode($transaction->callback_payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: '-' }}</pre>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="alert alert-light border mb-0">
                                Belum ada riwayat transaksi untuk invoice ini.
                            </div>
                        @endforelse
                    </div>

                </div>

                <div class="modal-footer">
                    @if($invoice->payment_url)
                        <a
                            href="{{ $invoice->payment_url }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="btn btn-outline-primary"
                        >
                            <i class="bi bi-box-arrow-up-right"></i>
                            Buka Payment URL
                        </a>
                    @endif

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal"
                    >
                        Tutup
                    </button>
                </div>

            </div>
        </div>
    </div>
@endforeach


@push('scripts')
<script>
    function copyPaymentLink(button) {
        const url = button.dataset.paymentLink;

        navigator.clipboard
            .writeText(url)
            .then(function () {
                const originalText = button.innerHTML;

                button.innerHTML =
                    '<i class="bi bi-check-circle"></i> Copied';

                setTimeout(function () {
                    button.innerHTML = originalText;
                }, 1800);
            })
            .catch(function () {
                window.prompt(
                    'Salin payment link berikut:',
                    url
                );
            });
    }
</script>
@endpush

@endsection