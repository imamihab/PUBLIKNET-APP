@extends('layouts.app')

@section('title', 'Subscription Billing')

@push('styles')
<style>

    .subscription-billing-hero {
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

    .subscription-billing-hero::before,
    .subscription-billing-hero::after {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, .08);
        content: "";
    }

    .subscription-billing-hero::before {
        top: -100px;
        right: 170px;
        width: 250px;
        height: 250px;
    }

    .subscription-billing-hero::after {
        right: -70px;
        bottom: -150px;
        width: 330px;
        height: 330px;
    }

    .subscription-billing-hero-content {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .subscription-billing-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 11px;
        padding: 6px 10px;
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 999px;
        background: rgba(255, 255, 255, .10);
        color: rgba(255, 255, 255, .92);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .05em;
        text-transform: uppercase;
    }

    .subscription-billing-title {
        margin: 0 0 7px;
        color: #ffffff;
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .subscription-billing-subtitle {
        max-width: 650px;
        margin: 0;
        color: rgba(255, 255, 255, .76);
        font-size: 13px;
        line-height: 1.7;
    }

    .subscription-billing-hero-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(135px, 1fr));
        gap: 9px;
        min-width: 690px;
    }

    .subscription-billing-hero-stat {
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

    .subscription-billing-hero-stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        min-width: 34px;
        height: 34px;
        border-radius: 10px;
        background: rgba(255, 255, 255, .14);
        color: #ffffff;
        font-size: 14px;
    }

    .subscription-billing-hero-stat span {
        display: block;
        margin-bottom: 3px;
        color: rgba(255, 255, 255, .70);
        font-size: 8px;
        font-weight: 700;
    }

    .subscription-billing-hero-stat strong {
        display: block;
        max-width: 150px;
        overflow: hidden;
        color: #ffffff;
        font-size: 12px;
        font-weight: 800;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .billing-grid-card {
        height: 100%;
    }

    .billing-info-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 22px 28px;
    }

    .billing-info-label {
        margin-bottom: 4px;
        color: #64748b;
        font-size: 12px;
        font-weight: 600;
    }

    .billing-info-value {
        color: #0f172a;
        font-size: 14px;
        font-weight: 700;
        word-break: break-word;
    }

    .feature-list {
        display: grid;
        gap: 10px;
    }

    .feature-item {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        color: #0f172a;
        font-size: 14px;
    }

    .current-invoice-grid {
        display: grid;
        grid-template-columns:
            minmax(180px, 1.4fr)
            minmax(120px, 0.8fr)
            minmax(130px, 0.8fr)
            minmax(100px, 0.6fr)
            minmax(170px, auto);
        gap: 22px;
        align-items: center;
    }

    .current-invoice-action {
        display: flex;
        justify-content: flex-end;
    }

    .invoice-table {
        width: 100%;
        margin-bottom: 0;
        table-layout: fixed;
    }

    .invoice-table th {
        padding: 14px 12px;
        color: #64748b;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.03em;
        text-transform: uppercase;
        white-space: nowrap;
        vertical-align: middle;
    }

    .invoice-table td {
        padding: 16px 12px;
        vertical-align: middle;
    }

    .invoice-table tbody tr:hover {
        background: #f8fafc;
    }

    .invoice-table .invoice-number {
        color: #0f172a;
        font-weight: 700;
        word-break: break-word;
    }

    .invoice-table .period-cell {
        line-height: 1.45;
        white-space: normal;
    }

    .invoice-table .amount-cell,
    .invoice-table .status-cell,
    .invoice-table .paid-cell,
    .invoice-table .action-cell {
        text-align: center;
    }

    .invoice-table .action-cell {
        white-space: nowrap;
    }

    .payment-link-button {
        min-width: 130px;
    }

    .empty-state {
        padding: 36px 20px;
        color: #64748b;
        text-align: center;
    }

    @media (max-width: 1199.98px) {
        .current-invoice-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .current-invoice-action {
            justify-content: flex-start;
        }
    }

    @media (max-width: 767.98px) {
        .billing-info-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .current-invoice-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .current-invoice-action,
        .current-invoice-action .btn {
            width: 100%;
        }
    }

    .content-card {
        overflow: hidden;
        border: 1px solid #e6ebf2;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0 10px 30px rgba(15, 23, 42, .05);
    }

    .content-card-header {
        padding: 17px 20px;
        border-bottom: 1px solid #eef2f7;
        background: linear-gradient(135deg, #f8fafc, #ffffff);
        color: #0f172a;
        font-size: 14px;
        font-weight: 800;
    }

    .content-card-body {
        padding: 20px;
    }

    .payment-link-button {
        border-radius: 11px;
        font-size: 12px;
        font-weight: 700;
    }

    @media (max-width: 1199.98px) {
        .subscription-billing-hero-content {
            align-items: stretch;
            flex-direction: column;
        }

        .subscription-billing-hero-stats {
            width: 100%;
            min-width: 0;
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }

    @media (max-width: 767.98px) {
        .subscription-billing-hero {
            padding: 22px;
        }

        .subscription-billing-title {
            font-size: 24px;
        }

        .subscription-billing-hero-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 480px) {
        .subscription-billing-hero-stats {
            grid-template-columns: 1fr;
        }
    }

</style>
@endpush

@section('content')

<section class="subscription-billing-hero">

    <div class="subscription-billing-hero-content">

        <div>

            <div class="subscription-billing-badge">
                <i class="bi bi-receipt-cutoff"></i>
                Tenant Subscription
            </div>

            <h1 class="subscription-billing-title">
                Subscription Billing
            </h1>

            <p class="subscription-billing-subtitle">
                Monitor status subscription, masa aktif, tagihan berjalan,
                dan riwayat pembayaran aplikasi tenant.
            </p>

        </div>

        <div class="subscription-billing-hero-stats">

            <div class="subscription-billing-hero-stat">

                <div class="subscription-billing-hero-stat-icon">
                    <i class="bi bi-box-seam"></i>
                </div>

                <div>
                    <span>Current Plan</span>
                    <strong>
                        {{ $subscription?->plan?->name ?? 'Not Available' }}
                    </strong>
                </div>

            </div>

            <div class="subscription-billing-hero-stat">

                <div class="subscription-billing-hero-stat-icon">
                    <i class="bi bi-activity"></i>
                </div>

                <div>
                    <span>Subscription Status</span>
                    <strong>
                        {{ $subscription?->status ?? 'NO SUBSCRIPTION' }}
                    </strong>
                </div>

            </div>

            <div class="subscription-billing-hero-stat">

                <div class="subscription-billing-hero-stat-icon">
                    <i class="bi bi-cash-stack"></i>
                </div>

                <div>
                    <span>Subscription Price</span>
                    <strong>
                        Rp {{
                            number_format(
                                $subscription?->price ?? 0,
                                0,
                                ',',
                                '.'
                            )
                        }}
                    </strong>
                </div>

            </div>

            <div class="subscription-billing-hero-stat">

                <div class="subscription-billing-hero-stat-icon">
                    <i class="bi bi-receipt"></i>
                </div>

                <div>
                    <span>Total Invoice</span>
                    <strong>
                        {{ $invoices->total() }}
                    </strong>
                </div>

            </div>

        </div>

    </div>

</section>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('warning'))
    <div class="alert alert-warning">
        {{ session('warning') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

@if(!$subscription)

    <div class="content-card">
        <div class="content-card-body text-center py-5">
            <i class="bi bi-exclamation-circle fs-1 text-warning"></i>

            <h4 class="fw-bold mt-3">
                Subscription Belum Tersedia
            </h4>

            <p class="text-muted mb-0">
                Tenant belum memiliki subscription.
                Hubungi administrator platform untuk memilih paket.
            </p>
        </div>
    </div>

@else

    @php
        $subscriptionBadge = match(
            $subscription->status
        ) {
            'PENDING_PAYMENT' => 'bg-warning text-dark',
            'ACTIVE' => 'bg-success',
            'TRIAL' => 'bg-info text-dark',
            'OVERDUE' => 'bg-warning text-dark',
            'SUSPENDED' => 'bg-dark',
            'EXPIRED' => 'bg-danger',
            'CANCELLED' => 'bg-secondary',
            default => 'bg-secondary',
        };
    @endphp

    @if($subscription->status === 'PENDING_PAYMENT')
        <div class="alert alert-warning">
            <strong>Aktivasi belum selesai.</strong>
            Bayar invoice aktivasi agar aplikasi dapat digunakan.
        </div>
    @elseif($subscription->status === 'OVERDUE')
        <div class="alert alert-warning">
            <strong>Tagihan sudah jatuh tempo.</strong>
            Selesaikan pembayaran sebelum grace period berakhir.
        </div>
    @elseif(
        in_array(
            $subscription->status,
            [
                'SUSPENDED',
                'EXPIRED',
            ],
            true
        )
    )
        <div class="alert alert-danger">
            <strong>Akses aplikasi dibatasi.</strong>
            Selesaikan pembayaran subscription untuk mengaktifkan kembali aplikasi.
        </div>
    @endif

    <div class="row g-3 mb-4">

        <div class="col-xl-8">
            <div class="content-card billing-grid-card">

                <div class="content-card-header">
                    Current Subscription
                </div>

                <div class="content-card-body">
                    <div class="billing-info-grid">

                        <div>
                            <div class="billing-info-label">
                                Tenant
                            </div>

                            <div class="billing-info-value">
                                {{ $subscription->account?->name ?? '-' }}
                            </div>

                            <div class="small text-muted">
                                {{ $subscription->account?->code ?? '-' }}
                            </div>
                        </div>

                        <div>
                            <div class="billing-info-label">
                                Plan
                            </div>

                            <div class="billing-info-value">
                                {{ $subscription->plan?->name ?? '-' }}
                            </div>

                            <div class="small text-muted">
                                {{ $subscription->plan?->code ?? '-' }}
                            </div>
                        </div>

                        <div>
                            <div class="billing-info-label">
                                Status
                            </div>

                            <span class="badge {{ $subscriptionBadge }}">
                                {{ $subscription->status }}
                            </span>
                        </div>

                        <div>
                            <div class="billing-info-label">
                                Started At
                            </div>

                            <div class="billing-info-value">
                                {{
                                    $subscription
                                        ->started_at
                                        ?->format('d M Y H:i')
                                    ?? '-'
                                }}
                            </div>
                        </div>

                        <div>
                            <div class="billing-info-label">
                                Expires At
                            </div>

                            <div class="billing-info-value">
                                {{
                                    $subscription
                                        ->expires_at
                                        ?->format('d M Y H:i')
                                    ?? '-'
                                }}
                            </div>
                        </div>

                        <div>
                            <div class="billing-info-label">
                                Price
                            </div>

                            <div class="billing-info-value">
                                Rp {{ number_format(
                                    $subscription->price,
                                    0,
                                    ',',
                                    '.'
                                ) }}
                            </div>
                        </div>

                        <div>
                            <div class="billing-info-label">
                                Max Customers
                            </div>

                            <div class="billing-info-value">
                                {{
                                    $subscription->max_customers
                                    ?? 'Unlimited'
                                }}
                            </div>
                        </div>

                        <div>
                            <div class="billing-info-label">
                                Max Users
                            </div>

                            <div class="billing-info-value">
                                {{
                                    $subscription->max_users
                                    ?? 'Unlimited'
                                }}
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="content-card billing-grid-card">

                <div class="content-card-header">
                    Plan Features
                </div>

                <div class="content-card-body">
                    <div class="feature-list">

                        @forelse(
                            $subscription
                                ->plan
                                ?->features
                            ?? []
                            as $feature
                        )
                            <div class="feature-item">
                                <i class="bi bi-check-circle-fill text-success mt-1"></i>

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

    </div>

    @if($currentInvoice)

        @php
            $currentInvoiceBadge = match(
                $currentInvoice->status
            ) {
                'UNPAID' => 'bg-warning text-dark',
                'PENDING' => 'bg-info text-dark',
                'OVERDUE' => 'bg-danger',
                'FAILED' => 'bg-danger',
                default => 'bg-secondary',
            };
        @endphp

        <div class="content-card mb-4">

            <div class="content-card-header">
                Current Invoice
            </div>

            <div class="content-card-body">
                <div class="current-invoice-grid">

                    <div>
                        <div class="billing-info-label">
                            Invoice Number
                        </div>

                        <div class="billing-info-value">
                            {{ $currentInvoice->invoice_number }}
                        </div>
                    </div>

                    <div>
                        <div class="billing-info-label">
                            Amount
                        </div>

                        <div class="billing-info-value">
                            Rp {{ number_format(
                                $currentInvoice->amount,
                                0,
                                ',',
                                '.'
                            ) }}
                        </div>
                    </div>

                    <div>
                        <div class="billing-info-label">
                            Due Date
                        </div>

                        <div class="billing-info-value">
                            {{
                                $currentInvoice
                                    ->due_date
                                    ?->format('d M Y')
                                ?? '-'
                            }}
                        </div>
                    </div>

                    <div>
                        <div class="billing-info-label">
                            Status
                        </div>

                        <span class="badge {{ $currentInvoiceBadge }}">
                            {{ $currentInvoice->status }}
                        </span>
                    </div>

                    <div class="current-invoice-action">

                        @if(
                            $currentInvoice->payment_token
                            &&
                            !in_array(
                                $currentInvoice->status,
                                [
                                    'PAID',
                                    'CANCELLED',
                                ],
                                true
                            )
                        )
                            <a
                                href="{{
                                    route(
                                        'public.subscription-payment.create',
                                        $currentInvoice->payment_token
                                    )
                                }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn btn-primary payment-link-button"
                            >
                                <i class="bi bi-credit-card me-1"></i>
                                Bayar Sekarang
                            </a>
                        @elseif($currentInvoice->status === 'PAID')
                            <span class="badge bg-success">
                                <i class="bi bi-check-circle me-1"></i>
                                Lunas
                            </span>
                        @else
                            <button
                                type="button"
                                class="btn btn-secondary"
                                disabled
                            >
                                Payment Link Tidak Tersedia
                            </button>
                        @endif

                    </div>

                </div>
            </div>
        </div>

    @endif

    <div class="content-card">

        <div class="content-card-header d-flex justify-content-between align-items-center">
            <span>
                Invoice History
            </span>

            <span class="badge bg-light text-dark">
                {{ $invoices->total() }} Invoice
            </span>
        </div>

        <div class="content-card-body">

            <div class="table-responsive">
                <table class="table invoice-table">

                    <colgroup>
                        <col style="width: 22%">
                        <col style="width: 20%">
                        <col style="width: 13%">
                        <col style="width: 12%">
                        <col style="width: 10%">
                        <col style="width: 13%">
                        <col style="width: 10%">
                    </colgroup>

                    <thead>
                        <tr>
                            <th>Invoice Number</th>
                            <th>Period</th>
                            <th class="text-center">Due Date</th>
                            <th class="text-center">Amount</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Paid At</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($invoices as $invoice)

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

                                <td class="invoice-number">
                                    {{ $invoice->invoice_number }}
                                </td>

                                <td class="period-cell">
                                    {{
                                        $invoice
                                            ->period_start
                                            ?->format('d M Y')
                                        ?? '-'
                                    }}

                                    <span class="text-muted">
                                        -
                                    </span>

                                    {{
                                        $invoice
                                            ->period_end
                                            ?->format('d M Y')
                                        ?? '-'
                                    }}
                                </td>

                                <td class="text-center">
                                    {{
                                        $invoice
                                            ->due_date
                                            ?->format('d M Y')
                                        ?? '-'
                                    }}
                                </td>

                                <td class="amount-cell fw-semibold">
                                    Rp {{ number_format(
                                        $invoice->amount,
                                        0,
                                        ',',
                                        '.'
                                    ) }}
                                </td>

                                <td class="status-cell">
                                    <span class="badge {{ $invoiceBadge }}">
                                        {{ $invoice->status }}
                                    </span>
                                </td>

                                <td class="paid-cell">
                                    {{
                                        $invoice
                                            ->paid_at
                                            ?->format('d M Y H:i')
                                        ?? '-'
                                    }}
                                </td>

                                <td class="action-cell">

                                    @if(
                                        $invoice->payment_token
                                        &&
                                        !in_array(
                                            $invoice->status,
                                            [
                                                'PAID',
                                                'CANCELLED',
                                            ],
                                            true
                                        )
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
                                            Bayar
                                        </a>
                                    @elseif($invoice->status === 'PAID')
                                        <span class="badge bg-success">
                                            Lunas
                                        </span>
                                    @else
                                        <span class="text-muted">
                                            -
                                        </span>
                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td
                                    colspan="7"
                                    class="empty-state"
                                >
                                    Belum ada invoice subscription.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>

            @if($invoices->hasPages())
                <div class="mt-3">
                    {{ $invoices->links() }}
                </div>
            @endif

        </div>
    </div>

@endif

@endsection