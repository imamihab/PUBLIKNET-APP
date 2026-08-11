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
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <style>
        :root {
            --primary: #2463eb;
            --primary-dark: #1d4ed8;
            --background: #f2f5f9;
            --text: #111827;
            --muted: #64748b;
            --border: #e2e8f0;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            color: var(--text);
            background: var(--background);
            font-family:
                Inter,
                Arial,
                Helvetica,
                sans-serif;
        }

        .topbar {
            width: 100%;
            padding: 17px 20px;
            color: #ffffff;
            background:
                linear-gradient(
                    90deg,
                    #1671f9,
                    #2563eb
                );
        }

        .topbar-inner {
            width: 100%;
            max-width: 980px;
            margin: 0 auto;
        }

        .brand {
            margin: 0;
            font-size: 21px;
            font-weight: 800;
            letter-spacing: 0.02em;
        }

        .payment-page {
            width: 100%;
            max-width: 980px;
            margin: 0 auto;
            padding: 38px 18px 60px;
        }

        .payment-card {
            margin-bottom: 20px;
            padding: 22px;
            border: 1px solid rgba(226, 232, 240, 0.75);
            border-radius: 17px;
            background: #ffffff;
            box-shadow:
                0 10px 30px rgba(
                    15,
                    23,
                    42,
                    0.05
                );
        }

        .summary-card {
            min-height: 210px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
            padding: 35px 36px;
        }

        .summary-status {
            display: inline-block;
            margin-bottom: 18px;
            padding: 5px 12px;
            border-radius: 5px;
            background: #fbbf24;
            color: #111827;
            font-size: 11px;
            font-weight: 800;
        }

        .summary-status.paid {
            background: #22c55e;
            color: #ffffff;
        }

        .summary-status.pending {
            background: #3b82f6;
            color: #ffffff;
        }

        .summary-label {
            margin-bottom: 5px;
            color: var(--muted);
            font-size: 14px;
        }

        .summary-amount {
            margin-bottom: 7px;
            color: var(--primary);
            font-size: 36px;
            line-height: 1.1;
            font-weight: 800;
        }

        .summary-due {
            color: #dc2626;
            font-size: 13px;
            font-weight: 700;
        }

        .summary-icon {
            flex: 0 0 245px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .money-illustration {
            position: relative;
            width: 180px;
            height: 120px;
        }

        .money-back {
            position: absolute;
            top: 3px;
            left: 28px;
            width: 120px;
            height: 88px;
            border: 5px solid #111827;
            border-radius: 7px;
            background: #218b12;
            transform: rotate(-17deg);
        }

        .money-front {
            position: absolute;
            top: 29px;
            left: 8px;
            width: 150px;
            height: 78px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 5px solid #111827;
            border-radius: 7px;
            background: #6bbb19;
        }

        .money-front::before,
        .money-front::after {
            content: "";
            position: absolute;
            width: 14px;
            height: 14px;
            border-color: #ffffff;
        }

        .money-front::before {
            top: 8px;
            left: 8px;
            border-top: 4px solid #ffffff;
            border-left: 4px solid #ffffff;
        }

        .money-front::after {
            right: 8px;
            bottom: 8px;
            border-right: 4px solid #ffffff;
            border-bottom: 4px solid #ffffff;
        }

        .money-circle {
            width: 62px;
            height: 62px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 5px solid #111827;
            border-radius: 50%;
            color: #ffffff;
            font-size: 42px;
            font-weight: 500;
        }

        .section-title {
            margin-bottom: 21px;
            font-size: 17px;
            font-weight: 800;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            column-gap: 90px;
            row-gap: 20px;
        }

        .detail-label {
            margin-bottom: 3px;
            color: var(--muted);
            font-size: 12px;
        }

        .detail-value {
            color: #0f172a;
            font-size: 14px;
            font-weight: 700;
            word-break: break-word;
        }

        .payment-method-grid {
            display: grid;
            grid-template-columns: repeat(
                3,
                minmax(0, 1fr)
            );
            gap: 14px;
            margin-bottom: 20px;
        }

        .payment-method {
            position: relative;
            display: block;
            cursor: pointer;
        }

        .payment-method input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .payment-method-card {
            min-height: 86px;
            padding: 18px;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: #ffffff;
            transition:
                border-color 0.2s ease,
                background 0.2s ease,
                box-shadow 0.2s ease,
                transform 0.2s ease;
        }

        .payment-method:hover
        .payment-method-card {
            border-color: #93c5fd;
            transform: translateY(-2px);
        }

        .payment-method input:checked
        + .payment-method-card {
            border-color: var(--primary);
            background: #eff6ff;
            box-shadow:
                0 0 0 3px rgba(
                    37,
                    99,
                    235,
                    0.12
                );
        }

        .payment-method-name {
            margin-bottom: 7px;
            color: #111827;
            font-size: 16px;
            font-weight: 800;
        }

        .payment-method-description {
            color: var(--muted);
            font-size: 12px;
        }

        .btn-payment {
            width: 100%;
            min-height: 47px;
            border: 0;
            border-radius: 10px;
            color: #ffffff;
            background:
                linear-gradient(
                    90deg,
                    #1671f9,
                    #2563eb
                );
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .btn-payment:hover {
            color: #ffffff;
            background:
                linear-gradient(
                    90deg,
                    #0f63e9,
                    #1d4ed8
                );
        }

        .active-payment-box {
            padding: 20px;
            border: 1px solid #bfdbfe;
            border-radius: 14px;
            background: #eff6ff;
        }

        .paid-box {
            padding: 20px;
            border: 1px solid #bbf7d0;
            border-radius: 14px;
            background: #f0fdf4;
        }

        .security-note {
            margin-top: 16px;
            color: var(--muted);
            font-size: 12px;
            text-align: center;
        }

        @media (max-width: 768px) {
            .payment-page {
                padding-top: 24px;
            }

            .summary-card {
                min-height: auto;
                padding: 26px 24px;
            }

            .summary-icon {
                flex-basis: 160px;
            }

            .money-illustration {
                transform: scale(0.8);
            }

            .detail-grid {
                column-gap: 30px;
            }

            .payment-method-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 576px) {
            .summary-card {
                display: block;
            }

            .summary-icon {
                display: none;
            }

            .summary-amount {
                font-size: 31px;
            }

            .detail-grid {
                grid-template-columns: 1fr;
                row-gap: 16px;
            }

            .payment-card {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<header class="topbar">
    <div class="topbar-inner">
        <h1 class="brand">
            PUBLIKNET
        </h1>
    </div>
</header>

<main class="payment-page">

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <section class="payment-card summary-card">

        <div>

            <div
                class="summary-status
                {{
                    $invoice->status === 'PAID'
                        ? 'paid'
                        : (
                            $invoice->status === 'PENDING'
                                ? 'pending'
                                : ''
                        )
                }}"
            >
                {{ $invoice->status }}
            </div>

            <div class="summary-label">
                Total Tagihan
            </div>

            <div class="summary-amount">
                Rp {{ number_format(
                    $invoice->amount,
                    0,
                    ',',
                    '.'
                ) }}
            </div>

            <div class="summary-due">
                Due:
                {{
                    $invoice->due_date
                        ?->format('d M Y')
                    ?? '-'
                }}
            </div>

        </div>

        <div class="summary-icon">

            <div class="money-illustration">
                <div class="money-back"></div>

                <div class="money-front">
                    <div class="money-circle">
                        $
                    </div>
                </div>
            </div>

        </div>

    </section>

    <section class="payment-card">

        <h2 class="section-title">
            Detail Tagihan
        </h2>

        <div class="detail-grid">

            <div>
                <div class="detail-label">
                    Invoice Number
                </div>

                <div class="detail-value">
                    {{ $invoice->invoice_number }}
                </div>
            </div>

            <div>
                <div class="detail-label">
                    Customer
                </div>

                <div class="detail-value">
                    {{ $invoice->account?->name ?? '-' }}
                </div>
            </div>

            <div>
                <div class="detail-label">
                    Period
                </div>

                <div class="detail-value">
                    @if(
                        $invoice->period_start
                        && $invoice->period_end
                    )
                        {{
                            $invoice
                                ->period_start
                                ->format('d M Y')
                        }}
                        -
                        {{
                            $invoice
                                ->period_end
                                ->format('d M Y')
                        }}
                    @else
                        {{
                            $invoice->due_date
                                ?->format('F Y')
                            ?? '-'
                        }}
                    @endif
                </div>
            </div>

            <div>
                <div class="detail-label">
                    Package
                </div>

                <div class="detail-value">
                    {{
                        $invoice
                            ->subscription
                            ?->plan
                            ?->name
                        ?? '-'
                    }}
                </div>
            </div>

            <div>
                <div class="detail-label">
                    Payment Method
                </div>

                <div class="detail-value">
                    {{
                        $invoice->payment_method
                        ?? '-'
                    }}
                </div>
            </div>

            <div>
                <div class="detail-label">
                    Status
                </div>

                <div class="detail-value">
                    {{ $invoice->status }}
                </div>
            </div>

        </div>

    </section>

    <section class="payment-card">

        @if($invoice->status === 'PAID')

            <div class="paid-box">

                <div class="fw-bold text-success mb-2">
                    <i class="bi bi-check-circle-fill me-1"></i>
                    Pembayaran Berhasil
                </div>

                <div class="text-muted">
                    Invoice ini sudah dibayar pada
                    <strong>
                        {{
                            $invoice->paid_at
                                ?->format(
                                    'd M Y H:i'
                                )
                            ?? '-'
                        }}
                    </strong>
                </div>

            </div>

        @elseif(
            $activeTransaction
            && $activeTransaction->checkout_url
        )

            <h2 class="section-title">
                Pembayaran Aktif
            </h2>

            <div class="active-payment-box">

                <div class="fw-bold mb-2">
                    Transaksi pembayaran masih aktif
                </div>

                <div class="text-muted small mb-3">
                    Klik tombol berikut untuk melanjutkan pembayaran yang sebelumnya sudah dibuat.
                </div>

                <a
                    href="{{ $activeTransaction->checkout_url }}"
                    class="btn btn-payment d-flex align-items-center justify-content-center"
                >
                    Lanjutkan Pembayaran
                </a>

            </div>

        @else

            <h2 class="section-title">
                Pilih Metode Pembayaran
            </h2>

            <form
                method="POST"
                action="{{
                    route(
                        'public.subscription-payment.store',
                        $invoice->payment_token
                    )
                }}"
            >
                @csrf

                <div class="payment-method-grid">

                    @forelse($channels as $channel)

                        @php
                            $channelCode =
                                $channel['code']
                                ?? '';

                            $channelName =
                                $channel['name']
                                ?? $channelCode;

                            $channelDescription =
                                $channel['group']
                                ?? $channel['type']
                                ?? 'Pembayaran online';
                        @endphp

                        <label class="payment-method">

                            <input
                                type="radio"
                                name="method"
                                value="{{ $channelCode }}"
                                {{
                                    old('method')
                                    === $channelCode
                                        ? 'checked'
                                        : ''
                                }}
                                required
                            >

                            <div class="payment-method-card">

                                <div class="payment-method-name">
                                    {{ $channelName }}
                                </div>

                                <div class="payment-method-description">
                                    {{
                                        $channelDescription
                                    }}
                                </div>

                            </div>

                        </label>

                    @empty

                        <div class="alert alert-warning mb-0">
                            Metode pembayaran sedang tidak tersedia.
                        </div>

                    @endforelse

                </div>

                <button
                    type="submit"
                    class="btn btn-payment"
                    @disabled(empty($channels))
                >
                    Lanjutkan Pembayaran
                </button>

            </form>

        @endif

        <div class="security-note">
            <i class="bi bi-shield-lock me-1"></i>
            Pembayaran diproses secara aman melalui
            {{ $gatewayModel->provider }}.
        </div>

    </section>

</main>

</body>
</html>