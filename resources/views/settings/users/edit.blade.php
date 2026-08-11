@extends('layouts.app')

@section('title', 'Edit User')

@section('content')

@php
    $loginUser = auth()->user();
    $isSuperAdmin = $loginUser->role === 'SUPER_ADMIN';

    $userInitial = strtoupper(
        mb_substr(
            trim($user->name ?? 'U'),
            0,
            1
        )
    );
@endphp

<div class="user-form-page">

    <section class="user-form-hero">

        <div class="user-form-hero-content">

            <div>

                <div class="user-form-badge">
                    <i class="bi bi-person-gear"></i>
                    User Management
                </div>

                <h1 class="user-form-title">
                    Edit User
                </h1>

                <p class="user-form-subtitle">
                    Perbarui informasi akun, tenant, role, dan password user.
                </p>

            </div>

            <div class="user-form-hero-summary">

                <div class="user-form-avatar">
                    {{ $userInitial }}
                </div>

                <div>

                    <span>Editing User</span>

                    <strong>
                        {{ $user->name }}
                    </strong>

                    <small>
                        {{ $user->email }}
                    </small>

                </div>

            </div>

        </div>

    </section>

    @if ($errors->any())

        <div class="user-form-alert user-form-alert-danger">

            <i class="bi bi-exclamation-octagon-fill"></i>

            <div>

                <strong>
                    Please check your input.
                </strong>

                <ul class="mb-0 mt-2">

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        </div>

    @endif

    @if(session('error'))

        <div class="user-form-alert user-form-alert-danger">

            <i class="bi bi-exclamation-triangle-fill"></i>

            <div>
                {{ session('error') }}
            </div>

        </div>

    @endif

    <div class="row g-4">

        <div class="col-xl-8">

            <section class="user-form-card">

                <div class="user-form-card-header">

                    <div class="user-form-card-icon">
                        <i class="bi bi-person-vcard"></i>
                    </div>

                    <div>

                        <h2>
                            User Information
                        </h2>

                        <p>
                            Edit data utama dan hak akses user.
                        </p>

                    </div>

                </div>

                <form
                    method="POST"
                    action="{{ route('settings.users.update', $user->id) }}"
                >

                    @csrf
                    @method('PUT')

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label
                                for="name"
                                class="user-form-label"
                            >
                                Name
                                <span>*</span>
                            </label>

                            <div class="user-input-wrap">

                                <i class="bi bi-person user-input-icon"></i>

                                <input
                                    type="text"
                                    name="name"
                                    id="name"
                                    value="{{ old('name', $user->name) }}"
                                    class="form-control user-form-control @error('name') is-invalid @enderror"
                                    placeholder="User full name"
                                    required
                                >

                            </div>

                            @error('name')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <div class="col-md-6">

                            <label
                                for="email"
                                class="user-form-label"
                            >
                                Email
                                <span>*</span>
                            </label>

                            <div class="user-input-wrap">

                                <i class="bi bi-envelope user-input-icon"></i>

                                <input
                                    type="email"
                                    name="email"
                                    id="email"
                                    value="{{ old('email', $user->email) }}"
                                    class="form-control user-form-control @error('email') is-invalid @enderror"
                                    placeholder="name@company.com"
                                    required
                                >

                            </div>

                            @error('email')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <div class="col-md-6">

                            <label
                                for="account_id"
                                class="user-form-label"
                            >
                                Tenant Account
                            </label>

                            @if($isSuperAdmin)

                                <select
                                    name="account_id"
                                    id="account_id"
                                    class="form-select user-form-control @error('account_id') is-invalid @enderror"
                                    required
                                >

                                    <option value="">
                                        Select Tenant
                                    </option>

                                    @foreach($accounts as $account)

                                        <option
                                            value="{{ $account->id }}"
                                            @selected(
                                                old(
                                                    'account_id',
                                                    $user->account_id
                                                ) == $account->id
                                            )
                                        >
                                            {{ $account->name }}
                                            ({{ $account->code }})
                                        </option>

                                    @endforeach

                                </select>

                                <div class="user-field-help">
                                    SUPER ADMIN dapat memindahkan user ke tenant lain.
                                </div>

                            @else

                                <input
                                    type="text"
                                    class="form-control user-form-control"
                                    value="{{ $user->account?->name ?? '-' }}"
                                    disabled
                                >

                                <div class="user-field-help">
                                    Tenant tidak dapat diubah oleh tenant admin.
                                </div>

                            @endif

                            @error('account_id')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <div class="col-md-6">

                            <label
                                for="role"
                                class="user-form-label"
                            >
                                Role
                                <span>*</span>
                            </label>

                            <select
                                name="role"
                                id="role"
                                class="form-select user-form-control @error('role') is-invalid @enderror"
                                required
                            >

                                <option
                                    value="ADMIN"
                                    @selected(
                                        old('role', $user->role) === 'ADMIN'
                                    )
                                >
                                    ADMIN
                                </option>

                                <option
                                    value="CUSTOMER_CARE"
                                    @selected(
                                        old('role', $user->role) === 'CUSTOMER_CARE'
                                    )
                                >
                                    CUSTOMER CARE
                                </option>

                                <option
                                    value="TECHNICIAN"
                                    @selected(
                                        old('role', $user->role) === 'TECHNICIAN'
                                    )
                                >
                                    TECHNICIAN
                                </option>

                            </select>

                            @error('role')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <div class="col-12">

                            <label
                                for="password"
                                class="user-form-label"
                            >
                                New Password
                                <small>Optional</small>
                            </label>

                            <div class="user-password-wrap">

                                <i class="bi bi-lock user-input-icon"></i>

                                <input
                                    type="password"
                                    name="password"
                                    id="password"
                                    class="form-control user-form-control @error('password') is-invalid @enderror"
                                    placeholder="Enter a new password"
                                    autocomplete="new-password"
                                >

                                <button
                                    type="button"
                                    class="user-password-toggle"
                                    id="passwordToggle"
                                    aria-label="Show password"
                                >
                                    <i class="bi bi-eye"></i>
                                </button>

                            </div>

                            @error('password')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror

                            <div class="user-field-help">
                                Kosongkan apabila password tidak ingin diubah.
                            </div>

                        </div>

                    </div>

                    <div class="user-form-actions">

                        <a
                            href="{{ route('settings.users.index') }}"
                            class="user-cancel-btn"
                        >
                            <i class="bi bi-arrow-left"></i>
                            Cancel
                        </a>

                        <button
                            type="submit"
                            class="user-save-btn"
                        >
                            <i class="bi bi-check-circle"></i>
                            Save Changes
                        </button>

                    </div>

                </form>

            </section>

        </div>

        <div class="col-xl-4">

            <section class="user-form-card h-100">

                <div class="user-side-profile">

                    <div class="user-side-avatar">
                        {{ $userInitial }}
                    </div>

                    <h2>
                        {{ $user->name }}
                    </h2>

                    <p>
                        {{ $user->email }}
                    </p>

                </div>

                <div class="user-side-list">

                    <div class="user-side-row">
                        <span>User ID</span>
                        <strong>#{{ $user->id }}</strong>
                    </div>

                    <div class="user-side-row">
                        <span>Current Role</span>
                        <strong>
                            {{ str_replace('_', ' ', $user->role) }}
                        </strong>
                    </div>

                    <div class="user-side-row">
                        <span>Tenant</span>
                        <strong>
                            {{ $user->account?->name ?? '-' }}
                        </strong>
                    </div>

                    <div class="user-side-row">
                        <span>Created At</span>
                        <strong>
                            {{ $user->created_at?->format('d M Y H:i') ?? '-' }}
                        </strong>
                    </div>

                </div>

            </section>

        </div>

    </div>

