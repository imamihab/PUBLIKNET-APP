@extends('layouts.app')

@section('title', 'Payment History')

@push('styles')
<style>
    .payment-history-page {
        padding: 4px 0 28px;
    }

    .payment-history-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 24px;
    }

    .payment-history-title {
        margin: 0 0 6px;
        color: #0f172a;
        font-size: 28px;
        font-weight: 800;
        letter-spacing: -0.02em;
    }

    .payment-history-subtitle {
        display: flex;
        align-items: center;
        gap: 7px;
        margin: 0;
        color: #64748b;
        font-size: 14px;
    }

    .payment-history-back {
        min-height: 40px;
        padding: 0 16px;
        border-radius: 11px;
        font-size: 13px;
        font-weight: 700;
    }

    .payment-history-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 18px;
    }

    .payment-history-stat {
        position: relative;
        overflow: hidden;
        min-height: 110px;
        padding: 18px;
        border: 1px solid #e8edf3;
        border-radius: 18px;
        background: #ffffff;
        box-shadow: 0 8px 24px rgba(15, 23, 42, .05);
    }

    .payment-history-stat::after {
        position: absolute;
        right: -24px;
        bottom: -34px;
        width: 102px;
        height: 102px;
        border-radius: 50%;
        content: "";
    }

    .payment-history-stat-total::after {
        background: rgba(37, 99, 235, .12);
    }

    .payment-history-stat-paid::after {
        background: rgba(22, 163, 74, .12);
    }

    .payment-history-stat-outstanding::after {
        background: rgba(245, 158, 11, .15);
    }

    .payment-history-stat-label,
    .payment-history-stat-value,
    .payment-history-stat-amount {
        position: relative;
        z-index: 1;
    }

    .payment-history-stat-label {
        margin-bottom: 7px;
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
    }

    .payment-history-stat-value {
        margin-bottom: 5px;
        color: #0f172a;
        font-size: 25px;
        font-weight: 800;
        line-height: 1;
    }

    .payment-history-stat-amount {
        color: #475569;
        font-size: 12px;
        font-weight: 700;
    }

    .payment-history-card {
        overflow: hidden;
        border: 1px solid #e8edf3;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0 10px 28px rgba(15, 23, 42, .05);
    }

    .payment-history-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 18px 20px;
        border-bottom: 1px solid #eef2f7;
        background:
            linear-gradient(
                135deg,
                rgba(248, 250, 252, .98),
                rgba(255, 255, 255, .98)
            );
    }

    .payment-history-card-heading {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .payment-history-card-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        min-width: 42px;
        height: 42px;
        border-radius: 13px;
        background: #dcfce7;
        color: #15803d;
        font-size: 19px;
    }

    .payment-history-card-title {
        margin: 0;
        color: #0f172a;
        font-size: 16px;
        font-weight: 800;
    }

    .payment-history-card-description {
        margin: 2px 0 0;
        color: #94a3b8;
        font-size: 12px;
    }

    .payment-history-count {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 10px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #f8fafc;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .payment-history-table {
        margin: 0;
    }

    .payment-history-table thead th {
        padding: 13px 14px;
        border-bottom: 1px solid #e5e7eb;
        background: #f8fafc;
        color: #64748b;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .05em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .payment-history-table tbody td {
        padding: 15px 14px;
        border-color: #f1f5f9;
        color: #334155;
        font-size: 13px;
        vertical-align: middle;
    }

    .payment-history-table tbody tr:hover {
        background: #f8fbff;
    }

    .payment-history-invoice {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #0f172a;
        font-weight: 800;
        white-space: nowrap;
    }

    .payment-history-invoice-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        border-radius: 9px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 14px;
    }

    .payment-history-period,
    .payment-history-date {
        color: #64748b;
        white-space: nowrap;
    }

    .payment-history-amount {
        color: #15803d;
        font-weight: 800;
        white-space: nowrap;
    }

    .payment-history-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .payment-history-status::before {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
        content: "";
    }

    .payment-history-status-paid {
        background: #dcfce7;
        color: #15803d;
    }

    .payment-history-status-pending {
        background: #fef3c7;
        color: #b45309;
    }

    .payment-history-action {
        border-radius: 9px;
        font-size: 12px;
        font-weight: 700;
    }

    .payment-history-empty {
        padding: 56px 20px;
        text-align: center;
    }

    .payment-history-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 66px;
        height: 66px;
        margin: 0 auto 14px;
        border-radius: 18px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 29px;
    }

    .payment-history-empty-title {
        margin-bottom: 5px;
        color: #0f172a;
        font-size: 16px;
        font-weight: 800;
    }

    .payment-history-empty-description {
        margin: 0;
        color: #94a3b8;
        font-size: 13px;
    }

    @media (max-width: 767.98px) {
        .payment-history-header {
            flex-direction: column;
            align-items: stretch;
        }

        .payment-history-back {
            width: 100%;
        }

        .payment-history-summary {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
@php
    $invoiceCollection = collect($invoices);

    $paidInvoices = $invoiceCollection
        ->where('status', 'PAID');

    $outstandingInvoices = $invoiceCollection
        ->reject(
            fn ($invoice) =>
                $invoice->status === 'PAID'
        );

    $totalPaidAmount = $paidInvoices
        ->sum('amount');

    $totalOutstandingAmount = $outstandingInvoices
        ->sum('amount');
@endphp

<div class="container-fluid payment-history-page">

    <div class="payment-history-header">

        <div>
            <h1 class="payment-history-title">
                Payment History
            </h1>

            <p class="payment-history-subtitle">
                <i class="bi bi-person-circle"></i>
                {{ $service->customer->full_name }}
            </p>
        </div>

        <a
            href="{{ url()->previous() }}"
            class="btn btn-light border payment-history-back"
        >
            <i class="bi bi-arrow-left me-1"></i>
            Back
        </a>

    </div>

    <div class="payment-history-summary">

        <div class="payment-history-stat payment-history-stat-total">
            <div class="payment-history-stat-label">
                Total Invoice
            </div>

            <div class="payment-history-stat-value">
                {{ number_format($invoiceCollection->count()) }}
            </div>

            <div class="payment-history-stat-amount">
                Seluruh riwayat invoice pelanggan
            </div>
        </div>

        <div class="payment-history-stat payment-history-stat-paid">
            <div class="payment-history-stat-label">
                Total Paid
            </div>

            <div class="payment-history-stat-value">
                {{ number_format($paidInvoices->count()) }}
            </div>

            <div class="payment-history-stat-amount">
                Rp {{
                    number_format(
                        $totalPaidAmount,
                        0,
                        ',',
                        '.'
                    )
                }}
            </div>
        </div>

        <div class="payment-history-stat payment-history-stat-outstanding">
            <div class="payment-history-stat-label">
                Outstanding
            </div>

            <div class="payment-history-stat-value">
                {{ number_format($outstandingInvoices->count()) }}
            </div>

            <div class="payment-history-stat-amount">
                Rp {{
                    number_format(
                        $totalOutstandingAmount,
                        0,
                        ',',
                        '.'
                    )
                }}
            </div>
        </div>

    </div>

    <div class="payment-history-card">

        <div class="payment-history-card-header">

            <div class="payment-history-card-heading">
                <div class="payment-history-card-icon">
                    <i class="bi bi-clock-history"></i>
                </div>

                <div>
                    <h5 class="payment-history-card-title">
                        Invoice History
                    </h5>

                    <p class="payment-history-card-description">
                        Riwayat pembayaran dan status invoice pelanggan.
                    </p>
                </div>
            </div>

            <div class="payment-history-count">
                <i class="bi bi-receipt"></i>
                {{ $invoiceCollection->count() }} Invoice
            </div>

        </div>

        <div class="table-responsive">

            <table class="table payment-history-table align-middle mb-0">

                <thead>

                    <tr>
                        <th>Invoice</th>
                        <th>Period</th>
                        <th>Amount</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th>Paid At</th>
                        <th>Action</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($invoices as $invoice)

                        <tr>

                            <td>
                                <span class="payment-history-invoice">
                                    <span class="payment-history-invoice-icon">
                                        <i class="bi bi-receipt-cutoff"></i>
                                    </span>

                                    {{ $invoice->invoice_number }}
                                </span>
                            </td>

                            <td>
                                <span class="payment-history-period">
                                    {{ $invoice->period }}
                                </span>
                            </td>

                            <td>
                                <span class="payment-history-amount">
                                    Rp {{
                                        number_format(
                                            $invoice->amount,
                                            0,
                                            ',',
                                            '.'
                                        )
                                    }}
                                </span>
                            </td>

                            <td>
                                <span class="payment-history-date">
                                    {{
                                        \Carbon\Carbon::parse(
                                            $invoice->due_date
                                        )->format('d M Y')
                                    }}
                                </span>
                            </td>

                            <td>
                                @if($invoice->status == 'PAID')

                                    <span class="payment-history-status payment-history-status-paid">
                                        PAID
                                    </span>

                                @else

                                    <span class="payment-history-status payment-history-status-pending">
                                        {{ $invoice->status }}
                                    </span>

                                @endif
                            </td>

                            <td>
                                <span class="payment-history-date">
                                    {{ $invoice->paid_at ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <a
                                    href="{{ route(
                                        'billing.invoice.show',
                                        $invoice->id
                                    ) }}"
                                    class="btn btn-sm btn-primary payment-history-action"
                                >
                                    <i class="bi bi-eye me-1"></i>
                                    Detail
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">
                                <div class="payment-history-empty">

                                    <div class="payment-history-empty-icon">
                                        <i class="bi bi-receipt"></i>
                                    </div>

                                    <div class="payment-history-empty-title">
                                        Belum ada riwayat invoice
                                    </div>

                                    <p class="payment-history-empty-description">
                                        Riwayat pembayaran pelanggan akan tampil di halaman ini.
                                    </p>

                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection