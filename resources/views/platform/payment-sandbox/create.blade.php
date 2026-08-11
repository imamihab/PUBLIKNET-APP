@extends('layouts.app')

@section('title', 'Payment Sandbox')

@section('content')

<div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">

    <div>

        <div class="text-muted small mb-1">
            Platform Management
        </div>

        <h3 class="fw-bold mb-1">
            Payment Sandbox
        </h3>

        <p class="text-muted mb-0">
            Buat transaksi uji dan buka halaman pembayaran provider.
        </p>

    </div>

    <a
        href="{{ route('platform.payment-gateways.index') }}"
        class="btn btn-light"
    >
        <i class="bi bi-arrow-left"></i>
        Payment Gateways
    </a>

</div>

@if(session('success'))

    <div class="alert alert-success alert-dismissible fade show">

        {{ session('success') }}

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert"
        ></button>

    </div>

@endif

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

        <div class="content-card">

            <div class="content-card-header">
                Test Transaction
            </div>

            <div class="content-card-body">

                <form
                    method="POST"
                    action="{{ route('platform.payment-sandbox.store') }}"
                >

                    @csrf

                    <div class="row g-3">

                        <div class="col-12">

                            <label
                                for="method"
                                class="form-label"
                            >
                                Payment Channel
                                <span class="text-danger">*</span>
                            </label>

                            <select
                                name="method"
                                id="method"
                                class="form-select @error('method') is-invalid @enderror"
                                required
                            >

                                <option value="">
                                    Pilih metode pembayaran
                                </option>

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

                                        $channelActive =
                                            $channel['active']
                                            ?? true;
                                    @endphp

                                    @if($channelCode && $channelActive)

                                        <option
                                            value="{{ $channelCode }}"
                                            @selected(
                                                old('method')
                                                === $channelCode
                                            )
                                        >
                                            {{ $channelGroup }}
                                            -
                                            {{ $channelName }}
                                            ({{ $channelCode }})
                                        </option>

                                    @endif

                                @endforeach

                            </select>

                            @error('method')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                            <small class="text-muted">
                                Channel berasal langsung dari API provider.
                            </small>

                        </div>

                        <div class="col-md-6">

                            <label
                                for="amount"
                                class="form-label"
                            >
                                Amount
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="number"
                                name="amount"
                                id="amount"
                                class="form-control @error('amount') is-invalid @enderror"
                                value="{{ old('amount', 10000) }}"
                                min="1000"
                                step="1000"
                                required
                            >

                            @error('amount')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>

                        <div class="col-md-6">

                            <label
                                for="customer-name"
                                class="form-label"
                            >
                                Customer Name
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                name="customer_name"
                                id="customer-name"
                                class="form-control @error('customer_name') is-invalid @enderror"
                                value="{{
                                    old(
                                        'customer_name',
                                        auth()->user()->name
                                    )
                                }}"
                                required
                            >

                            @error('customer_name')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>

                        <div class="col-md-6">

                            <label
                                for="customer-email"
                                class="form-label"
                            >
                                Customer Email
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="email"
                                name="customer_email"
                                id="customer-email"
                                class="form-control @error('customer_email') is-invalid @enderror"
                                value="{{
                                    old(
                                        'customer_email',
                                        auth()->user()->email
                                    )
                                }}"
                                required
                            >

                            @error('customer_email')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>

                        <div class="col-md-6">

                            <label
                                for="customer-phone"
                                class="form-label"
                            >
                                Customer Phone
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                name="customer_phone"
                                id="customer-phone"
                                class="form-control @error('customer_phone') is-invalid @enderror"
                                value="{{ old('customer_phone', '081234567890') }}"
                                placeholder="081234567890"
                                required
                            >

                            @error('customer_phone')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>

                    </div>

                    <div class="d-flex justify-content-end mt-4">

                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            <i class="bi bi-box-arrow-up-right"></i>
                            Buka Halaman Pembayaran
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

    <div class="col-lg-4">

        <div class="content-card mb-4">

            <div class="content-card-header">
                Active Gateway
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

                <div class="mb-3">

                    <div class="text-muted small">
                        Provider Code
                    </div>

                    <div class="fw-semibold">
                        {{ $gatewayModel->provider }}
                    </div>

                </div>

                <div class="mb-3">

                    <div class="text-muted small">
                        Environment
                    </div>

                    @if($gatewayModel->environment === 'PRODUCTION')

                        <span class="badge bg-danger">
                            PRODUCTION
                        </span>

                    @else

                        <span class="badge bg-info text-dark">
                            SANDBOX
                        </span>

                    @endif

                </div>

                <div>

                    <div class="text-muted small">
                        Available Channels
                    </div>

                    <div class="fs-4 fw-bold">
                        {{ count($channels) }}
                    </div>

                </div>

            </div>

        </div>

        <div class="alert alert-warning small">

            <div class="fw-semibold mb-1">
                Sandbox Mode
            </div>

            <div>
                Transaksi ini hanya untuk pengujian integrasi.
                Jangan gunakan credential production.
            </div>

        </div>

    </div>

</div>

@endsection