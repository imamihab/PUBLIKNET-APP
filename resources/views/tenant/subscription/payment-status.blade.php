@extends('layouts.app')

@section('title', 'Status Pembayaran')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-xl-6">

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 p-md-5 text-center">

                    @php
                        $iconClass = match ($statusType) {
                            'success' => 'bi-check-circle-fill text-success',
                            'warning' => 'bi-exclamation-circle-fill text-warning',
                            'danger' => 'bi-x-circle-fill text-danger',
                            default => 'bi-info-circle-fill text-primary',
                        };
                    @endphp

                    <div class="mb-4">
                        <i
                            class="bi {{ $iconClass }}"
                            style="font-size: 72px;"
                        ></i>
                    </div>

                    <h3 class="fw-bold mb-3">
                        {{ $title }}
                    </h3>

                    <p class="text-muted mb-4">
                        {{ $message }}
                    </p>

                    <div class="bg-light rounded-3 p-3 text-start mb-4">
                        <div class="row mb-2">
                            <div class="col-5 text-muted">
                                Nomor Invoice
                            </div>

                            <div class="col-7 fw-semibold text-end">
                                {{ $subscriptionInvoice->invoice_number }}
                            </div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-5 text-muted">
                                Nominal
                            </div>

                            <div class="col-7 fw-semibold text-end">
                                Rp
                                {{ number_format(
                                    $subscriptionInvoice->amount,
                                    0,
                                    ',',
                                    '.'
                                ) }}
                            </div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-5 text-muted">
                                Status
                            </div>

                            <div class="col-7 text-end">
                                <span class="badge bg-{{ $statusType }}">
                                    {{ $subscriptionInvoice->status }}
                                </span>
                            </div>
                        </div>

                        @if ($subscriptionInvoice->paid_at)
                            <div class="row mb-2">
                                <div class="col-5 text-muted">
                                    Dibayar Pada
                                </div>

                                <div class="col-7 fw-semibold text-end">
                                    {{ \Carbon\Carbon::parse(
                                        $subscriptionInvoice->paid_at
                                    )->format('d M Y H:i') }}
                                </div>
                            </div>
                        @endif

                        @if ($subscriptionInvoice->payment_method)
                            <div class="row">
                                <div class="col-5 text-muted">
                                    Metode
                                </div>

                                <div class="col-7 fw-semibold text-end">
                                    {{ $subscriptionInvoice->payment_method }}
                                </div>
                            </div>
                        @endif
                    </div>

                    <a
                        href="{{ route(
                            'tenant.subscription.billing'
                        ) }}"
                        class="btn btn-primary px-4"
                    >
                        <i class="bi bi-arrow-left me-2"></i>
                        Kembali ke Billing
                    </a>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection