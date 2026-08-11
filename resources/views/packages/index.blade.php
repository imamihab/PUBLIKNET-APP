@extends('layouts.app')

@section('title', 'Service Profiles')

@section('content')

<div class="container-fluid package-page">

    {{-- HEADER --}}

    <section class="package-page-hero">

        <div class="package-page-hero-content">

            <div>

                <div class="package-page-badge">
                    <i class="bi bi-box-seam"></i>
                    Service Management
                </div>

                <h1 class="package-page-title">
                    Service Profiles
                </h1>

                <p class="package-page-subtitle">
                    Kelola paket layanan, bandwidth, harga, profil MikroTik,
                    dan status layanan pelanggan.
                </p>

            </div>

            <div class="package-page-hero-stats">

                <div class="package-page-hero-stat">

                    <div class="package-page-hero-stat-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>

                    <div>
                        <span>Total Packages</span>
                        <strong>{{ $packages->count() }}</strong>
                    </div>

                </div>

                <div class="package-page-hero-stat">

                    <div class="package-page-hero-stat-icon">
                        <i class="bi bi-wifi"></i>
                    </div>

                    <div>
                        <span>Active Profiles</span>
                        <strong>
                            {{ $packages->where('status', 'ACTIVE')->count() }}
                        </strong>
                    </div>

                </div>

                <div class="package-page-hero-stat">

                    <div class="package-page-hero-stat-icon">
                        <i class="bi bi-cash-stack"></i>
                    </div>

                    <div>
                        <span>Avg Price</span>
                        <strong>
                            Rp {{ number_format($packages->avg('price') ?? 0) }}
                        </strong>
                    </div>

                </div>

                <div class="package-page-hero-stat">

                    <div class="package-page-hero-stat-icon">
                        <i class="bi bi-lightning-charge"></i>
                    </div>

                    <div>
                        <span>Highest Speed</span>
                        <strong>
                            {{ $packages->max('download_rate') ?? 0 }} Kbps
                        </strong>
                    </div>

                </div>

            </div>

        </div>

        <div class="package-header-actions">

            <div class="package-search-wrap">
                <i class="bi bi-search"></i>

                <input
                    type="text"
                    class="form-control search-box"
                    id="packageSearch"
                    placeholder="Search package..."
                >
            </div>

            <button
                type="button"
                class="package-page-create-btn"
                data-bs-toggle="modal"
                data-bs-target="#createPackageModal"
            >

                <i class="bi bi-plus-lg"></i>

                New Package

            </button>

        </div>

    </section>

    {{-- ALERT --}}

    @if ($errors->any())

        <div class="alert alert-danger">

            <ul class="mb-0">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif

    @if(session('error'))

        <div class="alert alert-danger">
            {{ session('error') }}
        </div>

    @endif

    {{-- PACKAGE GRID --}}

    <div class="row g-4" id="packageGrid">

        @forelse($packages as $package)

            <div
                class="col-xxl-3 col-xl-4 col-lg-6 package-item"
                data-package-name="{{
                    strtolower(
                        $package->name
                        . ' '
                        . $package->package_code
                    )
                }}"
            >

                <div class="package-card h-100">

                    <div
                        class="d-flex justify-content-between align-items-start mb-4"
                    >

                        <div>

                            <h5 class="fw-bold text-dark mb-1">
                                {{ $package->name }}
                            </h5>

                            <small class="text-muted">
                                {{ $package->package_code }}
                            </small>

                        </div>

                        @if($package->status === 'ACTIVE')

                            <span class="status-active">
                                ACTIVE
                            </span>

                        @else

                            <span class="status-inactive">
                                INACTIVE
                            </span>

                        @endif

                    </div>

                    <div class="speed-wrapper mb-3">

                        <div class="speed-box">

                            <div class="speed-icon">
                                <i class="bi bi-arrow-down"></i>
                            </div>

                            <div>

                                <small class="text-muted">
                                    Download
                                </small>

                                <h6 class="fw-bold mb-0">

                                    {{ $package->download_rate }}
                                    Kbps

                                </h6>

                            </div>

                        </div>

                        <div class="speed-box">

                            <div class="speed-icon">
                                <i class="bi bi-arrow-up"></i>
                            </div>

                            <div>

                                <small class="text-muted">
                                    Upload
                                </small>

                                <h6 class="fw-bold mb-0">

                                    {{ $package->upload_rate }}
                                    Kbps

                                </h6>

                            </div>

                        </div>

                    </div>

                    <div class="package-price-block">

                        <small class="text-muted">
                            Monthly Price
                        </small>

                        <h3 class="fw-bold text-dark mb-0">

                            Rp
                            {{ number_format($package->price) }}

                        </h3>

                    </div>

                    <div class="package-profile-block">

                        <div class="profile-badge">
                            {{ $package->group_name }}
                        </div>

                        <small class="text-muted d-block mt-2">
                            {{ $package->mikrotik_profile }}
                        </small>

                    </div>

                    <div
                        class="d-flex justify-content-between align-items-center"
                    >

                        <div>

                            <small class="text-muted">
                                Priority
                            </small>

                            <div class="priority-badge">
                                {{ $package->priority }}
                            </div>

                        </div>

                        <div class="d-flex gap-2">

                            <button
                                type="button"
                                class="btn-action btn-edit"
                                data-bs-toggle="modal"
                                data-bs-target="#editPackage{{ $package->id }}"
                                title="Edit package"
                            >

                                <i class="bi bi-pencil-square"></i>

                            </button>

                            <form
                                action="{{ url('/packages/' . $package->id) }}"
                                method="POST"
                                onsubmit="return confirm('Delete this package?')"
                            >

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn-action btn-delete"
                                    title="Delete package"
                                >

                                    <i class="bi bi-trash3"></i>

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">

                <div class="content-card">

                    <div class="content-card-body text-center py-5">

                        <i
                            class="bi bi-box-seam text-muted"
                            style="font-size: 48px;"
                        ></i>

                        <h5 class="mt-3 mb-1">
                            No package available
                        </h5>

                        <p class="text-muted mb-0">
                            Create the first package for this tenant.
                        </p>

                    </div>

                </div>

            </div>

        @endforelse

    </div>

