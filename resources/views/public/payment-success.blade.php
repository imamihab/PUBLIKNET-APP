<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>

        Payment Success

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

            background: #f4f7fb;
            font-family: 'Inter', sans-serif;

        }

        .success-card {

            border: none;

            border-radius: 28px;

            box-shadow:
                0 10px 40px rgba(0,0,0,.05);

        }

        .success-icon {

            width: 120px;
            height: 120px;

            border-radius: 50%;

            background:
                linear-gradient(
                    135deg,
                    #22c55e,
                    #16a34a
                );

            display: flex;
            align-items: center;
            justify-content: center;

            margin: auto;

            box-shadow:
                0 10px 30px rgba(34,197,94,.25);

        }

        .success-icon svg {

            width: 60px;
            height: 60px;

            color: white;

        }

        .invoice-detail {

            background: #f8fafc;

            border-radius: 18px;

            padding: 20px;

        }

        .btn-invoice {

            height: 56px;

            border-radius: 16px;

            font-weight: 600;

            background:
                linear-gradient(
                    135deg,
                    #0d6efd,
                    #2563eb
                );

            border: none;

        }

    </style>

</head>

<body>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-6">

            <div class="card success-card">

                <div class="card-body p-5">

                    <div class="text-center">

                        <div class="success-icon mb-4">

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="2"
                                stroke="currentColor"
                            >

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M4.5 12.75l6 6 9-13.5"
                                />

                            </svg>

                        </div>

                        <h2 class="fw-bold text-success">

                            Pembayaran Berhasil

                        </h2>

                        <p class="text-muted mt-3">

                            Invoice berhasil dibayar dan layanan
                            akan diproses otomatis oleh sistem.

                        </p>

                    </div>

                    <div class="invoice-detail mt-4">

                        <div class="row">

                            <div class="col-6 mb-3">

                                <small class="text-muted">

                                    Invoice

                                </small>

                                <div class="fw-semibold">

                                    {{ $invoice->invoice_number }}

                                </div>

                            </div>

                            <div class="col-6 mb-3">

                                <small class="text-muted">

                                    Status

                                </small>

                                <div class="fw-semibold text-success">

                                    PAID

                                </div>

                            </div>

                            <div class="col-6 mb-3">

                                <small class="text-muted">

                                    Package

                                </small>

                                <div class="fw-semibold">

                                    {{ $invoice->service->package_name ?? '-' }}

                                </div>

                            </div>

                            <div class="col-6 mb-3">

                                <small class="text-muted">

                                    Total

                                </small>

                                <div class="fw-bold">

                                    Rp {{ number_format(
                                        $invoice->amount,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                </div>

                            </div>

                        </div>

                    </div>

                    <div
                        class="alert alert-info border-0 mt-4"
                        style="
                            border-radius:16px;
                        "
                    >

                        Jika layanan sebelumnya terisolir,
                        sistem akan mengaktifkan kembali layanan
                        secara otomatis dalam beberapa saat.

                    </div>

                    <a
                        href="{{ route(
                            'public.payment.show',
                            $invoice->invoice_number
                        ) }}"
                        class="btn btn-primary btn-invoice w-100 mt-3"
                    >

                        LIHAT INVOICE

                    </a>

                    <div class="text-center mt-4">

                        <small class="text-muted">

                            Powered by PublikNet Billing Platform

                        </small>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>