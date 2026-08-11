@extends('layouts.app')

@section('title', 'Edit Tenant')

@section('content')

<div class="tenant-form-page">

    <section class="tenant-form-hero">

        <div class="tenant-form-hero-content">

            <div>

                <div class="tenant-form-badge">
                    <i class="bi bi-pencil-square"></i>
                    Platform Management
                </div>

                <h1 class="tenant-form-title">
                    Edit Tenant
                </h1>

                <p class="tenant-form-subtitle">
                    Perbarui informasi tenant, status layanan,
                    data kontak, dan akun master admin.
                </p>

            </div>

            <div class="tenant-form-hero-summary">

                <div class="tenant-form-hero-icon">
                    <i class="bi bi-buildings"></i>
                </div>

                <div>
                    <span>Current Tenant</span>
                    <strong>{{ $account->name }}</strong>
                    <small>{{ $account->code }}</small>
                </div>

            </div>

        </div>

        <div class="tenant-form-hero-actions">

            <a
                href="{{ route('platform.tenants.index') }}"
                class="tenant-form-back-btn"
            >
                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>

        </div>

    </section>

    @if($errors->any())

        <div class="tenant-form-alert tenant-form-alert-danger">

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

    <form
        method="POST"
        action="{{ route('platform.tenants.update', $account) }}"
    >

        @csrf
        @method('PUT')

        <div class="row g-4">

            <div class="col-xl-8">

                <section class="tenant-form-card mb-4">

                    <div class="tenant-form-card-header">

                        <div class="tenant-form-card-icon">
                            <i class="bi bi-buildings"></i>
                        </div>

                        <div>
                            <h2>Informasi Tenant</h2>
                            <p>
                                Perbarui identitas perusahaan dan status layanan tenant.
                            </p>
                        </div>

                    </div>

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label class="form-label">
                                Nama Tenant
                            </label>

                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                value="{{ old('name', $account->name) }}"
                                required
                                autofocus
                            >

                        </div>

                        <div class="col-md-3">

                            <label class="form-label">
                                Status
                            </label>

                            <select
                                name="status"
                                class="form-select"
                                required
                            >

                                <option
                                    value="ACTIVE"
                                    @selected(old('status', $account->status) === 'ACTIVE')
                                >
                                    ACTIVE
                                </option>

                                <option
                                    value="INACTIVE"
                                    @selected(old('status', $account->status) === 'INACTIVE')
                                >
                                    INACTIVE
                                </option>

                            </select>

                        </div>

                        <div class="col-md-3">

                            <label class="form-label">
                                Tenant Code
                            </label>

                            <div class="tenant-code-preview">
                                <i class="bi bi-hash"></i>
                                {{ $account->code }}
                            </div>

                            <small class="tenant-form-help">
                                Code dibuat otomatis dan tidak dapat diubah.
                            </small>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                Email Tenant
                            </label>

                            <div class="input-group tenant-input-group">

                                <span class="input-group-text">
                                    <i class="bi bi-envelope"></i>
                                </span>

                                <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    value="{{ old('email', $account->email) }}"
                                    placeholder="email@perusahaan.com"
                                >

                            </div>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                Nomor Telepon Tenant
                            </label>

                            <div class="input-group tenant-input-group">

                                <span class="input-group-text">
                                    <i class="bi bi-telephone"></i>
                                </span>

                                <input
                                    type="text"
                                    name="phone"
                                    class="form-control"
                                    value="{{ old('phone', $account->phone) }}"
                                    placeholder="08xxxxxxxxxx"
                                >

                            </div>

                        </div>

                    </div>

                </section>

                <section class="tenant-form-card">

                    <div class="tenant-form-card-header">

                        <div class="tenant-form-card-icon admin">
                            <i class="bi bi-person-gear"></i>
                        </div>

                        <div>
                            <h2>Master Admin Tenant</h2>
                            <p>
                                Perbarui akun administrator utama tenant.
                            </p>
                        </div>

                    </div>

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label class="form-label">
                                Nama Admin
                            </label>

                            <div class="input-group tenant-input-group">

                                <span class="input-group-text">
                                    <i class="bi bi-person"></i>
                                </span>

                                <input
                                    type="text"
                                    name="admin_name"
                                    class="form-control"
                                    value="{{ old('admin_name', $masterAdmin?->name) }}"
                                    required
                                >

                            </div>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                Email Admin
                            </label>

                            <div class="input-group tenant-input-group">

                                <span class="input-group-text">
                                    <i class="bi bi-envelope-at"></i>
                                </span>

                                <input
                                    type="email"
                                    name="admin_email"
                                    class="form-control"
                                    value="{{ old('admin_email', $masterAdmin?->email) }}"
                                    required
                                >

                            </div>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                Password Baru
                            </label>

                            <div class="input-group tenant-input-group">

                                <span class="input-group-text">
                                    <i class="bi bi-lock"></i>
                                </span>

                                <input
                                    type="password"
                                    name="admin_password"
                                    id="adminPassword"
                                    class="form-control"
                                    minlength="8"
                                    autocomplete="new-password"
                                >

                                <button
                                    type="button"
                                    class="btn tenant-password-toggle"
                                    data-password-target="adminPassword"
                                    aria-label="Tampilkan password"
                                >
                                    <i class="bi bi-eye"></i>
                                </button>

                            </div>

                            @if(!$masterAdmin)

                                <small class="tenant-form-help danger">
                                    Master admin belum tersedia. Password wajib diisi.
                                </small>

                            @else

                                <small class="tenant-form-help">
                                    Kosongkan apabila tidak ingin mengganti password.
                                </small>

                            @endif

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                Konfirmasi Password Baru
                            </label>

                            <div class="input-group tenant-input-group">

                                <span class="input-group-text">
                                    <i class="bi bi-shield-lock"></i>
                                </span>

                                <input
                                    type="password"
                                    name="admin_password_confirmation"
                                    id="adminPasswordConfirmation"
                                    class="form-control"
                                    minlength="8"
                                    autocomplete="new-password"
                                >

                                <button
                                    type="button"
                                    class="btn tenant-password-toggle"
                                    data-password-target="adminPasswordConfirmation"
                                    aria-label="Tampilkan konfirmasi password"
                                >
                                    <i class="bi bi-eye"></i>
                                </button>

                            </div>

                        </div>

                    </div>

                </section>

            </div>

            <div class="col-xl-4">

                <section class="tenant-form-card h-100">

                    <div class="tenant-guide-profile">

                        <div class="tenant-guide-icon">
                            <i class="bi bi-building-check"></i>
                        </div>

                        <h2>Tenant Overview</h2>

                        <p>
                            Ringkasan tenant yang sedang diperbarui.
                        </p>

                    </div>

                    <div class="tenant-guide-list">

                        <div class="tenant-guide-row">
                            <span>Name</span>
                            <strong>{{ $account->name }}</strong>
                        </div>

                        <div class="tenant-guide-row">
                            <span>Code</span>
                            <strong>{{ $account->code }}</strong>
                        </div>

                        <div class="tenant-guide-row">
                            <span>Status</span>
                            <strong>{{ $account->status }}</strong>
                        </div>

                        <div class="tenant-guide-row">
                            <span>Admin</span>
                            <strong>{{ $masterAdmin?->name ?? 'Belum tersedia' }}</strong>
                        </div>

                        <div class="tenant-guide-row">
                            <span>Email</span>
                            <strong>{{ $masterAdmin?->email ?? '-' }}</strong>
                        </div>

                    </div>

                    <div class="tenant-guide-note warning">

                        <i class="bi bi-key-fill"></i>

                        <div>
                            Kosongkan password baru apabila credential
                            master admin tidak ingin diganti.
                        </div>

                    </div>

                    <div class="tenant-form-actions">

                        <a
                            href="{{ route('platform.tenants.index') }}"
                            class="tenant-form-cancel-btn"
                        >
                            <i class="bi bi-x-circle"></i>
                            Batal
                        </a>

                        <button
                            type="submit"
                            class="tenant-form-save-btn"
                        >
                            <i class="bi bi-save"></i>
                            Simpan Perubahan
                        </button>

                    </div>

                </section>

            </div>

        </div>

    </form>