</div>

{{-- CREATE PACKAGE MODAL --}}
{{-- Modal create hanya satu dan berada di luar foreach --}}

<div
    class="modal fade"
    id="createPackageModal"
    tabindex="-1"
    aria-labelledby="createPackageModalLabel"
    aria-hidden="true"
>

    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">

        <div class="modal-content border-0 shadow-lg package-modal-content">

            <form
                method="POST"
                action="{{ url('/packages') }}"
            >

                @csrf

                <div class="modal-header package-modal-header">

                    <div>
                        <h5
                            class="modal-title fw-bold mb-1"
                            id="createPackageModalLabel"
                        >
                            Create Service Package
                        </h5>

                        <div class="package-modal-subtitle">
                            Tambahkan paket layanan baru lengkap dengan bandwidth,
                            harga, dan profile autentikasi.
                        </div>
                    </div>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"
                    ></button>

                </div>

                <div class="modal-body package-modal-body">

                    <div class="package-modal-intro">

                        <div class="package-modal-intro-icon">
                            <i class="bi bi-box-seam"></i>
                        </div>

                        <div>
                            <h6 class="mb-1 fw-bold">
                                New Service Package
                            </h6>

                            <p class="mb-0">
                                Isi data paket dengan jelas agar mudah digunakan
                                saat provisioning layanan pelanggan.
                            </p>
                        </div>

                    </div>

                    <div class="package-form-section">

                        <div class="package-form-section-header">
                            <h6 class="package-form-section-title">
                                Basic Information
                            </h6>
                            <span class="package-form-section-note">
                                Identitas paket layanan
                            </span>
                        </div>

                        <div class="row g-4">

                            <div class="col-md-6">

                                <label
                                    for="create_package_code"
                                    class="form-label"
                                >
                                    Package Code
                                </label>

                                <input
                                    type="text"
                                    name="package_code"
                                    id="create_package_code"
                                    value="{{ old('package_code') }}"
                                    class="form-control input-custom"
                                    placeholder="Contoh: PKG-10MB"
                                    required
                                >

                                <small class="package-field-hint">
                                    Kode unik untuk identifikasi paket.
                                </small>

                            </div>

                            <div class="col-md-6">

                                <label
                                    for="create_package_name"
                                    class="form-label"
                                >
                                    Package Name
                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    id="create_package_name"
                                    value="{{ old('name') }}"
                                    class="form-control input-custom"
                                    placeholder="Contoh: PublikNet 10 Mbps"
                                    required
                                >

                                <small class="package-field-hint">
                                    Nama yang akan tampil di billing dan member.
                                </small>

                            </div>

                        </div>

                    </div>

                    <div class="package-form-section">

                        <div class="package-form-section-header">
                            <h6 class="package-form-section-title">
                                Speed & Pricing
                            </h6>
                            <span class="package-form-section-note">
                                Bandwidth dan biaya layanan
                            </span>
                        </div>

                        <div class="row g-4">

                            <div class="col-md-6">

                                <label
                                    for="create_upload_rate"
                                    class="form-label"
                                >
                                    Upload Rate
                                </label>

                                <div class="package-input-group">
                                    <input
                                        type="number"
                                        name="upload_rate"
                                        id="create_upload_rate"
                                        value="{{ old('upload_rate') }}"
                                        class="form-control input-custom"
                                        min="0"
                                        placeholder="0"
                                        required
                                    >
                                    <span>Kbps</span>
                                </div>

                            </div>

                            <div class="col-md-6">

                                <label
                                    for="create_download_rate"
                                    class="form-label"
                                >
                                    Download Rate
                                </label>

                                <div class="package-input-group">
                                    <input
                                        type="number"
                                        name="download_rate"
                                        id="create_download_rate"
                                        value="{{ old('download_rate') }}"
                                        class="form-control input-custom"
                                        min="0"
                                        placeholder="0"
                                        required
                                    >
                                    <span>Kbps</span>
                                </div>

                            </div>

                            <div class="col-md-6">

                                <label
                                    for="create_price"
                                    class="form-label"
                                >
                                    Price
                                </label>

                                <div class="package-input-group">
                                    <span>Rp</span>
                                    <input
                                        type="number"
                                        name="price"
                                        id="create_price"
                                        value="{{ old('price') }}"
                                        class="form-control input-custom"
                                        min="0"
                                        placeholder="0"
                                        required
                                    >
                                </div>

                            </div>

                            <div class="col-md-6">

                                <label
                                    for="create_tax"
                                    class="form-label"
                                >
                                    Tax
                                </label>

                                <div class="package-input-group">
                                    <input
                                        type="number"
                                        name="tax"
                                        id="create_tax"
                                        value="{{ old('tax', 0) }}"
                                        class="form-control input-custom"
                                        min="0"
                                        placeholder="0"
                                    >
                                    <span>% / nominal</span>
                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="package-form-section">

                        <div class="package-form-section-header">
                            <h6 class="package-form-section-title">
                                Authentication & Status
                            </h6>
                            <span class="package-form-section-note">
                                Radius, MikroTik, dan prioritas paket
                            </span>
                        </div>

                        <div class="row g-4">

                            <div class="col-md-6">

                                <label
                                    for="create_group_name"
                                    class="form-label"
                                >
                                    Radius Group
                                </label>

                                <input
                                    type="text"
                                    name="group_name"
                                    id="create_group_name"
                                    value="{{ old('group_name') }}"
                                    class="form-control input-custom"
                                    placeholder="Contoh: PUBLIKNET-10M"
                                    required
                                >

                            </div>

                            <div class="col-md-6">

                                <label
                                    for="create_mikrotik_profile"
                                    class="form-label"
                                >
                                    MikroTik Profile
                                </label>

                                <input
                                    type="text"
                                    name="mikrotik_profile"
                                    id="create_mikrotik_profile"
                                    value="{{ old('mikrotik_profile') }}"
                                    class="form-control input-custom"
                                    placeholder="Contoh: profile-10m"
                                    required
                                >

                            </div>

                            <div class="col-md-6">

                                <label
                                    for="create_priority"
                                    class="form-label"
                                >
                                    Priority
                                </label>

                                <select
                                    name="priority"
                                    id="create_priority"
                                    class="form-select input-custom"
                                >

                                    @for($i = 1; $i <= 8; $i++)

                                        <option
                                            value="{{ $i }}"
                                            @selected(
                                                old('priority', 1) == $i
                                            )
                                        >
                                            {{ $i }}
                                        </option>

                                    @endfor

                                </select>

                            </div>

                            <div class="col-md-6">

                                <label
                                    for="create_status"
                                    class="form-label"
                                >
                                    Status
                                </label>

                                <select
                                    name="status"
                                    id="create_status"
                                    class="form-select input-custom"
                                >

                                    <option
                                        value="ACTIVE"
                                        @selected(
                                            old('status', 'ACTIVE')
                                            === 'ACTIVE'
                                        )
                                    >
                                        ACTIVE
                                    </option>

                                    <option
                                        value="INACTIVE"
                                        @selected(
                                            old('status')
                                            === 'INACTIVE'
                                        )
                                    >
                                        INACTIVE
                                    </option>

                                </select>

                            </div>

                        </div>

                    </div>

                    <div class="package-form-section mb-0">

                        <div class="package-form-section-header">
                            <h6 class="package-form-section-title">
                                Description
                            </h6>
                            <span class="package-form-section-note">
                                Catatan tambahan untuk paket ini
                            </span>
                        </div>

                        <div class="row g-4">

                            <div class="col-12">

                                <label
                                    for="create_description"
                                    class="form-label"
                                >
                                    Description
                                </label>

                                <textarea
                                    name="description"
                                    id="create_description"
                                    class="form-control input-custom"
                                    rows="4"
                                    placeholder="Tambahkan deskripsi singkat paket layanan..."
                                >{{ old('description') }}</textarea>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="modal-footer package-modal-footer">

                    <button
                        type="button"
                        class="btn package-btn-secondary"
                        data-bs-dismiss="modal"
                    >
                        Cancel
                    </button>

                    <button
                        type="submit"
                        class="btn package-btn-primary"
                    >
                        <i class="bi bi-check-circle me-1"></i>
                        Create Package
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

{{-- EDIT PACKAGE MODALS --}}

@foreach($packages as $package)

    <div
        class="modal fade"
        id="editPackage{{ $package->id }}"
        tabindex="-1"
        aria-labelledby="editPackageLabel{{ $package->id }}"
        aria-hidden="true"
    >

        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">

            <div class="modal-content border-0 shadow-lg package-modal-content">

                <form
                    method="POST"
                    action="{{ url('/packages/' . $package->id) }}"
                >

                    @csrf
                    @method('PUT')

                    <div class="modal-header package-modal-header">

                        <div>
                            <h5
                                class="modal-title fw-bold mb-1"
                                id="editPackageLabel{{ $package->id }}"
                            >
                                Edit Service Package
                            </h5>

                            <div class="package-modal-subtitle">
                                Perbarui konfigurasi paket {{ $package->name }}
                                tanpa mengubah alur fungsi yang sudah berjalan.
                            </div>
                        </div>

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"
                        ></button>

                    </div>

                    <div class="modal-body package-modal-body">

                        <div class="package-modal-intro">

                            <div class="package-modal-intro-icon warning">
                                <i class="bi bi-pencil-square"></i>
                            </div>

                            <div>
                                <h6 class="mb-1 fw-bold">
                                    Editing: {{ $package->name }}
                                </h6>

                                <p class="mb-0">
                                    Pastikan data bandwidth, harga, dan profile radius tetap sesuai kebutuhan layanan aktif.
                                </p>
                            </div>

                        </div>

                        <div class="package-form-section">

                            <div class="package-form-section-header">
                                <h6 class="package-form-section-title">
                                    Basic Information
                                </h6>
                                <span class="package-form-section-note">
                                    Identitas utama paket
                                </span>
                            </div>

                            <div class="row g-4">

                                <div class="col-md-6">

                                    <label class="form-label">
                                        Package Code
                                    </label>

                                    <input
                                        type="text"
                                        name="package_code"
                                        class="form-control input-custom"
                                        value="{{ $package->package_code }}"
                                        required
                                    >

                                </div>

                                <div class="col-md-6">

                                    <label class="form-label">
                                        Package Name
                                    </label>

                                    <input
                                        type="text"
                                        name="name"
                                        class="form-control input-custom"
                                        value="{{ $package->name }}"
                                        required
                                    >

                                </div>

                            </div>

                        </div>

                        <div class="package-form-section">

                            <div class="package-form-section-header">
                                <h6 class="package-form-section-title">
                                    Speed & Pricing
                                </h6>
                                <span class="package-form-section-note">
                                    Nilai bandwidth dan biaya langganan
                                </span>
                            </div>

                            <div class="row g-4">

                                <div class="col-md-6">

                                    <label class="form-label">
                                        Upload Rate
                                    </label>

                                    <div class="package-input-group">
                                        <input
                                            type="number"
                                            name="upload_rate"
                                            class="form-control input-custom"
                                            value="{{ $package->upload_rate }}"
                                            min="0"
                                            required
                                        >
                                        <span>Kbps</span>
                                    </div>

                                </div>

                                <div class="col-md-6">

                                    <label class="form-label">
                                        Download Rate
                                    </label>

                                    <div class="package-input-group">
                                        <input
                                            type="number"
                                            name="download_rate"
                                            class="form-control input-custom"
                                            value="{{ $package->download_rate }}"
                                            min="0"
                                            required
                                        >
                                        <span>Kbps</span>
                                    </div>

                                </div>

                                <div class="col-md-6">

                                    <label class="form-label">
                                        Price
                                    </label>

                                    <div class="package-input-group">
                                        <span>Rp</span>
                                        <input
                                            type="number"
                                            name="price"
                                            class="form-control input-custom"
                                            value="{{ $package->price }}"
                                            min="0"
                                            required
                                        >
                                    </div>

                                </div>

                                <div class="col-md-6">

                                    <label class="form-label">
                                        Tax
                                    </label>

                                    <div class="package-input-group">
                                        <input
                                            type="number"
                                            name="tax"
                                            class="form-control input-custom"
                                            value="{{ $package->tax ?? 0 }}"
                                            min="0"
                                        >
                                        <span>% / nominal</span>
                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="package-form-section">

                            <div class="package-form-section-header">
                                <h6 class="package-form-section-title">
                                    Authentication & Status
                                </h6>
                                <span class="package-form-section-note">
                                    Radius group, profile, prioritas, dan status paket
                                </span>
                            </div>

                            <div class="row g-4">

                                <div class="col-md-6">

                                    <label class="form-label">
                                        Radius Group
                                    </label>

                                    <input
                                        type="text"
                                        name="group_name"
                                        class="form-control input-custom"
                                        value="{{ $package->group_name }}"
                                        required
                                    >

                                </div>

                                <div class="col-md-6">

                                    <label class="form-label">
                                        MikroTik Profile
                                    </label>

                                    <input
                                        type="text"
                                        name="mikrotik_profile"
                                        class="form-control input-custom"
                                        value="{{ $package->mikrotik_profile }}"
                                        required
                                    >

                                </div>

                                <div class="col-md-6">

                                    <label class="form-label">
                                        Priority
                                    </label>

                                    <select
                                        name="priority"
                                        class="form-select input-custom"
                                    >

                                        @for($i = 1; $i <= 8; $i++)

                                            <option
                                                value="{{ $i }}"
                                                @selected(
                                                    $package->priority == $i
                                                )
                                            >
                                                {{ $i }}
                                            </option>

                                        @endfor

                                    </select>

                                </div>

                                <div class="col-md-6">

                                    <label class="form-label">
                                        Status
                                    </label>

                                    <select
                                        name="status"
                                        class="form-select input-custom"
                                    >

                                        <option
                                            value="ACTIVE"
                                            @selected(
                                                $package->status === 'ACTIVE'
                                            )
                                        >
                                            ACTIVE
                                        </option>

                                        <option
                                            value="INACTIVE"
                                            @selected(
                                                $package->status === 'INACTIVE'
                                            )
                                        >
                                            INACTIVE
                                        </option>

                                    </select>

                                </div>

                            </div>

                        </div>

                        <div class="package-form-section mb-0">

                            <div class="package-form-section-header">
                                <h6 class="package-form-section-title">
                                    Description
                                </h6>
                                <span class="package-form-section-note">
                                    Informasi tambahan paket layanan
                                </span>
                            </div>

                            <div class="row g-4">

                                <div class="col-12">

                                    <label class="form-label">
                                        Description
                                    </label>

                                    <textarea
                                        name="description"
                                        class="form-control input-custom"
                                        rows="4"
                                    >{{ $package->description }}</textarea>

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="modal-footer package-modal-footer">

                        <button
                            type="button"
                            class="btn package-btn-secondary"
                            data-bs-dismiss="modal"
                        >
                            Cancel
                        </button>

                        <button
                            type="submit"
                            class="btn package-btn-primary"
                        >
                            <i class="bi bi-save me-1"></i>
                            Update Package
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endforeach

<style>
    body {
        background: #f4f7fb;
    }

    .package-page {
        padding: 4px 0 28px;
    }

    .package-page-hero {
        position: relative;
        overflow: hidden;
        margin-bottom: 22px;
        padding: 28px;
        border-radius: 22px;
        background:
            linear-gradient(
                135deg,
                #172554 0%,
                #1e3a8a 50%,
                #2563eb 100%
            );
        color: #ffffff;
        box-shadow:
            0 18px 40px rgba(37, 99, 235, .22);
    }

    .package-page-hero::before,
    .package-page-hero::after {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, .08);
        content: "";
    }

    .package-page-hero::before {
        top: -100px;
        right: 170px;
        width: 250px;
        height: 250px;
    }

    .package-page-hero::after {
        right: -70px;
        bottom: -150px;
        width: 330px;
        height: 330px;
    }

    .package-page-hero-content {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .package-page-badge {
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

    .package-page-title {
        margin: 0 0 7px;
        color: #ffffff;
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .package-page-subtitle {
        max-width: 650px;
        margin: 0;
        color: rgba(255, 255, 255, .76);
        font-size: 13px;
        line-height: 1.7;
    }

    .package-page-hero-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(135px, 1fr));
        gap: 9px;
        min-width: 680px;
    }

    .package-page-hero-stat {
        display: flex;
        align-items: center;
        gap: 9px;
        min-height: 78px;
        padding: 12px 13px;
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 15px;
        background: rgba(255, 255, 255, .12);
        backdrop-filter: blur(10px);
    }

    .package-page-hero-stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        min-width: 34px;
        height: 34px;
        border-radius: 10px;
        background: rgba(255, 255, 255, .14);
        color: #ffffff;
        font-size: 14px;
    }

    .package-page-hero-stat span {
        display: block;
        margin-bottom: 3px;
        color: rgba(255, 255, 255, .70);
        font-size: 8px;
        font-weight: 700;
    }

    .package-page-hero-stat strong {
        display: block;
        max-width: 145px;
        overflow: hidden;
        color: #ffffff;
        font-size: 12px;
        font-weight: 800;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .package-header-actions {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 20px;
        padding-top: 18px;
        border-top: 1px solid rgba(255, 255, 255, .13);
    }

    .package-search-wrap {
        position: relative;
        width: 280px;
    }

    .package-search-wrap .bi-search {
        position: absolute;
        top: 50%;
        left: 13px;
        z-index: 2;
        color: #94a3b8;
        transform: translateY(-50%);
    }

    .search-box {
        width: 100%;
        min-height: 42px;
        padding-left: 38px;
        border: 1px solid rgba(255, 255, 255, .28);
        border-radius: 11px;
        background: rgba(255, 255, 255, .96);
        font-size: 13px;
    }

    .search-box:focus {
        border-color: #ffffff;
        box-shadow: 0 0 0 .2rem rgba(255, 255, 255, .14);
    }

    .package-page-create-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 42px;
        padding: 0 16px;
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 11px;
        background: rgba(255, 255, 255, .14);
        color: #ffffff;
        font-size: 11px;
        font-weight: 800;
    }

    .package-page-create-btn:hover {
        border-color: #ffffff;
        background: #ffffff;
        color: #1d4ed8;
    }

    .package-card {
        position: relative;
        overflow: hidden;
        padding: 18px;
        border: 1px solid #e8edf3;
        border-radius: 18px;
        background: #ffffff;
        box-shadow: 0 8px 24px rgba(15, 23, 42, .05);
        transition:
            transform .18s ease,
            border-color .18s ease,
            box-shadow .18s ease;
    }

    .package-card:hover {
        transform: translateY(-3px);
        border-color: #bfdbfe;
        box-shadow: 0 14px 30px rgba(37, 99, 235, .08);
    }

    .package-card h5 {
        color: #0f172a !important;
        font-size: 16px;
        font-weight: 800 !important;
    }

    .status-active,
    .status-inactive {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 9px;
        border-radius: 999px;
        font-size: 10px;
        font-weight: 800;
    }

    .status-active::before,
    .status-inactive::before {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
        content: "";
    }

    .status-active {
        background: #dcfce7;
        color: #15803d;
    }

    .status-inactive {
        background: #fee2e2;
        color: #b91c1c;
    }

    .speed-wrapper {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .speed-box {
        display: flex;
        align-items: center;
        gap: 9px;
        min-width: 0;
        padding: 11px;
        border: 1px solid #e0e7ff;
        border-radius: 13px;
        background: #f8fbff;
    }

    .speed-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        min-width: 34px;
        height: 34px;
        border-radius: 10px;
        background: #2563eb;
        color: #ffffff;
        font-size: 13px;
    }

    .speed-box small {
        font-size: 10px;
    }

    .speed-box h6 {
        overflow: hidden;
        color: #0f172a;
        font-size: 12px;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .package-price-block {
        margin-bottom: 16px;
        padding: 13px 14px;
        border-radius: 13px;
        background: #f8fafc;
    }

    .package-price-block h3 {
        margin-top: 3px;
        color: #15803d !important;
        font-size: 21px;
    }

    .package-profile-block {
        margin-bottom: 16px;
    }

    .profile-badge {
        display: inline-flex;
        align-items: center;
        padding: 6px 10px;
        border-radius: 9px;
        background: #ede9fe;
        color: #6d28d9;
        font-size: 11px;
        font-weight: 700;
    }

    .priority-badge {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 10px;
        background: #fef3c7;
        color: #b45309;
        font-size: 12px;
        font-weight: 800;
    }

    .btn-action {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border: 0;
        border-radius: 10px;
        transition:
            background-color .18s ease,
            color .18s ease;
    }

    .btn-edit {
        background: #eff6ff;
        color: #2563eb;
    }

    .btn-edit:hover {
        background: #2563eb;
        color: #ffffff;
    }

    .btn-delete {
        background: #fef2f2;
        color: #dc2626;
    }

    .btn-delete:hover {
        background: #dc2626;
        color: #ffffff;
    }

    .package-modal-content {
        overflow: hidden;
        border-radius: 24px !important;
        background: #ffffff;
    }

    .package-modal-header {
        padding: 22px 26px;
        border-bottom: 0 !important;
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #ffffff;
    }

    .package-modal-subtitle {
        color: rgba(255, 255, 255, .82);
        font-size: 13px;
        line-height: 1.6;
    }

    .package-modal-header .btn-close {
        filter: brightness(0) invert(1);
        opacity: 1;
    }

    .package-modal-body {
        padding: 24px;
        background: #f8fafc;
    }

    .package-modal-intro {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        margin-bottom: 18px;
        padding: 16px 18px;
        border: 1px solid #dbeafe;
        border-radius: 18px;
        background: linear-gradient(180deg, #eff6ff 0%, #f8fbff 100%);
    }

    .package-modal-intro-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 46px;
        height: 46px;
        min-width: 46px;
        border-radius: 14px;
        background: linear-gradient(135deg, #2563eb, #3b82f6);
        color: #ffffff;
        font-size: 19px;
        box-shadow: 0 10px 20px rgba(37, 99, 235, .18);
    }

    .package-modal-intro-icon.warning {
        background: linear-gradient(135deg, #0f766e, #14b8a6);
        box-shadow: 0 10px 20px rgba(20, 184, 166, .18);
    }

    .package-modal-intro p {
        color: #64748b;
        font-size: 13px;
        line-height: 1.7;
    }

    .package-form-section {
        margin-bottom: 18px;
        padding: 20px;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        background: #ffffff;
        box-shadow: 0 8px 20px rgba(15, 23, 42, .03);
    }

    .package-form-section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 1px solid #eef2f7;
    }

    .package-form-section-title {
        margin: 0;
        color: #0f172a;
        font-size: 15px;
        font-weight: 800;
    }

    .package-form-section-note {
        color: #64748b;
        font-size: 12px;
        font-weight: 600;
    }

    .package-modal-footer {
        padding: 16px 24px;
        border-top: 1px solid #eef2f7 !important;
        background: #ffffff;
    }

    .input-custom,
    .package-modal-body .form-control,
    .package-modal-body .form-select {
        min-height: 48px;
        border: 1px solid #dbe3ee;
        border-radius: 14px;
        background: #ffffff;
        box-shadow: none;
    }

    .input-custom:focus,
    .package-modal-body .form-control:focus,
    .package-modal-body .form-select:focus {
        border-color: #93c5fd;
        box-shadow: 0 0 0 .2rem rgba(37, 99, 235, .10);
    }

    .package-modal-body textarea {
        min-height: auto;
        padding-top: 12px;
    }

    .package-modal-body .form-label {
        margin-bottom: 7px;
        color: #334155;
        font-size: 13px;
        font-weight: 700;
    }

    .package-field-hint {
        display: inline-block;
        margin-top: 6px;
        color: #94a3b8;
        font-size: 11px;
    }

    .package-input-group {
        display: flex;
        align-items: center;
        border: 1px solid #dbe3ee;
        border-radius: 14px;
        background: #ffffff;
        overflow: hidden;
    }

    .package-input-group:focus-within {
        border-color: #93c5fd;
        box-shadow: 0 0 0 .2rem rgba(37, 99, 235, .10);
    }

    .package-input-group .form-control {
        border: 0 !important;
        border-radius: 0;
    }

    .package-input-group span {
        padding: 0 14px;
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .package-btn-primary,
    .package-btn-secondary {
        min-width: 150px;
        min-height: 44px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 700;
    }

    .package-btn-primary {
        border: 0;
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #ffffff;
        box-shadow: 0 10px 22px rgba(37, 99, 235, .18);
    }

    .package-btn-primary:hover {
        background: linear-gradient(135deg, #1d4ed8, #1e40af);
        color: #ffffff;
    }

    .package-btn-secondary {
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        color: #475569;
    }

    .package-btn-secondary:hover {
        background: #e2e8f0;
        color: #0f172a;
    }

    @media (max-width: 767.98px) {
        .package-modal-header,
        .package-modal-body,
        .package-modal-footer {
            padding-left: 18px;
            padding-right: 18px;
        }

        .package-modal-intro {
            flex-direction: column;
        }

        .package-form-section {
            padding: 16px;
        }

        .package-form-section-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .package-btn-primary,
        .package-btn-secondary {
            width: 100%;
        }
    }

    @media (max-width: 1199.98px) {
        .package-page-hero-content {
            align-items: stretch;
            flex-direction: column;
        }

        .package-page-hero-stats {
            width: 100%;
            min-width: 0;
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }

    @media (max-width: 767.98px) {
        .package-page-hero {
            padding: 22px;
        }

        .package-page-title {
            font-size: 24px;
        }

        .package-page-hero-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .package-header-actions {
            width: 100%;
        }

        .package-search-wrap {
            width: 100%;
        }

        .package-page-create-btn {
            width: 100%;
        }
    }

    @media (max-width: 480px) {
        .package-page-hero-stats {
            grid-template-columns: 1fr;
        }
    }
</style>

@endsection

@push('scripts')

<script>

    document.addEventListener(
        'DOMContentLoaded',
        function () {

            const searchInput =
                document.getElementById('packageSearch');

            const packageItems =
                document.querySelectorAll('.package-item');

            if (searchInput) {

                searchInput.addEventListener(
                    'input',
                    function () {

                        const keyword =
                            this.value
                                .toLowerCase()
                                .trim();

                        packageItems.forEach(
                            function (item) {

                                const packageName =
                                    item.dataset.packageName || '';

                                item.style.display =
                                    packageName.includes(keyword)
                                        ? ''
                                        : 'none';

                            }
                        );

                    }
                );

            }

            /*
             * Jika validasi gagal saat create package,
             * buka kembali modal create secara otomatis.
             */

            @if($errors->any())

                const createModalElement =
                    document.getElementById(
                        'createPackageModal'
                    );

                if (createModalElement) {

                    const createModal =
                        bootstrap.Modal.getOrCreateInstance(
                            createModalElement
                        );

                    createModal.show();

                }

            @endif

        }
    );

</script>

@endpush