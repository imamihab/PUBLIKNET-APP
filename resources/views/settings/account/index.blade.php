@extends('layouts.app')

@section('title', 'My Account')

@section('content')

@php
    $accountUser = auth()->user();

    $userInitial = strtoupper(
        mb_substr(
            trim($accountUser->name ?? 'U'),
            0,
            1
        )
    );
@endphp

<div class="account-page">

    {{-- PAGE HEADER --}}

    <section class="account-page-hero">

        <div class="account-page-hero-content">

            <div>

                <div class="account-page-badge">
                    <i class="bi bi-person-circle"></i>
                    Account Settings
                </div>

                <h1 class="account-page-title">
                    My Account
                </h1>

                <p class="account-page-subtitle">
                    Kelola informasi profil, alamat email, password,
                    dan metadata akun Anda.
                </p>

            </div>

            <div class="account-page-hero-summary">

                <div class="account-page-hero-avatar">
                    {{ $userInitial }}
                </div>

                <div>

                    <span>Signed in as</span>

                    <strong>
                        {{ $accountUser->name }}
                    </strong>

                    <small>
                        {{ $accountUser->email }}
                    </small>

                </div>

            </div>

        </div>

    </section>

    @if(session('success'))

        <div class="account-alert account-alert-success">

            <i class="bi bi-check-circle-fill"></i>

            <div>
                {{ session('success') }}
            </div>

        </div>

    @endif

    @if(session('error'))

        <div class="account-alert account-alert-danger">

            <i class="bi bi-exclamation-triangle-fill"></i>

            <div>
                {{ session('error') }}
            </div>

        </div>

    @endif

    @if($errors->any())

        <div class="account-alert account-alert-danger">

            <i class="bi bi-exclamation-octagon-fill"></i>

            <div>

                <strong>
                    Please check your input.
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

        {{-- PROFILE FORM --}}

        <div class="col-xl-8">

            <section class="account-card">

                <div class="account-card-header">

                    <div class="account-card-icon">
                        <i class="bi bi-person-gear"></i>
                    </div>

                    <div>

                        <h2>
                            Profile Information
                        </h2>

                        <p>
                            Update your name, email address, and password.
                        </p>

                    </div>

                </div>

                <form
                    method="POST"
                    action="{{ route('settings.account.update') }}"
                >
                    @csrf
                    @method('PUT')

                    <div class="row g-4">

                        <div class="col-md-6">

                            <label
                                for="name"
                                class="account-form-label"
                            >
                                Name
                                <span>*</span>
                            </label>

                            <div class="account-input-wrap">

                                <i class="bi bi-person account-input-icon"></i>

                                <input
                                    type="text"
                                    name="name"
                                    id="name"
                                    value="{{ old(
                                        'name',
                                        $accountUser->name
                                    ) }}"
                                    class="form-control account-form-control"
                                    placeholder="Your full name"
                                    required
                                >

                            </div>

                        </div>

                        <div class="col-md-6">

                            <label
                                for="email"
                                class="account-form-label"
                            >
                                Email
                                <span>*</span>
                            </label>

                            <div class="account-input-wrap">

                                <i class="bi bi-envelope account-input-icon"></i>

                                <input
                                    type="email"
                                    name="email"
                                    id="email"
                                    value="{{ old(
                                        'email',
                                        $accountUser->email
                                    ) }}"
                                    class="form-control account-form-control"
                                    placeholder="name@company.com"
                                    required
                                >

                            </div>

                        </div>

                        <div class="col-12">

                            <label
                                for="password"
                                class="account-form-label"
                            >
                                New Password
                                <small>
                                    Optional
                                </small>
                            </label>

                            <div class="account-password-wrap">

                                <i class="bi bi-lock account-input-icon"></i>

                                <input
                                    type="password"
                                    name="password"
                                    id="password"
                                    class="form-control account-form-control"
                                    placeholder="Enter a new password"
                                    autocomplete="new-password"
                                >

                                <button
                                    type="button"
                                    class="account-password-toggle"
                                    id="passwordToggle"
                                    aria-label="Show password"
                                >
                                    <i class="bi bi-eye"></i>
                                </button>

                            </div>

                            <div class="account-field-help">
                                Leave this field blank when you do not want to
                                change the password.
                            </div>

                        </div>

                    </div>

                    <div class="account-form-actions">

                        <button
                            type="submit"
                            class="account-save-btn"
                        >
                            <i class="bi bi-check-circle"></i>
                            Save Changes
                        </button>

                    </div>

                </form>

            </section>

        </div>

        {{-- ACCOUNT INFORMATION --}}

        <div class="col-xl-4">

            <section class="account-card h-100">

                <div class="account-profile-summary">

                    <div class="account-avatar">
                        {{ $userInitial }}
                    </div>

                    <div>

                        <h2>
                            {{ $accountUser->name }}
                        </h2>

                        <p>
                            {{ $accountUser->email }}
                        </p>

                    </div>

                </div>

                <div class="account-card-header account-card-header-compact">

                    <div class="account-card-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>

                    <div>

                        <h2>
                            Account Information
                        </h2>

                        <p>
                            Identity and account metadata.
                        </p>

                    </div>

                </div>

                <div class="account-info-list">

                    <div class="account-info-row">

                        <span>
                            Role
                        </span>

                        <strong>
                            <span class="account-role-badge">
                                {{
                                    str_replace(
                                        '_',
                                        ' ',
                                        $accountUser->role
                                    )
                                }}
                            </span>
                        </strong>

                    </div>

                    <div class="account-info-row">

                        <span>
                            User ID
                        </span>

                        <strong>
                            #{{ $accountUser->id }}
                        </strong>

                    </div>

                    <div class="account-info-row">

                        <span>
                            Tenant
                        </span>

                        <strong>
                            {{ $accountUser->account?->name ?? 'Platform' }}
                        </strong>

                    </div>

                    <div class="account-info-row">

                        <span>
                            Created By
                        </span>

                        <strong>
                            {{ $accountUser->creator?->name ?? 'System' }}
                        </strong>

                    </div>

                    <div class="account-info-row">

                        <span>
                            Created At
                        </span>

                        <strong>
                            {{
                                $accountUser
                                    ->created_at
                                    ->format('d M Y H:i')
                            }}
                        </strong>

                    </div>

                    <div class="account-info-row">

                        <span>
                            Email
                        </span>

                        <strong>
                            {{ $accountUser->email }}
                        </strong>

                    </div>

                </div>

            </section>

        </div>

    </div>

