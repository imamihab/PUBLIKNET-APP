@extends('layouts.app')

@section('title', 'Edit Subscription Plan')

@section('content')

<div class="subscription-form-page">

    <section class="subscription-form-hero">

        <div class="subscription-form-hero-content">

            <div>

                <div class="subscription-form-badge">
                    <i class="bi bi-box-seam"></i>
                    Platform Management
                </div>

                <h1 class="subscription-form-title">
                    Edit Subscription Plan
                </h1>

                <p class="subscription-form-subtitle">
                    Perbarui harga, billing cycle, limit, fitur,
                    dan status paket subscription tenant.
                </p>

            </div>

            <div class="subscription-form-hero-summary">

                <div class="subscription-form-hero-icon">
                    <i class="bi bi-pencil-square"></i>
                </div>

                <div>
                    <span>Current Plan</span>
                    <strong>{{ $subscriptionPlan->name }}</strong>
                    <small>{{ $subscriptionPlan->code }}</small>
                </div>

            </div>

        </div>

        <div class="subscription-form-hero-actions">

            <a
                href="{{ route('platform.subscription-plans.index') }}"
                class="subscription-form-back-btn"
            >
                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>

        </div>

    </section>

    @if($errors->any())

        <div class="subscription-form-alert subscription-form-alert-danger">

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

            <section class="subscription-form-card">

                <div class="subscription-form-card-header">

                    <div class="subscription-form-card-icon">
                        <i class="bi bi-sliders"></i>
                    </div>

                    <div>
                        <h2>Plan Information</h2>
                        <p>
                            Perbarui informasi paket, harga,
                            billing cycle, limit, fitur, dan status.
                        </p>
                    </div>

                </div>

                <form
                    method="POST"
                    action="{{ route('platform.subscription-plans.update', $subscriptionPlan) }}"
                >

                    @csrf
                    @method('PUT')

                    <div class="subscription-form-inner">

                        @include('platform.subscription-plans._form')

                    </div>

                    <div class="subscription-form-actions">

                        <a
                            href="{{ route('platform.subscription-plans.index') }}"
                            class="subscription-form-cancel-btn"
                        >
                            <i class="bi bi-x-circle"></i>
                            Cancel
                        </a>

                        <button
                            type="submit"
                            class="subscription-form-save-btn"
                        >
                            <i class="bi bi-save"></i>
                            Save Changes
                        </button>

                    </div>

                </form>

            </section>

        </div>

        <div class="col-xl-4">

            <section class="subscription-form-card h-100">

                <div class="subscription-guide-profile">

                    <div class="subscription-guide-icon">
                        <i class="bi bi-stars"></i>
                    </div>

                    <h2>Plan Overview</h2>

                    <p>
                        Ringkasan paket subscription yang sedang diperbarui.
                    </p>

                </div>

                <div class="subscription-guide-list">

                    <div class="subscription-guide-row">
                        <span>Name</span>
                        <strong>{{ $subscriptionPlan->name }}</strong>
                    </div>

                    <div class="subscription-guide-row">
                        <span>Code</span>
                        <strong>{{ $subscriptionPlan->code }}</strong>
                    </div>

                    <div class="subscription-guide-row">
                        <span>Price</span>
                        <strong>
                            Rp {{ number_format($subscriptionPlan->price, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div class="subscription-guide-row">
                        <span>Cycle</span>
                        <strong>{{ $subscriptionPlan->billing_cycle }}</strong>
                    </div>

                    <div class="subscription-guide-row">
                        <span>Status</span>
                        <strong>{{ $subscriptionPlan->status }}</strong>
                    </div>

                </div>

                <div class="subscription-guide-note">

                    <i class="bi bi-info-circle-fill"></i>

                    <div>
                        Perubahan harga dan limit dapat memengaruhi
                        paket yang digunakan tenant. Pastikan konfigurasi
                        sudah sesuai sebelum menyimpan perubahan.
                    </div>

                </div>

            </section>

        </div>

    </div>

</div>

<style>
    .subscription-form-page {
        padding-bottom: 28px;
    }

    .subscription-form-hero {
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

    .subscription-form-hero::before,
    .subscription-form-hero::after {
        position: absolute;
        border-radius: 50%;
        background: rgba(255,255,255,.08);
        content: "";
    }

    .subscription-form-hero::before {
        top: -100px;
        right: 150px;
        width: 240px;
        height: 240px;
    }

    .subscription-form-hero::after {
        right: -65px;
        bottom: -145px;
        width: 320px;
        height: 320px;
    }

    .subscription-form-hero-content {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .subscription-form-badge {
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

    .subscription-form-title {
        margin: 0 0 7px;
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .subscription-form-subtitle {
        max-width: 680px;
        margin: 0;
        color: rgba(255,255,255,.76);
        font-size: 13px;
        line-height: 1.7;
    }

    .subscription-form-hero-summary {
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

    .subscription-form-hero-icon {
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

    .subscription-form-hero-summary span,
    .subscription-form-hero-summary small {
        display: block;
        color: rgba(255,255,255,.70);
        font-size: 9px;
    }

    .subscription-form-hero-summary strong {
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

    .subscription-form-hero-actions {
        position: relative;
        z-index: 2;
        display: flex;
        margin-top: 20px;
        padding-top: 18px;
        border-top: 1px solid rgba(255,255,255,.13);
    }

    .subscription-form-back-btn {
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

    .subscription-form-back-btn:hover {
        border-color: #ffffff;
        background: #ffffff;
        color: #1d4ed8;
    }

    .subscription-form-card {
        padding: 22px;
        border: 1px solid #e6ebf2;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0 10px 30px rgba(15,23,42,.06);
    }

    .subscription-form-card-header {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 1px solid #eef2f7;
    }

    .subscription-form-card-icon {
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

    .subscription-form-card-header h2 {
        margin: 0 0 3px;
        color: #0f172a;
        font-size: 16px;
        font-weight: 800;
    }

    .subscription-form-card-header p {
        margin: 0;
        color: #64748b;
        font-size: 10px;
        line-height: 1.6;
    }

    .subscription-form-inner .form-label {
        margin-bottom: 8px;
        color: #334155;
        font-size: 11px;
        font-weight: 800;
    }

    .subscription-form-inner .form-control,
    .subscription-form-inner .form-select {
        min-height: 46px;
        border: 1px solid #dbe3ee;
        border-radius: 12px;
        background: #f8fafc;
        color: #0f172a;
        font-size: 12px;
    }

    .subscription-form-inner .form-control:focus,
    .subscription-form-inner .form-select:focus {
        border-color: #93c5fd;
        background: #ffffff;
        box-shadow: 0 0 0 .2rem rgba(37,99,235,.10);
    }

    .subscription-form-inner textarea.form-control {
        min-height: 110px;
        padding-top: 12px;
    }

    .subscription-form-inner .form-check-input {
        width: 17px;
        height: 17px;
        border-color: #cbd5e1;
    }

    .subscription-form-inner .form-check-input:checked {
        border-color: #2563eb;
        background-color: #2563eb;
    }

    .subscription-form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 24px;
        padding-top: 18px;
        border-top: 1px solid #eef2f7;
    }

    .subscription-form-save-btn,
    .subscription-form-cancel-btn {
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

    .subscription-form-save-btn {
        border: 0;
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #ffffff;
        box-shadow: 0 10px 22px rgba(37,99,235,.20);
    }

    .subscription-form-save-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 14px 26px rgba(37,99,235,.26);
    }

    .subscription-form-cancel-btn {
        border: 1px solid #dbe3ee;
        background: #ffffff;
        color: #64748b;
    }

    .subscription-form-cancel-btn:hover {
        background: #f8fafc;
        color: #0f172a;
    }

    .subscription-guide-profile {
        padding: 18px;
        border-radius: 16px;
        background: linear-gradient(135deg, #f8fafc, #eff6ff);
        text-align: center;
    }

    .subscription-guide-icon {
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

    .subscription-guide-profile h2 {
        margin: 0 0 4px;
        color: #0f172a;
        font-size: 15px;
        font-weight: 800;
    }

    .subscription-guide-profile p {
        margin: 0;
        color: #64748b;
        font-size: 10px;
        line-height: 1.6;
    }

    .subscription-guide-list {
        margin-top: 18px;
    }

    .subscription-guide-row {
        display: grid;
        grid-template-columns: 32% minmax(0,1fr);
        gap: 10px;
        padding: 11px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .subscription-guide-row:last-child {
        border-bottom: 0;
    }

    .subscription-guide-row span {
        color: #94a3b8;
        font-size: 9px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .subscription-guide-row strong {
        color: #0f172a;
        font-size: 10px;
        text-align: right;
    }

    .subscription-guide-note {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        margin-top: 18px;
        padding: 13px;
        border: 1px solid #bfdbfe;
        border-radius: 13px;
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 9px;
        line-height: 1.6;
    }

    .subscription-form-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 16px;
        padding: 13px 15px;
        border-radius: 13px;
        font-size: 11px;
        line-height: 1.6;
    }

    .subscription-form-alert-danger {
        border: 1px solid #fecaca;
        background: #fff7f7;
        color: #b91c1c;
    }

    @media (max-width: 991.98px) {
        .subscription-form-hero-content {
            align-items: stretch;
            flex-direction: column;
        }

        .subscription-form-hero-summary {
            width: 100%;
            min-width: 0;
        }
    }

    @media (max-width: 767.98px) {
        .subscription-form-hero {
            padding: 22px;
        }

        .subscription-form-title {
            font-size: 24px;
        }

        .subscription-form-card {
            padding: 18px;
        }

        .subscription-form-actions {
            flex-direction: column-reverse;
        }

        .subscription-form-save-btn,
        .subscription-form-cancel-btn,
        .subscription-form-back-btn {
            width: 100%;
        }
    }
</style>

@endsection