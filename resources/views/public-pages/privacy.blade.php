@extends('layouts.public')

@section('title', 'Kebijakan Privasi - PublikNet')

@section(
    'meta_description',
    'Kebijakan privasi PublikNet mengenai pengumpulan, penggunaan, penyimpanan, dan perlindungan data.'
)

@section('content')

<section class="public-hero">

    <div class="public-hero-content">

        <div class="public-hero-badge">
            <i class="bi bi-shield-check"></i>
            Legal & Privacy
        </div>

        <h1>Kebijakan Privasi</h1>

        <p>
            Penjelasan mengenai bagaimana PublikNet mengumpulkan,
            menggunakan, menyimpan, dan melindungi informasi pengguna.
        </p>

    </div>

</section>

<div class="public-content-grid">

    <article class="public-card">

        <div class="public-card-body">

            <section class="public-section">
                <h2>1. Pendahuluan</h2>

                <p>
                    Kebijakan Privasi ini menjelaskan pemrosesan data
                    pada platform PublikNet yang dikelola oleh
                    PT Publik Teknologi Solusi. Dengan menggunakan
                    layanan ini, pengguna dianggap telah membaca dan
                    memahami kebijakan ini.
                </p>
            </section>

            <section class="public-section">
                <h2>2. Informasi yang Kami Kumpulkan</h2>

                <p>Informasi yang dapat diproses meliputi:</p>

                <ul>
                    <li>Nama, alamat email, nomor telepon, dan informasi akun.</li>
                    <li>Informasi perusahaan atau tenant.</li>
                    <li>Data pelanggan yang dimasukkan oleh tenant.</li>
                    <li>Data layanan, paket, invoice, pembayaran, dan transaksi.</li>
                    <li>Alamat IP, perangkat, browser, waktu akses, dan log aktivitas.</li>
                    <li>Informasi teknis jaringan seperti NAS, router, sesi RADIUS, dan status layanan.</li>
                </ul>
            </section>

            <section class="public-section">
                <h2>3. Tujuan Penggunaan Data</h2>

                <p>Data digunakan untuk:</p>

                <ul>
                    <li>Menyediakan fitur administrasi, billing, dan operasional.</li>
                    <li>Memproses autentikasi serta otorisasi pengguna layanan.</li>
                    <li>Membuat invoice dan memproses pembayaran.</li>
                    <li>Mengirim notifikasi melalui email atau WhatsApp.</li>
                    <li>Menjaga keamanan, mencegah penyalahgunaan, dan melakukan audit.</li>
                    <li>Meningkatkan kualitas, stabilitas, dan kinerja platform.</li>
                </ul>
            </section>

            <section class="public-section">
                <h2>4. Integrasi Pihak Ketiga</h2>

                <p>
                    PublikNet dapat terhubung dengan payment gateway,
                    WhatsApp gateway, layanan jaringan, penyedia cloud,
                    serta sistem pihak ketiga lainnya. Informasi tertentu
                    dapat diteruskan kepada penyedia tersebut sebatas
                    yang diperlukan untuk menjalankan fitur yang dipilih.
                </p>
            </section>

            <section class="public-section">
                <h2>5. Tanggung Jawab Tenant</h2>

                <p>
                    Tenant bertanggung jawab atas legalitas, keakuratan,
                    dan dasar pemrosesan data pelanggan yang dimasukkan
                    ke dalam platform. Tenant wajib memastikan bahwa
                    pelanggan telah memperoleh informasi yang memadai
                    mengenai pemrosesan datanya.
                </p>
            </section>

            <section class="public-section">
                <h2>6. Penyimpanan dan Keamanan</h2>

                <p>
                    Kami menerapkan pengamanan administratif dan teknis
                    yang wajar, termasuk kontrol akses, autentikasi,
                    pencatatan aktivitas, dan pembatasan hak pengguna.
                    Tidak ada sistem elektronik yang dapat dijamin
                    sepenuhnya bebas dari risiko keamanan.
                </p>
            </section>

            <section class="public-section">
                <h2>7. Retensi dan Penghapusan Data</h2>

                <p>
                    Data disimpan selama masih diperlukan untuk penyediaan
                    layanan, pemenuhan kewajiban hukum, penyelesaian
                    sengketa, audit, dan keamanan. Permintaan koreksi atau
                    penghapusan dapat diajukan melalui halaman support.
                </p>
            </section>

            <section class="public-section">
                <h2>8. Hak Pengguna</h2>

                <p>
                    Sesuai ketentuan yang berlaku, pengguna dapat meminta
                    akses, koreksi, pembatasan, atau penghapusan data
                    tertentu. Permintaan akan diverifikasi sebelum diproses.
                </p>
            </section>

            <section class="public-section">
                <h2>9. Perubahan Kebijakan</h2>

                <p>
                    Kebijakan ini dapat diperbarui untuk menyesuaikan
                    perubahan layanan, teknologi, atau ketentuan hukum.
                    Versi terbaru akan ditampilkan pada halaman ini.
                </p>
            </section>

            <section class="public-section">
                <h2>10. Kontak</h2>

                <p class="mb-0">
                    Pertanyaan terkait privasi dapat disampaikan melalui
                    halaman <a href="{{ url('/support') }}">Kontak Support</a>.
                </p>
            </section>

            <div class="public-note">
                <i class="bi bi-info-circle-fill"></i>
                <div>
                    Terakhir diperbarui: {{ date('d F Y') }}.
                    Sesuaikan tanggal ini ketika terdapat perubahan kebijakan.
                </div>
            </div>

        </div>

    </article>

    @include('public-pages._sidebar')

</div>

@endsection
