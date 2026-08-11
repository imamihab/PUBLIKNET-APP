<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >

    <meta
        name="description"
        content="@yield('meta_description', 'Informasi resmi PublikNet')"
    >

    <title>
        @yield('title', 'PublikNet')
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
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --navy: #172554;
            --text: #0f172a;
            --muted: #64748b;
            --border: #e6ebf2;
            --background: #f4f7fb;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            background: var(--background);
            color: var(--text);
            font-family:
                Inter,
                system-ui,
                -apple-system,
                BlinkMacSystemFont,
                "Segoe UI",
                sans-serif;
        }

        .public-navbar {
            position: sticky;
            top: 0;
            z-index: 1030;
            border-bottom: 1px solid rgba(230, 235, 242, .92);
            background: rgba(255, 255, 255, .93);
            backdrop-filter: blur(14px);
        }

        .public-navbar .navbar-brand img {
            width: 170px;
            max-height: 48px;
            object-fit: contain;
        }

        .public-navbar .nav-link {
            margin: 0 3px;
            padding: 9px 12px !important;
            border-radius: 10px;
            color: #334155;
            font-size: 12px;
            font-weight: 700;
        }

        .public-navbar .nav-link:hover,
        .public-navbar .nav-link.active {
            background: #eff6ff;
            color: var(--primary);
        }

        .public-home-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            min-height: 40px;
            padding: 0 14px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #ffffff;
            font-size: 11px;
            font-weight: 800;
            text-decoration: none;
        }

        .public-home-btn:hover {
            color: #ffffff;
            transform: translateY(-1px);
        }

        .public-page {
            padding: 30px 16px 50px;
        }

        .public-container {
            width: min(100%, 1180px);
            margin: 0 auto;
        }

        .public-hero {
            position: relative;
            overflow: hidden;
            margin-bottom: 22px;
            padding: 34px;
            border-radius: 24px;
            background:
                linear-gradient(
                    135deg,
                    #172554 0%,
                    #1e3a8a 50%,
                    #2563eb 100%
                );
            color: #ffffff;
            box-shadow: 0 20px 45px rgba(37, 99, 235, .22);
        }

        .public-hero::before,
        .public-hero::after {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, .08);
            content: "";
        }

        .public-hero::before {
            top: -120px;
            right: 160px;
            width: 280px;
            height: 280px;
        }

        .public-hero::after {
            right: -80px;
            bottom: -170px;
            width: 360px;
            height: 360px;
        }

        .public-hero-content {
            position: relative;
            z-index: 2;
            max-width: 760px;
        }

        .public-hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 13px;
            padding: 7px 11px;
            border: 1px solid rgba(255,255,255,.18);
            border-radius: 999px;
            background: rgba(255,255,255,.10);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .06em;
            text-transform: uppercase;
        }

        .public-hero h1 {
            margin: 0 0 10px;
            font-size: clamp(28px, 5vw, 42px);
            font-weight: 800;
            letter-spacing: -.04em;
        }

        .public-hero p {
            margin: 0;
            color: rgba(255,255,255,.76);
            font-size: 13px;
            line-height: 1.8;
        }

        .public-content-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 290px;
            gap: 22px;
            align-items: start;
        }

        .public-card {
            border: 1px solid var(--border);
            border-radius: 20px;
            background: #ffffff;
            box-shadow: 0 10px 30px rgba(15,23,42,.05);
        }

        .public-card-body {
            padding: 26px;
        }

        .public-section {
            padding-bottom: 24px;
            margin-bottom: 24px;
            border-bottom: 1px solid #eef2f7;
        }

        .public-section:last-child {
            padding-bottom: 0;
            margin-bottom: 0;
            border-bottom: 0;
        }

        .public-section h2 {
            margin: 0 0 10px;
            color: #0f172a;
            font-size: 18px;
            font-weight: 800;
        }

        .public-section p,
        .public-section li {
            color: #475569;
            font-size: 12px;
            line-height: 1.8;
        }

        .public-section ul {
            padding-left: 19px;
            margin-bottom: 0;
        }

        .public-sidebar {
            position: sticky;
            top: 92px;
        }

        .public-sidebar-title {
            padding: 17px 18px;
            border-bottom: 1px solid #eef2f7;
            font-size: 12px;
            font-weight: 800;
        }

        .public-sidebar-menu {
            padding: 12px;
        }

        .public-sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 9px;
            min-height: 42px;
            padding: 0 12px;
            margin-bottom: 5px;
            border-radius: 10px;
            color: #475569;
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
        }

        .public-sidebar-menu a:last-child {
            margin-bottom: 0;
        }

        .public-sidebar-menu a:hover,
        .public-sidebar-menu a.active {
            background: #eff6ff;
            color: var(--primary);
        }

        .public-note {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-top: 18px;
            padding: 14px;
            border: 1px solid #bfdbfe;
            border-radius: 13px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 10px;
            line-height: 1.7;
        }

        .public-footer {
            margin-top: 42px;
            border-top: 1px solid var(--border);
            background: #ffffff;
        }

        .public-footer-inner {
            width: min(100%, 1180px);
            margin: 0 auto;
            padding: 26px 16px;
        }

        .public-footer-logo {
            width: 150px;
            margin-bottom: 10px;
        }

        .public-footer p,
        .public-footer a {
            color: #64748b;
            font-size: 10px;
            line-height: 1.7;
        }

        .public-footer a {
            text-decoration: none;
        }

        .public-footer a:hover {
            color: var(--primary);
        }

        @media (max-width: 991.98px) {
            .public-content-grid {
                grid-template-columns: 1fr;
            }

            .public-sidebar {
                position: static;
            }
        }

        @media (max-width: 767.98px) {
            .public-page {
                padding-top: 20px;
            }

            .public-hero {
                padding: 26px 22px;
            }

            .public-card-body {
                padding: 20px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<nav class="navbar navbar-expand-lg public-navbar">
    <div class="container-fluid px-lg-4">

        <a
            class="navbar-brand"
            href="{{ url('/') }}"
        >
            <img
                src="{{ asset('logo.png') }}"
                alt="PublikNet"
            >
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#publicNavbar"
            aria-controls="publicNavbar"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div
            class="collapse navbar-collapse"
            id="publicNavbar"
        >
            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->is('about-us') ? 'active' : '' }}"
                        href="{{ url('/about-us') }}"
                    >
                        Tentang Kami
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->is('privacy-policy') ? 'active' : '' }}"
                        href="{{ url('/privacy-policy') }}"
                    >
                        Kebijakan Privasi
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->is('terms-of-service') ? 'active' : '' }}"
                        href="{{ url('/terms-of-service') }}"
                    >
                        Ketentuan Layanan
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->is('support') ? 'active' : '' }}"
                        href="{{ url('/support') }}"
                    >
                        Kontak Support
                    </a>
                </li>

                <li class="nav-item ms-lg-2">
                    <a
                        class="public-home-btn"
                        href="{{ url('/dashboard') }}"
                    >
                        <i class="bi bi-grid"></i>
                        Dashboard
                    </a>
                </li>

            </ul>
        </div>

    </div>
