@extends('layouts.app')

@section('title', 'Billing Settings')

@push('styles')
<style>
    .billing-settings-page {
        padding: 4px 0 28px;
    }

    .billing-settings-hero {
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

    .billing-settings-hero::before,
    .billing-settings-hero::after {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, .08);
        content: "";
    }

    .billing-settings-hero::before {
        top: -100px;
        right: 165px;
        width: 250px;
        height: 250px;
    }

    .billing-settings-hero::after {
        right: -70px;
        bottom: -150px;
        width: 330px;
        height: 330px;
    }

    .billing-settings-hero-content {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .billing-settings-badge {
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

    .billing-settings-title {
        margin: 0 0 7px;
        color: #ffffff;
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .billing-settings-subtitle {
        max-width: 650px;
        margin: 0;
        color: rgba(255, 255, 255, .76);
        font-size: 13px;
        line-height: 1.7;
    }

    .billing-settings-hero-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(135px, 1fr));
        gap: 9px;
        min-width: 650px;
    }

    .billing-settings-hero-stat {
        display: flex;
        align-items: center;
        gap: 9px;
        min-height: 82px;
        padding: 12px 13px;
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 15px;
        background: rgba(255, 255, 255, .12);
        backdrop-filter: blur(10px);
    }

    .billing-settings-hero-stat-icon {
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

    .billing-settings-hero-stat span {
        display: block;
        margin-bottom: 3px;
        color: rgba(255, 255, 255, .70);
        font-size: 8px;
        font-weight: 700;
    }

    .billing-settings-hero-stat strong {
        display: block;
        color: #ffffff;
        font-size: 12px;
        font-weight: 800;
        white-space: nowrap;
    }

    .billing-settings-hero-stat small {
        display: block;
        margin-top: 4px;
        color: rgba(255, 255, 255, .68);
        font-size: 8px;
        white-space: nowrap;
    }

    .billing-settings-card {
        overflow: hidden;
        border: 1px solid #e8edf3;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.05);
    }

    .billing-settings-card-header {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 20px 22px;
        border-bottom: 1px solid #eef2f7;
        background:
            linear-gradient(
                135deg,
                rgba(248, 250, 252, .98),
                rgba(255, 255, 255, .98)
            );
    }

    .billing-settings-card-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        min-width: 44px;
        height: 44px;
        border-radius: 14px;
        background: #dbeafe;
        color: #2563eb;
        font-size: 20px;
    }

    .billing-settings-card-title {
        margin: 0;
        color: #0f172a;
        font-size: 17px;
        font-weight: 800;
    }

    .billing-settings-card-description {
        margin: 3px 0 0;
        color: #94a3b8;
        font-size: 12px;
    }

    .billing-settings-card-body {
        padding: 24px;
    }

    .billing-setting-group {
        height: 100%;
        padding: 18px;
        border: 1px solid #e8edf3;
        border-radius: 16px;
        background: #ffffff;
        transition:
            border-color .18s ease,
            box-shadow .18s ease;
    }

    .billing-setting-group:hover {
        border-color: #bfdbfe;
        box-shadow: 0 8px 20px rgba(37, 99, 235, .05);
    }

    .billing-setting-label {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 9px;
        color: #0f172a;
        font-size: 13px;
        font-weight: 800;
    }

    .billing-setting-label-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        border-radius: 9px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 13px;
    }

    .billing-setting-input {
        min-height: 48px;
        border-color: #dbe3ee;
        border-radius: 12px;
        color: #0f172a;
        font-weight: 700;
    }

    .billing-setting-input:focus {
        border-color: #93c5fd;
        box-shadow: 0 0 0 .2rem rgba(37, 99, 235, .10);
    }

    .billing-setting-help {
        display: flex;
        align-items: flex-start;
        gap: 7px;
        margin-top: 9px;
        color: #94a3b8;
        font-size: 12px;
        line-height: 1.55;
    }

    .billing-setting-switches {
        height: 100%;
        padding: 18px;
        border: 1px solid #e8edf3;
        border-radius: 16px;
        background: #f8fafc;
    }

    .billing-setting-switches-title {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 16px;
        color: #0f172a;
        font-size: 14px;
        font-weight: 800;
    }

    .billing-setting-switch-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 14px 0;
        border-bottom: 1px solid #e8edf3;
    }

    .billing-setting-switch-row:last-child {
        border-bottom: 0;
    }

    .billing-setting-switch-label {
        margin: 0;
        color: #0f172a;
        font-size: 13px;
        font-weight: 700;
    }

    .billing-setting-switch-description {
        margin-top: 3px;
        color: #94a3b8;
        font-size: 11px;
    }

    .billing-setting-switch-row .form-check {
        margin: 0;
        padding-left: 0;
    }

    .billing-setting-switch-row .form-check-input {
        width: 2.6rem;
        height: 1.35rem;
        margin: 0;
        cursor: pointer;
    }

    .billing-setting-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-top: 24px;
        padding-top: 20px;
        border-top: 1px solid #eef2f7;
    }

    .billing-setting-footer-note {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        color: #64748b;
        font-size: 12px;
    }

    .billing-setting-save {
        min-height: 44px;
        padding: 0 20px;
        border-radius: 11px;
        font-weight: 700;
    }

    @media (max-width: 1199.98px) {
        .billing-settings-hero-content {
            align-items: stretch;
            flex-direction: column;
        }

        .billing-settings-hero-stats {
            width: 100%;
            min-width: 0;
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }

    @media (max-width: 767.98px) {
        .billing-settings-hero {
            padding: 22px;
        }

        .billing-settings-title {
            font-size: 24px;
        }

        .billing-settings-hero-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .billing-setting-footer {
            flex-direction: column;
            align-items: stretch;
        }

        .billing-setting-save {
            width: 100%;
        }
    }

    @media (max-width: 480px) {
        .billing-settings-hero-stats {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')

<div class="container-fluid billing-settings-page">

    <section class="billing-settings-hero">

        <div class="billing-settings-hero-content">

            <div>

                <div class="billing-settings-badge">
                    <i class="bi bi-sliders"></i>
                    Billing Automation
                </div>

                <h1 class="billing-settings-title">
                    Billing Settings
                </h1>

                <p class="billing-settings-subtitle">
                    Atur siklus tagihan, reminder, suspend otomatis,
                    unsuspend, dan notifikasi pelanggan.
                </p>

            </div>

            <div class="billing-settings-hero-stats">

                <div class="billing-settings-hero-stat">

                    <div class="billing-settings-hero-stat-icon">
                        <i class="bi bi-calendar2-week"></i>
                    </div>

                    <div>
                        <span>Due Date</span>
                        <strong>{{ $setting->due_date }}</strong>
                        <small>Recycle billing</small>
                    </div>

                </div>

                <div class="billing-settings-hero-stat">

                    <div class="billing-settings-hero-stat-icon">
                        <i class="bi bi-shield-exclamation"></i>
                    </div>

                    <div>
                        <span>Auto Suspend</span>
                        <strong>
                            {{ $setting->auto_suspend ? 'Active' : 'Disabled' }}
                        </strong>
                        <small>
                            Deadline {{ $setting->suspend_deadline }} hari
                        </small>
                    </div>

                </div>

                <div class="billing-settings-hero-stat">

                    <div class="billing-settings-hero-stat-icon">
                        <i class="bi bi-arrow-repeat"></i>
                    </div>

                    <div>
                        <span>Auto Unsuspend</span>
                        <strong>
                            {{ $setting->auto_unsuspend ? 'Active' : 'Disabled' }}
                        </strong>
                        <small>After payment</small>
                    </div>

                </div>

                <div class="billing-settings-hero-stat">

                    <div class="billing-settings-hero-stat-icon">
                        <i class="bi bi-whatsapp"></i>
                    </div>

                    <div>
                        <span>WhatsApp</span>
                        <strong>
                            {{ $setting->wa_notification ? 'Active' : 'Disabled' }}
                        </strong>
                        <small>
                            Reminder H-{{ $setting->reminder_invoice_day }}
                        </small>
                    </div>

                </div>

            </div>

        </div>

    </section>

    <div class="billing-settings-card">

        <div class="billing-settings-card-header">

            <div class="billing-settings-card-icon">
                <i class="bi bi-sliders"></i>
            </div>

            <div>
                <h5 class="billing-settings-card-title">
                    Billing Configuration
                </h5>

                <p class="billing-settings-card-description">
                    Konfigurasi utama proses billing otomatis tenant.
                </p>
            </div>

        </div>

        <div class="billing-settings-card-body">

            <form method="POST">

                @csrf

                <div class="row g-4">

                    <div class="col-md-6">

                        <div class="billing-setting-group">

                            <label class="billing-setting-label">

                                <span class="billing-setting-label-icon">
                                    <i class="bi bi-calendar2-week"></i>
                                </span>

                                Recycle Due Date

                            </label>

                            <input
                                type="number"
                                name="due_date"
                                class="form-control billing-setting-input"
                                value="{{ $setting->due_date }}"
                            >

                            <div class="billing-setting-help">

                                <i class="bi bi-info-circle mt-1"></i>

                                <span>
                                    Digunakan hanya untuk pelanggan dengan periode billing RECYCLE.
                                </span>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="billing-setting-group">

                            <label class="billing-setting-label">

                                <span class="billing-setting-label-icon">
                                    <i class="bi bi-calendar-plus"></i>
                                </span>

                                Minimum Generate Day

                            </label>

                            <input
                                type="number"
                                name="minimum_generate_day"
                                class="form-control billing-setting-input"
                                value="{{ $setting->minimum_generate_day }}"
                            >

                            <div class="billing-setting-help">

                                <i class="bi bi-info-circle mt-1"></i>

                                <span>
                                    Batas minimum hari sebelum invoice dibuat otomatis.
                                </span>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="billing-setting-group">

                            <label class="billing-setting-label">

                                <span class="billing-setting-label-icon">
                                    <i class="bi bi-shield-exclamation"></i>
                                </span>

                                Suspend Deadline

                            </label>

                            <input
                                type="number"
                                name="suspend_deadline"
                                class="form-control billing-setting-input"
                                value="{{ $setting->suspend_deadline }}"
                            >

                            <div class="billing-setting-help">

                                <i class="bi bi-info-circle mt-1"></i>

                                <span>
                                    Gunakan nilai 0 untuk menonaktifkan proses suspend otomatis.
                                </span>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="billing-setting-group">

                            <label class="billing-setting-label">

                                <span class="billing-setting-label-icon">
                                    <i class="bi bi-bell"></i>
                                </span>

                                Reminder Invoice Day

                            </label>

                            <input
                                type="number"
                                name="reminder_invoice_day"
                                class="form-control billing-setting-input"
                                value="{{ $setting->reminder_invoice_day }}"
                            >

                            <div class="billing-setting-help">

                                <i class="bi bi-info-circle mt-1"></i>

                                <span>
                                    Menentukan hari pengiriman reminder invoice kepada pelanggan.
                                </span>

                            </div>

                        </div>

                    </div>

                    <div class="col-12">

                        <div class="billing-setting-switches">

                            <div class="billing-setting-switches-title">
                                <i class="bi bi-toggles2 text-primary"></i>
                                Automation & Notification
                            </div>

                            <div class="billing-setting-switch-row">

                                <div>
                                    <div class="billing-setting-switch-label">
                                        Auto Suspend
                                    </div>

                                    <div class="billing-setting-switch-description">
                                        Suspend layanan otomatis saat pelanggan melewati batas pembayaran.
                                    </div>
                                </div>

                                <div class="form-check form-switch">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        name="auto_suspend"
                                        {{ $setting->auto_suspend ? 'checked' : '' }}
                                    >
                                </div>

                            </div>

                            <div class="billing-setting-switch-row">

                                <div>
                                    <div class="billing-setting-switch-label">
                                        Auto Unsuspend
                                    </div>

                                    <div class="billing-setting-switch-description">
                                        Aktifkan kembali layanan otomatis setelah pembayaran berhasil.
                                    </div>
                                </div>

                                <div class="form-check form-switch">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        name="auto_unsuspend"
                                        {{ $setting->auto_unsuspend ? 'checked' : '' }}
                                    >
                                </div>

                            </div>

                            <div class="billing-setting-switch-row">

                                <div>
                                    <div class="billing-setting-switch-label">
                                        WhatsApp Notification
                                    </div>

                                    <div class="billing-setting-switch-description">
                                        Kirim notifikasi billing dan status layanan melalui WhatsApp.
                                    </div>
                                </div>

                                <div class="form-check form-switch">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        name="wa_notification"
                                        {{ $setting->wa_notification ? 'checked' : '' }}
                                    >
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="billing-setting-footer">

                    <div class="billing-setting-footer-note">
                        <i class="bi bi-shield-check text-primary mt-1"></i>

                        <span>
                            Perubahan akan digunakan oleh proses billing otomatis berikutnya.
                        </span>
                    </div>

                    <button class="btn btn-primary billing-setting-save">

                        <i class="bi bi-check2-circle me-1"></i>

                        Save Settings

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection