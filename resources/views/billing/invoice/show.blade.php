@extends('layouts.app')


@section('title', 'Invoice Detail')

@push('styles')
<style>
    .invoice-detail-page {
        padding: 4px 0 28px;
    }

    .invoice-detail-hero {
        position: relative;
        overflow: hidden;
        margin-bottom: 24px;
        padding: 28px;
        border-radius: 22px;
        background:
            linear-gradient(
                135deg,
                #172554 0%,
                #1e3a8a 48%,
                #2563eb 100%
            );
        color: #ffffff;
        box-shadow:
            0 18px 40px rgba(37, 99, 235, .22);
    }

    .invoice-detail-hero::before,
    .invoice-detail-hero::after {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, .08);
        content: "";
    }

    .invoice-detail-hero::before {
        top: -105px;
        right: 130px;
        width: 250px;
        height: 250px;
    }

    .invoice-detail-hero::after {
        right: -55px;
        bottom: -130px;
        width: 300px;
        height: 300px;
    }

    .invoice-detail-hero-content {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .invoice-detail-hero-copy {
        min-width: 0;
    }

    .invoice-detail-eyebrow {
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

    .invoice-detail-title {
        margin: 0 0 7px;
        color: #ffffff;
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .invoice-detail-number {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: rgba(255, 255, 255, .78);
        font-size: 13px;
        font-weight: 600;
    }

    .invoice-detail-hero-summary {
        min-width: 280px;
        padding: 18px 20px;
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 17px;
        background: rgba(255, 255, 255, .12);
        backdrop-filter: blur(10px);
    }

    .invoice-detail-hero-summary-label {
        margin-bottom: 5px;
        color: rgba(255, 255, 255, .68);
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .05em;
        text-transform: uppercase;
    }

    .invoice-detail-hero-summary-value {
        margin-bottom: 7px;
        color: #ffffff;
        font-size: 24px;
        font-weight: 800;
    }

    .invoice-detail-hero-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 8px 14px;
        color: rgba(255, 255, 255, .72);
        font-size: 9px;
    }

    .invoice-detail-actions {
        position: relative;
        z-index: 2;
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        margin-top: 20px;
        padding-top: 18px;
        border-top: 1px solid rgba(255, 255, 255, .13);
    }

    .invoice-detail-actions .btn {
        min-height: 40px;
        border-radius: 11px;
        font-size: 11px;
        font-weight: 800;
    }

    .invoice-detail-actions .btn-success {
        border-color: #16a34a;
        background: #16a34a;
    }

    .invoice-detail-actions .btn-warning {
        border-color: #fbbf24;
        background: #fbbf24;
        color: #78350f;
    }

    .invoice-detail-actions .btn-dark {
        border-color: rgba(255,255,255,.18);
        background: rgba(15, 23, 42, .45);
    }

    .invoice-detail-actions .btn-outline-primary {
        border-color: rgba(255, 255, 255, .34);
        color: #ffffff;
    }

    .invoice-detail-actions .btn-outline-primary:hover {
        border-color: #ffffff;
        background: #ffffff;
        color: #1d4ed8;
    }

    .invoice-detail-page .card {
        overflow: hidden;
        border: 1px solid #e8edf3 !important;
        border-radius: 18px !important;
        background: #ffffff;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05) !important;
    }

    .invoice-detail-page .card-header {
        padding: 17px 20px;
        border-bottom: 1px solid #eef2f7;
        background:
            linear-gradient(
                135deg,
                rgba(248, 250, 252, .98),
                rgba(255, 255, 255, .98)
            ) !important;
    }

    .invoice-detail-page .card-header h5 {
        position: relative;
        margin: 0;
        padding-left: 30px;
        color: #0f172a;
        font-size: 16px;
        font-weight: 800 !important;
    }

    .invoice-detail-page .card-header h5::before {
        position: absolute;
        top: 50%;
        left: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 22px;
        height: 22px;
        border-radius: 7px;
        background: #dbeafe;
        color: #2563eb;
        font-family: "bootstrap-icons";
        font-size: 12px;
        transform: translateY(-50%);
        content: "\f3f7";
    }

    .invoice-detail-page .card-body {
        padding: 20px;
    }

    .invoice-info-grid > div {
        padding: 15px 16px;
        border: 1px solid #eef2f7;
        border-radius: 14px;
        background: #f8fafc;
    }

    .invoice-info-grid small {
        display: block;
        margin-bottom: 6px;
        color: #94a3b8 !important;
        font-size: 12px;
        font-weight: 600;
    }

    .invoice-info-grid .fw-bold {
        color: #0f172a;
        font-size: 14px;
    }

    .invoice-detail-page table {
        margin: 0;
    }

    .invoice-detail-page thead th {
        padding: 13px 14px;
        border-bottom: 1px solid #e5e7eb;
        background: #f8fafc !important;
        color: #64748b;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .05em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .invoice-detail-page tbody td,
    .invoice-detail-page tfoot td,
    .invoice-detail-page tfoot th {
        padding: 14px;
        border-color: #f1f5f9;
        color: #334155;
        font-size: 13px;
        vertical-align: middle;
    }

    .invoice-detail-page tbody tr:hover {
        background: #f8fbff;
    }

    .invoice-detail-page .badge {
        padding: 6px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 800;
    }

    .invoice-detail-page .btn-sm {
        border-radius: 9px;
        font-size: 12px;
        font-weight: 700;
    }

    .invoice-detail-page .table-responsive {
        scrollbar-width: thin;
    }

    .invoice-customer-card .card-body {
        padding: 24px;
    }

    .invoice-customer-avatar {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 78px;
        height: 78px;
        border-radius: 22px;
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #ffffff;
        font-size: 28px;
        font-weight: 800;
        box-shadow: 0 12px 26px rgba(37, 99, 235, .22);
    }

    .invoice-customer-field {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        padding: 13px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .invoice-customer-field:last-child {
        border-bottom: 0;
    }

    .invoice-customer-field small {
        color: #94a3b8 !important;
        font-size: 12px;
        font-weight: 600;
    }

    .invoice-customer-field > div:last-child {
        max-width: 62%;
        color: #0f172a;
        font-size: 13px;
        font-weight: 700;
        text-align: right;
        word-break: break-word;
    }

    .invoice-summary-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        padding: 14px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .invoice-summary-row:last-child {
        border-bottom: 0;
    }

    .invoice-summary-row span {
        color: #64748b;
        font-size: 13px;
    }

    .invoice-summary-row strong {
        color: #0f172a;
        font-size: 14px;
    }

    .invoice-amount-highlight {
        color: #15803d !important;
        font-size: 20px !important;
    }

    .invoice-detail-page .modal-content {
        overflow: hidden;
        border: 1px solid #e8edf3 !important;
        border-radius: 20px !important;
        box-shadow: 0 22px 60px rgba(15, 23, 42, .18);
    }

    .invoice-detail-page .modal-header {
        padding: 20px 24px;
        border-bottom: 1px solid #eef2f7;
        background: #ffffff;
    }

    .invoice-detail-page .modal-body {
        padding: 24px;
        background: #f8fafc;
    }

    .invoice-detail-page .modal-footer {
        padding: 16px 24px;
        border-top: 1px solid #eef2f7;
        background: #ffffff;
    }

    .gateway-detail-grid > div {
        padding: 14px;
        border: 1px solid #e8edf3;
        border-radius: 13px;
        background: #ffffff;
    }

    .gateway-detail-grid small {
        display: block;
        margin-bottom: 5px;
        color: #94a3b8 !important;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .invoice-detail-page .accordion-item {
        overflow: hidden;
        margin-bottom: 10px;
        border: 1px solid #e8edf3;
        border-radius: 12px !important;
    }

    .invoice-detail-page .accordion-button {
        background: #ffffff;
        color: #0f172a;
        font-size: 13px;
        font-weight: 700;
    }

    .invoice-detail-page .accordion-button:not(.collapsed) {
        background: #eff6ff;
        color: #1d4ed8;
        box-shadow: none;
    }

    .invoice-detail-page pre {
        border-radius: 12px !important;
        background: #0f172a !important;
    }

    .invoice-copy-toast {
        z-index: 9999;
    }

    @media (max-width: 991.98px) {
        .invoice-detail-hero-content {
            align-items: stretch;
            flex-direction: column;
        }

        .invoice-detail-hero-summary {
            width: 100%;
            min-width: 0;
        }

        .invoice-detail-actions {
            justify-content: flex-start;
        }
    }

    @media (max-width: 767.98px) {
        .invoice-detail-hero {
            padding: 22px;
        }

        .invoice-detail-title {
            font-size: 24px;
        }

        .invoice-detail-actions .btn,
        .invoice-detail-actions form {
            flex: 1 1 auto;
        }

        .invoice-detail-actions form .btn {
            width: 100%;
        }

        .invoice-customer-field {
            flex-direction: column;
            gap: 5px;
        }

        .invoice-customer-field > div:last-child {
            max-width: 100%;
            text-align: left;
        }
    }
</style>
@endpush

@section('content')

<div class="container-fluid invoice-detail-page">

    @php
        $invoiceStatus = strtoupper(
            (string) $invoice->status
        );

        $heroStatusClass = match ($invoiceStatus) {
            'PAID' => 'bg-success',
            'OVERDUE' => 'bg-danger',
            'PENDING' => 'bg-warning text-dark',
            'FAILED' => 'bg-dark',
            default => 'bg-light text-dark',
        };
    @endphp

    <section class="invoice-detail-hero">

        <div class="invoice-detail-hero-content">

            <div class="invoice-detail-hero-copy">

                <div class="invoice-detail-eyebrow">
                    <i class="bi bi-receipt-cutoff"></i>
                    Billing & Invoice
                </div>

                <h1 class="invoice-detail-title">
                    Invoice Detail
                </h1>

                <div class="invoice-detail-number">
                    <i class="bi bi-hash"></i>
                    {{ $invoice->invoice_number }}
                </div>

            </div>

            <div class="invoice-detail-hero-summary">

                <div class="invoice-detail-hero-summary-label">
                    Total Invoice
                </div>

                <div class="invoice-detail-hero-summary-value">
                    Rp {{
                        number_format(
                            (float) $invoice->amount,
                            0,
                            ',',
                            '.'
                        )
                    }}
                </div>

                <div class="invoice-detail-hero-meta">

                    <span>
                        <i class="bi bi-calendar-event me-1"></i>
                        Due:
                        {{
                            $invoice->due_date
                                ? \Illuminate\Support\Carbon::parse(
                                    $invoice->due_date
                                )->format('d M Y')
                                : '-'
                        }}
                    </span>

                    <span class="badge {{ $heroStatusClass }}">
                        {{ $invoiceStatus }}
                    </span>

                </div>

            </div>

        </div>

        <div class="invoice-detail-actions">

            @if($invoice->status != 'PAID')

                <form
                    method="POST"
                    action="{{ route(
                        'billing.invoice.pay',
                        $invoice->id
                    ) }}"
                >
                    @csrf

                    <button class="btn btn-success">
                        <i class="bi bi-credit-card me-1"></i>
                        Pay Invoice
                    </button>
                </form>

                <a
                    href="{{ route(
                        'public.payment.show',
                        $invoice->invoice_number
                    ) }}"
                    target="_blank"
                    class="btn btn-primary"
                >
                    <i class="bi bi-box-arrow-up-right me-1"></i>
                    Payment Link
                </a>

                <button
                    type="button"
                    class="btn btn-outline-primary"
                    onclick="copyPaymentLink()"
                >
                    <i class="bi bi-copy me-1"></i>
                    Copy Link
                </button>

            @endif

            <form
                action="/billing/invoice/{{ $invoice->id }}/send-reminder"
                method="POST"
                class="d-inline"
            >
                @csrf

                <button class="btn btn-warning">
                    <i class="bi bi-whatsapp me-1"></i>
                    Send Reminder
                </button>
            </form>

            <a
                href="{{ route(
                    'billing.invoice.print',
                    $invoice->id
                ) }}"
                target="_blank"
                class="btn btn-dark"
                title="Print Invoice"
            >
                <i class="bi bi-printer"></i>
                Print
            </a>

        </div>

    </section>

    <div class="row g-4 invoice-info-grid">

        <!-- LEFT -->

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm rounded-4 mb-4">

                <div class="card-header bg-white">

                    <h5 class="fw-bold mb-0">

                        Invoice Information

                    </h5>

                </div>

                <div class="card-body">

                    <div class="row g-4">

                        <div class="col-md-6">

                            <small class="text-muted">

                                Invoice Number

                            </small>

                            <div class="fw-bold">

                                {{ $invoice->invoice_number }}

                            </div>

                        </div>

                        <div class="col-md-6">

                            <small class="text-muted">

                                Invoice Status

                            </small>

                            <div>

                                @if($invoice->status == 'PAID')

                                    <span class="badge bg-success">

                                        PAID

                                    </span>

                                @elseif($invoice->status == 'OVERDUE')

                                    <span class="badge bg-danger">

                                        OVERDUE

                                    </span>

                                @else

                                    <span class="badge bg-warning text-dark">

                                        UNPAID

                                    </span>

                                @endif

                            </div>

                        </div>

                        <div class="col-md-6">

                            <small class="text-muted">

                                Coverage Period

                            </small>

                            <div class="fw-bold">

                                {{ $invoice->period }}

                            </div>

                        </div>

                        <div class="col-md-6">

                            <small class="text-muted">

                                Due Date

                            </small>

                            <div class="fw-bold">

                                {{ $invoice->due_date }}

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- ITEM -->

            <div class="card border-0 shadow-sm rounded-4 mb-4">

                <div class="card-header bg-white">

                    <h5 class="fw-bold mb-0">

                        Invoice Item

                    </h5>

                </div>

                <div class="card-body p-0">

                    <table class="table mb-0 align-middle">

                        <thead class="table-light">

                            <tr>

                                <th>Item</th>
                                <th>Coverage</th>
                                <th>Total</th>

                            </tr>

                        </thead>

                        <tbody>

                            <tr>

                                <td>

                                    {{ $invoice->service->package_name ?? '-' }}

                                </td>

                                <td>

                                    {{ $invoice->period }}

                                </td>

                                <td>

                                    Rp {{ number_format($invoice->amount,0,',','.') }}

                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>

            <!-- GATEWAY TRANSACTION HISTORY -->

            <div class="card border-0 shadow-sm rounded-4 mb-4">

                <div class="card-header bg-white d-flex justify-content-between align-items-center">

                    <h5 class="fw-bold mb-0">
                        Gateway Transaction History
                    </h5>

                    <span class="badge bg-light text-dark">
                        {{ $invoice->paymentTransactions->count() }} Transaction
                    </span>

                </div>

                <div class="card-body p-0">

                    <div class="table-responsive">

                        <table class="table mb-0 align-middle">

                            <thead class="table-light">

                                <tr>
                                    <th>Merchant Reference</th>
                                    <th>Method</th>
                                    <th>Status</th>
                                    <th>Amount</th>
                                    <th>Expired At</th>
                                    <th>Action</th>
                                </tr>

                            </thead>

                            <tbody>

                                @forelse(
                                    $invoice->paymentTransactions
                                        ->sortByDesc('id')
                                    as $gatewayTransaction
                                )

                                    @php
                                        $gatewayBadge = match(
                                            $gatewayTransaction->status
                                        ) {
                                            'PAID' => 'bg-success',
                                            'PENDING' => 'bg-warning text-dark',
                                            'EXPIRED' => 'bg-secondary',
                                            'FAILED' => 'bg-danger',
                                            'CANCELLED' => 'bg-dark',
                                            default => 'bg-secondary',
                                        };
                                    @endphp

                                    <tr>

                                        <td>
                                            <div class="fw-semibold">
                                                {{ $gatewayTransaction->merchant_reference }}
                                            </div>

                                            <div class="small text-muted">
                                                {{ $gatewayTransaction->provider_reference ?: '-' }}
                                            </div>
                                        </td>

                                        <td>
                                            {{
                                                $gatewayTransaction->payment_method_name
                                                ?? $gatewayTransaction->payment_method
                                                ?? '-'
                                            }}
                                        </td>

                                        <td>
                                            <span class="badge {{ $gatewayBadge }}">
                                                {{ $gatewayTransaction->status }}
                                            </span>
                                        </td>

                                        <td>
                                            Rp {{ number_format(
                                                $gatewayTransaction->amount,
                                                0,
                                                ',',
                                                '.'
                                            ) }}
                                        </td>

                                        <td>
                                            {{
                                                $gatewayTransaction->expired_at
                                                    ?->format('d M Y H:i')
                                                ?? '-'
                                            }}
                                        </td>

                                        <td>
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-outline-primary"
                                                data-bs-toggle="modal"
                                                data-bs-target="#gatewayTransactionModal{{ $gatewayTransaction->id }}"
                                            >
                                                <i class="bi bi-eye"></i>
                                                Detail
                                            </button>
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td
                                            colspan="6"
                                            class="text-center py-4 text-muted"
                                        >
                                            Belum ada transaksi payment gateway.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

            <!-- FINAL PAYMENT HISTORY -->

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-header bg-white">

                    <h5 class="fw-bold mb-0">
                        Final Payment History
                    </h5>

                </div>

                <div class="card-body p-0">

                    <div class="table-responsive">

                        <table class="table mb-0 align-middle">

                            <thead class="table-light">

                                <tr>
                                    <th>Reference</th>
                                    <th>Method</th>
                                    <th>Gateway</th>
                                    <th>Status</th>
                                    <th>Amount</th>
                                    <th>Paid At</th>
                                </tr>

                            </thead>

                            <tbody>

                                @forelse($invoice->transactions as $trx)

                                    @php
                                        $finalBadge = match(
                                            $trx->status
                                        ) {
                                            'SUCCESS', 'PAID' => 'bg-success',
                                            'PENDING' => 'bg-warning text-dark',
                                            'FAILED' => 'bg-danger',
                                            default => 'bg-secondary',
                                        };
                                    @endphp

                                    <tr>

                                        <td>
                                            {{ $trx->transaction_reference }}
                                        </td>

                                        <td>
                                            {{ $trx->payment_method ?: '-' }}
                                        </td>

                                        <td>
                                            {{ $trx->gateway_name ?: '-' }}
                                        </td>

                                        <td>
                                            <span class="badge {{ $finalBadge }}">
                                                {{ $trx->status }}
                                            </span>
                                        </td>

                                        <td>
                                            Rp {{ number_format(
                                                $trx->amount,
                                                0,
                                                ',',
                                                '.'
                                            ) }}
                                        </td>

                                        <td>
                                            {{
                                                $trx->paid_at
                                                    ? \Illuminate\Support\Carbon::parse(
                                                        $trx->paid_at
                                                    )->format('d M Y H:i')
                                                    : '-'
                                            }}
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td
                                            colspan="6"
                                            class="text-center py-4 text-muted"
                                        >
                                            Belum ada pembayaran final.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

        <!-- RIGHT -->

        <div class="col-lg-4">

            <div class="card border-0 shadow-sm rounded-4 mb-4 invoice-customer-card">

                <div class="card-header bg-white">

                    <h5 class="fw-bold mb-0">

                        Customer Detail

                    </h5>

                </div>

                <div class="card-body">

                    <div class="text-center mb-4">

                        <div
                            class="invoice-customer-avatar"
                        >

                            {{ substr($invoice->customer->name,0,1) }}

                        </div>

                    </div>

                    <div class="invoice-customer-field">

                        <small class="text-muted">

                            Customer Name

                        </small>

                        <div class="fw-bold">

                            {{ $invoice->customer->full_name }}

                        </div>

                    </div>

                    <div class="invoice-customer-field">

                        <small class="text-muted">

                            PPP Username

                        </small>

                        <div class="fw-bold">

                            {{ $invoice->service->username }}

                        </div>

                    </div>

                    <div class="invoice-customer-field">

                        <small class="text-muted">

                            Package

                        </small>

                        <div class="fw-bold">

                            {{ $invoice->service->package_name }}

                        </div>

                    </div>

                    <div class="invoice-customer-field">

                        <small class="text-muted">

                            Member Status

                        </small>

                        <div>

                            @if($invoice->service->status == 'ACTIVE')

                                <span class="badge bg-success">

                                    ACTIVE

                                </span>

                            @elseif($invoice->service->status == 'INACTIVE')

                                <span class="badge bg-danger">

                                    SUSPEND

                                </span>

                            @else

                                <span class="badge bg-danger">

                                    {{ $invoice->service->status }}

                                </span>

                            @endif

                        </div>

                    </div>

                </div>

            </div>

            <!-- SUMMARY -->

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-header bg-white">

                    <h5 class="fw-bold mb-0">

                        Invoice Summary

                    </h5>

                </div>

                <div class="card-body">

                    <div class="invoice-summary-row">

                        <span>

                            Total Amount

                        </span>

                        <strong class="invoice-amount-highlight">

                            Rp {{ number_format($invoice->amount,0,',','.') }}

                        </strong>

                    </div>

                    <div class="invoice-summary-row">

                        <span>

                            Payment Status

                        </span>

                        <strong>

                            {{ $invoice->status }}

                        </strong>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


