<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        PublikNet Customer Portal
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <style>
        :root {
            --portal-primary: #2563eb;
            --portal-primary-dark: #1d4ed8;
            --portal-dark: #0f172a;
            --portal-muted: #64748b;
            --portal-border: #dbe3ee;
            --portal-surface: #ffffff;
            --portal-background: #f4f7fb;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            overflow-x: hidden;
            background:
                radial-gradient(
                    circle at top left,
                    rgba(37, 99, 235, .12),
                    transparent 34%
                ),
                radial-gradient(
                    circle at bottom right,
                    rgba(14, 165, 233, .10),
                    transparent 34%
                ),
                var(--portal-background);
            color: var(--portal-dark);
            font-family:
                Inter,
                system-ui,
                -apple-system,
                BlinkMacSystemFont,
                "Segoe UI",
                sans-serif;
        }

        .portal-login-page {
            position: relative;
            display: grid;
            grid-template-columns:
                minmax(0, 1.15fr)
                minmax(420px, .85fr);
            min-height: 100vh;
        }

        .portal-visual-panel {
            position: relative;
            display: flex;
            align-items: center;
            overflow: hidden;
            padding: 64px;
            background:
                linear-gradient(
                    145deg,
                    #0f172a,
                    #1e3a8a 58%,
                    #2563eb
                );
            color: #ffffff;
        }

        .portal-visual-panel::before,
        .portal-visual-panel::after {
            position: absolute;
            border-radius: 50%;
            content: "";
        }

        .portal-visual-panel::before {
            top: -120px;
            left: -110px;
            width: 360px;
            height: 360px;
            background: rgba(96, 165, 250, .22);
            filter: blur(6px);
        }

        .portal-visual-panel::after {
            right: -90px;
            bottom: -120px;
            width: 330px;
            height: 330px;
            background: rgba(14, 165, 233, .18);
            filter: blur(4px);
        }

        .portal-visual-content {
            position: relative;
            z-index: 2;
            max-width: 620px;
        }

        .portal-brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 28px;
            padding: 8px 12px;
            border: 1px solid rgba(255, 255, 255, .18);
            border-radius: 999px;
            background: rgba(255, 255, 255, .09);
            color: rgba(255, 255, 255, .86);
            font-size: 12px;
            font-weight: 700;
            backdrop-filter: blur(12px);
        }

        .portal-visual-title {
            max-width: 560px;
            margin: 0 0 18px;
            font-size: clamp(36px, 5vw, 58px);
            font-weight: 800;
            letter-spacing: -.04em;
            line-height: 1.08;
        }

        .portal-visual-description {
            max-width: 520px;
            margin: 0 0 34px;
            color: rgba(255, 255, 255, .74);
            font-size: 16px;
            line-height: 1.8;
        }

        .portal-feature-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            max-width: 560px;
        }

        .portal-feature-item {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 14px;
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 16px;
            background: rgba(255, 255, 255, .07);
            color: rgba(255, 255, 255, .88);
            font-size: 13px;
            font-weight: 600;
            backdrop-filter: blur(10px);
        }

        .portal-feature-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            min-width: 34px;
            height: 34px;
            border-radius: 10px;
            background: rgba(255, 255, 255, .14);
            font-size: 15px;
        }

        .portal-login-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px;
            background: rgba(255, 255, 255, .82);
            backdrop-filter: blur(16px);
        }

        .portal-login-card {
            width: min(100%, 430px);
            padding: 34px;
            border: 1px solid rgba(219, 227, 238, .95);
            border-radius: 24px;
            background: rgba(255, 255, 255, .96);
            box-shadow:
                0 24px 60px rgba(15, 23, 42, .12);
        }

        .portal-logo-wrap {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            margin-bottom: 24px;
        }

        .portal-logo {
            width: 178px;
            max-width: 100%;
            height: auto;
        }

        .portal-title {
            margin: 0 0 8px;
            color: var(--portal-dark);
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -.02em;
            text-align: center;
        }

        .portal-subtitle {
            margin: 0 0 28px;
            color: var(--portal-muted);
            font-size: 14px;
            line-height: 1.65;
            text-align: center;
        }

        .portal-alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 18px;
            padding: 13px 14px;
            border: 1px solid #fecaca;
            border-radius: 13px;
            background: #fff7f7;
            color: #b91c1c;
            font-size: 13px;
            line-height: 1.55;
        }

        .portal-form-label {
            margin-bottom: 8px;
            color: #334155;
            font-size: 13px;
            font-weight: 700;
        }

        .portal-input-wrap {
            position: relative;
        }

        .portal-input-icon {
            position: absolute;
            top: 50%;
            left: 14px;
            z-index: 2;
            color: #94a3b8;
            transform: translateY(-50%);
        }

        .portal-form-control {
            min-height: 50px;
            padding-left: 42px;
            border: 1px solid var(--portal-border);
            border-radius: 13px;
            background: #f8fafc;
            color: var(--portal-dark);
            font-size: 14px;
            font-weight: 600;
        }

        .portal-form-control:focus {
            border-color: #93c5fd;
            background: #ffffff;
            box-shadow: 0 0 0 .2rem rgba(37, 99, 235, .10);
        }

        .portal-form-control::placeholder {
            color: #94a3b8;
            font-weight: 500;
        }

        #customer_id {
            text-transform: uppercase;
            letter-spacing: .03em;
        }

        .portal-password-toggle {
            position: absolute;
            top: 50%;
            right: 10px;
            z-index: 3;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            padding: 0;
            border: 0;
            border-radius: 9px;
            background: transparent;
            color: #64748b;
            transform: translateY(-50%);
        }

        .portal-password-toggle:hover {
            background: #e2e8f0;
            color: #334155;
        }

        .portal-login-btn {
            min-height: 50px;
            border: 0;
            border-radius: 13px;
            background:
                linear-gradient(
                    135deg,
                    var(--portal-primary),
                    var(--portal-primary-dark)
                );
            color: #ffffff;
            font-size: 14px;
            font-weight: 800;
            box-shadow:
                0 12px 24px rgba(37, 99, 235, .22);
            transition:
                transform .18s ease,
                box-shadow .18s ease;
        }

        .portal-login-btn:hover {
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow:
                0 16px 30px rgba(37, 99, 235, .28);
        }

        .portal-login-btn:focus {
            box-shadow:
                0 0 0 .2rem rgba(37, 99, 235, .18);
        }

        .portal-secure-note {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            margin-top: 18px;
            color: #94a3b8;
            font-size: 11px;
            font-weight: 600;
        }

        .portal-footer {
            margin-top: 24px;
            color: #94a3b8;
            font-size: 12px;
            text-align: center;
        }

        @media (max-width: 991.98px) {
            .portal-login-page {
                grid-template-columns: 1fr;
            }

            .portal-visual-panel {
                display: none;
            }

            .portal-login-panel {
                min-height: 100vh;
                padding: 28px;
                background:
                    linear-gradient(
                        145deg,
                        #0f172a,
                        #1e3a8a 58%,
                        #2563eb
                    );
            }

            .portal-login-card {
                padding: 30px;
                border-color: rgba(255, 255, 255, .18);
                background: rgba(255, 255, 255, .97);
            }
        }

        @media (max-width: 575.98px) {
            .portal-login-panel {
                padding: 18px;
            }

            .portal-login-card {
                padding: 24px 20px;
                border-radius: 20px;
            }

            .portal-title {
                font-size: 23px;
            }
        }
    </style>

