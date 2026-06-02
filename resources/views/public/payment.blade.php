<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>

        Payment Invoice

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

        .topbar {

            background:
                linear-gradient(
                    135deg,
                    #0d6efd,
                    #2563eb
                );

            padding: 24px 0;

            color: white;

        }

        .payment-card {

            border: none;
            border-radius: 24px;

            box-shadow:
                0 10px 30px rgba(0,0,0,.05);

        }

        .amount {

            font-size: 52px;
            font-weight: 700;

            color: #2563eb;

        }

        .method-card {

            border: 2px solid #e5e7eb;

            border-radius: 20px;

            padding: 24px;

            cursor: pointer;

            transition: .3s;

        }

        .method-card:hover {

            border-color: #2563eb;
            transform: translateY(-3px);

        }

        .pay-btn {

            height: 58px;

            border-radius: 16px;

            font-weight: 600;

            font-size: 18px;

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

<div class="topbar">

    <div class="container">

        <h3 class="fw-bold mb-0">

            PUBLIKNET

        </h3>

        <small>

            

        </small>

    </div>

</div>

<div class="container py-5">

    <div class="card payment-card mb-4">

        <div class="card-body p-5">

            <div class="row align-items-center">

                <div class="col-lg-7">

                    <span
                        class="badge

                            @if($invoice->status == 'PAID')

                                bg-success

                            @elseif($invoice->status == 'OVERDUE')

                                bg-danger

                            @else

                                bg-warning text-dark

                            @endif

                            px-3 py-2">
                    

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

                        <div class="text-danger fw-semibold">

                            Due:
                            {{ \Carbon\Carbon::parse(
                                $invoice->due_date
                            )->format('d M Y') }}

                        </div>

                    </div>

                </div>

                <div class="col-lg-5 text-center">

                    <img
                        src="https://cdn-icons-png.flaticon.com/512/2489/2489756.png"
                        width="220"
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

            <div class="row">

                <div class="col-md-6 mb-3">

                    <small class="text-muted">

                        Invoice Number

                    </small>

                    <div class="fw-semibold">

                        {{ $invoice->invoice_number }}

                    </div>

                </div>

                <div class="col-md-6 mb-3">

                    <small class="text-muted">

                        Customer

                    </small>

                    <div class="fw-semibold">

                        {{ $invoice->customer->full_name ?? '-' }}

                    </div>

                </div>

                <div class="col-md-6 mb-3">

                    <small class="text-muted">

                        Period

                    </small>

                    <div class="fw-semibold">

                        {{ $invoice->period }}

                    </div>

                </div>

                <div class="col-md-6 mb-3">

                    <small class="text-muted">

                        Package

                    </small>

                    <div class="fw-semibold">

                        {{ $invoice->service->package_name ?? '-' }}

                    </div>

                </div>


                <div class="col-md-6 mb-3">

                    <small class="text-muted">

                        Payment Method

                    </small>

                    <div class="fw-semibold">

                        {{ $invoice->payment_method ?? '-' }}

                    </div>

                </div>

                <div class="col-md-6 mb-3">

                    <small class="text-muted">

                        Status

                    </small>

                    <div class="fw-semibold">

                        {{ $invoice->status }}

                    </div>

                </div>

            </div>

        </div>

    </div>
     @if($invoice->status != 'PAID')
        <div class="card payment-card">

            <div class="card-body p-4">

                <h5 class="fw-bold mb-4">

                    Pilih Metode Pembayaran

                </h5>

                <div class="row g-3">

                    <div class="col-md-4">

                        <div class="method-card">

                            <h5 class="fw-bold">

                                QRIS

                            </h5>

                            <small class="text-muted">

                                Semua E-Wallet

                            </small>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="method-card">

                            <h5 class="fw-bold">

                                Virtual Account

                            </h5>

                            <small class="text-muted">

                                BCA, BNI, BRI, Mandiri

                            </small>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="method-card">

                            <h5 class="fw-bold">

                                E-Wallet

                            </h5>

                            <small class="text-muted">

                                OVO, DANA, ShopeePay

                            </small>

                        </div>

                    </div>

                </div>

           <form
                method="POST"
                action="{{ route(

                    'public.payment.process',

                    $invoice->invoice_number

                ) }}"
            >

                @csrf

                <button
                    class="btn btn-primary w-100 mt-4 pay-btn"
                >

                    LANJUTKAN PEMBAYARAN

                </button>

            </form>

        </div>
      @endif
    </div>

</div>

</body>
</html>