<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        PublikNet OSS/BSS Platform
    </title>

    <meta
        name="description"
        content="Platform OSS/BSS untuk membantu ISP mengelola pelanggan, billing, invoice, payment, router, monitoring, ticketing, dan operasional layanan dalam satu sistem."
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        :root {
            --primary: #1e3a8a;
            --primary-light: #2563eb;
            --dark: #0f172a;
            --muted: #64748b;
            --border: #e2e8f0;
            --soft: #eff6ff;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            font-family: "Segoe UI", sans-serif;
            color: var(--dark);
            background: #ffffff;
        }

        .navbar-custom {
            position: sticky;
            top: 0;
            z-index: 1000;

            background:
                rgba(255, 255, 255, 0.94);

            backdrop-filter: blur(16px);

            border-bottom:
                1px solid rgba(226, 232, 240, 0.9);
        }

        .navbar-inner {
            min-height: 82px;
        }

        .brand-logo {
            width: 170px;
            max-width: 100%;
        }

        .nav-link {
            color: #334155;
            font-weight: 600;
        }

        .nav-link:hover {
            color: var(--primary-light);
        }

        .btn-signin {
            min-height: 44px;
            padding: 10px 22px;

            border: 1px solid var(--primary);
            border-radius: 12px;

            color: var(--primary);
            font-weight: 700;
            text-decoration: none;
        }

        .btn-signin:hover {
            background: var(--soft);
            color: var(--primary);
        }

        .btn-signup {
            min-height: 44px;
            padding: 11px 22px;

            border: none;
            border-radius: 12px;

            background:
                linear-gradient(
                    135deg,
                    var(--primary-light),
                    var(--primary)
                );

            color: #ffffff;
            font-weight: 700;
            text-decoration: none;

            box-shadow:
                0 10px 24px
                rgba(30, 58, 138, 0.18);
        }

        .btn-signup:hover {
            color: #ffffff;
            transform: translateY(-1px);
        }

        .hero {
            position: relative;
            overflow: hidden;

            padding: 100px 0 90px;

            background:
                radial-gradient(
                    circle at top right,
                    rgba(37, 99, 235, 0.16),
                    transparent 34%
                ),
                linear-gradient(
                    135deg,
                    #f8fafc,
                    #eff6ff
                );
        }

        .hero::before {
            content: "";
            position: absolute;
            width: 420px;
            height: 420px;
            left: -180px;
            bottom: -210px;

            border-radius: 50%;
            background:
                rgba(37, 99, 235, 0.08);
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;

            padding: 9px 15px;
            margin-bottom: 24px;

            border: 1px solid #bfdbfe;
            border-radius: 999px;

            background: #eff6ff;
            color: #1d4ed8;

            font-size: 13px;
            font-weight: 800;
        }

        .hero-title {
            max-width: 760px;

            margin-bottom: 24px;

            font-size: clamp(42px, 6vw, 72px);
            line-height: 1.06;
            font-weight: 900;
            letter-spacing: -2px;
        }

        .hero-title span {
            color: var(--primary-light);
        }

        .hero-description {
            max-width: 690px;

            margin-bottom: 34px;

            color: var(--muted);
            font-size: 18px;
            line-height: 1.8;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;

            margin-bottom: 38px;
        }

        .hero-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            min-height: 56px;
            padding: 14px 28px;

            border-radius: 15px;

            background:
                linear-gradient(
                    135deg,
                    var(--primary-light),
                    var(--primary)
                );

            color: #ffffff;
            font-weight: 800;
            text-decoration: none;
        }

        .hero-primary:hover {
            color: #ffffff;
            transform: translateY(-2px);
        }

        .hero-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            min-height: 56px;
            padding: 14px 28px;

            border: 1px solid #cbd5e1;
            border-radius: 15px;

            background: #ffffff;

            color: var(--dark);
            font-weight: 800;
            text-decoration: none;
        }

        .hero-secondary:hover {
            background: #f8fafc;
            color: var(--dark);
        }

        .hero-points {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;

            color: #475569;
            font-size: 14px;
            font-weight: 600;
        }

        .hero-point::before {
            content: "✓";
            margin-right: 8px;

            color: #16a34a;
            font-weight: 900;
        }

        .dashboard-card {
            position: relative;

            padding: 24px;

            border: 1px solid rgba(191, 219, 254, 0.85);
            border-radius: 28px;

            background:
                rgba(255, 255, 255, 0.88);

            box-shadow:
                0 30px 70px
                rgba(30, 58, 138, 0.16);
        }

        .dashboard-top {
            display: flex;
            align-items: center;
            justify-content: space-between;

            margin-bottom: 22px;
        }

        .dashboard-title {
            font-size: 18px;
            font-weight: 800;
        }

        .status-badge {
            padding: 7px 12px;

            border-radius: 999px;
            background: #dcfce7;
            color: #15803d;

            font-size: 12px;
            font-weight: 800;
        }

        .stat-box {
            height: 100%;
            padding: 18px;

            border-radius: 18px;
            background: #f8fafc;
            border: 1px solid var(--border);
        }

        .stat-label {
            margin-bottom: 8px;
            color: var(--muted);
            font-size: 13px;
            font-weight: 600;
        }

        .stat-value {
            font-size: 26px;
            font-weight: 900;
        }

        .dashboard-list {
            margin-top: 20px;
            padding: 18px;

            border-radius: 18px;
            background: #0f172a;
            color: #ffffff;
        }

        .dashboard-list-item {
            display: flex;
            justify-content: space-between;
            align-items: center;

            padding: 12px 0;

            border-bottom:
                1px solid rgba(255, 255, 255, 0.1);
        }

        .dashboard-list-item:last-child {
            border-bottom: none;
        }

        .section {
            padding: 90px 0;
        }

        .section-soft {
            background: #f8fafc;
        }

        .section-heading {
            max-width: 760px;
            margin: 0 auto 52px;
            text-align: center;
        }

        .section-eyebrow {
            margin-bottom: 12px;

            color: var(--primary-light);
            font-size: 13px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 1.8px;
        }

        .section-title {
            margin-bottom: 16px;

            font-size: clamp(32px, 5vw, 48px);
            font-weight: 900;
        }

        .section-description {
            color: var(--muted);
            font-size: 17px;
            line-height: 1.8;
        }

        .feature-card {
            height: 100%;
            padding: 28px;

            border: 1px solid var(--border);
            border-radius: 22px;

            background: #ffffff;

            transition: 0.2s ease;
        }

        .feature-card:hover {
            transform: translateY(-4px);

            box-shadow:
                0 18px 40px
                rgba(15, 23, 42, 0.08);
        }

        .feature-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            width: 54px;
            height: 54px;

            margin-bottom: 20px;

            border-radius: 16px;
            background: #dbeafe;

            color: var(--primary);
            font-size: 23px;
            font-weight: 900;
        }

        .feature-title {
            margin-bottom: 12px;
            font-size: 19px;
            font-weight: 800;
        }

        .feature-description {
            margin: 0;

            color: var(--muted);
            font-size: 14px;
            line-height: 1.75;
        }

        .benefit-panel {
            height: 100%;
            padding: 40px;

            border-radius: 28px;

            background:
                linear-gradient(
                    135deg,
                    #0f172a,
                    #1e3a8a
                );

            color: #ffffff;
        }

        .benefit-panel h3 {
            margin-bottom: 18px;
            font-size: 34px;
            font-weight: 900;
        }

        .benefit-panel p {
            color: #cbd5e1;
            line-height: 1.8;
        }

        .benefit-list {
            margin: 26px 0 0;
            padding: 0;
            list-style: none;
        }

        .benefit-list li {
            margin-bottom: 16px;
            color: #e2e8f0;
        }

        .benefit-list li::before {
            content: "✓";
            display: inline-flex;
            align-items: center;
            justify-content: center;

            width: 24px;
            height: 24px;

            margin-right: 10px;

            border-radius: 50%;
            background: rgba(255, 255, 255, 0.14);

            color: #93c5fd;
            font-weight: 900;
        }

        .workflow-card {
            height: 100%;
            padding: 28px;

            border-radius: 22px;
            border: 1px solid var(--border);

            background: #ffffff;
        }

        .workflow-number {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            width: 42px;
            height: 42px;

            margin-bottom: 18px;

            border-radius: 14px;
            background: var(--primary);

            color: #ffffff;
            font-weight: 900;
        }

        .plan-card {
            position: relative;
            height: 100%;
            padding: 30px;

            border: 1px solid var(--border);
            border-radius: 24px;

            background: #ffffff;

            box-shadow:
                0 12px 30px
                rgba(15, 23, 42, 0.05);
        }

        .plan-card.featured {
            border: 2px solid var(--primary-light);

            box-shadow:
                0 18px 45px
                rgba(37, 99, 235, 0.14);
        }

        .featured-label {
            position: absolute;
            top: 20px;
            right: 20px;

            padding: 7px 11px;

            border-radius: 999px;
            background: #dbeafe;
            color: #1d4ed8;

            font-size: 11px;
            font-weight: 900;
        }

        .plan-name {
            margin-bottom: 8px;
            font-size: 22px;
            font-weight: 900;
        }

        .plan-code {
            margin-bottom: 22px;
            color: var(--muted);
            font-size: 13px;
        }

        .plan-price {
            margin-bottom: 8px;
            font-size: 36px;
            font-weight: 900;
            color: var(--primary);
        }

        .plan-cycle {
            color: var(--muted);
            font-size: 14px;
        }

        .plan-meta {
            margin: 24px 0;
            padding: 18px 0;

            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);

            color: #475569;
            line-height: 1.9;
        }

        .plan-features {
            margin: 0 0 26px;
            padding-left: 20px;

            color: #475569;
            line-height: 1.8;
        }

        .plan-btn {
            display: flex;
            align-items: center;
            justify-content: center;

            min-height: 52px;

            border-radius: 14px;
            background: var(--primary);

            color: #ffffff;
            font-weight: 800;
            text-decoration: none;
        }

        .plan-btn:hover {
            background: #1e40af;
            color: #ffffff;
        }

        .cta-section {
            padding: 90px 0;
        }

        .cta-box {
            padding: 56px;

            border-radius: 30px;

            background:
                linear-gradient(
                    135deg,
                    #1d4ed8,
                    #0f172a
                );

            color: #ffffff;
            text-align: center;
        }

        .cta-box h2 {
            margin-bottom: 16px;
            font-size: 42px;
            font-weight: 900;
        }

        .cta-box p {
            max-width: 700px;
            margin: 0 auto 30px;

            color: #dbeafe;
            font-size: 17px;
            line-height: 1.8;
        }

        .cta-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            min-height: 54px;
            padding: 14px 28px;

            border-radius: 14px;
            background: #ffffff;

            color: var(--primary);
            font-weight: 900;
            text-decoration: none;
        }

        .cta-button:hover {
            color: var(--primary);
            transform: translateY(-2px);
        }

        .footer {
            padding: 42px 0;

            border-top: 1px solid var(--border);
            background: #ffffff;
        }

        .footer-text {
            margin: 0;
            color: var(--muted);
            font-size: 14px;
        }

        @media (max-width: 991px) {
            .hero {
                padding: 72px 0;
            }

            .dashboard-card {
                margin-top: 48px;
            }

            .navbar-actions {
                margin-top: 18px;
            }
        }

        @media (max-width: 767px) {
            .section {
                padding: 64px 0;
            }

            .hero-title {
                letter-spacing: -1px;
            }

            .benefit-panel,
            .cta-box {
                padding: 34px 24px;
            }

            .cta-box h2 {
                font-size: 32px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-custom">
    <div class="container navbar-inner">

        <a
            class="navbar-brand"
            href="{{ route('landing') }}"
        >
            <img
                src="/logo.png"
                class="brand-logo"
                alt="PublikNet"
            >
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNavbar"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div
            class="collapse navbar-collapse"
            id="mainNavbar"
        >
            <ul class="navbar-nav mx-auto gap-lg-3">
                <li class="nav-item">
                    <a
                        class="nav-link"
                        href="#features"
                    >
                        Fitur
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link"
                        href="#benefits"
                    >
                        Manfaat
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link"
                        href="#workflow"
                    >
                        Cara Kerja
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link"
                        href="#pricing"
                    >
                        Paket
                    </a>
                </li>
            </ul>

            <div
                class="navbar-actions d-flex flex-wrap gap-2"
            >
                <a
                    href="{{ route('login') }}"
                    class="btn-signin"
                >
                    Sign In
                </a>

                <a
                    href="{{ route('tenant.register.create') }}"
                    class="btn-signup"
                >
                    Daftar Tenant
                </a>
            </div>
        </div>

    </div>
</nav>

<section class="hero">
    <div class="container hero-content">
        <div class="row align-items-center">

            <div class="col-lg-7">

                <div class="hero-badge">
                    ISP Operation & Business Support Platform
                </div>

                <h1 class="hero-title">
                    Kelola operasional ISP
                    dalam <span>satu platform.</span>
                </h1>

                <p class="hero-description">
                    PublikNet adalah platform OSS/BSS untuk membantu
                    perusahaan penyedia layanan mengelola pelanggan,
                    layanan, billing, invoice, pembayaran, router,
                    monitoring, ticketing, dan aktivitas operasional
                    secara terpusat.
                </p>

                <div class="hero-actions">
                    <a
                        href="{{ route('tenant.register.create') }}"
                        class="hero-primary"
                    >
                        Mulai Daftar Tenant
                    </a>

                    <a
                        href="{{ route('login') }}"
                        class="hero-secondary"
                    >
                        Sign In
                    </a>
                </div>

                <div class="hero-points">
                    <div class="hero-point">
                        Multi-tenant
                    </div>

                    <div class="hero-point">
                        Billing terintegrasi
                    </div>

                    <div class="hero-point">
                        Monitoring operasional
                    </div>
                </div>

            </div>

            <div class="col-lg-5">

                <div class="dashboard-card">

                    <div class="dashboard-top">
                        <div class="dashboard-title">
                            PublikNet Dashboard
                        </div>

                        <div class="status-badge">
                            System Online
                        </div>
                    </div>

                    <div class="row g-3">

                        <div class="col-6">
                            <div class="stat-box">
                                <div class="stat-label">
                                    Customer
                                </div>

                                <div class="stat-value">
                                    1.248
                                </div>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="stat-box">
                                <div class="stat-label">
                                    Online User
                                </div>

                                <div class="stat-value">
                                    982
                                </div>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="stat-box">
                                <div class="stat-label">
                                    Invoice Aktif
                                </div>

                                <div class="stat-value">
                                    436
                                </div>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="stat-box">
                                <div class="stat-label">
                                    Ticket Open
                                </div>

                                <div class="stat-value">
                                    18
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="dashboard-list">

                        <div class="dashboard-list-item">
                            <span>
                                Billing pelanggan
                            </span>

                            <strong>
                                Aktif
                            </strong>
                        </div>

                        <div class="dashboard-list-item">
                            <span>
                                WhatsApp gateway
                            </span>

                            <strong>
                                Connected
                            </strong>
                        </div>

                        <div class="dashboard-list-item">
                            <span>
                                Router monitoring
                            </span>

                            <strong>
                                Normal
                            </strong>
                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>
</section>

<section
    class="section"
    id="features"
>
    <div class="container">

        <div class="section-heading">
            <div class="section-eyebrow">
                Fitur Platform
            </div>

            <h2 class="section-title">
                Semua kebutuhan operasional dalam satu sistem
            </h2>

            <p class="section-description">
                Tidak perlu lagi menggunakan banyak aplikasi terpisah.
                PublikNet menyatukan fungsi operasional dan administrasi
                dalam satu platform yang terstruktur.
            </p>
        </div>

        <div class="row g-4">

            @php
                $features = [
                    [
                        'icon' => '01',
                        'title' => 'Customer Management',
                        'description' =>
                            'Kelola data pelanggan, layanan, status, paket, dan histori aktivitas secara terpusat.',
                    ],
                    [
                        'icon' => '02',
                        'title' => 'Billing & Invoice',
                        'description' =>
                            'Pembuatan tagihan, invoice pelanggan, pencatatan pembayaran, dan pengelolaan jatuh tempo.',
                    ],
                    [
                        'icon' => '03',
                        'title' => 'Payment Management',
                        'description' =>
                            'Integrasi pembayaran dan pencatatan transaksi agar proses pembayaran lebih mudah dipantau.',
                    ],
                    [
                        'icon' => '04',
                        'title' => 'Router & NAS',
                        'description' =>
                            'Kelola router, NAS, provisioning, dan koneksi perangkat jaringan dalam satu dashboard.',
                    ],
                    [
                        'icon' => '05',
                        'title' => 'Monitoring User',
                        'description' =>
                            'Pantau user online, status layanan, dan aktivitas koneksi untuk membantu proses operasional.',
                    ],
                    [
                        'icon' => '06',
                        'title' => 'Ticketing & Technician',
                        'description' =>
                            'Kelola tiket gangguan, penugasan teknisi, status pekerjaan, dan riwayat penanganan.',
                    ],
                    [
                        'icon' => '07',
                        'title' => 'WhatsApp Gateway',
                        'description' =>
                            'Kirim informasi tagihan, pembayaran, dan notifikasi operasional kepada pelanggan.',
                    ],
                    [
                        'icon' => '08',
                        'title' => 'Reporting',
                        'description' =>
                            'Sajikan laporan customer, billing, pembayaran, dan operasional untuk mendukung keputusan.',
                    ],
                ];
            @endphp

            @foreach ($features as $feature)
                <div class="col-md-6 col-xl-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            {{ $feature['icon'] }}
                        </div>

                        <h3 class="feature-title">
                            {{ $feature['title'] }}
                        </h3>

                        <p class="feature-description">
                            {{ $feature['description'] }}
                        </p>
                    </div>
                </div>
            @endforeach

        </div>

    </div>
</section>

<section
    class="section section-soft"
    id="benefits"
>
    <div class="container">
        <div class="row g-4 align-items-stretch">

            <div class="col-lg-6">
                <div class="benefit-panel">
                    <h3>
                        Platform yang membantu operasional menjadi lebih terkendali
                    </h3>

                    <p>
                        PublikNet dirancang untuk membantu ISP mengurangi
                        proses manual, menyatukan data operasional,
                        dan memberikan visibilitas yang lebih baik
                        terhadap aktivitas bisnis.
                    </p>

                    <ul class="benefit-list">
                        <li>
                            Data pelanggan dan layanan lebih terstruktur
                        </li>

                        <li>
                            Billing dan pembayaran lebih mudah dipantau
                        </li>

                        <li>
                            Koordinasi customer care dan teknisi lebih jelas
                        </li>

                        <li>
                            Monitoring operasional tersedia dalam satu dashboard
                        </li>

                        <li>
                            Mendukung pengembangan sistem secara modular
                        </li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="row g-4 h-100">

                    <div class="col-md-6">
                        <div class="feature-card">
                            <div class="feature-icon">
                                A
                            </div>

                            <h3 class="feature-title">
                                Terpusat
                            </h3>

                            <p class="feature-description">
                                Informasi customer, billing, payment,
                                jaringan, dan ticketing tersimpan
                                dalam platform yang sama.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="feature-card">
                            <div class="feature-icon">
                                B
                            </div>

                            <h3 class="feature-title">
                                Modular
                            </h3>

                            <p class="feature-description">
                                Fitur dapat dikembangkan bertahap
                                mengikuti kebutuhan operasional tenant.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="feature-card">
                            <div class="feature-icon">
                                C
                            </div>

                            <h3 class="feature-title">
                                Multi-tenant
                            </h3>

                            <p class="feature-description">
                                Setiap tenant memiliki ruang data,
                                user, pengaturan, dan operasionalnya sendiri.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="feature-card">
                            <div class="feature-icon">
                                D
                            </div>

                            <h3 class="feature-title">
                                Terukur
                            </h3>

                            <p class="feature-description">
                                Laporan dan statistik membantu pengelola
                                melihat perkembangan operasional.
                            </p>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

<section
    class="section"
    id="workflow"
>
    <div class="container">

        <div class="section-heading">
            <div class="section-eyebrow">
                Cara Memulai
            </div>

            <h2 class="section-title">
                Aktivasi tenant dalam beberapa langkah
            </h2>

            <p class="section-description">
                Registrasi tenant dibuat sederhana agar pengguna
                dapat segera memilih paket dan mengaktifkan layanan.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="workflow-card">
                    <div class="workflow-number">
                        1
                    </div>

                    <h3 class="feature-title">
                        Isi Data Tenant
                    </h3>

                    <p class="feature-description">
                        Masukkan data perusahaan, alamat,
                        administrator, email, dan nomor WhatsApp.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="workflow-card">
                    <div class="workflow-number">
                        2
                    </div>

                    <h3 class="feature-title">
                        Pilih Paket
                    </h3>

                    <p class="feature-description">
                        Pilih paket subscription sesuai kebutuhan
                        operasional dan jumlah pengguna.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="workflow-card">
                    <div class="workflow-number">
                        3
                    </div>

                    <h3 class="feature-title">
                        Bayar dan Aktif
                    </h3>

                    <p class="feature-description">
                        Selesaikan pembayaran invoice aktivasi.
                        Tenant akan aktif setelah pembayaran berhasil.
                    </p>
                </div>
            </div>

        </div>

    </div>
</section>

<section
    class="section section-soft"
    id="pricing"
>
    <div class="container">

        <div class="section-heading">
            <div class="section-eyebrow">
                Paket Subscription
            </div>

            <h2 class="section-title">
                Pilih paket sesuai kebutuhan
            </h2>

            <p class="section-description">
                Paket yang tersedia di bawah ini diambil langsung
                dari konfigurasi subscription PublikNet.
            </p>
        </div>

        @if ($plans->isEmpty())

            <div class="alert alert-warning text-center">
                Saat ini belum tersedia paket subscription publik.
            </div>

        @else

            <div class="row g-4 justify-content-center">

                @foreach ($plans as $plan)

                    @php
                        $planFeatures =
                            is_array($plan->features)
                                ? $plan->features
                                : [];
                    @endphp

                    <div class="col-md-6 col-xl-4">

                        <div
                            class="plan-card
                                {{ $plan->is_featured ? 'featured' : '' }}"
                        >

                            @if ($plan->is_featured)
                                <div class="featured-label">
                                    Paket Pilihan
                                </div>
                            @endif

                            <div class="plan-name">
                                {{ $plan->name }}
                            </div>

                            <div class="plan-code">
                                Kode paket: {{ $plan->code }}
                            </div>

                            <div class="plan-price">
                                Rp
                                {{ number_format(
                                    (float) $plan->price,
                                    0,
                                    ',',
                                    '.'
                                ) }}
                            </div>

                            <div class="plan-cycle">
                                per
                                {{ strtolower($plan->billing_cycle) }}
                            </div>

                            <div class="plan-meta">
                                <div>
                                    Durasi:
                                    <strong>
                                        {{ $plan->duration_months }} bulan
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

                            <a
                                href="{{ route(
                                    'tenant.register.create',
                                    [
                                        'plan' => $plan->id,
                                    ]
                                ) }}"
                                class="plan-btn"
                            >
                                Pilih Paket
                            </a>

                        </div>

                    </div>

                @endforeach

            </div>

        @endif

    </div>
</section>

<section class="cta-section">
    <div class="container">

        <div class="cta-box">

            <h2>
                Mulai kelola operasional ISP secara terpusat
            </h2>

            <p>
                Daftarkan tenant, pilih paket subscription,
                dan aktifkan PublikNet untuk membantu mengelola
                customer, billing, payment, monitoring,
                dan aktivitas operasional lainnya.
            </p>

            <a
                href="{{ route('tenant.register.create') }}"
                class="cta-button"
            >
                Daftar Tenant Sekarang
            </a>

        </div>

    </div>
</section>

<footer class="footer">
    <div class="container">
        <div
            class="d-flex flex-column flex-md-row
                align-items-center justify-content-between gap-3"
        >
            <img
                src="/logo.png"
                class="brand-logo"
                alt="PublikNet"
            >

            <p class="footer-text">
                © 2026 PublikNet OSS/BSS Platform.
                All rights reserved.
            </p>
        </div>
    </div>
</footer>

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>

</body>

</html>