</head>

<body>

    <div class="portal-login-page">

        <section class="portal-visual-panel">

            <div class="portal-visual-content">

                <div class="portal-brand-badge">
                    <i class="bi bi-shield-check"></i>
                    PublikNet OSS/BSS Platform
                </div>

                <h1 class="portal-visual-title">
                    Manage your internet service in one secure portal.
                </h1>

                <p class="portal-visual-description">
                    Monitor your subscription, view invoices, track payments,
                    and access customer service information from one dashboard.
                </p>

                <div class="portal-feature-list">

                    <div class="portal-feature-item">
                        <span class="portal-feature-icon">
                            <i class="bi bi-receipt"></i>
                        </span>

                        Billing & Invoice
                    </div>

                    <div class="portal-feature-item">
                        <span class="portal-feature-icon">
                            <i class="bi bi-credit-card"></i>
                        </span>

                        Payment Tracking
                    </div>

                    <div class="portal-feature-item">
                        <span class="portal-feature-icon">
                            <i class="bi bi-wifi"></i>
                        </span>

                        Service Information
                    </div>

                    <div class="portal-feature-item">
                        <span class="portal-feature-icon">
                            <i class="bi bi-headset"></i>
                        </span>

                        Customer Support
                    </div>

                </div>

            </div>

        </section>

        <main class="portal-login-panel">

            <div class="portal-login-card">

                <div class="portal-logo-wrap">
                    <img
                        src="{{ asset('logo.png') }}"
                        class="portal-logo"
                        alt="PublikNet"
                    >
                </div>

                <h2 class="portal-title">
                    Customer Portal
                </h2>

                <p class="portal-subtitle">
                    Login menggunakan ID pelanggan yang tampil di aplikasi admin
                    dan password akun portal Anda.
                </p>

                @if(session('error'))

                    <div class="portal-alert">

                        <i class="bi bi-exclamation-circle-fill mt-1"></i>

                        <div>
                            {{ session('error') }}
                        </div>

                    </div>

                @endif

                @if($errors->any())

                    <div class="portal-alert">

                        <i class="bi bi-exclamation-triangle-fill mt-1"></i>

                        <div>
                            {{ $errors->first() }}
                        </div>

                    </div>

                @endif

                <form
                    method="POST"
                    action="/portal/login"
                >

                    @csrf

                    <div class="mb-3">

                        <label
                            for="customer_id"
                            class="portal-form-label"
                        >
                            ID Pelanggan
                        </label>

                        <div class="portal-input-wrap">

                            <i class="bi bi-person-badge portal-input-icon"></i>

                            <input
                                type="text"
                                name="customer_id"
                                id="customer_id"
                                class="form-control portal-form-control"
                                placeholder="Contoh: CUST-0036"
                                value="{{ old('customer_id') }}"
                                autocomplete="username"
                                required
                                autofocus
                            >

                        </div>

                    </div>

                    <div class="mb-4">

                        <label
                            for="password"
                            class="portal-form-label"
                        >
                            Password
                        </label>

                        <div class="portal-input-wrap">

                            <i class="bi bi-lock portal-input-icon"></i>

                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="form-control portal-form-control pe-5"
                                placeholder="Enter your password"
                                autocomplete="current-password"
                                required
                            >

                            <button
                                type="button"
                                class="portal-password-toggle"
                                id="togglePassword"
                                aria-label="Show password"
                            >
                                <i class="bi bi-eye"></i>
                            </button>

                        </div>

                    </div>

                    <button
                        type="submit"
                        class="btn portal-login-btn w-100"
                    >
                        <i class="bi bi-box-arrow-in-right me-1"></i>
                        Masuk Portal
                    </button>

                </form>

                <div class="portal-secure-note">
                    <i class="bi bi-shield-lock"></i>
                    Akses portal pelanggan yang aman
                </div>

                <div class="portal-footer">
                    Powered by PublikNet OSS/BSS Platform
                </div>

            </div>

        </main>

    </div>

    <script>
        const customerIdInput =
            document.getElementById('customer_id');

        customerIdInput?.addEventListener(
            'input',
            function () {
                this.value =
                    this.value
                        .toUpperCase()
                        .replace(/\s+/g, '');
            }
        );

        document
            .getElementById('togglePassword')
            ?.addEventListener(
                'click',
                function () {
                    const passwordInput =
                        document.getElementById('password');

                    const icon =
                        this.querySelector('i');

                    if (!passwordInput || !icon) {
                        return;
                    }

                    const isPassword =
                        passwordInput.type === 'password';

                    passwordInput.type =
                        isPassword
                            ? 'text'
                            : 'password';

                    icon.className =
                        isPassword
                            ? 'bi bi-eye-slash'
                            : 'bi bi-eye';

                    this.setAttribute(
                        'aria-label',
                        isPassword
                            ? 'Hide password'
                            : 'Show password'
                    );
                }
            );
    </script>

</body>

</html>