<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Daftar Tenant Baru | PublikNet
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            padding: 30px 16px;

            background:
                linear-gradient(
                    135deg,
                    #eff6ff,
                    #e2e8f0
                );

            font-family:
                "Segoe UI",
                sans-serif;

            color: #0f172a;
        }

        .register-wrapper {
            width: 100%;
            max-width: 1280px;
            margin: 0 auto;

            background: #ffffff;
            border-radius: 28px;

            box-shadow:
                0 20px 60px
                rgba(15, 23, 42, 0.12);

            overflow: hidden;
        }

        .register-header {
            padding: 34px 42px;

            background:
                linear-gradient(
                    135deg,
                    #0f172a,
                    #1e3a8a
                );

            color: #ffffff;
        }

        .brand-logo {
            width: 180px;
            max-width: 100%;
            margin-bottom: 24px;
        }

        .register-title {
            margin-bottom: 10px;
            font-size: 34px;
            font-weight: 800;
        }

        .register-subtitle {
            max-width: 720px;
            margin: 0;

            color: #cbd5e1;
            font-size: 15px;
            line-height: 1.7;
        }

        .register-content {
            padding: 42px;
        }

        .section-card {
            height: 100%;
            padding: 28px;

            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 22px;

            box-shadow:
                0 8px 25px
                rgba(15, 23, 42, 0.05);
        }

        .section-title {
            margin-bottom: 6px;
            font-size: 20px;
            font-weight: 800;
            color: #0f172a;
        }

        .section-description {
            margin-bottom: 24px;
            color: #64748b;
            font-size: 14px;
        }

        .form-label {
            margin-bottom: 8px;
            font-weight: 700;
            color: #334155;
        }

        .required-mark {
            color: #dc2626;
        }

        .form-control,
        .form-select {
            min-height: 52px;
            border: 1px solid #cbd5e1;
            border-radius: 14px;
            padding: 12px 16px;
        }

        textarea.form-control {
            min-height: 110px;
            resize: vertical;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #2563eb;

            box-shadow:
                0 0 0 4px
                rgba(37, 99, 235, 0.10);
        }

        .form-help {
            margin-top: 7px;
            color: #64748b;
            font-size: 13px;
        }

        .invalid-feedback {
            font-size: 13px;
            font-weight: 600;
        }

        .alert {
            border: none;
            border-radius: 16px;
        }

        .plan-option {
            position: relative;
            display: block;
            height: 100%;
            cursor: pointer;
        }

        .plan-option input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .plan-card {
            height: 100%;
            padding: 22px;

            border: 2px solid #e2e8f0;
            border-radius: 18px;

            background: #ffffff;
            transition: 0.2s ease;
        }

        .plan-option:hover .plan-card {
            border-color: #93c5fd;
            transform: translateY(-2px);

            box-shadow:
                0 10px 25px
                rgba(37, 99, 235, 0.10);
        }

        .plan-option input:checked + .plan-card {
            border-color: #2563eb;
            background: #eff6ff;

            box-shadow:
                0 0 0 4px
                rgba(37, 99, 235, 0.10);
        }

        .plan-badge {
            display: inline-flex;
            align-items: center;

            margin-bottom: 14px;
            padding: 7px 12px;

            border-radius: 999px;
            background: #dbeafe;

            color: #1d4ed8;
            font-size: 12px;
            font-weight: 800;
        }

        .plan-name {
            margin-bottom: 8px;
            font-size: 20px;
            font-weight: 800;
        }

        .plan-code {
            margin-bottom: 18px;
            color: #64748b;
            font-size: 13px;
        }

        .plan-price {
            margin-bottom: 18px;
            font-size: 28px;
            font-weight: 900;
            color: #1e3a8a;
        }

        .plan-cycle {
            color: #64748b;
            font-size: 13px;
            font-weight: 600;
        }

        .plan-limit {
            padding-top: 16px;
            border-top: 1px solid #e2e8f0;

            color: #475569;
            font-size: 14px;
            line-height: 1.8;
        }

        .plan-features {
            margin: 16px 0 0;
            padding-left: 18px;

            color: #475569;
            font-size: 13px;
            line-height: 1.8;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper .form-control {
            padding-right: 90px;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 12px;

            transform: translateY(-50%);

            border: none;
            background: transparent;

            color: #2563eb;
            font-size: 13px;
            font-weight: 700;
        }

        .terms-box {
            padding: 18px;

            border: 1px solid #dbeafe;
            border-radius: 16px;

            background: #eff6ff;
        }

        .submit-btn {
            width: 100%;
            min-height: 58px;

            border: none;
            border-radius: 16px;

            background:
                linear-gradient(
                    135deg,
                    #1d4ed8,
                    #1e3a8a
                );

            color: #ffffff;
            font-size: 16px;
            font-weight: 800;

            transition: 0.2s ease;
        }

        .submit-btn:hover {
            transform: translateY(-1px);

            box-shadow:
                0 12px 30px
                rgba(30, 58, 138, 0.25);
        }

        .login-link {
            margin-top: 22px;
            text-align: center;
            color: #64748b;
            font-size: 14px;
        }

        .login-link a {
            color: #1d4ed8;
            font-weight: 800;
            text-decoration: none;
        }

        .footer-text {
            margin-top: 28px;
            text-align: center;

            color: #94a3b8;
            font-size: 13px;
        }

        @media (max-width: 767px) {
            body {
                padding: 0;
                background: #ffffff;
            }

            .register-wrapper {
                border-radius: 0;
                box-shadow: none;
            }

            .register-header {
                padding: 30px 22px;
            }

            .register-title {
                font-size: 27px;
            }

            .register-content {
                padding: 24px 18px;
            }

            .section-card {
                padding: 22px 18px;
            }
        }
    </style>
</head>

<body>

<div class="register-wrapper">

    <div class="register-header">
        <img
            src="/logo.png"
            alt="PublikNet"
            class="brand-logo"
        >

        <h1 class="register-title">
            Daftar Tenant Baru
        </h1>

        <p class="register-subtitle">
            Lengkapi data perusahaan, akun administrator,
            dan pilih paket subscription. Akun tenant akan
            aktif setelah invoice aktivasi berhasil dibayar.
        </p>
    </div>

    <div class="register-content">

        @if (session('error'))
            <div class="alert alert-danger mb-4">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger mb-4">
                <div class="fw-bold mb-2">
                    Registrasi belum dapat diproses.
                </div>

                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>
                            {{ $error }}
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            method="POST"
            action="{{ route('tenant.register.store') }}"
            id="tenantRegisterForm"
        >
            @csrf

            <div class="row g-4">

                {{-- DATA PERUSAHAAN --}}
                <div class="col-lg-6">

                    <div class="section-card">

                        <h2 class="section-title">
                            Data Perusahaan
                        </h2>

                        <div class="section-description">
                            Informasi ini akan digunakan sebagai
                            identitas tenant pada platform.
                        </div>

                        <div class="mb-4">
                            <label
                                for="company_name"
                                class="form-label"
                            >
                                Nama perusahaan atau tenant
                                <span class="required-mark">*</span>
                            </label>

                            <input
                                type="text"
                                id="company_name"
                                name="company_name"
                                value="{{ old('company_name') }}"
                                class="form-control
                                    @error('company_name') is-invalid @enderror"
                                placeholder="Contoh: PT Publik Teknologi Solusi"
                                maxlength="255"
                                required
                                autofocus
                            >

                            @error('company_name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                            <div class="form-help">
                                Kode tenant akan dibuat otomatis oleh sistem.
                            </div>
                        </div>

                        <div class="mb-4">
                            <label
                                for="address"
                                class="form-label"
                            >
                                Alamat
                                <span class="required-mark">*</span>
                            </label>

                            <textarea
                                id="address"
                                name="address"
                                class="form-control
                                    @error('address') is-invalid @enderror"
                                placeholder="Masukkan alamat lengkap perusahaan"
                                maxlength="1000"
                                required
                            >{{ old('address') }}</textarea>

                            @error('address')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label
                                    for="city"
                                    class="form-label"
                                >
                                    Kota/Kabupaten
                                    <span class="required-mark">*</span>
                                </label>

                                <input
                                    type="text"
                                    id="city"
                                    name="city"
                                    value="{{ old('city') }}"
                                    class="form-control
                                        @error('city') is-invalid @enderror"
                                    placeholder="Contoh: Bandung"
                                    maxlength="100"
                                    required
                                >

                                @error('city')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label
                                    for="province"
                                    class="form-label"
                                >
                                    Provinsi
                                    <span class="required-mark">*</span>
                                </label>

                                <input
                                    type="text"
                                    id="province"
                                    name="province"
                                    value="{{ old('province') }}"
                                    class="form-control
                                        @error('province') is-invalid @enderror"
                                    placeholder="Contoh: Jawa Barat"
                                    maxlength="100"
                                    required
                                >

                                @error('province')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label
                                    for="postal_code"
                                    class="form-label"
                                >
                                    Kode pos
                                    <span class="required-mark">*</span>
                                </label>

                                <input
                                    type="text"
                                    id="postal_code"
                                    name="postal_code"
                                    value="{{ old('postal_code') }}"
                                    class="form-control
                                        @error('postal_code') is-invalid @enderror"
                                    placeholder="Contoh: 40283"
                                    inputmode="numeric"
                                    pattern="[0-9]{5}"
                                    minlength="5"
                                    maxlength="5"
                                    required
                                >

                                @error('postal_code')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <div class="form-help">
                                    Masukkan 5 digit kode pos.
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label
                                    for="phone"
                                    class="form-label"
                                >
                                    Nomor WhatsApp
                                    <span class="required-mark">*</span>
                                </label>

                                <input
                                    type="text"
                                    id="phone"
                                    name="phone"
                                    value="{{ old('phone') }}"
                                    class="form-control
                                        @error('phone') is-invalid @enderror"
                                    placeholder="Contoh: 6285655518957"
                                    inputmode="numeric"
                                    pattern="62[0-9]{8,13}"
                                    maxlength="15"
                                    required
                                >

                                @error('phone')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <div class="form-help">
                                    Wajib diawali 62. Jangan gunakan 0 atau tanda +.
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

                {{-- DATA ADMIN --}}
                <div class="col-lg-6">

                    <div class="section-card">

                        <h2 class="section-title">
                            Akun Administrator
                        </h2>

                        <div class="section-description">
                            Akun ini akan menjadi administrator utama
                            tenant setelah aktivasi.
                        </div>

                        <div class="mb-4">
                            <label
                                for="admin_name"
                                class="form-label"
                            >
                                Nama admin
                                <span class="required-mark">*</span>
                            </label>

                            <input
                                type="text"
                                id="admin_name"
                                name="admin_name"
                                value="{{ old('admin_name') }}"
                                class="form-control
                                    @error('admin_name') is-invalid @enderror"
                                placeholder="Masukkan nama administrator"
                                maxlength="255"
                                required
                            >

                            @error('admin_name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label
                                for="email"
                                class="form-label"
                            >
                                Email admin
                                <span class="required-mark">*</span>
                            </label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="form-control
                                    @error('email') is-invalid @enderror"
                                placeholder="admin@perusahaan.com"
                                maxlength="255"
                                required
                            >

                            @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                            <div class="form-help">
                                Email ini digunakan untuk login ke platform.
                            </div>
                        </div>

                        <div class="mb-4">
                            <label
                                for="password"
                                class="form-label"
                            >
                                Password
                                <span class="required-mark">*</span>
                            </label>

                            <div class="password-wrapper">
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control
                                        @error('password') is-invalid @enderror"
                                    placeholder="Minimal 8 karakter"
                                    minlength="8"
                                    required
                                >

                                <button
                                    type="button"
                                    class="toggle-password"
                                    data-target="password"
                                >
                                    Lihat
                                </button>

                                @error('password')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label
                                for="password_confirmation"
                                class="form-label"
                            >
                                Konfirmasi password
                                <span class="required-mark">*</span>
                            </label>

                            <div class="password-wrapper">
                                <input
                                    type="password"
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    class="form-control"
                                    placeholder="Ulangi password"
                                    minlength="8"
                                    required
                                >

                                <button
                                    type="button"
                                    class="toggle-password"
                                    data-target="password_confirmation"
                                >
                                    Lihat
                                </button>
                            </div>
                        </div>

                        <div class="alert alert-light border mb-0">
                            <strong>Status awal akun:</strong>
                            menunggu pembayaran invoice aktivasi.
                            Login baru dapat dilakukan setelah tenant aktif.
                        </div>

                    </div>

                </div>

                {{-- PILIH PAKET --}}
                <div class="col-12">

                    <div class="section-card">

                        <h2 class="section-title">
                            Pilih Paket Subscription
                        </h2>

                        <div class="section-description">
                            Pilih paket yang akan digunakan oleh tenant.
                        </div>

                        @error('subscription_plan_id')
                            <div class="alert alert-danger">
                                {{ $message }}
                            </div>
                        @enderror

                        @if ($plans->isEmpty())

                            <div class="alert alert-warning mb-0">
                                Saat ini belum tersedia paket subscription
                                untuk registrasi publik.
                            </div>

                        @else

                            <div class="row g-3">

                                @foreach ($plans as $plan)

                                    @php
                                        $planFeatures =
                                            is_array($plan->features)
                                                ? $plan->features
                                                : [];

                                        $selectedPlan =
                                            (string) old(
                                                'subscription_plan_id'
                                            )
                                            ===
                                            (string) $plan->id;
                                    @endphp

                                    <div class="col-md-6 col-xl-4">

                                        <label class="plan-option">

                                            <input
                                                type="radio"
                                                name="subscription_plan_id"
                                                value="{{ $plan->id }}"
                                                {{ $selectedPlan ? 'checked' : '' }}
                                                required
                                            >

                                            <div class="plan-card">

                                                @if ($plan->is_featured)
                                                    <div class="plan-badge">
                                                        Paket Pilihan
                                                    </div>
                                                @else
                                                    <div class="plan-badge">
                                                        Paket Subscription
                                                    </div>
                                                @endif

                                                <div class="plan-name">
                                                    {{ $plan->name }}
                                                </div>

                                                <div class="plan-code">
                                                    Kode: {{ $plan->code }}
                                                </div>

                                                <div class="plan-price">
                                                    Rp
                                                    {{ number_format(
                                                        (float) $plan->price,
                                                        0,
                                                        ',',
                                                        '.'
                                                    ) }}

                                                    <span class="plan-cycle">
                                                        /
                                                        {{ strtolower(
                                                            $plan->billing_cycle
                                                        ) }}
                                                    </span>
                                                </div>

                                                <div class="plan-limit">
                                                    <div>
                                                        Durasi:
                                                        <strong>
                                                            {{ $plan->duration_months }}
                                                            bulan
                                                        </strong>
                                                    </div>

                                                    <div>
                                                        Maks. customer:
                                                        <strong>
                                                            {{ $plan->max_customers
                                                                ?? 'Tidak dibatasi' }}
                                                        </strong>
                                                    </div>

                                                    <div>
                                                        Maks. user:
                                                        <strong>
                                                            {{ $plan->max_users
                                                                ?? 'Tidak dibatasi' }}
                                                        </strong>
                                                    </div>
                                                </div>

                                                @if (count($planFeatures) > 0)
                                                    <ul class="plan-features">
                                                        @foreach (
                                                            array_slice(
                                                                $planFeatures,
                                                                0,
                                                                8
                                                            )
                                                            as $feature
                                                        )
                                                            <li>
                                                                {{ $feature }}
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                @endif

                                            </div>

                                        </label>

                                    </div>

                                @endforeach

                            </div>

                        @endif

                    </div>

                </div>

                {{-- PERSETUJUAN DAN SUBMIT --}}
                <div class="col-12">

                    <div class="section-card">

                        <div class="terms-box mb-4">

                            <div class="form-check">

                                <input
                                    type="checkbox"
                                    id="terms"
                                    name="terms"
                                    value="1"
                                    class="form-check-input
                                        @error('terms') is-invalid @enderror"
                                    {{ old('terms') ? 'checked' : '' }}
                                    required
                                >

                                <label
                                    for="terms"
                                    class="form-check-label"
                                >
                                    Saya menyatakan data yang diisi benar
                                    dan menyetujui syarat serta ketentuan
                                    penggunaan PublikNet OSS/BSS Platform.
                                </label>

                                @error('terms')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>

                        <button
                            type="submit"
                            class="submit-btn"
                            id="submitButton"
                            {{ $plans->isEmpty() ? 'disabled' : '' }}
                        >
                            Daftar dan Lanjutkan Pembayaran
                        </button>

                        <div class="login-link">
                            Sudah memiliki akun?

                            <a href="{{ route('login') }}">
                                Masuk ke PublikNet
                            </a>
                        </div>

                    </div>

                </div>

            </div>

        </form>

        <div class="footer-text">
            © 2026 PublikNet OSS/BSS Platform
        </div>

    </div>

</div>

<script>
    document.querySelectorAll(
        '.toggle-password'
    ).forEach(function (button) {
        button.addEventListener(
            'click',
            function () {
                const targetId =
                    this.dataset.target;

                const input =
                    document.getElementById(
                        targetId
                    );

                if (!input) {
                    return;
                }

                if (input.type === 'password') {
                    input.type = 'text';
                    this.textContent = 'Tutup';
                } else {
                    input.type = 'password';
                    this.textContent = 'Lihat';
                }
            }
        );
    });

    const postalCodeInput =
        document.getElementById(
            'postal_code'
        );

    if (postalCodeInput) {
        postalCodeInput.addEventListener(
            'input',
            function () {
                this.value =
                    this.value
                        .replace(/\D/g, '')
                        .slice(0, 5);
            }
        );
    }

    const phoneInput =
        document.getElementById(
            'phone'
        );

    if (phoneInput) {
        phoneInput.addEventListener(
            'input',
            function () {
                this.value =
                    this.value
                        .replace(/\D/g, '')
                        .slice(0, 15);
            }
        );
    }

    const registerForm =
        document.getElementById(
            'tenantRegisterForm'
        );

    const submitButton =
        document.getElementById(
            'submitButton'
        );

    if (
        registerForm
        &&
        submitButton
    ) {
        registerForm.addEventListener(
            'submit',
            function () {
                if (
                    !registerForm
                        .checkValidity()
                ) {
                    return;
                }

                submitButton.disabled = true;
                submitButton.textContent =
                    'Memproses Registrasi...';
            }
        );
    }
</script>

</body>

</html>