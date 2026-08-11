@extends('layouts.app')

@section('title', 'Pembayaran Subscription')

@section('content')

<div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">

    <div>

        <div class="text-muted small mb-1">
            Subscription Billing
        </div>

        <h3 class="fw-bold mb-1">
            Pembayaran Invoice
        </h3>

        <p class="text-muted mb-0">
            Pilih metode pembayaran untuk invoice subscription Anda.
        </p>

    </div>

    <a
        href="{{ route('tenant.subscription.billing') }}"
        class="btn btn-light"
    >
        <i class="bi bi-arrow-left"></i>
        Kembali ke Billing
    </a>

</div>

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
            Periksa kembali data berikut:
        </div>

        <ul class="mb-0">

            @foreach($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

@endif

<div class="row g-4">

    <div class="col-lg-8">

        @if(
            $activeTransaction
            && $activeTransaction->checkout_url
        )

            <div class="content-card mb-4">

                <div class="content-card-header">
                    Transaksi Pembayaran Aktif
                </div>

                <div class="content-card-body">

                    <div class="alert alert-info mb-4">

                        <div class="fw-semibold mb-1">
                            Transaksi pembayaran sudah dibuat
                        </div>

                        <div class="small">
                            Anda dapat melanjutkan transaksi yang masih aktif
                            tanpa membuat transaksi baru.
                        </div>

                    </div>

                    <div class="row g-3 mb-4">

                        <div class="col-md-6">

                            <div class="text-muted small">
                                Metode Pembayaran
                            </div>

                            <div class="fw-semibold">
                                {{
                                    $activeTransaction
                                        ->payment_method_name
                                    ?: $activeTransaction
                                        ->payment_method
                                }}
                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="text-muted small">
                                Status
                            </div>

                            <span class="badge bg-warning text-dark">
                                {{ $activeTransaction->status }}
                            </span>

                        </div>

                        <div class="col-md-6">

                            <div class="text-muted small">
                                Provider Reference
                            </div>

                            <div class="fw-semibold text-break">
                                {{
                                    $activeTransaction
                                        ->provider_reference
                                    ?: '-'
                                }}
                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="text-muted small">
                                Berlaku Sampai
                            </div>

                            <div class="fw-semibold">
                                {{
                                    $activeTransaction
                                        ->expired_at
                                        ?->format('d M Y H:i')
                                    ?: '-'
                                }}
                            </div>

                        </div>

                    </div>

                    <a
                        href="{{ $activeTransaction->checkout_url }}"
                        class="btn btn-primary"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        <i class="bi bi-box-arrow-up-right"></i>
                        Lanjutkan Pembayaran
                    </a>

                </div>

            </div>

        @endif

        <div class="content-card">

            <div class="content-card-header">
                Pilih Metode Pembayaran
            </div>

            <div class="content-card-body">

                @if(count($channels) > 0)

                    <form
                        method="POST"
                        action="{{
                            route(
                                'tenant.subscription.invoices.payment.store',
                                $subscriptionInvoice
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

                                    $channelGroup =
                                        $channel['group']
                                        ?? 'Payment';

                                    $channelIcon =
                                        $channel['icon_url']
                                        ?? null;

                                    $channelFeeFlat =
                                        (float) (
                                            $channel['fee_customer']
                                            ['flat']
                                            ?? 0
                                        );

                                    $channelFeePercent =
                                        (float) (
                                            $channel['fee_customer']
                                            ['percent']
                                            ?? 0
                                        );

                                @endphp

                                @if($channelCode)

                                    <div class="col-md-6">

                                        <label
                                            class="border rounded-3 p-3 w-100 h-100"
                                            style="cursor: pointer;"
                                        >

                                            <div class="d-flex align-items-start gap-3">

                                                <input
                                                    type="radio"
                                                    name="method"
                                                    value="{{ $channelCode }}"
                                                    class="form-check-input mt-1"
                                                    @checked(
                                                        old('method')
                                                        === $channelCode
                                                    )
                                                    required
                                                >

                                                @if($channelIcon)

                                                    <img
                                                        src="{{ $channelIcon }}"
                                                        alt="{{ $channelName }}"
                                                        style="
                                                            width: 48px;
                                                            height: 48px;
                                                            object-fit: contain;
                                                        "
                                                    >

                                                @endif

                                                <div class="flex-grow-1">

                                                    <div class="fw-semibold">
                                                        {{ $channelName }}
                                                    </div>

                                                    <div class="small text-muted">
                                                        {{ $channelGroup }}
                                                        ·
                                                        {{ $channelCode }}
                                                    </div>

                                                    <div class="small mt-2">

                                                        @if(
                                                            $channelFeeFlat > 0
                                                            || $channelFeePercent > 0
                                                        )

                                                            Biaya:
                                                            Rp
                                                            {{
                                                                number_format(
                                                                    $channelFeeFlat,
                                                                    0,
                                                                    ',',
                                                                    '.'
                                                                )
                                                            }}

                                                            @if(
                                                                $channelFeePercent > 0
                                                            )

                                                                +
                                                                {{
                                                                    rtrim(
                                                                        rtrim(
                                                                            number_format(
                                                                                $channelFeePercent,
                                                                                2,
                                                                                '.',
                                                                                ''
                                                                            ),
                                                                            '0'
                                                                        ),
                                                                        '.'
                                                                    )
                                                                }}%

                                                            @endif

                                                        @else

                                                            Biaya mengikuti provider

                                                        @endif

                                                    </div>

                                                </div>

                                            </div>

                                        </label>

                                    </div>

                                @endif

                            @endforeach

                        </div>

                        @error('method')

                            <div class="text-danger small mt-2">
                                {{ $message }}
                            </div>

                        @enderror

                        <div class="d-flex justify-content-end mt-4">

                            <button
                                type="submit"
                                class="btn btn-primary"
                            >
                                <i class="bi bi-credit-card"></i>
                                Bayar Sekarang
                            </button>

                        </div>

                    </form>

                @else

                    <div class="alert alert-warning mb-0">

                        Tidak ada metode pembayaran aktif yang tersedia.

                    </div>

                @endif

            </div>

        </div>

    </div>

    <div class="col-lg-4">

        <div class="content-card mb-4">

            <div class="content-card-header">
                Detail Invoice
            </div>

            <div class="content-card-body">

                <div class="mb-3">

                    <div class="text-muted small">
                        Nomor Invoice
                    </div>

                    <div class="fw-semibold">
                        {{ $subscriptionInvoice->invoice_number }}
                    </div>

                </div>

                <div class="mb-3">

                    <div class="text-muted small">
                        Tenant
                    </div>

                    <div class="fw-semibold">
                        {{
                            $subscriptionInvoice
                                ->account
                                ?->name
                            ?: '-'
                        }}
                    </div>

                </div>

                <div class="mb-3">

                    <div class="text-muted small">
                        Paket
                    </div>

                    <div class="fw-semibold">
                        {{
                            $subscriptionInvoice
                                ->subscription
                                ?->plan
                                ?->name
                            ?: '-'
                        }}
                    </div>

                </div>

                <div class="mb-3">

                    <div class="text-muted small">
                        Periode
                    </div>

                    <div class="fw-semibold">
                        {{
                            $subscriptionInvoice
                                ->period_start
                                ?->format('d M Y')
                            ?: '-'
                        }}
                        -
                        {{
                            $subscriptionInvoice
                                ->period_end
                                ?->format('d M Y')
                            ?: '-'
                        }}
                    </div>

                </div>

                <div class="mb-3">

                    <div class="text-muted small">
                        Jatuh Tempo
                    </div>

                    <div class="fw-semibold">
                        {{
                            $subscriptionInvoice
                                ->due_date
                                ?->format('d M Y')
                            ?: '-'
                        }}
                    </div>

                </div>

                <hr>

                <div class="d-flex justify-content-between mb-2">

                    <span class="text-muted">
                        Subtotal
                    </span>

                    <span>
                        Rp
                        {{
                            number_format(
                                (float) $subscriptionInvoice
                                    ->subtotal,
                                0,
                                ',',
                                '.'
                            )
                        }}
                    </span>

                </div>

                <div class="d-flex justify-content-between mb-2">

                    <span class="text-muted">
                        Discount
                    </span>

                    <span>
                        Rp
                        {{
                            number_format(
                                (float) $subscriptionInvoice
                                    ->discount,
                                0,
                                ',',
                                '.'
                            )
                        }}
                    </span>

                </div>

                <div class="d-flex justify-content-between mb-2">

                    <span class="text-muted">
                        Tax
                    </span>

                    <span>
                        Rp
                        {{
                            number_format(
                                (float) $subscriptionInvoice
                                    ->tax,
                                0,
                                ',',
                                '.'
                            )
                        }}
                    </span>

                </div>

                <hr>

                <div class="d-flex justify-content-between align-items-center">

                    <span class="fw-semibold">
                        Total Invoice
                    </span>

                    <span class="fs-4 fw-bold text-primary">
                        Rp
                        {{
                            number_format(
                                (float) $subscriptionInvoice
                                    ->amount,
                                0,
                                ',',
                                '.'
                            )
                        }}
                    </span>

                </div>

            </div>

        </div>

        <div class="content-card">

            <div class="content-card-header">
                Payment Gateway
            </div>

            <div class="content-card-body">

                <div class="mb-3">

                    <div class="text-muted small">
                        Provider
                    </div>

                    <div class="fw-semibold">
                        {{ $gatewayModel->name }}
                    </div>

                </div>

                <div>

                    <div class="text-muted small">
                        Environment
                    </div>

                    @if(
                        $gatewayModel->environment
                        === 'PRODUCTION'
                    )

                        <span class="badge bg-danger">
                            PRODUCTION
                        </span>

                    @else

                        <span class="badge bg-info text-dark">
                            SANDBOX
                        </span>

                    @endif

                </div>

            </div>

        </div>

    </div>

</div>

@endsection