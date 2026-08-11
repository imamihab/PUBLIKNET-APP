<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Pembayaran {{ $invoice->invoice_number }}
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <style>
        body {
            min-height: 100vh;
            background: #f4f7fb;
            color: #0f172a;
            font-family: 'Inter', sans-serif;
        }

        .topbar {
            padding: 24px 0;
            color: #ffffff;
            background:
                linear-gradient(
                    135deg,
                    #0d6efd,
                    #2563eb
                );
        }

        .payment-card {
            overflow: hidden;
            border: 0;
            border-radius: 24px;
            box-shadow:
                0 10px 30px
                rgba(15, 23, 42, 0.06);
        }

        .amount {
            color: #2563eb;
            font-size: clamp(34px, 7vw, 52px);
            font-weight: 700;
            line-height: 1.15;
        }

        .method-option {
            position: relative;
            height: 100%;
        }

        .method-option input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .method-card {
            display: block;
            height: 100%;
            min-height: 145px;
            padding: 22px;
            cursor: pointer;
            border: 2px solid #e5e7eb;
            border-radius: 18px;
            background: #ffffff;
            transition: 0.2s ease;
        }

        .method-card:hover {
            border-color: #93c5fd;
            transform: translateY(-2px);
        }

        .method-option input:checked + .method-card {
            border-color: #2563eb;
            background: #eff6ff;
            box-shadow:
                0 0 0 4px
                rgba(37, 99, 235, 0.10);
        }

        .method-check {
            display: none;
            color: #2563eb;
        }

        .method-option input:checked
        + .method-card
        .method-check {
            display: inline-block;
        }

        .method-fee {
            color: #64748b;
            font-size: 13px;
        }

        .pay-btn {
            min-height: 58px;
            border: 0;
            border-radius: 16px;
            font-size: 17px;
            font-weight: 700;
            background:
                linear-gradient(
                    135deg,
                    #0d6efd,
                    #2563eb
                );
        }

        .invoice-info {
            padding: 16px;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #f8fafc;
        }

        .continue-card {
            padding: 18px;
            border: 1px solid #bfdbfe;
            border-radius: 16px;
            background: #eff6ff;
        }
    </style>

</head>

<body>

<div class="topbar">

    <div class="container">

        <h3 class="fw-bold mb-1">
            PUBLIKNET
        </h3>

        <div class="small opacity-75">
            Portal Pembayaran Pelanggan
        </div>

    </div>

</div>

