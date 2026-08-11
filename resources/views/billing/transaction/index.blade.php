@extends('layouts.app')

@section('title', 'Transaction')

@push('styles')
<style>
    .transaction-page {
        padding: 0 0 20px;
    }

    .transaction-hero {
        position: relative;
        overflow: hidden;
        margin-bottom: 18px;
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

    .transaction-hero::before,
    .transaction-hero::after {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, .08);
        content: "";
    }

    .transaction-hero::before {
        top: -100px;
        right: 170px;
        width: 250px;
        height: 250px;
    }

    .transaction-hero::after {
        right: -70px;
        bottom: -150px;
        width: 330px;
        height: 330px;
    }

    .transaction-hero-content {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .transaction-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 11px;
        padding: 6px 10px;
        border: 1px solid rgba(255,255,255,.18);
        border-radius: 999px;
        background: rgba(255,255,255,.10);
        color: rgba(255,255,255,.92);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .05em;
        text-transform: uppercase;
    }

    .transaction-title {
        margin: 0 0 7px;
        color: #ffffff;
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .transaction-subtitle {
        max-width: 650px;
        margin: 0;
        color: rgba(255,255,255,.76);
        font-size: 13px;
        line-height: 1.7;
    }

    .transaction-hero-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(135px, 1fr));
        gap: 9px;
        min-width: 650px;
    }

    .transaction-hero-stat {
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

    .transaction-hero-stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        min-width: 34px;
        height: 34px;
        border-radius: 10px;
        background: rgba(255,255,255,.14);
        color: #ffffff;
        font-size: 14px;
    }

    .transaction-hero-stat span {
        display: block;
        margin-bottom: 3px;
        color: rgba(255,255,255,.70);
        font-size: 8px;
        font-weight: 700;
    }

    .transaction-hero-stat strong {
        display: block;
        color: #ffffff;
        font-size: 18px;
        font-weight: 800;
        line-height: 1;
    }

    .transaction-hero-stat small {
        display: block;
        margin-top: 5px;
        color: rgba(255,255,255,.72);
        font-size: 8px;
        font-weight: 700;
        white-space: nowrap;
    }

    .transaction-card {
        overflow: hidden;
        border: 1px solid #e8edf3;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0 10px 28px rgba(15, 23, 42, .05);
    }

    .transaction-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
        padding: 14px 16px;
        border-bottom: 1px solid #eef2f7;
        background:
            linear-gradient(
                135deg,
                rgba(248, 250, 252, .98),
                rgba(255, 255, 255, .98)
            );
    }

    .transaction-card-heading {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .transaction-card-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        min-width: 36px;
        height: 36px;
        border-radius: 11px;
        background: #dbeafe;
        color: #2563eb;
        font-size: 16px;
    }

    .transaction-card-title {
        margin: 0;
        color: #0f172a;
        font-size: 16px;
        font-weight: 800;
    }

    .transaction-card-description {
        margin: 2px 0 0;
        color: #94a3b8;
        font-size: 12px;
    }

    .transaction-count {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 9px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #f8fafc;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .transaction-table {
        margin: 0;
    }

    .transaction-table thead th {
        padding: 10px 12px;
        border-bottom: 1px solid #e5e7eb;
        background: #f8fafc;
        color: #64748b;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .05em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .transaction-table tbody td {
        padding: 11px 12px;
        border-color: #f1f5f9;
        color: #334155;
        font-size: 13px;
        vertical-align: middle;
    }

    .transaction-table tbody tr:hover {
        background: #f8fbff;
    }

    .transaction-invoice {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #0f172a;
        font-weight: 800;
        white-space: nowrap;
    }

    .transaction-invoice-icon {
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

    .transaction-customer {
        color: #0f172a;
        font-weight: 700;
    }

    .transaction-method {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 9px;
        border-radius: 9px;
        background: #f5f3ff;
        color: #6d28d9;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .transaction-gateway {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #475569;
        font-weight: 700;
        white-space: nowrap;
    }

    .transaction-amount {
        color: #15803d;
        font-weight: 800;
        white-space: nowrap;
    }

    .transaction-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .transaction-status::before {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
        content: "";
    }

    .transaction-status-success {
        background: #dcfce7;
        color: #15803d;
    }

    .transaction-status-failed {
        background: #fee2e2;
        color: #b91c1c;
    }

    .transaction-status-refund {
        background: #e2e8f0;
        color: #475569;
    }

    .transaction-status-pending {
        background: #fef3c7;
        color: #b45309;
    }

    .transaction-paid-at {
        color: #64748b;
        white-space: nowrap;
    }

    .transaction-empty {
        padding: 56px 20px;
        text-align: center;
    }

    .transaction-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 66px;
        height: 66px;
        margin: 0 auto 14px;
        border-radius: 14px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 29px;
    }

    .transaction-empty-title {
        margin-bottom: 5px;
        color: #0f172a;
        font-size: 16px;
        font-weight: 800;
    }

    .transaction-empty-description {
        margin: 0;
        color: #94a3b8;
        font-size: 13px;
    }


    .transaction-search-wrap {
        position: relative;
    }

    .transaction-search-inline {
        width: 260px;
    }

    .transaction-search-wrap .bi-search {
        position: absolute;
        top: 50%;
        left: 13px;
        z-index: 2;
        color: #94a3b8;
        transform: translateY(-50%);
    }

    .transaction-search-input {
        min-height: 36px;
        padding-left: 36px;
        padding-right: 10px;
        border-color: #dbe3ee;
        border-radius: 9px;
        font-size: 12px;
    }

    .transaction-search-input:focus {
        border-color: #93c5fd;
        box-shadow: 0 0 0 .2rem rgba(37, 99, 235, .10);
    }

    .transaction-search-button,
    .transaction-reset-button {
        min-height: 38px;
        padding: 0 14px;
        border-radius: 11px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .transaction-filter-empty {
        display: none;
        padding: 48px 20px;
        text-align: center;
    }

    @media (max-width: 1199.98px) {
        .transaction-hero-content {
            align-items: stretch;
            flex-direction: column;
        }

        .transaction-hero-stats {
            width: 100%;
            min-width: 0;
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }

    @media (max-width: 767.98px) {
        .transaction-hero {
            padding: 22px;
        }

        .transaction-title {
            font-size: 24px;
        }

        .transaction-hero-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .transaction-search-inline {
            width: 100%;
        }

        .transaction-card-header > .d-flex {
            width: 100%;
        }

        .transaction-search-button,
        .transaction-reset-button {
            flex: 1 1 auto;
        }
    }

    @media (max-width: 480px) {
        .transaction-hero-stats {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
@php
    $transactionCollection = collect($transactions);

    $successTransactions = $transactionCollection
        ->where('status', 'SUCCESS');

    $pendingTransactions = $transactionCollection
        ->where('status', 'PENDING');

    $failedTransactions = $transactionCollection
        ->where('status', 'FAILED');

    $totalAmount = $transactionCollection
        ->sum('amount');

    $successAmount = $successTransactions
        ->sum('amount');

    $pendingAmount = $pendingTransactions
        ->sum('amount');

    $failedAmount = $failedTransactions
        ->sum('amount');
@endphp

<div class="container-fluid transaction-page">

    <section class="transaction-hero">

        <div class="transaction-hero-content">

            <div>

                <div class="transaction-badge">
                    <i class="bi bi-credit-card-2-front"></i>
                    Billing Transaction
                </div>

                <h1 class="transaction-title">
                    Transaction
                </h1>

                <p class="transaction-subtitle">
                    Monitor transaksi pembayaran customer, status pembayaran,
                    gateway, dan total nilai transaksi.
                </p>

            </div>

            <div class="transaction-hero-stats">

                <div class="transaction-hero-stat">

                    <div class="transaction-hero-stat-icon">
                        <i class="bi bi-receipt"></i>
                    </div>

                    <div>
                        <span>Total Transaction</span>
                        <strong>
                            {{ number_format($transactionCollection->count()) }}
                        </strong>
                        <small>
                            Rp {{ number_format($totalAmount, 0, ',', '.') }}
                        </small>
                    </div>

                </div>

                <div class="transaction-hero-stat">

                    <div class="transaction-hero-stat-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>

                    <div>
                        <span>Success</span>
                        <strong>
                            {{ number_format($successTransactions->count()) }}
                        </strong>
                        <small>
                            Rp {{ number_format($successAmount, 0, ',', '.') }}
                        </small>
                    </div>

                </div>

                <div class="transaction-hero-stat">

                    <div class="transaction-hero-stat-icon">
                        <i class="bi bi-hourglass-split"></i>
                    </div>

                    <div>
                        <span>Pending</span>
                        <strong>
                            {{ number_format($pendingTransactions->count()) }}
                        </strong>
                        <small>
                            Rp {{ number_format($pendingAmount, 0, ',', '.') }}
                        </small>
                    </div>

                </div>

                <div class="transaction-hero-stat">

                    <div class="transaction-hero-stat-icon">
                        <i class="bi bi-x-circle"></i>
                    </div>

                    <div>
                        <span>Failed</span>
                        <strong>
                            {{ number_format($failedTransactions->count()) }}
                        </strong>
                        <small>
                            Rp {{ number_format($failedAmount, 0, ',', '.') }}
                        </small>
                    </div>

                </div>

            </div>

        </div>

    </section>


    <div class="transaction-card">

        <div class="transaction-card-header">

            <div class="transaction-card-heading">
                <div class="transaction-card-icon">
                    <i class="bi bi-credit-card-2-front"></i>
                </div>

                <div>
                    <h5 class="transaction-card-title">
                        Payment Transactions
                    </h5>

                    <p class="transaction-card-description">
                        Riwayat transaksi pembayaran customer.
                    </p>
                </div>
            </div>

            <div class="d-flex align-items-center flex-wrap gap-2 justify-content-end">

                <div class="transaction-search-wrap transaction-search-inline">
                    <i class="bi bi-search"></i>

                    <input
                        type="text"
                        id="transactionSearchInput"
                        class="form-control transaction-search-input"
                        placeholder="Cari transaksi..."
                    >
                </div>

                <button
                    type="button"
                    id="transactionSearchButton"
                    class="btn btn-primary transaction-search-button"
                >
                    <i class="bi bi-search me-1"></i>
                    Search
                </button>

                <button
                    type="button"
                    id="transactionResetButton"
                    class="btn btn-light border transaction-reset-button"
                >
                    <i class="bi bi-arrow-counterclockwise me-1"></i>
                    Reset
                </button>

                <div class="transaction-count">
                    <i class="bi bi-receipt"></i>
                    {{ $transactionCollection->count() }} Transaction
                </div>

            </div>

        </div>

        <div class="table-responsive">

            <table class="table transaction-table align-middle">

                <thead>

                    <tr>
                        <th>Invoice</th>
                        <th>Customer</th>
                        <th>Method</th>
                        <th>Gateway</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Paid At</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($transactions as $trx)

                        <tr
                            class="transaction-data-row"
                            data-search="{{
                                strtolower(
                                    implode(
                                        ' ',
                                        [
                                            $trx->invoice->invoice_number ?? '',
                                            $trx->customer->full_name
                                                ?? $trx->customer->name
                                                ?? $trx->invoice?->customer?->full_name
                                                ?? $trx->invoice?->customer?->name
                                                ?? '',
                                            $trx->payment_method ?? '',
                                            $trx->gateway_name ?? '',
                                            $trx->status ?? '',
                                            $trx->paid_at ?? '',
                                        ]
                                    )
                                )
                            }}"
                        >

                            <td>
                                <span class="transaction-invoice">
                                    <span class="transaction-invoice-icon">
                                        <i class="bi bi-receipt-cutoff"></i>
                                    </span>

                                    {{ $trx->invoice->invoice_number ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="transaction-customer">
                                    {{
                                        $trx->customer->full_name
                                        ?? $trx->customer->name
                                        ?? $trx->invoice?->customer?->full_name
                                        ?? $trx->invoice?->customer?->name
                                        ?? '-'
                                    }}
                                </span>
                            </td>

                            <td>
                                <span class="transaction-method">
                                    <i class="bi bi-wallet2"></i>
                                    {{ $trx->payment_method ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="transaction-gateway">
                                    <i class="bi bi-diagram-3"></i>
                                    {{ $trx->gateway_name ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="transaction-amount">
                                    Rp {{
                                        number_format(
                                            $trx->amount,
                                            0,
                                            ',',
                                            '.'
                                        )
                                    }}
                                </span>
                            </td>

                            <td>
                                @if($trx->status == 'SUCCESS')

                                    <span class="transaction-status transaction-status-success">
                                        SUCCESS
                                    </span>

                                @elseif($trx->status == 'FAILED')

                                    <span class="transaction-status transaction-status-failed">
                                        FAILED
                                    </span>

                                @elseif($trx->status == 'REFUND')

                                    <span class="transaction-status transaction-status-refund">
                                        REFUND
                                    </span>

                                @else

                                    <span class="transaction-status transaction-status-pending">
                                        PENDING
                                    </span>

                                @endif
                            </td>

                            <td>
                                <span class="transaction-paid-at">
                                    {{ $trx->paid_at ?? '-' }}
                                </span>
                            </td>

                        </tr>


                    <tr
                        id="transactionFilterEmptyRow"
                        style="display:none;"
                    >
                        <td colspan="7">
                            <div class="transaction-empty transaction-filter-empty d-block">

                                <div class="transaction-empty-icon">
                                    <i class="bi bi-search"></i>
                                </div>

                                <div class="transaction-empty-title">
                                    Data tidak ditemukan
                                </div>

                                <p class="transaction-empty-description">
                                    Tidak ada transaksi yang sesuai dengan pencarian.
                                </p>

                            </div>
                        </td>
                    </tr>

                    @empty

                        <tr>
                            <td colspan="7">
                                <div class="transaction-empty">

                                    <div class="transaction-empty-icon">
                                        <i class="bi bi-credit-card"></i>
                                    </div>

                                    <div class="transaction-empty-title">
                                        Belum ada transaksi
                                    </div>

                                    <p class="transaction-empty-description">
                                        Data transaksi pembayaran customer akan tampil di halaman ini.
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


<script>
document.addEventListener(
    'DOMContentLoaded',
    function () {
        const searchInput =
            document.getElementById(
                'transactionSearchInput'
            );

        const searchButton =
            document.getElementById(
                'transactionSearchButton'
            );

        const resetButton =
            document.getElementById(
                'transactionResetButton'
            );

        const rows = Array.from(
            document.querySelectorAll(
                '.transaction-data-row'
            )
        );

        const emptyRow =
            document.getElementById(
                'transactionFilterEmptyRow'
            );

        function applyTransactionSearch()
        {
            const keyword =
                (
                    searchInput?.value
                    || ''
                )
                .trim()
                .toLowerCase();

            let visibleCount = 0;

            rows.forEach(
                function (row) {
                    const visible =
                        !keyword
                        || (
                            row.dataset.search
                            || ''
                        ).includes(keyword);

                    row.style.display =
                        visible
                            ? ''
                            : 'none';

                    if (visible) {
                        visibleCount++;
                    }
                }
            );

            if (emptyRow) {
                emptyRow.style.display =
                    rows.length > 0
                    && visibleCount === 0
                        ? ''
                        : 'none';
            }
        }

        searchButton?.addEventListener(
            'click',
            applyTransactionSearch
        );

        searchInput?.addEventListener(
            'keydown',
            function (event) {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    applyTransactionSearch();
                }
            }
        );

        resetButton?.addEventListener(
            'click',
            function () {
                if (searchInput) {
                    searchInput.value = '';
                }

                applyTransactionSearch();
                searchInput?.focus();
            }
        );
    }
);
</script>

@endsection