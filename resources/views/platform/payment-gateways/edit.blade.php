@extends('layouts.app')

@section('title', 'Edit Payment Gateway')

@section('content')

<div class="gateway-form-page">

    <section class="gateway-form-hero">

        <div class="gateway-form-hero-content">

            <div>

                <div class="gateway-form-badge">
                    <i class="bi bi-pencil-square"></i>
                    Platform Management
                </div>

                <h1 class="gateway-form-title">
                    Edit Payment Gateway
                </h1>

                <p class="gateway-form-subtitle">
                    Perbarui credential, environment, callback URL,
                    whitelist IP, dan konfigurasi provider payment gateway.
                </p>

            </div>

            <div class="gateway-form-hero-summary">

                <div class="gateway-form-hero-icon">
                    <i class="bi bi-credit-card-2-front"></i>
                </div>

                <div>
                    <span>Current Gateway</span>
                    <strong>
                        {{ $paymentGateway->name }}
                    </strong>
                    <small>
                        {{ $paymentGateway->provider }}
                    </small>
                </div>

            </div>

        </div>

        <div class="gateway-form-hero-actions">

            <a
                href="{{ route('platform.payment-gateways.index') }}"
                class="gateway-form-back-btn"
            >
                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>

        </div>

    </section>

    @if(session('error'))

        <div class="gateway-form-alert gateway-form-alert-danger">

            <i class="bi bi-exclamation-octagon-fill"></i>

            <div>
                {{ session('error') }}
            </div>

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Close"
            ></button>

        </div>

    @endif

    @if($errors->any())

        <div class="gateway-form-alert gateway-form-alert-danger">

            <i class="bi bi-exclamation-octagon-fill"></i>

            <div>

                <strong>
                    Data belum valid.
                </strong>

                <ul class="mb-0 mt-2">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        </div>

    @endif

    <div class="row g-4">

        <div class="col-xl-8">

            <section class="gateway-form-card">

                <div class="gateway-form-card-header">

                    <div class="gateway-form-card-icon">
                        <i class="bi bi-sliders"></i>
                    </div>

                    <div>

                        <h2>
                            Gateway Information
                        </h2>

                        <p>
                            Perbarui provider, credential, callback,
                            whitelist IP, environment, dan status gateway.
                        </p>

                    </div>

                </div>

                <form
                    method="POST"
                    action="{{
                        route(
                            'platform.payment-gateways.update',
                            $paymentGateway
                        )
                    }}"
                >

                    @csrf
                    @method('PUT')

                    <div class="gateway-form-inner">

                        @include('platform.payment-gateways._form')

                    </div>

                    <div class="gateway-form-actions">

                        <a
                            href="{{ route('platform.payment-gateways.index') }}"
                            class="gateway-form-cancel-btn"
                        >
                            <i class="bi bi-x-circle"></i>
                            Batal
                        </a>

                        <button
                            type="submit"
                            class="gateway-form-save-btn"
                        >
                            <i class="bi bi-save"></i>
                            Save Changes
                        </button>

                    </div>

                </form>

            </section>

        </div>

        <div class="col-xl-4">

            <section class="gateway-form-card h-100">

                <div class="gateway-guide-profile">

                    <div class="gateway-guide-icon">
                        <i class="bi bi-shield-lock"></i>
                    </div>

                    <h2>
                        Gateway Overview
                    </h2>

                    <p>
                        Ringkasan konfigurasi gateway yang sedang diedit.
                    </p>

                </div>

                <div class="gateway-guide-list">

                    <div class="gateway-guide-row">
                        <span>Name</span>
                        <strong>
                            {{ $paymentGateway->name }}
                        </strong>
                    </div>

                    <div class="gateway-guide-row">
                        <span>Provider</span>
                        <strong>
                            {{ $paymentGateway->provider }}
                        </strong>
                    </div>

                    <div class="gateway-guide-row">
                        <span>Environment</span>
                        <strong>
                            {{ $paymentGateway->environment }}
                        </strong>
                    </div>

                    <div class="gateway-guide-row">
                        <span>Status</span>
                        <strong>
                            {{ $paymentGateway->status }}
                        </strong>
                    </div>

                    <div class="gateway-guide-row">
                        <span>Merchant</span>
                        <strong>
                            {{ $paymentGateway->merchant_code ?: '-' }}
                        </strong>
                    </div>

                </div>

                <div class="gateway-guide-note gateway-guide-note-warning">

                    <i class="bi bi-key-fill"></i>

                    <div>
                        <strong>Credential terenkripsi.</strong>
                        Kosongkan API Key, Private Key, atau Callback Token
                        apabila credential lama tidak ingin diganti.
                    </div>

                </div>

            </section>

        </div>

    </div>