<div class="container py-5">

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

    @if($errors->any())

        <div class="alert alert-danger">

            <div class="fw-semibold mb-2">
                Pembayaran belum dapat diproses.
            </div>

            <ul class="mb-0">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <div class="card payment-card mb-4">

        <div class="card-body p-4 p-lg-5">

            <div class="row align-items-center g-4">

                <div class="col-lg-7">

                    @php
                        $invoiceBadge = match(
                            $invoice->status
                        ) {
                            'PAID' =>
                                'bg-success',

                            'OVERDUE' =>
                                'bg-danger',

                            'CANCELLED' =>
                                'bg-secondary',

                            default =>
                                'bg-warning text-dark',
                        };
                    @endphp

                    <span class="badge {{ $invoiceBadge }} px-3 py-2">
                        {{ $invoice->status }}
                    </span>

                    <div class="mt-4">

                        <div class="text-muted">
                            Total Tagihan
                        </div>

                        <div class="amount">
                            Rp {{ number_format(
                                $invoice->amount,
                                0,
                                ',',
                                '.'
                            ) }}
                        </div>

                        <div class="text-danger fw-semibold mt-2">

                            Jatuh tempo:

                            {{
                                $invoice->due_date
                                    ? \Illuminate\Support\Carbon::parse(
                                        $invoice->due_date
                                    )->format('d M Y')
                                    : '-'
                            }}

                        </div>

                    </div>

                </div>

                <div class="col-lg-5 text-center">

                    <img
                        src="https://cdn-icons-png.flaticon.com/512/2489/2489756.png"
                        width="200"
                        class="img-fluid"
                        alt="Pembayaran invoice"
                    >

                </div>

            </div>

        </div>

    </div>

    <div class="card payment-card mb-4">

        <div class="card-body p-4">

            <h5 class="fw-bold mb-4">
                Detail Tagihan
            </h5>

            <div class="row g-3">

                <div class="col-md-6">

                    <div class="invoice-info">

                        <small class="text-muted">
                            Invoice Number
                        </small>

                        <div class="fw-semibold mt-1">
                            {{ $invoice->invoice_number }}
                        </div>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="invoice-info">

                        <small class="text-muted">
                            Customer
                        </small>

                        <div class="fw-semibold mt-1">
                            {{
                                $invoice->customer?->full_name
                                ?? '-'
                            }}
                        </div>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="invoice-info">

                        <small class="text-muted">
                            Periode
                        </small>

                        <div class="fw-semibold mt-1">
                            {{ $invoice->period ?: '-' }}
                        </div>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="invoice-info">

                        <small class="text-muted">
                            Paket
                        </small>

                        <div class="fw-semibold mt-1">
                            {{
                                $invoice
                                    ->service
                                    ?->package
                                    ?->name
                                ?? $invoice
                                    ->service
                                    ?->package_name
                                ?? '-'
                            }}
                        </div>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="invoice-info">

                        <small class="text-muted">
                            Payment Method
                        </small>

                        <div class="fw-semibold mt-1">
                            {{
                                $invoice->payment_method
                                ?: '-'
                            }}
                        </div>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="invoice-info">

                        <small class="text-muted">
                            Status
                        </small>

                        <div class="fw-semibold mt-1">
                            {{ $invoice->status }}
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    @if($invoice->status === 'PAID')

        <div class="alert alert-success">

            <div class="fw-bold mb-1">
                Invoice sudah dibayar
            </div>

            Pembayaran invoice ini telah diterima pada

            <strong>
                {{
                    $invoice->paid_at
                        ?->format('d M Y H:i')
                    ?? '-'
                }}
            </strong>.

        </div>

    @elseif(
        in_array(
            $invoice->status,
            [
                'CANCELLED',
                'VOID',
            ],
            true
        )
    )

        <div class="alert alert-secondary">
            Invoice ini tidak dapat dibayar karena berstatus
            <strong>{{ $invoice->status }}</strong>.
        </div>

    @else

        <div class="card payment-card">

            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-4">

                    <div>

                        <h5 class="fw-bold mb-1">
                            Pilih Metode Pembayaran
                        </h5>

                        <div class="text-muted small">
                            Pembayaran diproses melalui
                            {{ $gateway?->name ?? 'payment gateway tenant' }}.
                        </div>

                    </div>

                    @if($gateway)

                        <span class="badge bg-info text-dark">
                            {{ $gateway->environment }}
                        </span>

                    @endif

                </div>

                @if($gatewayError)

                    <div class="alert alert-warning mb-0">
                        {{ $gatewayError }}
                    </div>

                @elseif(empty($channels))

                    <div class="alert alert-warning mb-0">
                        Tidak ada metode pembayaran aktif yang tersedia.
                    </div>

                @else

                    @php
                        $activeTransaction =
                            $invoice
                                ->latestPaymentTransaction;

                        $canContinue =
                            $activeTransaction
                            &&
                            $activeTransaction->status
                                === 'PENDING'
                            &&
                            $activeTransaction->checkout_url
                            &&
                            (
                                !$activeTransaction->expired_at
                                ||
                                $activeTransaction->expired_at
                                    ->isFuture()
                            );
                    @endphp

                    @if($canContinue)

                        <div class="continue-card mb-4">

                            <div class="fw-bold mb-1">
                                Pembayaran sebelumnya masih aktif
                            </div>

                            <div class="small text-muted mb-3">

                                {{
                                    $activeTransaction
                                        ->payment_method_name
                                    ?? $activeTransaction
                                        ->payment_method
                                }}

                                · berlaku sampai

                                {{
                                    $activeTransaction
                                        ->expired_at
                                        ?->format('d M Y H:i')
                                    ?? '-'
                                }}

                            </div>

                            <a
                                href="{{ $activeTransaction->checkout_url }}"
                                class="btn btn-outline-primary"
                                rel="noopener noreferrer"
                            >
                                Lanjutkan Pembayaran
                            </a>

                        </div>

                    @endif

                    <form
                        method="POST"
                        action="{{
                            route(
                                'public.payment.process',
                                $invoice->invoice_number
                            )
                        }}"
                    >

                        @csrf

                        <div class="row g-3">

                            @foreach($channels as $channel)

                                @php
                                    $channelCode =
                                        $channel['code']
                                        ?? '';

                                    $channelName =
                                        $channel['name']
                                        ?? $channelCode;

                                    $group =
                                        $channel['group']
                                        ?? 'Payment';

                                    $feeFlat = (float) (
                                        $channel['total_fee'][
                                            'flat'
                                        ]
                                        ?? 0
                                    );

                                    $feePercent = (float) (
                                        $channel['total_fee'][
                                            'percent'
                                        ]
                                        ?? 0
                                    );
                                @endphp

                                <div class="col-md-6 col-lg-4">

                                    <div class="method-option">

                                        <input
                                            type="radio"
                                            name="payment_method"
                                            id="method-{{ $channelCode }}"
                                            value="{{ $channelCode }}"
                                            @checked(
                                                old(
                                                    'payment_method'
                                                ) ===
                                                $channelCode
                                            )
                                            required
                                        >

                                        <label
                                            for="method-{{ $channelCode }}"
                                            class="method-card"
                                        >

                                            <div class="d-flex justify-content-between gap-2">

                                                <div>

                                                    <div class="text-muted small mb-1">
                                                        {{ $group }}
                                                    </div>

                                                    <h6 class="fw-bold mb-2">
                                                        {{ $channelName }}
                                                    </h6>

                                                </div>

                                                <i class="bi bi-check-circle-fill method-check"></i>

                                            </div>

                                            <div class="method-fee">

                                                @if(
                                                    $feeFlat > 0
                                                    ||
                                                    $feePercent > 0
                                                )

                                                    Biaya:

                                                    @if($feeFlat > 0)
                                                        Rp {{ number_format(
                                                            $feeFlat,
                                                            0,
                                                            ',',
                                                            '.'
                                                        ) }}
                                                    @endif

                                                    @if(
                                                        $feeFlat > 0
                                                        &&
                                                        $feePercent > 0
                                                    )
                                                        +
                                                    @endif

                                                    @if($feePercent > 0)
                                                        {{ $feePercent }}%
                                                    @endif

                                                @else

                                                    Biaya mengikuti provider

                                                @endif

                                            </div>

                                        </label>

                                    </div>

                                </div>

                            @endforeach

                        </div>

                        <button
                            type="submit"
                            class="btn btn-primary w-100 mt-4 pay-btn"
                        >
                            LANJUTKAN PEMBAYARAN
                        </button>

                    </form>

                @endif

            </div>

        </div>

    @endif

</div>

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>

</body>
</html>