@foreach(
    $invoice->paymentTransactions
        ->sortByDesc('id')
    as $gatewayTransaction
)

    @php
        $detailBadge = match(
            $gatewayTransaction->status
        ) {
            'PAID' => 'bg-success',
            'PENDING' => 'bg-warning text-dark',
            'EXPIRED' => 'bg-secondary',
            'FAILED' => 'bg-danger',
            'CANCELLED' => 'bg-dark',
            default => 'bg-secondary',
        };
    @endphp

    <div
        class="modal fade"
        id="gatewayTransactionModal{{ $gatewayTransaction->id }}"
        tabindex="-1"
        aria-hidden="true"
    >
        <div class="modal-dialog modal-xl modal-dialog-scrollable">

            <div class="modal-content border-0 rounded-4">

                <div class="modal-header">

                    <div>
                        <h5 class="modal-title fw-bold">
                            Gateway Transaction Detail
                        </h5>

                        <div class="small text-muted">
                            {{ $gatewayTransaction->merchant_reference }}
                        </div>
                    </div>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                    ></button>

                </div>

                <div class="modal-body">

                    <div class="row g-3 mb-4 gateway-detail-grid">

                        <div class="col-md-3">
                            <small class="text-muted">Status</small>
                            <div>
                                <span class="badge {{ $detailBadge }}">
                                    {{ $gatewayTransaction->status }}
                                </span>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <small class="text-muted">Provider</small>
                            <div class="fw-semibold">
                                {{ $gatewayTransaction->provider }}
                            </div>
                        </div>

                        <div class="col-md-3">
                            <small class="text-muted">Environment</small>
                            <div class="fw-semibold">
                                {{ $gatewayTransaction->environment }}
                            </div>
                        </div>

                        <div class="col-md-3">
                            <small class="text-muted">Payment Method</small>
                            <div class="fw-semibold">
                                {{
                                    $gatewayTransaction->payment_method_name
                                    ?? $gatewayTransaction->payment_method
                                    ?? '-'
                                }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Merchant Reference</small>
                            <div class="fw-semibold text-break">
                                {{ $gatewayTransaction->merchant_reference }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Provider Reference</small>
                            <div class="fw-semibold text-break">
                                {{ $gatewayTransaction->provider_reference ?: '-' }}
                            </div>
                        </div>

                        <div class="col-md-3">
                            <small class="text-muted">Amount</small>
                            <div class="fw-semibold">
                                Rp {{ number_format(
                                    $gatewayTransaction->amount,
                                    0,
                                    ',',
                                    '.'
                                ) }}
                            </div>
                        </div>

                        <div class="col-md-3">
                            <small class="text-muted">Fee</small>
                            <div class="fw-semibold">
                                Rp {{ number_format(
                                    $gatewayTransaction->fee_amount,
                                    0,
                                    ',',
                                    '.'
                                ) }}
                            </div>
                        </div>

                        <div class="col-md-3">
                            <small class="text-muted">Total Amount</small>
                            <div class="fw-semibold">
                                Rp {{ number_format(
                                    $gatewayTransaction->total_amount,
                                    0,
                                    ',',
                                    '.'
                                ) }}
                            </div>
                        </div>

                        <div class="col-md-3">
                            <small class="text-muted">Pay Code</small>
                            <div class="fw-semibold">
                                {{ $gatewayTransaction->pay_code ?: '-' }}
                            </div>
                        </div>

                        <div class="col-md-3">
                            <small class="text-muted">Created At</small>
                            <div class="fw-semibold">
                                {{
                                    $gatewayTransaction->created_at
                                        ?->format('d M Y H:i:s')
                                    ?? '-'
                                }}
                            </div>
                        </div>

                        <div class="col-md-3">
                            <small class="text-muted">Expired At</small>
                            <div class="fw-semibold">
                                {{
                                    $gatewayTransaction->expired_at
                                        ?->format('d M Y H:i:s')
                                    ?? '-'
                                }}
                            </div>
                        </div>

                        <div class="col-md-3">
                            <small class="text-muted">Paid At</small>
                            <div class="fw-semibold">
                                {{
                                    $gatewayTransaction->paid_at
                                        ?->format('d M Y H:i:s')
                                    ?? '-'
                                }}
                            </div>
                        </div>

                        <div class="col-md-3">
                            <small class="text-muted">Cancelled At</small>
                            <div class="fw-semibold">
                                {{
                                    $gatewayTransaction->cancelled_at
                                        ?->format('d M Y H:i:s')
                                    ?? '-'
                                }}
                            </div>
                        </div>

                        <div class="col-12">
                            <small class="text-muted">Last Message</small>
                            <div class="fw-semibold">
                                {{ $gatewayTransaction->last_message ?: '-' }}
                            </div>
                        </div>

                    </div>

                    <div class="accordion" id="payloadAccordion{{ $gatewayTransaction->id }}">

                        @foreach([
                            'request_payload' => 'Request Payload',
                            'response_payload' => 'Response Payload',
                            'callback_payload' => 'Callback Payload',
                        ] as $payloadField => $payloadTitle)

                            @php
                                $payloadValue =
                                    $gatewayTransaction->{$payloadField};

                                $payloadJson =
                                    $payloadValue
                                        ? json_encode(
                                            $payloadValue,
                                            JSON_PRETTY_PRINT
                                            | JSON_UNESCAPED_SLASHES
                                            | JSON_UNESCAPED_UNICODE
                                        )
                                        : null;
                            @endphp

                            <div class="accordion-item">

                                <h2 class="accordion-header">

                                    <button
                                        class="accordion-button collapsed"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#{{ $payloadField }}{{ $gatewayTransaction->id }}"
                                    >
                                        {{ $payloadTitle }}
                                    </button>

                                </h2>

                                <div
                                    id="{{ $payloadField }}{{ $gatewayTransaction->id }}"
                                    class="accordion-collapse collapse"
                                    data-bs-parent="#payloadAccordion{{ $gatewayTransaction->id }}"
                                >
                                    <div class="accordion-body">

                                        @if($payloadJson)

                                            <pre
                                                class="mb-0 p-3 rounded text-light bg-dark"
                                                style="
                                                    max-height: 320px;
                                                    overflow: auto;
                                                    white-space: pre-wrap;
                                                    word-break: break-word;
                                                    font-size: 12px;
                                                "
                                            >{{ $payloadJson }}</pre>

                                        @else

                                            <div class="text-muted">
                                                Tidak ada payload.
                                            </div>

                                        @endif

                                    </div>
                                </div>

                            </div>

                        @endforeach

                    </div>

                    <div class="d-flex flex-wrap gap-2 mt-4">

                        @if($gatewayTransaction->checkout_url)

                            <a
                                href="{{ $gatewayTransaction->checkout_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn btn-primary"
                            >
                                <i class="bi bi-box-arrow-up-right"></i>
                                Open Checkout
                            </a>

                        @endif

                        @if($gatewayTransaction->qr_url)

                            <a
                                href="{{ $gatewayTransaction->qr_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn btn-outline-primary"
                            >
                                <i class="bi bi-qr-code"></i>
                                Open QR
                            </a>

                        @endif

                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-light"
                        data-bs-dismiss="modal"
                    >
                        Tutup
                    </button>

                </div>

            </div>

        </div>
    </div>

@endforeach

<div
    id="copyToast"
    class="position-fixed top-0 end-0 p-3 invoice-copy-toast"
>

    <div
        class="toast align-items-center text-bg-success border-0"
        role="alert"
    >

        <div class="d-flex">

            <div class="toast-body">

                Payment link copied successfully

            </div>

            <button
                type="button"
                class="btn-close btn-close-white me-2 m-auto"
                data-bs-dismiss="toast"
            ></button>

        </div>

    </div>

</div>

<script>

function copyPaymentLink()
{
    const link =
        "{{ route('public.payment.show', $invoice->invoice_number) }}";

    const tempInput =
        document.createElement('input');

    tempInput.value = link;

    document.body.appendChild(tempInput);

    tempInput.select();

    document.execCommand('copy');

    document.body.removeChild(tempInput);

    const toastEl =
        document.querySelector('.toast');

    const toast =
        new bootstrap.Toast(toastEl);

    toast.show();
}

</script>

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>
@endsection