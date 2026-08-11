@extends('portal.layouts.app')

@section('title', 'Detail Invoice - Customer Portal')

@section('content')

@php
    $invoiceStatus = strtoupper(
        (string) $invoice->status
    );

    $statusClass = match ($invoiceStatus) {
        'PAID' => 'detail-status-paid',
        'OVERDUE' => 'detail-status-overdue',
        'PENDING' => 'detail-status-pending',
        'FAILED' => 'detail-status-failed',
        default => 'detail-status-unpaid',
    };

    /*
     * Link pembayaran per invoice.
     *
     * Prioritas:
     * 1. Checkout URL transaksi gateway terbaru.
     * 2. Route halaman pembayaran invoice milik aplikasi.
     * 3. Fallback URL /payment/{invoice_number}.
     */
    $latestPaymentTransaction =
        $invoice->latestPaymentTransaction;

    $gatewayPaymentUrl =
        $latestPaymentTransaction?->checkout_url
        ?? $latestPaymentTransaction?->payment_url
        ?? $latestPaymentTransaction?->payment_checkout_url
        ?? null;

    $invoicePaymentUrl = null;

    if (\Illuminate\Support\Facades\Route::has('payment.show')) {
        $invoicePaymentUrl = route(
            'payment.show',
            $invoice->invoice_number
        );
    } elseif (
        \Illuminate\Support\Facades\Route::has(
            'public.payment.show'
        )
    ) {
        $invoicePaymentUrl = route(
            'public.payment.show',
            $invoice->invoice_number
        );
    } elseif (
        \Illuminate\Support\Facades\Route::has(
            'customer.payment.show'
        )
    ) {
        $invoicePaymentUrl = route(
            'customer.payment.show',
            $invoice->invoice_number
        );
    } else {
        $invoicePaymentUrl = url(
            '/payment/'
            . rawurlencode(
                (string) $invoice->invoice_number
            )
        );
    }

    $paymentUrl =
        $gatewayPaymentUrl
        ?? $invoicePaymentUrl;
@endphp

<div class="invoice-detail-page">

    <div class="invoice-detail-top">

        <a
            href="{{ route('portal.invoices.index') }}"
            class="invoice-back-btn"
        >
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>

        <span class="invoice-detail-status {{ $statusClass }}">
            <i class="bi bi-circle-fill"></i>
            {{ $invoiceStatus }}
        </span>

    </div>

    <section class="invoice-detail-hero">

        <div>

            <div class="invoice-detail-eyebrow">
                Invoice Detail
            </div>

            <h1>
                {{ $invoice->invoice_number }}
            </h1>

            <p>
                Detail tagihan layanan pelanggan PublikNet.
            </p>

        </div>

        <div class="invoice-detail-total">

            <span>Total Tagihan</span>

            <strong>
                Rp {{
                    number_format(
                        (float) $invoice->amount,
                        0,
                        ',',
                        '.'
                    )
                }}
            </strong>

            <small>
                Jatuh tempo:
                {{ $invoice->due_date?->format('d M Y') ?? '-' }}
            </small>

        </div>

    </section>

    <div class="row g-4">

        <div class="col-xl-8">

            <section class="invoice-detail-card">

                <div class="invoice-detail-card-header">

                    <div>
                        <h2>Informasi Invoice</h2>
                        <p>Rincian tagihan dan periode layanan.</p>
                    </div>

                    <i class="bi bi-receipt"></i>

                </div>

                <div class="invoice-detail-card-body">

                    <div class="invoice-info-grid">

                        <div class="invoice-info-item">
                            <span>Invoice Number</span>
                            <strong>{{ $invoice->invoice_number }}</strong>
                        </div>

                        <div class="invoice-info-item">
                            <span>Period</span>
                            <strong>{{ $invoice->period ?? '-' }}</strong>
                        </div>

                        <div class="invoice-info-item">
                            <span>Coverage Start</span>
                            <strong>
                                {{ $invoice->coverage_start?->format('d M Y') ?? '-' }}
                            </strong>
                        </div>

                        <div class="invoice-info-item">
                            <span>Coverage End</span>
                            <strong>
                                {{ $invoice->coverage_end?->format('d M Y') ?? '-' }}
                            </strong>
                        </div>

                        <div class="invoice-info-item">
                            <span>Due Date</span>
                            <strong>
                                {{ $invoice->due_date?->format('d M Y') ?? '-' }}
                            </strong>
                        </div>

                        <div class="invoice-info-item">
                            <span>Paid At</span>
                            <strong>
                                {{ $invoice->paid_at?->format('d M Y H:i') ?? '-' }}
                            </strong>
                        </div>

                        <div class="invoice-info-item">
                            <span>Service Username</span>
                            <strong>
                                {{ $invoice->service?->username ?? '-' }}
                            </strong>
                        </div>

                        <div class="invoice-info-item">
                            <span>Package</span>
                            <strong>
                                {{ $invoice->service?->package_name ?? '-' }}
                            </strong>
                        </div>

                    </div>

                </div>

            </section>

            <section class="invoice-detail-card mt-4">

                <div class="invoice-detail-card-header">

                    <div>
                        <h2>Payment History</h2>
                        <p>Riwayat pembayaran invoice.</p>
                    </div>

                    <i class="bi bi-credit-card"></i>

                </div>

                <div class="invoice-detail-card-body p-0">

                    <div class="table-responsive">

                        <table class="table payment-history-table align-middle mb-0">

                            <thead>

                                <tr>
                                    <th>Reference</th>
                                    <th>Gateway</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                </tr>

                            </thead>

                            <tbody>

                                @forelse($invoice->paymentTransactions as $transaction)

                                    <tr>

                                        <td>
                                            {{
                                                $transaction->reference
                                                ?? $transaction->merchant_ref
                                                ?? '-'
                                            }}
                                        </td>

                                        <td>
                                            {{
                                                $transaction->gateway_name
                                                ?? $transaction->provider
                                                ?? '-'
                                            }}
                                        </td>

                                        <td>
                                            <strong>
                                                {{ $transaction->status ?? '-' }}
                                            </strong>
                                        </td>

                                        <td>
                                            {{
                                                $transaction->created_at
                                                    ?->format('d M Y H:i')
                                                ?? '-'
                                            }}
                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td
                                            colspan="4"
                                            class="text-center py-4 text-muted"
                                        >
                                            Belum ada transaksi pembayaran.
                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </section>

        </div>

        <div class="col-xl-4">

            <section class="invoice-payment-card">

                <div class="invoice-payment-icon">
                    <i class="bi bi-wallet2"></i>
                </div>

                <h2>
                    Payment Summary
                </h2>

                <div class="invoice-payment-row">

                    <span>Subtotal</span>

                    <strong>
                        Rp {{
                            number_format(
                                (float) $invoice->amount,
                                0,
                                ',',
                                '.'
                            )
                        }}
                    </strong>

                </div>

                <div class="invoice-payment-row">

                    <span>Status</span>

                    <strong>
                        {{ $invoiceStatus }}
                    </strong>

                </div>

                <div class="invoice-payment-row">

                    <span>Payment Method</span>

                    <strong>
                        {{ $invoice->payment_method ?? '-' }}
                    </strong>

                </div>

                <div class="invoice-payment-total">

                    <span>Total</span>

                    <strong>
                        Rp {{
                            number_format(
                                (float) $invoice->amount,
                                0,
                                ',',
                                '.'
                            )
                        }}
                    </strong>

                </div>

                @if($invoiceStatus !== 'PAID')

                    <div class="invoice-payment-link-box">

                        <span>
                            Link Pembayaran Invoice
                        </span>

                        <div class="invoice-payment-link-row">

                            <input
                                type="text"
                                id="invoicePaymentLink"
                                value="{{ $paymentUrl }}"
                                readonly
                            >

                            <button
                                type="button"
                                class="invoice-copy-btn"
                                id="copyInvoicePaymentLink"
                                data-link="{{ $paymentUrl }}"
                                title="Salin link pembayaran"
                            >
                                <i class="bi bi-copy"></i>
                            </button>

                        </div>

                    </div>

                    <a
                        href="{{ $paymentUrl }}"
                        class="invoice-pay-btn"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        <i class="bi bi-credit-card"></i>
                        Bayar Invoice Ini
                    </a>

                @else

                    <div class="invoice-paid-note">
                        <i class="bi bi-check-circle-fill"></i>
                        Invoice telah dibayar.
                    </div>

                @endif

            </section>

        </div>

    </div>

</div>

@endsection

@push('styles')

<style>
    .invoice-detail-page {
        padding-bottom: 30px;
    }

    .invoice-detail-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 14px;
    }

    .invoice-back-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #475569;
        font-size: 10px;
        font-weight: 800;
        text-decoration: none;
    }

    .invoice-detail-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 999px;
        font-size: 8px;
        font-weight: 800;
    }

    .invoice-detail-status i {
        font-size: 5px;
    }

    .detail-status-paid {
        background: #dcfce7;
        color: #15803d;
    }

    .detail-status-unpaid {
        background: #fee2e2;
        color: #b91c1c;
    }

    .detail-status-pending {
        background: #fef3c7;
        color: #b45309;
    }

    .detail-status-overdue {
        background: #ffedd5;
        color: #c2410c;
    }

    .detail-status-failed {
        background: #f1f5f9;
        color: #475569;
    }

    .invoice-detail-hero {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 22px;
        padding: 26px;
        border-radius: 20px;
        background: linear-gradient(135deg, #172554, #1e3a8a 55%, #2563eb);
        color: #ffffff;
        box-shadow: 0 16px 34px rgba(37, 99, 235, .18);
    }

    .invoice-detail-eyebrow {
        margin-bottom: 6px;
        color: rgba(255, 255, 255, .70);
        font-size: 9px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .invoice-detail-hero h1 {
        margin: 0 0 5px;
        font-size: 27px;
        font-weight: 800;
    }

    .invoice-detail-hero p {
        margin: 0;
        color: rgba(255, 255, 255, .72);
        font-size: 11px;
    }

    .invoice-detail-total {
        min-width: 245px;
        padding: 16px 18px;
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 15px;
        background: rgba(255, 255, 255, .12);
    }

    .invoice-detail-total span,
    .invoice-detail-total small {
        display: block;
        color: rgba(255, 255, 255, .72);
        font-size: 9px;
    }

    .invoice-detail-total strong {
        display: block;
        margin: 5px 0;
        font-size: 22px;
        font-weight: 800;
    }

    .invoice-detail-card,
    .invoice-payment-card {
        overflow: hidden;
        border: 1px solid #e6ebf2;
        border-radius: 18px;
        background: #ffffff;
        box-shadow: 0 8px 26px rgba(15, 23, 42, .05);
    }

    .invoice-detail-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 18px 20px;
        border-bottom: 1px solid #eef2f7;
    }

    .invoice-detail-card-header h2,
    .invoice-payment-card h2 {
        margin: 0 0 3px;
        color: #0f172a;
        font-size: 15px;
        font-weight: 800;
    }

    .invoice-detail-card-header p {
        margin: 0;
        color: #94a3b8;
        font-size: 9px;
    }

    .invoice-detail-card-header > i {
        color: #2563eb;
        font-size: 19px;
    }

    .invoice-detail-card-body {
        padding: 20px;
    }

    .invoice-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .invoice-info-item {
        padding: 14px;
        border: 1px solid #e6ebf2;
        border-radius: 13px;
        background: #f8fafc;
    }

    .invoice-info-item span {
        display: block;
        margin-bottom: 5px;
        color: #94a3b8;
        font-size: 8px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .invoice-info-item strong {
        color: #0f172a;
        font-size: 10px;
        font-weight: 800;
    }

    .payment-history-table thead th {
        padding: 11px 13px;
        background: #f8fafc;
        color: #64748b;
        font-size: 8px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .payment-history-table tbody td {
        padding: 12px 13px;
        border-color: #eef2f7;
        color: #475569;
        font-size: 9px;
    }

    .invoice-payment-card {
        position: sticky;
        top: 100px;
        padding: 22px;
    }

    .invoice-payment-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        margin-bottom: 14px;
        border-radius: 14px;
        background: #dbeafe;
        color: #2563eb;
        font-size: 19px;
    }

    .invoice-payment-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 11px 0;
        border-bottom: 1px solid #eef2f7;
        font-size: 9px;
    }

    .invoice-payment-row span {
        color: #94a3b8;
    }

    .invoice-payment-row strong {
        color: #334155;
        text-align: right;
    }

    .invoice-payment-total {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin: 15px 0;
        padding: 14px;
        border-radius: 12px;
        background: #eff6ff;
    }

    .invoice-payment-total span {
        color: #2563eb;
        font-size: 9px;
        font-weight: 800;
    }

    .invoice-payment-total strong {
        color: #1d4ed8;
        font-size: 15px;
        font-weight: 800;
    }


    .invoice-payment-link-box {
        margin-bottom: 12px;
        padding: 12px;
        border: 1px solid #dbeafe;
        border-radius: 11px;
        background: #f8fbff;
    }

    .invoice-payment-link-box > span {
        display: block;
        margin-bottom: 7px;
        color: #64748b;
        font-size: 8px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .invoice-payment-link-row {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .invoice-payment-link-row input {
        min-width: 0;
        flex: 1;
        height: 36px;
        padding: 0 10px;
        border: 1px solid #dbe4ef;
        border-radius: 9px;
        background: #ffffff;
        color: #475569;
        font-size: 8px;
    }

    .invoice-copy-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        min-width: 36px;
        height: 36px;
        border: 0;
        border-radius: 9px;
        background: #dbeafe;
        color: #2563eb;
    }

    .invoice-copy-btn.copied {
        background: #dcfce7;
        color: #15803d;
    }

    .invoice-pay-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 44px;
        border-radius: 11px;
        background: #2563eb;
        color: #ffffff;
        font-size: 10px;
        font-weight: 800;
        text-decoration: none;
    }

    .invoice-paid-note,
    .invoice-unavailable-note {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 12px;
        border-radius: 11px;
        font-size: 9px;
        font-weight: 700;
    }

    .invoice-paid-note {
        background: #dcfce7;
        color: #15803d;
    }

    .invoice-unavailable-note {
        background: #f1f5f9;
        color: #64748b;
    }

    @media (max-width: 991.98px) {
        .invoice-payment-card {
            position: static;
        }
    }

    @media (max-width: 767.98px) {
        .invoice-detail-hero {
            align-items: stretch;
            flex-direction: column;
        }

        .invoice-detail-total {
            width: 100%;
            min-width: 0;
        }

        .invoice-info-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

@endpush


@push('scripts')

<script>
document.addEventListener(
    'DOMContentLoaded',
    function () {
        const copyButton =
            document.getElementById(
                'copyInvoicePaymentLink'
            );

        const paymentInput =
            document.getElementById(
                'invoicePaymentLink'
            );

        copyButton?.addEventListener(
            'click',
            async function () {
                const paymentLink =
                    this.dataset.link
                    || paymentInput?.value
                    || '';

                if (!paymentLink) {
                    return;
                }

                try {
                    await navigator.clipboard.writeText(
                        paymentLink
                    );
                } catch (error) {
                    paymentInput?.select();

                    document.execCommand(
                        'copy'
                    );
                }

                const icon =
                    this.querySelector('i');

                this.classList.add(
                    'copied'
                );

                if (icon) {
                    icon.className =
                        'bi bi-check-lg';
                }

                window.setTimeout(
                    function () {
                        copyButton.classList.remove(
                            'copied'
                        );

                        if (icon) {
                            icon.className =
                                'bi bi-copy';
                        }
                    },
                    1600
                );
            }
        );
    }
);
</script>

@endpush