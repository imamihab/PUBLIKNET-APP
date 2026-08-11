@extends('portal.layouts.app')

@section('title', 'Invoice - Customer Portal')

@section('content')

<div class="invoice-page">

    <section class="invoice-hero">

        <div class="invoice-hero-content">

            <div>

                <div class="invoice-hero-badge">
                    <i class="bi bi-receipt"></i>
                    Billing & Invoice
                </div>

                <h1>
                    Invoice Saya
                </h1>

                <p>
                    Lihat tagihan, status pembayaran, dan riwayat invoice
                    layanan Anda dalam satu halaman.
                </p>

            </div>

            <div class="invoice-hero-summary">

                <span>Total Outstanding</span>

                <strong>
                    Rp {{
                        number_format(
                            (float) $totalOutstanding,
                            0,
                            ',',
                            '.'
                        )
                    }}
                </strong>

                <small>
                    Tagihan yang masih harus dibayar
                </small>

            </div>

        </div>

    </section>

    <div class="row g-3 mb-4">

        <div class="col-xl-3 col-md-6">

            <div class="invoice-stat-card">

                <div>

                    <span>Total Invoice</span>

                    <strong>
                        {{ $totalInvoices }}
                    </strong>

                    <small>
                        Seluruh invoice
                    </small>

                </div>

                <div class="invoice-stat-icon icon-blue">
                    <i class="bi bi-receipt-cutoff"></i>
                </div>

            </div>

        </div>

        <div class="col-xl-3 col-md-6">

            <div class="invoice-stat-card">

                <div>

                    <span>Paid Invoice</span>

                    <strong>
                        {{ $paidInvoices }}
                    </strong>

                    <small class="text-success">
                        Pembayaran selesai
                    </small>

                </div>

                <div class="invoice-stat-icon icon-green">
                    <i class="bi bi-check-circle"></i>
                </div>

            </div>

        </div>

        <div class="col-xl-3 col-md-6">

            <div class="invoice-stat-card">

                <div>

                    <span>Unpaid Invoice</span>

                    <strong>
                        {{ $unpaidInvoices }}
                    </strong>

                    <small class="text-warning">
                        Menunggu pembayaran
                    </small>

                </div>

                <div class="invoice-stat-icon icon-amber">
                    <i class="bi bi-clock-history"></i>
                </div>

            </div>

        </div>

        <div class="col-xl-3 col-md-6">

            <div class="invoice-stat-card invoice-outstanding-card">

                <div>

                    <span>Total Outstanding</span>

                    <strong class="invoice-money">
                        Rp {{
                            number_format(
                                (float) $totalOutstanding,
                                0,
                                ',',
                                '.'
                            )
                        }}
                    </strong>

                    <small>
                        Belum dibayar
                    </small>

                </div>

                <div class="invoice-stat-icon icon-white">
                    <i class="bi bi-wallet2"></i>
                </div>

            </div>

        </div>

    </div>

    <section class="invoice-card">

        <div class="invoice-card-header">

            <div>

                <h2>
                    Riwayat Invoice
                </h2>

                <p>
                    Daftar invoice layanan pelanggan.
                </p>

            </div>

            <form
                method="GET"
                action="{{ route('portal.invoices.index') }}"
                class="invoice-filter"
            >

                <select
                    name="status"
                    class="form-select"
                    onchange="this.form.submit()"
                >
                    @foreach([
                        'ALL' => 'Semua Status',
                        'UNPAID' => 'Unpaid',
                        'PENDING' => 'Pending',
                        'OVERDUE' => 'Overdue',
                        'PAID' => 'Paid',
                        'FAILED' => 'Failed',
                    ] as $value => $label)

                        <option
                            value="{{ $value }}"
                            @selected($status === $value)
                        >
                            {{ $label }}
                        </option>

                    @endforeach
                </select>

            </form>

        </div>

        <div class="invoice-card-body">

            <div class="table-responsive">

                <table class="table invoice-table align-middle mb-0">

                    <thead>

                        <tr>
                            <th>Invoice</th>
                            <th>Period</th>
                            <th>Due Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($invoices as $invoice)

                            @php
                                $invoiceStatus = strtoupper(
                                    (string) $invoice->status
                                );

                                $statusClass = match ($invoiceStatus) {
                                    'PAID' => 'status-paid',
                                    'OVERDUE' => 'status-overdue',
                                    'PENDING' => 'status-pending',
                                    'FAILED' => 'status-failed',
                                    default => 'status-unpaid',
                                };
                            @endphp

                            <tr>

                                <td>

                                    <div class="invoice-number">
                                        {{ $invoice->invoice_number }}
                                    </div>

                                    <small>
                                        {{ $invoice->service?->username ?? 'Layanan pelanggan' }}
                                    </small>

                                </td>

                                <td>
                                    {{ $invoice->period ?? '-' }}
                                </td>

                                <td>
                                    {{ $invoice->due_date?->format('d M Y') ?? '-' }}
                                </td>

                                <td class="invoice-amount">
                                    Rp {{
                                        number_format(
                                            (float) $invoice->amount,
                                            0,
                                            ',',
                                            '.'
                                        )
                                    }}
                                </td>

                                <td>

                                    <span class="invoice-status {{ $statusClass }}">
                                        <i class="bi bi-circle-fill"></i>
                                        {{ $invoiceStatus }}
                                    </span>

                                </td>

                                <td class="text-end">

                                    <a
                                        href="{{ route('portal.invoices.show', $invoice) }}"
                                        class="invoice-detail-btn"
                                    >
                                        Detail
                                        <i class="bi bi-arrow-right"></i>
                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6">

                                    <div class="invoice-empty">

                                        <div>
                                            <i class="bi bi-receipt"></i>
                                        </div>

                                        <strong>
                                            Invoice belum tersedia
                                        </strong>

                                        <span>
                                            Invoice layanan Anda akan muncul di sini.
                                        </span>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            @if($invoices->hasPages())

                <div class="invoice-pagination">
                    {{ $invoices->links() }}
                </div>

            @endif

        </div>

    </section>