</div>

<style>
    .account-page {
        padding-bottom: 28px;
    }

    .account-page-hero {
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
        box-shadow:
            0 18px 40px rgba(37, 99, 235, .22);
    }

    .account-page-hero::before,
    .account-page-hero::after {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, .08);
        content: "";
    }

    .account-page-hero::before {
        top: -100px;
        right: 145px;
        width: 240px;
        height: 240px;
    }

    .account-page-hero::after {
        right: -65px;
        bottom: -145px;
        width: 320px;
        height: 320px;
    }

    .account-page-hero-content {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .account-page-badge {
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

    .account-page-title {
        margin: 0 0 7px;
        color: #ffffff;
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .account-page-subtitle {
        max-width: 680px;
        margin: 0;
        color: rgba(255, 255, 255, .76);
        font-size: 13px;
        line-height: 1.7;
    }

    .account-page-hero-summary {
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

    .account-page-hero-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        min-width: 48px;
        height: 48px;
        border-radius: 14px;
        background: rgba(255, 255, 255, .16);
        color: #ffffff;
        font-size: 18px;
        font-weight: 800;
    }

    .account-page-hero-summary span,
    .account-page-hero-summary small {
        display: block;
        color: rgba(255, 255, 255, .70);
        font-size: 9px;
    }

    .account-page-hero-summary strong {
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

    .account-page-hero-summary small {
        max-width: 220px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .account-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 16px;
        padding: 13px 15px;
        border-radius: 13px;
        font-size: 11px;
        line-height: 1.6;
    }

    .account-alert-success {
        border: 1px solid #bbf7d0;
        background: #f0fdf4;
        color: #15803d;
    }

    .account-alert-danger {
        border: 1px solid #fecaca;
        background: #fff7f7;
        color: #b91c1c;
    }

    .account-card {
        padding: 22px;
        border: 1px solid #e6ebf2;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0 10px 30px rgba(15, 23, 42, .06);
    }

    .account-card-header {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 1px solid #eef2f7;
    }

    .account-card-header-compact {
        margin-top: 20px;
    }

    .account-card-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        min-width: 38px;
        height: 38px;
        border-radius: 11px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 15px;
    }

    .account-card-header h2 {
        margin: 0 0 3px;
        color: #0f172a;
        font-size: 16px;
        font-weight: 800;
        letter-spacing: -.02em;
    }

    .account-card-header p {
        margin: 0;
        color: #64748b;
        font-size: 10px;
        line-height: 1.6;
    }

    .account-profile-summary {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 16px;
        border: 1px solid #e8edf3;
        border-radius: 15px;
        background: #f8fafc;
    }

    .account-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 52px;
        min-width: 52px;
        height: 52px;
        border-radius: 15px;
        background:
            linear-gradient(
                135deg,
                #2563eb,
                #7c3aed
            );
        color: #ffffff;
        font-size: 19px;
        font-weight: 800;
        box-shadow: 0 10px 22px rgba(37, 99, 235, .18);
    }

    .account-profile-summary h2 {
        margin: 0 0 4px;
        color: #0f172a;
        font-size: 15px;
        font-weight: 800;
    }

    .account-profile-summary p {
        margin: 0;
        color: #64748b;
        font-size: 10px;
        overflow-wrap: anywhere;
    }

    .account-form-label {
        margin-bottom: 8px;
        color: #334155;
        font-size: 11px;
        font-weight: 800;
    }

    .account-form-label > span {
        color: #dc2626;
    }

    .account-form-label small {
        margin-left: 4px;
        color: #94a3b8;
        font-size: 8px;
        text-transform: uppercase;
    }

    .account-input-wrap,
    .account-password-wrap {
        position: relative;
    }

    .account-input-icon {
        position: absolute;
        top: 50%;
        left: 13px;
        z-index: 2;
        color: #94a3b8;
        transform: translateY(-50%);
    }

    .account-form-control {
        min-height: 44px;
        border: 1px solid #dbe3ee;
        border-radius: 11px;
        background: #f8fafc;
        color: #0f172a;
        font-size: 12px;
    }

    .account-input-wrap .account-form-control,
    .account-password-wrap .account-form-control {
        padding-left: 39px;
    }

    .account-password-wrap .account-form-control {
        padding-right: 42px;
    }

    .account-form-control:focus {
        border-color: #93c5fd;
        background: #ffffff;
        box-shadow: 0 0 0 .2rem rgba(37, 99, 235, .10);
    }

    .account-password-toggle {
        position: absolute;
        top: 50%;
        right: 8px;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        padding: 0;
        border: 0;
        border-radius: 8px;
        background: transparent;
        color: #64748b;
        transform: translateY(-50%);
    }

    .account-password-toggle:hover {
        background: #e2e8f0;
        color: #0f172a;
    }

    .account-field-help {
        margin-top: 7px;
        color: #94a3b8;
        font-size: 9px;
        line-height: 1.6;
    }

    .account-form-actions {
        display: flex;
        justify-content: flex-end;
        margin-top: 24px;
        padding-top: 18px;
        border-top: 1px solid #eef2f7;
    }

    .account-save-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 0 16px;
        border: 0;
        border-radius: 11px;
        background:
            linear-gradient(
                135deg,
                #2563eb,
                #1d4ed8
            );
        color: #ffffff;
        font-size: 11px;
        font-weight: 800;
        box-shadow: 0 10px 22px rgba(37, 99, 235, .20);
    }

    .account-save-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 14px 26px rgba(37, 99, 235, .28);
    }

    .account-info-list {
        display: grid;
    }

    .account-info-row {
        display: grid;
        grid-template-columns: 38% minmax(0, 1fr);
        gap: 10px;
        padding: 11px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .account-info-row:last-child {
        border-bottom: 0;
    }

    .account-info-row > span {
        color: #94a3b8;
        font-size: 9px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .account-info-row > strong {
        color: #0f172a;
        font-size: 11px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .account-role-badge {
        display: inline-flex;
        align-items: center;
        padding: 5px 8px;
        border-radius: 999px;
        background: #dbeafe;
        color: #2563eb;
        font-size: 8px;
        font-weight: 800;
        letter-spacing: .03em;
        text-transform: uppercase;
    }

    @media (max-width: 991.98px) {
        .account-page-hero-content {
            align-items: stretch;
            flex-direction: column;
        }

        .account-page-hero-summary {
            width: 100%;
            min-width: 0;
        }
    }

    @media (max-width: 767.98px) {
        .account-page-hero {
            padding: 22px;
        }

        .account-page-title {
            font-size: 24px;
        }

        .account-card {
            padding: 18px;
        }

        .account-form-actions {
            align-items: stretch;
        }

        .account-save-btn {
            width: 100%;
        }
    }

    @media (max-width: 575.98px) {
        .account-info-row {
            grid-template-columns: 1fr;
            gap: 4px;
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

                    passwordToggle.innerHTML =
                        isPassword
                            ? '<i class="bi bi-eye-slash"></i>'
                            : '<i class="bi bi-eye"></i>';

                    passwordToggle.setAttribute(
                        'aria-label',
                        isPassword
                            ? 'Hide password'
                            : 'Show password'
                    );
                }
            );
        }
    );
</script>

@endsection