</div>

<style>
    .tenant-form-page {
        padding-bottom: 28px;
    }

    .tenant-form-hero {
        position: relative;
        overflow: hidden;
        margin-bottom: 20px;
        padding: 28px;
        border-radius: 22px;
        background: linear-gradient(135deg, #172554 0%, #1e3a8a 52%, #2563eb 100%);
        color: #ffffff;
        box-shadow: 0 18px 40px rgba(37, 99, 235, .22);
    }

    .tenant-form-hero::before,
    .tenant-form-hero::after {
        position: absolute;
        border-radius: 50%;
        background: rgba(255,255,255,.08);
        content: "";
    }

    .tenant-form-hero::before {
        top: -100px;
        right: 150px;
        width: 240px;
        height: 240px;
    }

    .tenant-form-hero::after {
        right: -65px;
        bottom: -145px;
        width: 320px;
        height: 320px;
    }

    .tenant-form-hero-content {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .tenant-form-badge {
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

    .tenant-form-title {
        margin: 0 0 7px;
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .tenant-form-subtitle {
        max-width: 680px;
        margin: 0;
        color: rgba(255,255,255,.76);
        font-size: 13px;
        line-height: 1.7;
    }

    .tenant-form-hero-summary {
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

    .tenant-form-hero-icon {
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

    .tenant-form-hero-summary span,
    .tenant-form-hero-summary small {
        display: block;
        color: rgba(255,255,255,.70);
        font-size: 9px;
    }

    .tenant-form-hero-summary strong {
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

    .tenant-form-hero-actions {
        position: relative;
        z-index: 2;
        display: flex;
        margin-top: 20px;
        padding-top: 18px;
        border-top: 1px solid rgba(255,255,255,.13);
    }

    .tenant-form-back-btn,
    .tenant-form-save-btn,
    .tenant-form-cancel-btn {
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

    .tenant-form-back-btn {
        border: 1px solid rgba(255,255,255,.18);
        background: rgba(255,255,255,.14);
        color: #ffffff;
    }

    .tenant-form-back-btn:hover {
        border-color: #ffffff;
        background: #ffffff;
        color: #1d4ed8;
    }

    .tenant-form-card {
        padding: 22px;
        border: 1px solid #e6ebf2;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0 10px 30px rgba(15,23,42,.06);
    }

    .tenant-form-card-header {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 1px solid #eef2f7;
    }

    .tenant-form-card-icon {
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

    .tenant-form-card-icon.admin {
        background: #ede9fe;
        color: #7c3aed;
    }

    .tenant-form-card-header h2 {
        margin: 0 0 3px;
        color: #0f172a;
        font-size: 16px;
        font-weight: 800;
    }

    .tenant-form-card-header p {
        margin: 0;
        color: #64748b;
        font-size: 10px;
        line-height: 1.6;
    }

    .tenant-form-card .form-label {
        margin-bottom: 8px;
        color: #334155;
        font-size: 11px;
        font-weight: 800;
    }

    .tenant-form-card .form-control,
    .tenant-form-card .form-select,
    .tenant-code-preview {
        min-height: 46px;
        border: 1px solid #dbe3ee;
        border-radius: 12px;
        background: #f8fafc;
        color: #0f172a;
        font-size: 12px;
    }

    .tenant-form-card .form-control:focus,
    .tenant-form-card .form-select:focus {
        border-color: #93c5fd;
        background: #ffffff;
        box-shadow: 0 0 0 .2rem rgba(37,99,235,.10);
    }

    .tenant-input-group .input-group-text {
        border: 1px solid #dbe3ee;
        border-right: 0;
        border-radius: 12px 0 0 12px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 13px;
    }

    .tenant-input-group .form-control {
        border-left: 0;
        border-radius: 0 12px 12px 0;
    }

    .tenant-password-toggle {
        border: 1px solid #dbe3ee;
        border-left: 0;
        border-radius: 0 12px 12px 0;
        background: #ffffff;
        color: #64748b;
    }

    .tenant-code-preview {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 0 13px;
        color: #475569;
        font-weight: 800;
    }

    .tenant-code-preview i {
        color: #7c3aed;
    }

    .tenant-form-help {
        display: block;
        margin-top: 6px;
        color: #94a3b8;
        font-size: 9px;
        line-height: 1.5;
    }

    .tenant-form-help.danger {
        color: #b91c1c;
        font-weight: 700;
    }

    .tenant-guide-profile {
        padding: 18px;
        border-radius: 16px;
        background: linear-gradient(135deg, #f8fafc, #eff6ff);
        text-align: center;
    }

    .tenant-guide-icon {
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

    .tenant-guide-profile h2 {
        margin: 0 0 4px;
        color: #0f172a;
        font-size: 15px;
        font-weight: 800;
    }

    .tenant-guide-profile p {
        margin: 0;
        color: #64748b;
        font-size: 10px;
        line-height: 1.6;
    }

    .tenant-guide-list {
        margin-top: 18px;
    }

    .tenant-guide-row {
        display: grid;
        grid-template-columns: 32% minmax(0,1fr);
        gap: 10px;
        padding: 11px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .tenant-guide-row:last-child {
        border-bottom: 0;
    }

    .tenant-guide-row span {
        color: #94a3b8;
        font-size: 9px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .tenant-guide-row strong {
        overflow: hidden;
        color: #0f172a;
        font-size: 10px;
        text-align: right;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .tenant-guide-note {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        margin-top: 18px;
        padding: 13px;
        border-radius: 13px;
        font-size: 9px;
        line-height: 1.6;
    }

    .tenant-guide-note.warning {
        border: 1px solid #fde68a;
        background: #fffbeb;
        color: #b45309;
    }

    .tenant-form-actions {
        display: flex;
        flex-direction: column-reverse;
        gap: 10px;
        margin-top: 22px;
        padding-top: 18px;
        border-top: 1px solid #eef2f7;
    }

    .tenant-form-save-btn {
        border: 0;
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #ffffff;
        box-shadow: 0 10px 22px rgba(37,99,235,.20);
    }

    .tenant-form-cancel-btn {
        border: 1px solid #dbe3ee;
        background: #ffffff;
        color: #64748b;
    }

    .tenant-form-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 16px;
        padding: 13px 15px;
        border-radius: 13px;
        font-size: 11px;
        line-height: 1.6;
    }

    .tenant-form-alert-danger {
        border: 1px solid #fecaca;
        background: #fff7f7;
        color: #b91c1c;
    }

    @media (max-width: 991.98px) {
        .tenant-form-hero-content {
            align-items: stretch;
            flex-direction: column;
        }

        .tenant-form-hero-summary {
            width: 100%;
            min-width: 0;
        }
    }

    @media (max-width: 767.98px) {
        .tenant-form-hero {
            padding: 22px;
        }

        .tenant-form-title {
            font-size: 24px;
        }

        .tenant-form-card {
            padding: 18px;
        }

        .tenant-form-save-btn,
        .tenant-form-cancel-btn,
        .tenant-form-back-btn {
            width: 100%;
        }
    }
</style>

@push('scripts')

<script>
    document.addEventListener(
        'DOMContentLoaded',
        function () {
            document
                .querySelectorAll('[data-password-target]')
                .forEach(
                    function (button) {
                        button.addEventListener(
                            'click',
                            function () {
                                const target =
                                    document.getElementById(
                                        button.dataset.passwordTarget
                                    );

                                const icon =
                                    button.querySelector('i');

                                if (!target) {
                                    return;
                                }

                                const showPassword =
                                    target.type === 'password';

                                target.type =
                                    showPassword
                                        ? 'text'
                                        : 'password';

                                if (icon) {
                                    icon.className =
                                        showPassword
                                            ? 'bi bi-eye-slash'
                                            : 'bi bi-eye';
                                }
                            }
                        );
                    }
                );
        }
    );
</script>

@endpush

@endsection