</div>

<style>
    .gateway-form-page {
        padding-bottom: 28px;
    }

    .gateway-form-hero {
        position: relative;
        overflow: hidden;
        margin-bottom: 20px;
        padding: 28px;
        border-radius: 22px;
        background:
            linear-gradient(
                135deg,
                #172554 0%,
                #1e3a8a 52%,
                #2563eb 100%
            );
        color: #ffffff;
        box-shadow: 0 18px 40px rgba(37, 99, 235, .22);
    }

    .gateway-form-hero::before,
    .gateway-form-hero::after {
        position: absolute;
        border-radius: 50%;
        background: rgba(255,255,255,.08);
        content: "";
    }

    .gateway-form-hero::before {
        top: -100px;
        right: 150px;
        width: 240px;
        height: 240px;
    }

    .gateway-form-hero::after {
        right: -65px;
        bottom: -145px;
        width: 320px;
        height: 320px;
    }

    .gateway-form-hero-content {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .gateway-form-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 11px;
        padding: 6px 10px;
        border: 1px solid rgba(255,255,255,.18);
        border-radius: 999px;
        background: rgba(255,255,255,.10);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .05em;
        text-transform: uppercase;
    }

    .gateway-form-title {
        margin: 0 0 7px;
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .gateway-form-subtitle {
        max-width: 680px;
        margin: 0;
        color: rgba(255,255,255,.76);
        font-size: 13px;
        line-height: 1.7;
    }

    .gateway-form-hero-summary {
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 290px;
        padding: 16px 18px;
        border: 1px solid rgba(255,255,255,.18);
        border-radius: 17px;
        background: rgba(255,255,255,.12);
        backdrop-filter: blur(10px);
    }

    .gateway-form-hero-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        min-width: 48px;
        height: 48px;
        border-radius: 14px;
        background: rgba(255,255,255,.16);
        font-size: 18px;
    }

    .gateway-form-hero-summary span,
    .gateway-form-hero-summary small {
        display: block;
        color: rgba(255,255,255,.70);
        font-size: 9px;
    }

    .gateway-form-hero-summary strong {
        display: block;
        max-width: 210px;
        margin: 3px 0;
        overflow: hidden;
        color: #ffffff;
        font-size: 13px;
        font-weight: 800;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .gateway-form-hero-actions {
        position: relative;
        z-index: 2;
        display: flex;
        margin-top: 20px;
        padding-top: 18px;
        border-top: 1px solid rgba(255,255,255,.13);
    }

    .gateway-form-back-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 0 16px;
        border: 1px solid rgba(255,255,255,.18);
        border-radius: 11px;
        background: rgba(255,255,255,.14);
        color: #ffffff;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
    }

    .gateway-form-back-btn:hover {
        border-color: #ffffff;
        background: #ffffff;
        color: #1d4ed8;
    }

    .gateway-form-card {
        padding: 22px;
        border: 1px solid #e6ebf2;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0 10px 30px rgba(15,23,42,.06);
    }

    .gateway-form-card-header {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 1px solid #eef2f7;
    }

    .gateway-form-card-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        min-width: 40px;
        height: 40px;
        border-radius: 12px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 16px;
    }

    .gateway-form-card-header h2 {
        margin: 0 0 3px;
        color: #0f172a;
        font-size: 16px;
        font-weight: 800;
    }

    .gateway-form-card-header p {
        margin: 0;
        color: #64748b;
        font-size: 10px;
        line-height: 1.6;
    }

    .gateway-form-inner .form-label {
        margin-bottom: 8px;
        color: #334155;
        font-size: 11px;
        font-weight: 800;
    }

    .gateway-form-inner .form-control,
    .gateway-form-inner .form-select {
        min-height: 46px;
        border: 1px solid #dbe3ee;
        border-radius: 12px;
        background: #f8fafc;
        color: #0f172a;
        font-size: 12px;
    }

    .gateway-form-inner .form-control:focus,
    .gateway-form-inner .form-select:focus {
        border-color: #93c5fd;
        background: #ffffff;
        box-shadow: 0 0 0 .2rem rgba(37,99,235,.10);
    }

    .gateway-form-inner textarea.form-control {
        min-height: 110px;
        padding-top: 12px;
    }

    .gateway-form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 24px;
        padding-top: 18px;
        border-top: 1px solid #eef2f7;
    }

    .gateway-form-save-btn,
    .gateway-form-cancel-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 42px;
        padding: 0 16px;
        border-radius: 11px;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
    }

    .gateway-form-save-btn {
        border: 0;
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #ffffff;
        box-shadow: 0 10px 22px rgba(37,99,235,.20);
    }

    .gateway-form-save-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 14px 26px rgba(37,99,235,.26);
    }

    .gateway-form-cancel-btn {
        border: 1px solid #dbe3ee;
        background: #ffffff;
        color: #64748b;
    }

    .gateway-form-cancel-btn:hover {
        background: #f8fafc;
        color: #0f172a;
    }

    .gateway-guide-profile {
        padding: 18px;
        border-radius: 16px;
        background: linear-gradient(135deg, #f8fafc, #eff6ff);
        text-align: center;
    }

    .gateway-guide-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 60px;
        height: 60px;
        margin: 0 auto 12px;
        border-radius: 16px;
        background: linear-gradient(135deg, #2563eb, #7c3aed);
        color: #ffffff;
        font-size: 22px;
        box-shadow: 0 10px 22px rgba(37,99,235,.18);
    }

    .gateway-guide-profile h2 {
        margin: 0 0 4px;
        color: #0f172a;
        font-size: 15px;
        font-weight: 800;
    }

    .gateway-guide-profile p {
        margin: 0;
        color: #64748b;
        font-size: 10px;
        line-height: 1.6;
    }

    .gateway-guide-list {
        margin-top: 18px;
    }

    .gateway-guide-row {
        display: grid;
        grid-template-columns: 34% minmax(0,1fr);
        gap: 10px;
        padding: 11px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .gateway-guide-row:last-child {
        border-bottom: 0;
    }

    .gateway-guide-row span {
        color: #94a3b8;
        font-size: 9px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .gateway-guide-row strong {
        overflow: hidden;
        color: #0f172a;
        font-size: 10px;
        text-align: right;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .gateway-guide-note {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        margin-top: 18px;
        padding: 13px;
        border-radius: 13px;
        font-size: 9px;
        line-height: 1.6;
    }

    .gateway-guide-note-warning {
        border: 1px solid #fde68a;
        background: #fffbeb;
        color: #b45309;
    }

    .gateway-form-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 16px;
        padding: 13px 15px;
        border-radius: 13px;
        font-size: 11px;
        line-height: 1.6;
    }

    .gateway-form-alert-danger {
        border: 1px solid #fecaca;
        background: #fff7f7;
        color: #b91c1c;
    }

    .gateway-form-alert .btn-close {
        margin-left: auto;
    }

    @media (max-width: 991.98px) {
        .gateway-form-hero-content {
            align-items: stretch;
            flex-direction: column;
        }

        .gateway-form-hero-summary {
            width: 100%;
            min-width: 0;
        }
    }

    @media (max-width: 767.98px) {
        .gateway-form-hero {
            padding: 22px;
        }

        .gateway-form-title {
            font-size: 24px;
        }

        .gateway-form-card {
            padding: 18px;
        }

        .gateway-form-actions {
            flex-direction: column-reverse;
        }

        .gateway-form-save-btn,
        .gateway-form-cancel-btn,
        .gateway-form-back-btn {
            width: 100%;
        }
    }
</style>

@endsection