</nav>

<main class="public-page">
    <div class="public-container">
        @yield('content')
    </div>
</main>

<footer class="public-footer">
    <div class="public-footer-inner">

        <div class="row g-4 align-items-start">

            <div class="col-lg-5">
                <img
                    src="{{ asset('logo.png') }}"
                    alt="PublikNet"
                    class="public-footer-logo"
                >

                <p class="mb-0">
                    PublikNet merupakan platform manajemen layanan,
                    pelanggan, billing, jaringan, dan operasional
                    untuk perusahaan penyedia layanan teknologi informasi.
                </p>
            </div>

            <div class="col-6 col-lg-3">
                <div class="fw-bold small mb-2">Informasi</div>

                <div class="d-grid gap-2">
                    <a href="{{ url('/about-us') }}">Tentang Kami</a>
                    <a href="{{ url('/privacy-policy') }}">Kebijakan Privasi</a>
                    <a href="{{ url('/terms-of-service') }}">Ketentuan Layanan</a>
                </div>
            </div>

            <div class="col-6 col-lg-4">
                <div class="fw-bold small mb-2">Bantuan</div>

                <div class="d-grid gap-2">
                    <a href="{{ url('/support') }}">Kontak Support</a>
                    <span class="text-muted" style="font-size: 10px;">
                        PT Publik Teknologi Solusi
                    </span>
                </div>
            </div>

        </div>

        <div class="pt-4 mt-4 border-top text-muted" style="font-size: 9px;">
            © {{ date('Y') }} PT Publik Teknologi Solusi.
            Seluruh hak cipta dilindungi.
        </div>

    </div>
</footer>

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>

@stack('scripts')

</body>
</html>
