@extends('layouts.app')

@section('title', 'Assign Tenant Subscription')

@push('styles')

<style>

    .subscription-create-hero {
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

    .subscription-create-hero::before,
    .subscription-create-hero::after {
        position: absolute;
        border-radius: 50%;
        background: rgba(255,255,255,.08);
        content: "";
    }

    .subscription-create-hero::before {
        top: -100px;
        right: 150px;
        width: 240px;
        height: 240px;
    }

    .subscription-create-hero::after {
        right: -65px;
        bottom: -145px;
        width: 320px;
        height: 320px;
    }

    .subscription-create-hero-content {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .subscription-create-badge {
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

    .subscription-create-title {
        margin: 0 0 7px;
        color: #ffffff;
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .subscription-create-subtitle {
        max-width: 680px;
        margin: 0;
        color: rgba(255,255,255,.76);
        font-size: 13px;
        line-height: 1.7;
    }

    .subscription-create-summary {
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

    .subscription-create-summary-icon {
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

    .subscription-create-summary span,
    .subscription-create-summary small {
        display: block;
        color: rgba(255,255,255,.70);
        font-size: 9px;
    }

    .subscription-create-summary strong {
        display: block;
        margin: 3px 0;
        color: #ffffff;
        font-size: 13px;
        font-weight: 800;
    }

    .subscription-create-hero-actions {
        position: relative;
        z-index: 2;
        display: flex;
        margin-top: 20px;
        padding-top: 18px;
        border-top: 1px solid rgba(255,255,255,.13);
    }

    .subscription-create-back-btn {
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

    .subscription-create-back-btn:hover {
        border-color: #ffffff;
        background: #ffffff;
        color: #1d4ed8;
    }

    .subscription-form-card {
        overflow: hidden;
        border: 1px solid #e7edf5;
        border-radius: 18px;
        background: #ffffff;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
    }

    .subscription-form-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 18px 22px;
        border-bottom: 1px solid #eef2f7;
        background: #ffffff;
    }

    .subscription-form-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 18px;
    }

    .subscription-form-title {
        margin: 0;
        color: #0f172a;
        font-size: 16px;
        font-weight: 700;
    }

    .subscription-form-subtitle {
        margin: 2px 0 0;
        color: #64748b;
        font-size: 12px;
    }

    .subscription-form-body {
        padding: 22px;
    }

    .field-label {
        margin-bottom: 7px;
        color: #334155;
        font-size: 13px;
        font-weight: 600;
    }

    .field-hint {
        display: block;
        margin-top: 6px;
        color: #64748b;
        font-size: 12px;
    }

    .activation-notice {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 16px;
        border: 1px solid #fde68a;
        border-radius: 14px;
        background: #fffbeb;
        color: #92400e;
    }

    .activation-notice-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: #fef3c7;
        color: #d97706;
        font-size: 17px;
    }

    .plan-preview-panel {
        padding: 18px;
        border: 1px solid #bfdbfe;
        border-radius: 16px;
        background: #f8fbff;
    }

    .plan-preview-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
    }

    .plan-preview-card {
        padding: 14px;
        border: 1px solid #dbeafe;
        border-radius: 14px;
        background: #ffffff;
    }

    .plan-preview-label {
        margin-bottom: 5px;
        color: #64748b;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .04em;
    }

    .plan-preview-value {
        color: #0f172a;
        font-size: 15px;
        font-weight: 700;
    }

    .readonly-info-card {
        height: 100%;
        padding: 15px;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #f8fafc;
    }

    .auto-renew-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 15px 16px;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #f8fafc;
    }

    .auto-renew-card .form-check {
        margin: 0;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 24px;
        padding-top: 20px;
        border-top: 1px solid #eef2f7;
    }

    .subscription-form-card,
    .subscription-guide-card {
        height: 100%;
        border: 1px solid #e6ebf2;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0 10px 30px rgba(15,23,42,.06);
    }

    .subscription-form-header {
        background: linear-gradient(135deg, #f8fafc, #ffffff);
    }

    .subscription-form-body .form-select,
    .subscription-form-body .form-control {
        min-height: 46px;
        border-radius: 12px;
        background: #f8fafc;
        font-size: 12px;
    }

    .subscription-form-body .form-control:focus,
    .subscription-form-body .form-select:focus {
        border-color: #93c5fd;
        background: #ffffff;
        box-shadow: 0 0 0 .2rem rgba(37,99,235,.10);
    }

    .subscription-guide-card {
        padding: 22px;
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

    .subscription-form-cancel-btn {
        border: 1px solid #dbe3ee;
        background: #ffffff;
        color: #64748b;
    }

    @media (max-width: 991.98px) {
        .subscription-create-hero-content {
            align-items: stretch;
            flex-direction: column;
        }

        .subscription-create-summary {
            width: 100%;
            min-width: 0;
        }

        .plan-preview-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 575.98px) {
        .plan-preview-grid {
            grid-template-columns: 1fr;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .form-actions .btn,
        .subscription-form-save-btn,
        .subscription-form-cancel-btn,
        .subscription-create-back-btn {
            width: 100%;
        }
    }

</style>

@endpush

@section('content')

<section class="subscription-create-hero">

    <div class="subscription-create-hero-content">

        <div>

            <div class="subscription-create-badge">
                <i class="bi bi-arrow-repeat"></i>
                Platform Management
            </div>

            <h1 class="subscription-create-title">
                Assign Tenant Subscription
            </h1>

            <p class="subscription-create-subtitle">
                Pilih tenant dan paket subscription untuk membuat
                invoice aktivasi awal dengan status pending payment.
            </p>

        </div>

        <div class="subscription-create-summary">

            <div class="subscription-create-summary-icon">
                <i class="bi bi-receipt"></i>
            </div>

            <div>
                <span>Initial Status</span>
                <strong>PENDING_PAYMENT</strong>
                <small>Aktif setelah invoice dibayar</small>
            </div>

        </div>

    </div>

    <div class="subscription-create-hero-actions">

        <a
            href="{{ route('platform.tenant-subscriptions.index') }}"
            class="subscription-create-back-btn"
        >
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>

    </div>

</section>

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

    <div class="alert alert-danger alert-dismissible fade show">

        <div class="fw-semibold mb-1">
            Data belum dapat disimpan
        </div>

        <ul class="mb-0 ps-3">

            @foreach($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert"
        ></button>

    </div>

@endif

<div class="activation-notice mb-4">

    <div class="activation-notice-icon">
        <i class="bi bi-shield-lock"></i>
    </div>

    <div>

        <div class="fw-bold mb-1">
            Bayar dulu, baru gunakan aplikasi
        </div>

        <div class="small">
            Setelah subscription dibuat, status awal menjadi
            <strong>PENDING_PAYMENT</strong>. Masa aktif baru dihitung
            setelah invoice aktivasi dibayar.
        </div>

    </div>

</div>

<div class="row g-4">

    <div class="col-xl-8">

        <div class="subscription-form-card">

            <div class="subscription-form-header">

        <div class="subscription-form-icon">
            <i class="bi bi-person-badge"></i>
        </div>

        <div>

            <h5 class="subscription-form-title">
                Subscription Information
            </h5>

            <p class="subscription-form-subtitle">
                Tentukan tenant, paket, dan konfigurasi awal subscription.
            </p>

        </div>

    </div>

    <div class="subscription-form-body">

        <form
            method="POST"
            action="{{ route('platform.tenant-subscriptions.store') }}"
        >

            @csrf

            <div class="row g-3">

                <div class="col-md-6">

                    <label class="field-label">
                        Tenant
                    </label>

                    <select
                        name="account_id"
                        class="form-select @error('account_id') is-invalid @enderror"
                        required
                    >

                        <option value="">
                            Pilih Tenant
                        </option>

                        @foreach($accounts as $account)

                            <option
                                value="{{ $account->id }}"
                                @selected(
                                    (string) old('account_id')
                                    ===
                                    (string) $account->id
                                )
                            >
                                {{ $account->name }}
                                ({{ $account->code }})
                            </option>

                        @endforeach

                    </select>

                    @error('account_id')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                    <small class="field-hint">
                        Pilih tenant yang akan menerima subscription.
                    </small>

                </div>

                <div class="col-md-6">

                    <label class="field-label">
                        Subscription Plan
                    </label>

                    <select
                        name="subscription_plan_id"
                        id="subscription-plan"
                        class="form-select @error('subscription_plan_id') is-invalid @enderror"
                        required
                    >

                        <option value="">
                            Pilih Paket
                        </option>

                        @foreach($plans as $plan)

                            <option
                                value="{{ $plan->id }}"
                                data-name="{{ $plan->name }}"
                                data-code="{{ $plan->code }}"
                                data-price="{{ $plan->price }}"
                                data-duration="{{ $plan->duration_months }}"
                                data-max-customers="{{ $plan->max_customers }}"
                                data-max-users="{{ $plan->max_users }}"
                                @selected(
                                    (string) old('subscription_plan_id')
                                    ===
                                    (string) $plan->id
                                )
                            >
                                {{ $plan->name }}
                                -
                                Rp {{ number_format($plan->price, 0, ',', '.') }}
                            </option>

                        @endforeach

                    </select>

                    @error('subscription_plan_id')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                    <small class="field-hint">
                        Harga dan limit subscription mengikuti paket yang dipilih.
                    </small>

                </div>

                <div class="col-12">

                    <div
                        id="plan-preview"
                        class="plan-preview-panel d-none"
                    >

                        <div class="d-flex align-items-center gap-2 mb-3">

                            <i class="bi bi-eye text-primary"></i>

                            <div class="fw-semibold">
                                Plan Preview
                            </div>

                        </div>

                        <div class="plan-preview-grid">

                            <div class="plan-preview-card">

                                <div class="plan-preview-label">
                                    Harga
                                </div>

                                <div
                                    class="plan-preview-value"
                                    id="preview-price"
                                >
                                    -
                                </div>

                            </div>

                            <div class="plan-preview-card">

                                <div class="plan-preview-label">
                                    Durasi
                                </div>

                                <div
                                    class="plan-preview-value"
                                    id="preview-duration"
                                >
                                    -
                                </div>

                            </div>

                            <div class="plan-preview-card">

                                <div class="plan-preview-label">
                                    Max Customers
                                </div>

                                <div
                                    class="plan-preview-value"
                                    id="preview-customers"
                                >
                                    -
                                </div>

                            </div>

                            <div class="plan-preview-card">

                                <div class="plan-preview-label">
                                    Max Users
                                </div>

                                <div
                                    class="plan-preview-value"
                                    id="preview-users"
                                >
                                    -
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="readonly-info-card">

                        <label class="field-label">
                            Status Awal
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            value="PENDING_PAYMENT"
                            readonly
                        >

                        <small class="field-hint">
                            Subscription aktif otomatis setelah invoice dibayar.
                        </small>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="readonly-info-card">

                        <label class="field-label">
                            Masa Aktif
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            value="Dihitung setelah pembayaran"
                            readonly
                        >

                        <small class="field-hint">
                            Started At dan Expires At belum diisi saat registrasi.
                        </small>

                    </div>

                </div>

                <div class="col-12">

                    <div class="auto-renew-card">

                        <div>

                            <div class="fw-semibold text-dark">
                                Auto Renew
                            </div>

                            <div class="small text-muted">
                                Aktifkan agar invoice renewal dapat dibuat otomatis sesuai siklus.
                            </div>

                        </div>

                        <div class="form-check form-switch">

                            <input
                                type="checkbox"
                                name="auto_renew"
                                value="1"
                                class="form-check-input"
                                id="auto-renew"
                                @checked(old('auto_renew'))
                            >

                            <label
                                class="form-check-label"
                                for="auto-renew"
                            >
                                Aktif
                            </label>

                        </div>

                    </div>

                </div>

                <div class="col-12">

                    <label class="field-label">
                        Notes
                    </label>

                    <textarea
                        name="notes"
                        class="form-control @error('notes') is-invalid @enderror"
                        rows="4"
                        placeholder="Tambahkan catatan internal subscription..."
                    >{{ old('notes') }}</textarea>

                    @error('notes')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

            </div>

            <div class="form-actions">

                <a
                    href="{{ route('platform.tenant-subscriptions.index') }}"
                    class="subscription-form-cancel-btn"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="subscription-form-save-btn"
                >
                    <i class="bi bi-receipt"></i>
                    Create Subscription & Invoice
                </button>

            </div>

        </form>

            </div>

        </div>

    </div>

    <div class="col-xl-4">

        <aside class="subscription-guide-card">

            <div class="subscription-guide-profile">

                <div class="subscription-guide-icon">
                    <i class="bi bi-shield-check"></i>
                </div>

                <h2>Activation Workflow</h2>

                <p>
                    Subscription baru akan menunggu pembayaran
                    sebelum tenant dapat menggunakan layanan.
                </p>

            </div>

            <div class="subscription-guide-list">

                <div class="subscription-guide-row">
                    <span>Step 1</span>
                    <strong>Pilih tenant</strong>
                </div>

                <div class="subscription-guide-row">
                    <span>Step 2</span>
                    <strong>Pilih paket</strong>
                </div>

                <div class="subscription-guide-row">
                    <span>Step 3</span>
                    <strong>Buat invoice aktivasi</strong>
                </div>

                <div class="subscription-guide-row">
                    <span>Step 4</span>
                    <strong>Tunggu pembayaran</strong>
                </div>

                <div class="subscription-guide-row">
                    <span>Step 5</span>
                    <strong>Aktivasi otomatis</strong>
                </div>

            </div>

            <div class="subscription-guide-note">

                <i class="bi bi-info-circle-fill"></i>

                <div>
                    Masa aktif subscription baru dihitung setelah
                    invoice aktivasi berhasil dibayar.
                </div>

            </div>

        </aside>

    </div>

</div>

@endsection

@push('scripts')

<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {

        const planSelect =
            document.getElementById(
                'subscription-plan'
            );

        const preview =
            document.getElementById(
                'plan-preview'
            );

        const price =
            document.getElementById(
                'preview-price'
            );

        const duration =
            document.getElementById(
                'preview-duration'
            );

        const customers =
            document.getElementById(
                'preview-customers'
            );

        const users =
            document.getElementById(
                'preview-users'
            );

        const updatePreview =
            function () {

                const option =
                    planSelect?.options[
                        planSelect.selectedIndex
                    ];

                if (
                    !option
                    ||
                    !option.value
                ) {
                    preview?.classList.add(
                        'd-none'
                    );

                    return;
                }

                const numericPrice =
                    Number(
                        option.dataset.price
                        || 0
                    );

                if (price) {
                    price.textContent =
                        'Rp '
                        + numericPrice.toLocaleString(
                            'id-ID'
                        );
                }

                if (duration) {
                    duration.textContent =
                        (
                            option.dataset.duration
                            || '-'
                        )
                        + ' bulan';
                }

                if (customers) {
                    customers.textContent =
                        option.dataset.maxCustomers
                        || 'Unlimited';
                }

                if (users) {
                    users.textContent =
                        option.dataset.maxUsers
                        || 'Unlimited';
                }

                preview?.classList.remove(
                    'd-none'
                );

            };

        planSelect?.addEventListener(
            'change',
            updatePreview
        );

        updatePreview();

    }
);

</script>

@endpush