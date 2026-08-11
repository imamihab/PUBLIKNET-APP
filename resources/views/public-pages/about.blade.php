@extends('layouts.public')

@section('title', 'Tentang Kami - PublikNet')

@section(
    'meta_description',
    'Tentang PublikNet dan PT Publik Teknologi Solusi.'
)

@section('content')

<section class="public-hero">

    <div class="public-hero-content">

        <div class="public-hero-badge">
            <i class="bi bi-building"></i>
            Company Profile
        </div>

        <h1>Tentang Kami</h1>

        <p>
            PublikNet membantu perusahaan penyedia layanan
            teknologi informasi mengelola operasional,
            pelanggan, billing, dan jaringan dalam satu platform.
        </p>

    </div>

</section>

<div class="public-content-grid">

    <article class="public-card">

        <div class="public-card-body">

            <section class="public-section">
                <h2>PublikNet</h2>

                <p>
                    PublikNet merupakan platform yang dikembangkan oleh
                    PT Publik Teknologi Solusi untuk mendukung pengelolaan
                    layanan teknologi informasi dan komunikasi secara
                    terintegrasi.
                </p>

                <p class="mb-0">
                    Platform ini dirancang untuk membantu proses administrasi,
                    pengelolaan pelanggan, autentikasi jaringan, billing,
                    pembayaran, notifikasi, ticketing, dan monitoring
                    operasional.
                </p>
            </section>

            <section class="public-section">
                <h2>Visi</h2>

                <p class="mb-0">
                    Menjadi platform operasional yang andal, aman, dan mudah
                    digunakan bagi perusahaan penyedia layanan teknologi
                    informasi di Indonesia.
                </p>
            </section>

            <section class="public-section">
                <h2>Misi</h2>

                <ul>
                    <li>Menyederhanakan proses operasional dan administrasi.</li>
                    <li>Meningkatkan akurasi billing dan pengelolaan layanan.</li>
                    <li>Mendukung otomasi autentikasi, notifikasi, dan pembayaran.</li>
                    <li>Menyediakan sistem yang fleksibel untuk berbagai model layanan.</li>
                    <li>Membantu tenant mengambil keputusan berbasis data.</li>
                </ul>
            </section>

            <section class="public-section">
                <h2>Fokus Platform</h2>

                <div class="row g-3 mt-1">

                    <div class="col-md-6">
                        <div class="p-3 border rounded-4 h-100">
                            <div class="fw-bold mb-2">
                                <i class="bi bi-people text-primary me-1"></i>
                                Customer Management
                            </div>

                            <p class="mb-0">
                                Pengelolaan pelanggan, layanan, akun,
                                paket, dan status operasional.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 border rounded-4 h-100">
                            <div class="fw-bold mb-2">
                                <i class="bi bi-receipt text-primary me-1"></i>
                                Billing & Payment
                            </div>

                            <p class="mb-0">
                                Invoice, transaksi, payment gateway,
                                serta otomasi suspend dan aktivasi.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 border rounded-4 h-100">
                            <div class="fw-bold mb-2">
                                <i class="bi bi-router text-primary me-1"></i>
                                Network Operations
                            </div>

                            <p class="mb-0">
                                Integrasi router, NAS, RADIUS,
                                monitoring sesi, dan konektivitas VPN.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 border rounded-4 h-100">
                            <div class="fw-bold mb-2">
                                <i class="bi bi-headset text-primary me-1"></i>
                                Support & Ticketing
                            </div>

                            <p class="mb-0">
                                Pengelolaan tiket, penugasan teknisi,
                                komunikasi, dan histori penanganan.
                            </p>
                        </div>
                    </div>

                </div>
            </section>

            <section class="public-section">
                <h2>Informasi Perusahaan</h2>

                <div class="row g-3">

                    <div class="col-md-6">
                        <div class="text-muted small mb-1">Nama Perusahaan</div>
                        <div class="fw-bold">PT Publik Teknologi Solusi</div>
                    </div>

                    <div class="col-md-6">
                        <div class="text-muted small mb-1">Brand</div>
                        <div class="fw-bold">PublikNet</div>
                    </div>

                    <div class="col-md-6">
                        <div class="text-muted small mb-1">Bidang</div>
                        <div class="fw-bold">Teknologi Informasi dan Komunikasi</div>
                    </div>

                    <div class="col-md-6">
                        <div class="text-muted small mb-1">Lokasi</div>
                        <div class="fw-bold">Bandung, Jawa Barat</div>
                    </div>

                </div>
            </section>

        </div>

    </article>

    @include('public-pages._sidebar')

</div>

@endsection