</div>

@endsection

@push('styles')

<style>
    .invoice-page {
        padding-bottom: 30px;
    }

    .invoice-hero {
        position: relative;
        overflow: hidden;
        margin-bottom: 22px;
        padding: 28px;
        border-radius: 22px;
        background: linear-gradient(135deg, #172554, #1e3a8a 52%, #2563eb);
        color: #ffffff;
        box-shadow: 0 16px 34px rgba(37, 99, 235, .20);
    }

    .invoice-hero::before,
    .invoice-hero::after {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, .08);
        content: "";
    }

    .invoice-hero::before {
        top: -90px;
        right: 120px;
        width: 220px;
        height: 220px;
    }

    .invoice-hero::after {
        right: -50px;
        bottom: -110px;
        width: 260px;
        height: 260px;
    }

    .invoice-hero-content {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .invoice-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 12px;
        padding: 6px 10px;
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 999px;
        background: rgba(255, 255, 255, .10);
        font-size: 10px;
        font-weight: 800;
    }

    .invoice-hero h1 {
        margin: 0 0 8px;
        font-size: 30px;
        font-weight: 800;
    }

    .invoice-hero p {
        max-width: 700px;
        margin: 0;
        color: rgba(255, 255, 255, .78);
        font-size: 13px;
        line-height: 1.7;
    }

    .invoice-hero-summary {
        min-width: 260px;
        padding: 17px 19px;
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 16px;
        background: rgba(255, 255, 255, .12);
        backdrop-filter: blur(8px);
    }

    .invoice-hero-summary span,
    .invoice-hero-summary small {
        display: block;
        color: rgba(255, 255, 255, .72);
        font-size: 9px;
    }

    .invoice-hero-summary strong {
        display: block;
        margin: 5px 0;
        font-size: 23px;
        font-weight: 800;
    }

    .invoice-stat-card {
        display: flex;
        min-height: 130px;
        align-items: center;
        justify-content: space-between;
        padding: 20px;
        border: 1px solid #e6ebf2;
        border-radius: 18px;
        background: #ffffff;
        box-shadow: 0 8px 24px rgba(15, 23, 42, .05);
    }

    .invoice-stat-card span {
        display: block;
        margin-bottom: 7px;
        color: #64748b;
        font-size: 11px;
        font-weight: 700;
    }

    .invoice-stat-card strong {
        display: block;
        margin-bottom: 4px;
        color: #0f172a;
        font-size: 27px;
        font-weight: 800;
    }

    .invoice-stat-card small {
        color: #94a3b8;
        font-size: 9px;
    }

    .invoice-stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 47px;
        min-width: 47px;
        height: 47px;
        border-radius: 14px;
        font-size: 18px;
    }

    .icon-blue {
        background: #dbeafe;
        color: #2563eb;
    }

    .icon-green {
        background: #dcfce7;
        color: #15803d;
    }

    .icon-amber {
        background: #fef3c7;
        color: #b45309;
    }

    .icon-white {
        background: rgba(255, 255, 255, .15);
        color: #ffffff;
    }

    .invoice-outstanding-card {
        border-color: transparent;
        background: linear-gradient(135deg, #0f766e, #0d9488);
    }

    .invoice-outstanding-card span,
    .invoice-outstanding-card small {
        color: rgba(255, 255, 255, .75);
    }

    .invoice-outstanding-card .invoice-money {
        color: #ffffff;
        font-size: 20px;
    }

    .invoice-card {
        overflow: hidden;
        border: 1px solid #e6ebf2;
        border-radius: 18px;
        background: #ffffff;
        box-shadow: 0 8px 26px rgba(15, 23, 42, .05);
    }

    .invoice-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 18px 20px;
        border-bottom: 1px solid #eef2f7;
    }

    .invoice-card-header h2 {
        margin: 0 0 3px;
        color: #0f172a;
        font-size: 15px;
        font-weight: 800;
    }

    .invoice-card-header p {
        margin: 0;
        color: #94a3b8;
        font-size: 10px;
    }

    .invoice-filter {
        width: 180px;
    }

    .invoice-filter .form-select {
        min-height: 38px;
        border: 1px solid #dbe4ef;
        border-radius: 10px;
        font-size: 10px;
    }

    .invoice-table thead th {
        padding: 12px 14px;
        border-bottom: 1px solid #e6ebf2;
        background: #f8fafc;
        color: #64748b;
        font-size: 8px;
        font-weight: 800;
        letter-spacing: .05em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .invoice-table tbody td {
        padding: 14px;
        border-color: #eef2f7;
        color: #334155;
        font-size: 10px;
    }

    .invoice-number {
        color: #0f172a;
        font-size: 10px;
        font-weight: 800;
    }

    .invoice-table td small {
        color: #94a3b8;
        font-size: 8px;
    }

    .invoice-amount {
        color: #0f172a !important;
        font-weight: 800;
        white-space: nowrap;
    }

    .invoice-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 8px;
        border-radius: 999px;
        font-size: 8px;
        font-weight: 800;
    }

    .invoice-status i {
        font-size: 5px;
    }

    .status-paid {
        background: #dcfce7;
        color: #15803d;
    }

    .status-unpaid {
        background: #fee2e2;
        color: #b91c1c;
    }

    .status-pending {
        background: #fef3c7;
        color: #b45309;
    }

    .status-overdue {
        background: #ffedd5;
        color: #c2410c;
    }

    .status-failed {
        background: #f1f5f9;
        color: #475569;
    }

    .invoice-detail-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        min-height: 31px;
        padding: 0 10px;
        border-radius: 8px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 8px;
        font-weight: 800;
        text-decoration: none;
    }

    .invoice-detail-btn:hover {
        background: #2563eb;
        color: #ffffff;
    }

    .invoice-empty {
        display: flex;
        min-height: 280px;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        text-align: center;
    }

    .invoice-empty > div {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 58px;
        height: 58px;
        margin-bottom: 12px;
        border-radius: 16px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 22px;
    }

    .invoice-empty strong {
        margin-bottom: 4px;
        color: #334155;
        font-size: 12px;
    }

    .invoice-empty span {
        color: #94a3b8;
        font-size: 9px;
    }

    .invoice-pagination {
        padding: 16px 20px;
        border-top: 1px solid #eef2f7;
    }

    @media (max-width: 767.98px) {
        .invoice-hero-content,
        .invoice-card-header {
            align-items: stretch;
            flex-direction: column;
        }

        .invoice-hero-summary,
        .invoice-filter {
            width: 100%;
            min-width: 0;
        }
    }
</style>

@endpush
