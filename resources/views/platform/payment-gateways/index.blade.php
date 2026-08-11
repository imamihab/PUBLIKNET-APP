@extends('layouts.app')

@section('title', 'Payment Gateways')

@push('styles')

<style>

    .gateway-page-hero {
        position: relative;
        overflow: hidden;
        margin-bottom: 22px;
        padding: 28px;
        border-radius: 22px;
        background:
            linear-gradient(
                135deg,
                #172554 0%,
                #1e3a8a 50%,
                #2563eb 100%
            );
        color: #ffffff;
        box-shadow:
            0 18px 40px rgba(37, 99, 235, .22);
    }

    .gateway-page-hero::before,
    .gateway-page-hero::after {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, .08);
        content: "";
    }

    .gateway-page-hero::before {
        top: -100px;
        right: 170px;
        width: 250px;
        height: 250px;
    }

    .gateway-page-hero::after {
        right: -70px;
        bottom: -150px;
        width: 330px;
        height: 330px;
    }

    .gateway-page-hero-content {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .gateway-page-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 11px;
        padding: 6px 10px;
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 999px;
        background: rgba(255, 255, 255, .10);
        color: rgba(255, 255, 255, .92);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .05em;
        text-transform: uppercase;
    }

    .gateway-page-title {
        margin: 0 0 7px;
        color: #ffffff;
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .gateway-page-subtitle {
        max-width: 650px;
        margin: 0;
        color: rgba(255, 255, 255, .76);
        font-size: 13px;
        line-height: 1.7;
    }

    .gateway-page-hero-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(125px, 1fr));
        gap: 9px;
        min-width: 620px;
    }

    .gateway-page-hero-stat {
        display: flex;
        align-items: center;
        gap: 9px;
        min-height: 78px;
        padding: 12px 13px;
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 15px;
        background: rgba(255, 255, 255, .12);
        backdrop-filter: blur(10px);
    }

    .gateway-page-hero-stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        min-width: 34px;
        height: 34px;
        border-radius: 10px;
        background: rgba(255, 255, 255, .14);
        color: #ffffff;
        font-size: 14px;
    }

    .gateway-page-hero-stat span {
        display: block;
        margin-bottom: 3px;
        color: rgba(255, 255, 255, .70);
        font-size: 8px;
        font-weight: 700;
    }

    .gateway-page-hero-stat strong {
        display: block;
        color: #ffffff;
        font-size: 18px;
        font-weight: 800;
        line-height: 1;
    }

    .gateway-page-hero-actions {
        position: relative;
        z-index: 2;
        display: flex;
        margin-top: 20px;
        padding-top: 18px;
        border-top: 1px solid rgba(255, 255, 255, .13);
    }

    .gateway-page-add-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 0 16px;
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 11px;
        background: rgba(255, 255, 255, .14);
        color: #ffffff;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
    }

    .gateway-page-add-btn:hover {
        border-color: #ffffff;
        background: #ffffff;
        color: #1d4ed8;
    }

    .gateway-provider-name {
        color: #0f172a;
        font-weight: 700;
    }

    .gateway-provider-code {
        color: #64748b;
        font-size: 12px;
    }

    .gateway-callback {
        max-width: 280px;
    }

    .gateway-test-message {
        max-width: 260px;
    }

    .gateway-status-dot {
        display: inline-block;
        width: 7px;
        height: 7px;
        margin-right: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .gateway-action-group {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .gateway-empty-state {
        padding: 48px 20px;
        text-align: center;
    }


    .gateway-list-card {
        overflow: hidden;
        border: 1px solid #e6ebf2;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0 10px 30px rgba(15, 23, 42, .05);
    }

    .gateway-list-card .content-card-header {
        padding: 17px 20px;
        border-bottom: 1px solid #eef2f7;
        background: linear-gradient(135deg, #f8fafc, #ffffff);
        color: #0f172a;
        font-size: 14px;
        font-weight: 800;
    }

    .gateway-list-card .content-card-body {
        padding: 20px;
    }

    .gateway-list-card thead th {
        padding: 12px 13px;
        background: #f8fafc;
        color: #64748b;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .05em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .gateway-list-card tbody td {
        padding: 13px;
        border-color: #eef2f7;
        color: #334155;
        font-size: 11px;
        vertical-align: middle;
    }

    .gateway-list-card tbody tr:hover {
        background: #fbfdff;
    }

    @media (max-width: 1199.98px) {
        .gateway-page-hero-content {
            align-items: stretch;
            flex-direction: column;
        }

        .gateway-page-hero-stats {
            width: 100%;
            min-width: 0;
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }

    @media (max-width: 767.98px) {
        .gateway-page-hero {
            padding: 22px;
        }

        .gateway-page-title {
            font-size: 24px;
        }

        .gateway-page-hero-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .gateway-page-add-btn {
            width: 100%;
        }

        .gateway-list-card .content-card-body {
            padding: 16px;
        }
    }

    @media (max-width: 480px) {
        .gateway-page-hero-stats {
            grid-template-columns: 1fr;
        }
    }

</style>

@endpush

@section('content')

<section class="gateway-page-hero">

    <div class="gateway-page-hero-content">

        <div>

            <div class="gateway-page-badge">
                <i class="bi bi-credit-card-2-front"></i>
                Platform Management
            </div>

            <h1 class="gateway-page-title">
                Payment Gateways
            </h1>

            <p class="gateway-page-subtitle">
                Kelola provider, credential, callback URL, whitelist IP,
                dan hasil pengujian koneksi payment gateway platform.
            </p>

        </div>

        <div class="gateway-page-hero-stats">

            <div class="gateway-page-hero-stat">

                <div class="gateway-page-hero-stat-icon">
                    <i class="bi bi-diagram-3"></i>
                </div>

                <div>
                    <span>Total Gateway</span>
                    <strong>{{ $paymentGateways->count() }}</strong>
                </div>

            </div>

            <div class="gateway-page-hero-stat">

                <div class="gateway-page-hero-stat-icon">
                    <i class="bi bi-check-circle"></i>
                </div>

                <div>
                    <span>Active</span>
                    <strong>
                        {{ $paymentGateways->where('status', 'ACTIVE')->count() }}
                    </strong>
                </div>

            </div>

            <div class="gateway-page-hero-stat">

                <div class="gateway-page-hero-stat-icon">
                    <i class="bi bi-star"></i>
                </div>

                <div>
                    <span>Default</span>
                    <strong>
                        {{ $paymentGateways->where('is_default', true)->count() }}
                    </strong>
                </div>

            </div>

            <div class="gateway-page-hero-stat">

                <div class="gateway-page-hero-stat-icon">
                    <i class="bi bi-cloud-check"></i>
                </div>

                <div>
                    <span>Production</span>
                    <strong>
                        {{ $paymentGateways->where('environment', 'PRODUCTION')->count() }}
                    </strong>
                </div>

            </div>

        </div>

    </div>

    <div class="gateway-page-hero-actions">

        <a
            href="{{ route('platform.payment-gateways.create') }}"
            class="gateway-page-add-btn"
        >
            <i class="bi bi-plus-circle"></i>
            Add Payment Gateway
        </a>

    </div>

</section>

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

<div class="content-card gateway-list-card">

    <div class="content-card-header d-flex justify-content-between align-items-center">

        <span>
            Gateway List
        </span>

        <span class="badge bg-light text-dark">
            {{ $paymentGateways->count() }} Gateway
        </span>

    </div>

    <div class="content-card-body">

        <div class="table-responsive">

            <table class="table align-middle mb-0">

                <thead>

                    <tr>
                        <th>Provider</th>
                        <th>Environment</th>
                        <th>Status</th>
                        <th>Default</th>
                        <th>Merchant</th>
                        <th>Callback URL</th>
                        <th>Last Test</th>
                        <th width="250">Action</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($paymentGateways as $gateway)

                        @php
                            $lastTestSuccess =
                                $gateway->last_test_message
                                && str_contains(
                                    strtolower(
                                        $gateway->last_test_message
                                    ),
                                    'berhasil'
                                );
                        @endphp

                        <tr>

                            <td>

                                <div class="gateway-provider-name">
                                    {{ $gateway->name }}
                                </div>

                                <div class="gateway-provider-code">
                                    {{ $gateway->provider }}
                                </div>

                            </td>

                            <td>

                                @if($gateway->environment === 'PRODUCTION')

                                    <span class="badge bg-danger">
                                        PRODUCTION
                                    </span>

                                @else

                                    <span class="badge bg-info text-dark">
                                        SANDBOX
                                    </span>

                                @endif

                            </td>

                            <td>

                                @if($gateway->status === 'ACTIVE')

                                    <span class="badge bg-success">
                                        <span class="gateway-status-dot"></span>
                                        ACTIVE
                                    </span>

                                @else

                                    <span class="badge bg-secondary">
                                        <span class="gateway-status-dot"></span>
                                        INACTIVE
                                    </span>

                                @endif

                            </td>

                            <td>

                                @if($gateway->is_default)

                                    <span class="badge bg-primary">
                                        DEFAULT
                                    </span>

                                @else

                                    <span class="text-muted">
                                        -
                                    </span>

                                @endif

                            </td>

                            <td>
                                {{ $gateway->merchant_code ?: '-' }}
                            </td>

                            <td>

                                <div
                                    class="gateway-callback text-truncate"
                                    title="{{ $gateway->callback_url }}"
                                >
                                    {{ $gateway->callback_url ?: '-' }}
                                </div>

                            </td>

                            <td>

                                @if($gateway->last_tested_at)

                                    <div class="small fw-semibold mb-1">
                                        {{
                                            $gateway
                                                ->last_tested_at
                                                ->format('d M Y H:i')
                                        }}
                                    </div>

                                    <div
                                        class="gateway-test-message small text-truncate {{
                                            $lastTestSuccess
                                                ? 'text-success'
                                                : 'text-danger'
                                        }}"
                                        title="{{ $gateway->last_test_message }}"
                                    >
                                        <i class="bi {{
                                            $lastTestSuccess
                                                ? 'bi-check-circle'
                                                : 'bi-x-circle'
                                        }}"></i>

                                        {{ $gateway->last_test_message }}
                                    </div>

                                @else

                                    <span class="text-muted small">
                                        Belum dites
                                    </span>

                                @endif

                            </td>

                            <td>

                                <div class="gateway-action-group">

                                    <form
                                        method="POST"
                                        action="{{
                                            route(
                                                'platform.payment-gateways.test-connection',
                                                $gateway
                                            )
                                        }}"
                                    >
                                        @csrf

                                        <button
                                            type="submit"
                                            class="btn btn-sm btn-outline-success"
                                            title="Test connection"
                                        >
                                            <i class="bi bi-plug"></i>
                                            Test
                                        </button>

                                    </form>

                                    <a
                                        href="{{
                                            route(
                                                'platform.payment-gateways.edit',
                                                $gateway
                                            )
                                        }}"
                                        class="btn btn-sm btn-outline-primary"
                                    >
                                        <i class="bi bi-pencil-square"></i>
                                        Edit
                                    </a>

                                    <form
                                        method="POST"
                                        action="{{
                                            route(
                                                'platform.payment-gateways.destroy',
                                                $gateway
                                            )
                                        }}"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm(
                                                'Hapus payment gateway ini?'
                                            )"
                                            @disabled($gateway->is_default)
                                            title="{{
                                                $gateway->is_default
                                                    ? 'Default gateway tidak dapat dihapus'
                                                    : 'Hapus gateway'
                                            }}"
                                        >
                                            <i class="bi bi-trash"></i>
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="8">

                                <div class="gateway-empty-state">

                                    <i class="bi bi-credit-card fs-1 text-muted"></i>

                                    <div class="fw-semibold mt-3">
                                        Belum ada payment gateway
                                    </div>

                                    <div class="text-muted small mb-3">
                                        Tambahkan provider pertama untuk mulai menyimpan
                                        credential, callback, dan konfigurasi pembayaran.
                                    </div>

                                    <a
                                        href="{{ route('platform.payment-gateways.create') }}"
                                        class="btn btn-primary"
                                    >
                                        <i class="bi bi-plus-circle"></i>
                                        Add Payment Gateway
                                    </a>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection