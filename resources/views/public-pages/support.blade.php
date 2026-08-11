@extends('layouts.public')

@section('title', 'Kontak Support - PublikNet')

@section(
    'meta_description',
    'Hubungi support PublikNet untuk bantuan teknis, billing, dan akun.'
)

@section('content')

<section class="public-hero">

    <div class="public-hero-content">

        <div class="public-hero-badge">
            <i class="bi bi-headset"></i>
            Help & Support
        </div>

        <h1>Kontak Support</h1>

        <p>
            Hubungi tim support untuk bantuan terkait akun,
            subscription, billing, pembayaran, dan kendala teknis.
        </p>

    </div>

</section>

<div class="public-content-grid">

    <article class="public-card">

        <div class="public-card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <div class="fw-bold mb-1">
                        Permintaan belum dapat dikirim.
                    </div>

                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="public-section">
                <h2>Saluran Bantuan</h2>

                <div class="row g-3">

                    <div class="col-md-6">
                        <div class="p-3 border rounded-4 h-100">
                            <div class="d-flex gap-3">

                                <div
                                    class="d-flex align-items-center justify-content-center rounded-3 bg-primary-subtle text-primary"
                                    style="width: 44px; height: 44px; flex: 0 0 auto;"
                                >
                                    <i class="bi bi-envelope"></i>
                                </div>

                                <div>
                                    <div class="fw-bold mb-1">Email Support</div>
                                    <div class="text-muted small">
                                        support@publiknet.id
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 border rounded-4 h-100">
                            <div class="d-flex gap-3">

                                <div
                                    class="d-flex align-items-center justify-content-center rounded-3 bg-success-subtle text-success"
                                    style="width: 44px; height: 44px; flex: 0 0 auto;"
                                >
                                    <i class="bi bi-whatsapp"></i>
                                </div>

                                <div>
                                    <div class="fw-bold mb-1">WhatsApp</div>
                                    <div class="text-muted small">
                                        <a
                                            href="https://wa.me/62881080311112"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                        >
                                            +62881-0803-11112
                                        </a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 border rounded-4 h-100">
                            <div class="d-flex gap-3">

                                <div
                                    class="d-flex align-items-center justify-content-center rounded-3 bg-warning-subtle text-warning-emphasis"
                                    style="width: 44px; height: 44px; flex: 0 0 auto;"
                                >
                                    <i class="bi bi-clock"></i>
                                </div>

                                <div>
                                    <div class="fw-bold mb-1">Jam Operasional</div>
                                    <div class="text-muted small">
                                        Senin–Jumat, 08.00–17.00 WIB
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 border rounded-4 h-100">
                            <div class="d-flex gap-3">

                                <div
                                    class="d-flex align-items-center justify-content-center rounded-3 bg-info-subtle text-info-emphasis"
                                    style="width: 44px; height: 44px; flex: 0 0 auto;"
                                >
                                    <i class="bi bi-geo-alt"></i>
                                </div>

                                <div>
                                    <div class="fw-bold mb-1">Lokasi</div>
                                    <div class="text-muted small">
                                        Bandung, Jawa Barat
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </section>

            <section class="public-section">
                <h2>Kirim Permintaan Bantuan</h2>

                <form
                    method="POST"
                    action="{{ url('/support') }}"
                >
                    @csrf

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">
                                Nama
                            </label>

                            <input
                                type="text"
                                name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name') }}"
                                required
                            >

                            @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">
                                Email
                            </label>

                            <input
                                type="email"
                                name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                required
                            >

                            @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">
                                Nomor Telepon
                            </label>

                            <input
                                type="text"
                                name="phone"
                                class="form-control @error('phone') is-invalid @enderror"
                                value="{{ old('phone') }}"
                            >

                            @error('phone')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">
                                Kategori
                            </label>

                            <select
                                name="category"
                                class="form-select @error('category') is-invalid @enderror"
                                required
                            >
                                <option value="">Pilih kategori</option>

                                @foreach([
                                    'Akun',
                                    'Subscription',
                                    'Billing',
                                    'Payment Gateway',
                                    'Teknis',
                                    'Lainnya',
                                ] as $category)
                                    <option
                                        value="{{ $category }}"
                                        @selected(old('category') === $category)
                                    >
                                        {{ $category }}
                                    </option>
                                @endforeach
                            </select>

                            @error('category')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold small">
                                Subjek
                            </label>

                            <input
                                type="text"
                                name="subject"
                                class="form-control @error('subject') is-invalid @enderror"
                                value="{{ old('subject') }}"
                                required
                            >

                            @error('subject')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold small">
                                Pesan
                            </label>

                            <textarea
                                name="message"
                                rows="6"
                                class="form-control @error('message') is-invalid @enderror"
                                required
                            >{{ old('message') }}</textarea>

                            @error('message')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <button
                                type="submit"
                                class="btn btn-primary px-4"
                            >
                                <i class="bi bi-send me-1"></i>
                                Kirim Permintaan
                            </button>
                        </div>

                    </div>
                </form>
            </section>

            <div class="public-note">
                <i class="bi bi-info-circle-fill"></i>
                <div>
                    Jangan mengirim password, secret key, token API,
                    atau informasi sensitif lainnya melalui form support.
                </div>
            </div>

        </div>

    </article>

    @include('public-pages._sidebar')

</div>

@endsection