</div>

<style>
    .user-form-page {
        padding-bottom: 28px;
    }

    .user-form-hero {
        position: relative;
        overflow: hidden;
        margin-bottom: 20px;
        padding: 28px;
        border-radius: 22px;
        background: linear-gradient(135deg, #172554, #1e3a8a 52%, #2563eb);
        color: #ffffff;
        box-shadow: 0 18px 40px rgba(37, 99, 235, .22);
    }

    .user-form-hero::before,
    .user-form-hero::after {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, .08);
        content: "";
    }

    .user-form-hero::before {
        top: -100px;
        right: 145px;
        width: 240px;
        height: 240px;
    }

    .user-form-hero::after {
        right: -65px;
        bottom: -145px;
        width: 320px;
        height: 320px;
    }

    .user-form-hero-content {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .user-form-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 11px;
        padding: 6px 10px;
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 999px;
        background: rgba(255, 255, 255, .10);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .05em;
        text-transform: uppercase;
    }

    .user-form-title {
        margin: 0 0 7px;
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .user-form-subtitle {
        max-width: 680px;
        margin: 0;
        color: rgba(255, 255, 255, .76);
        font-size: 13px;
        line-height: 1.7;
    }

    .user-form-hero-summary {
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 300px;
        padding: 16px 18px;
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 17px;
        background: rgba(255, 255, 255, .12);
        backdrop-filter: blur(10px);
    }

    .user-form-avatar,
    .user-side-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        color: #ffffff;
        font-weight: 800;
    }

    .user-form-avatar {
        width: 48px;
        min-width: 48px;
        height: 48px;
        background: rgba(255, 255, 255, .16);
        font-size: 18px;
    }

    .user-form-hero-summary span,
    .user-form-hero-summary small {
        display: block;
        color: rgba(255, 255, 255, .70);
        font-size: 9px;
    }

    .user-form-hero-summary strong {
        display: block;
        max-width: 220px;
        margin: 3px 0;
        overflow: hidden;
        color: #ffffff;
        font-size: 13px;
        font-weight: 800;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .user-form-card {
        padding: 22px;
        border: 1px solid #e6ebf2;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0 10px 30px rgba(15, 23, 42, .06);
    }

    .user-form-card-header {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 1px solid #eef2f7;
    }

    .user-form-card-icon {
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

    .user-form-card-header h2 {
        margin: 0 0 3px;
        color: #0f172a;
        font-size: 16px;
        font-weight: 800;
    }

    .user-form-card-header p {
        margin: 0;
        color: #64748b;
        font-size: 10px;
    }

    .user-form-label {
        margin-bottom: 8px;
        color: #334155;
        font-size: 11px;
        font-weight: 800;
    }

    .user-form-label > span {
        color: #dc2626;
    }

    .user-form-label small {
        margin-left: 4px;
        color: #94a3b8;
        font-size: 8px;
        text-transform: uppercase;
    }

    .user-input-wrap,
    .user-password-wrap {
        position: relative;
    }

    .user-input-icon {
        position: absolute;
        top: 50%;
        left: 13px;
        z-index: 2;
        color: #94a3b8;
        transform: translateY(-50%);
    }

    .user-form-control {
        min-height: 44px;
        border: 1px solid #dbe3ee;
        border-radius: 11px;
        background: #f8fafc;
        color: #0f172a;
        font-size: 12px;
    }

    .user-input-wrap .user-form-control,
    .user-password-wrap .user-form-control {
        padding-left: 39px;
    }

    .user-password-wrap .user-form-control {
        padding-right: 42px;
    }

    .user-form-control:focus {
        border-color: #93c5fd;
        background: #ffffff;
        box-shadow: 0 0 0 .2rem rgba(37, 99, 235, .10);
    }

    .user-password-toggle {
        position: absolute;
        top: 50%;
        right: 8px;
        z-index: 2;
        width: 32px;
        height: 32px;
        border: 0;
        border-radius: 8px;
        background: transparent;
        color: #64748b;
        transform: translateY(-50%);
    }

    .user-field-help {
        margin-top: 7px;
        color: #94a3b8;
        font-size: 9px;
        line-height: 1.6;
    }

    .user-form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 24px;
        padding-top: 18px;
        border-top: 1px solid #eef2f7;
    }

    .user-save-btn,
    .user-cancel-btn {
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

    .user-save-btn {
        border: 0;
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #ffffff;
        box-shadow: 0 10px 22px rgba(37, 99, 235, .20);
    }

    .user-cancel-btn {
        border: 1px solid #dbe3ee;
        background: #ffffff;
        color: #64748b;
    }

    .user-side-profile {
        padding: 18px;
        border-radius: 16px;
        background: linear-gradient(135deg, #f8fafc, #eff6ff);
        text-align: center;
    }

    .user-side-avatar {
        width: 60px;
        height: 60px;
        margin: 0 auto 12px;
        background: linear-gradient(135deg, #2563eb, #7c3aed);
        font-size: 21px;
        box-shadow: 0 10px 22px rgba(37, 99, 235, .18);
    }

    .user-side-profile h2 {
        margin: 0 0 4px;
        color: #0f172a;
        font-size: 15px;
        font-weight: 800;
    }

    .user-side-profile p {
        margin: 0;
        color: #64748b;
        font-size: 10px;
        overflow-wrap: anywhere;
    }

    .user-side-list {
        margin-top: 18px;
    }

    .user-side-row {
        display: grid;
        grid-template-columns: 38% minmax(0, 1fr);
        gap: 10px;
        padding: 11px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .user-side-row:last-child {
        border-bottom: 0;
    }

    .user-side-row span {
        color: #94a3b8;
        font-size: 9px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .user-side-row strong {
        color: #0f172a;
        font-size: 10px;
        text-align: right;
        overflow-wrap: anywhere;
    }

    .user-form-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 16px;
        padding: 13px 15px;
        border-radius: 13px;
        font-size: 11px;
        line-height: 1.6;
    }

    .user-form-alert-danger {
        border: 1px solid #fecaca;
        background: #fff7f7;
        color: #b91c1c;
    }

    @media (max-width: 991.98px) {
        .user-form-hero-content {
            align-items: stretch;
            flex-direction: column;
        }

        .user-form-hero-summary {
            width: 100%;
            min-width: 0;
        }
    }

    @media (max-width: 767.98px) {
        .user-form-hero {
            padding: 22px;
        }

        .user-form-title {
            font-size: 24px;
        }

        .user-form-card {
            padding: 18px;
        }

        .user-form-actions {
            flex-direction: column-reverse;
        }

        .user-save-btn,
        .user-cancel-btn {
            width: 100%;
        }
    }
</style>

<script>
document.addEventListener(
    'DOMContentLoaded',
    function () {
        const passwordInput =
            document.getElementById('password');

        const passwordToggle =
            document.getElementById('passwordToggle');

        passwordToggle?.addEventListener(
            'click',
            function () {
                const isPassword =
                    passwordInput.type === 'password';

                passwordInput.type =
                    isPassword
                        ? 'text'
                        : 'password';

                this.innerHTML =
                    isPassword
                        ? '<i class="bi bi-eye-slash"></i>'
                        : '<i class="bi bi-eye"></i>';
            }
        );
    }
);
</script>

@endsection