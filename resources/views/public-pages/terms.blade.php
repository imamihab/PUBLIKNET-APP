@extends('layouts.public')

@section('title', 'Ketentuan Layanan - PublikNet')

@section(
    'meta_description',
    'Ketentuan penggunaan platform dan layanan PublikNet.'
)

@section('content')

<section class="public-hero">

    <div class="public-hero-content">

        <div class="public-hero-badge">
            <i class="bi bi-file-earmark-text"></i>
            Terms of Service
        </div>

        <h1>Ketentuan Layanan</h1>

        <p>
            Ketentuan yang mengatur penggunaan platform,
            subscription, pembayaran, dan tanggung jawab pengguna.
        </p>

    </div>

</section>

<div class="public-content-grid">

    <article class="public-card">

        <div class="public-card-body">

            <section class="public-section">
                <h2>1. Penerimaan Ketentuan</h2>

                <p>
                    Dengan mendaftar, mengakses, atau menggunakan PublikNet,
                    pengguna menyetujui Ketentuan Layanan ini. Pengguna yang
                    bertindak atas nama perusahaan menyatakan memiliki
                    kewenangan untuk mewakili perusahaan tersebut.
                </p>
            </section>

            <section class="public-section">
                <h2>2. Ruang Lingkup Layanan</h2>

                <p>
                    PublikNet menyediakan fitur pengelolaan tenant, pengguna,
                    pelanggan, layanan, billing, invoice, payment gateway,
                    notifikasi, autentikasi jaringan, dan fungsi operasional
                    lain sesuai paket subscription.
                </p>
            </section>

            <section class="public-section">
                <h2>3. Akun dan Keamanan</h2>

                <ul>
                    <li>Pengguna wajib memberikan informasi yang benar dan terkini.</li>
                    <li>Kredensial akun tidak boleh dibagikan kepada pihak yang tidak berwenang.</li>
                    <li>Aktivitas menggunakan akun dianggap sebagai aktivitas pemilik akun.</li>
                    <li>Insiden keamanan harus segera dilaporkan kepada support.</li>
                </ul>
            </section>

            <section class="public-section">
                <h2>4. Subscription dan Pembayaran</h2>

                <p>
                    Akses fitur mengikuti paket subscription yang dipilih.
                    Subscription dapat berada pada status pending, trial,
                    active, overdue, suspended, expired, atau cancelled.
                    Aktivasi dan perpanjangan dapat bergantung pada
                    keberhasilan pembayaran invoice.
                </p>
            </section>

            <section class="public-section">
                <h2>5. Penangguhan dan Penghentian</h2>

                <p>
                    Layanan dapat dibatasi, ditangguhkan, atau dihentikan
                    apabila terdapat keterlambatan pembayaran, pelanggaran
                    ketentuan, aktivitas berbahaya, penyalahgunaan sistem,
                    atau permintaan yang sah dari pihak berwenang.
                </p>
            </section>

            <section class="public-section">
                <h2>6. Penggunaan yang Dilarang</h2>

                <ul>
                    <li>Mengakses sistem tanpa kewenangan.</li>
                    <li>Mengganggu keamanan, stabilitas, atau ketersediaan platform.</li>
                    <li>Menggunakan layanan untuk penipuan atau aktivitas melanggar hukum.</li>
                    <li>Mengunggah malware, script berbahaya, atau konten yang merugikan.</li>
                    <li>Menyalahgunakan data pelanggan atau informasi pihak lain.</li>
                </ul>
            </section>

            <section class="public-section">
                <h2>7. Tanggung Jawab Tenant</h2>

                <p>
                    Tenant bertanggung jawab atas konfigurasi layanan,
                    data pelanggan, penetapan paket, penagihan, komunikasi
                    kepada pelanggan, serta penggunaan integrasi pihak ketiga
                    yang diaktifkan melalui akun tenant.
                </p>
            </section>

            <section class="public-section">
                <h2>8. Ketersediaan dan Pemeliharaan</h2>

                <p>
                    Kami berupaya menjaga ketersediaan layanan, tetapi
                    pemeliharaan, kegagalan jaringan, gangguan pihak ketiga,
                    keadaan kahar, atau insiden keamanan dapat menyebabkan
                    layanan tidak tersedia sementara.
                </p>
            </section>

            <section class="public-section">
                <h2>9. Batas Tanggung Jawab</h2>

                <p>
                    Sepanjang diizinkan oleh hukum, PublikNet tidak
                    bertanggung jawab atas kerugian tidak langsung,
                    kehilangan keuntungan, kehilangan data akibat kelalaian
                    pengguna, kesalahan konfigurasi tenant, atau gangguan
                    layanan pihak ketiga.
                </p>
            </section>

            <section class="public-section">
                <h2>10. Perubahan Ketentuan</h2>

                <p>
                    Ketentuan ini dapat diperbarui sewaktu-waktu.
                    Penggunaan layanan setelah perubahan berlaku dianggap
                    sebagai penerimaan terhadap versi terbaru.
                </p>
            </section>

            <section class="public-section">
                <h2>11. Kontak</h2>

                <p class="mb-0">
                    Pertanyaan mengenai ketentuan layanan dapat disampaikan
                    melalui halaman <a href="{{ url('/support') }}">Kontak Support</a>.
                </p>
            </section>

            <div class="public-note">
                <i class="bi bi-info-circle-fill"></i>
                <div>
                    Terakhir diperbarui: {{ date('d F Y') }}.
                </div>
            </div>

        </div>

    </article>

    @include('public-pages._sidebar')

</div>

@endsection
