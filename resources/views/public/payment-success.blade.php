<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Status Pembayaran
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
            padding: 22px 0;
            color: #ffffff;
            background:
                linear-gradient(
                    135deg,
                    #0d6efd,
                    #2563eb
                );
        }

        .success-card {
            max-width: 720px;
            margin: 0 auto;
            overflow: hidden;
            border: 0;
            border-radius: 24px;
            box-shadow:
                0 18px 45px
                rgba(15, 23, 42, 0.08);
        }

        .status-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 90px;
            height: 90px;
            border-radius: 50%;
            font-size: 42px;
        }

        .status-icon-success {
            color: #15803d;
            background: #dcfce7;
        }

        .status-icon-pending {
            color: #a16207;
            background: #fef3c7;
        }

        .detail-box {
            padding: 16px;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #f8fafc;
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
            Status Pembayaran Pelanggan
        </div>

    </div>

</div>

<div class="container py-5">

    <div class="card success-card">

        <div class="card-body p-4 p-lg-5 text-center">

            @if($invoice->status === 'PAID')

                <div class="status-icon status-icon-success mb-4">
                    ✓
                </div>

                <h2 class="fw-bold text-success mb-2">
                    Pembayaran Berhasil
                </h2>

                <p class="text-muted mb-4">
                    Pembayaran tagihan Anda telah diterima dan
                    invoice sudah dinyatakan lunas.
                </p>

            @else

                <div class="status-icon status-icon-pending mb-4">
                    ⏳
                </div>

                <h2 class="fw-bold text-warning mb-2">
                    Pembayaran Sedang Diverifikasi
                </h2>

                <p class="text-muted mb-3">
                    Sistem masih menunggu konfirmasi pembayaran
                    dari payment gateway.
                </p>

                <div class="alert alert-info text-start">
                    Halaman ini akan memeriksa kembali status
                    pembayaran secara otomatis.
                </div>

            @endif

            <div class="row g-3 text-start mt-2">

                <div class="col-md-6">

                    <div class="detail-box">

                        <div class="small text-muted">
                            Nomor Invoice
                        </div>

                        <div class="fw-bold mt-1">
                            {{ $invoice->invoice_number }}
                        </div>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="detail-box">

                        <div class="small text-muted">
                            Customer
                        </div>

                        <div class="fw-bold mt-1">
                            {{
                                $invoice->customer?->full_name
                                ?? $invoice->customer?->name
                                ?? '-'
                            }}
                        </div>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="detail-box">

                        <div class="small text-muted">
                            Total Pembayaran
                        </div>

                        <div class="fw-bold mt-1">
                            Rp {{ number_format(
                                $invoice->amount,
                                0,
                                ',',
                                '.'
                            ) }}
                        </div>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="detail-box">

                        <div class="small text-muted">
                            Status
                        </div>

                        <div class="mt-1">

                            @if($invoice->status === 'PAID')

                                <span class="badge bg-success">
                                    PAID
                                </span>

                            @else

                                <span class="badge bg-warning text-dark">
                                    {{ $invoice->status }}
                                </span>

                            @endif

                        </div>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="detail-box">

                        <div class="small text-muted">
                            Metode Pembayaran
                        </div>

                        <div class="fw-bold mt-1">
                            {{ $invoice->payment_method ?: '-' }}
                        </div>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="detail-box">

                        <div class="small text-muted">
                            Waktu Pembayaran
                        </div>

                        <div class="fw-bold mt-1">
                            {{
                                $invoice->paid_at
                                    ?->format('d M Y H:i:s')
                                ?? '-'
                            }}
                        </div>

                    </div>

                </div>

            </div>

            <div class="d-flex justify-content-center flex-wrap gap-2 mt-4">

                <a
                    href="{{
                        route(
                            'public.payment.show',
                            $invoice->invoice_number
                        )
                    }}"
                    class="btn btn-outline-primary"
                >
                    Lihat Detail Invoice
                </a>

                @if(
                    $invoice->status !== 'PAID'
                    &&
                    $invoice
                        ->latestPaymentTransaction
                        ?->checkout_url
                )

                    <a
                        href="{{
                            $invoice
                                ->latestPaymentTransaction
                                ->checkout_url
                        }}"
                        class="btn btn-primary"
                    >
                        Kembali ke Pembayaran
                    </a>

                @endif

            </div>

        </div>

    </div>

</div>

@if($invoice->status !== 'PAID')

    <script>
        setTimeout(function () {
            window.location.reload();
        }, 5000);
    </script>

@endif

</body>
</html>