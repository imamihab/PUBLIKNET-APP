@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    <!-- TOPBAR -->

    <div
        class="d-flex justify-content-between align-items-center mb-4"
    >

        <div>

            <h2 class="fw-bold text-dark mb-1">

                Service Profiles

            </h2>

            <small class="text-muted">

                ISP Package & Bandwidth Management

            </small>

        </div>

        <div class="d-flex gap-3 align-items-center">

            <input
                type="text"
                class="form-control search-box"
                placeholder="Search package..."
            >

            <button
                class="btn btn-primary btn-create"
                data-bs-toggle="modal"
                data-bs-target="#createPackageModal"
            >

                <i class="bi bi-plus-lg me-1"></i>

                New Package

            </button>

        </div>

    </div>

    <!-- SUMMARY -->

    <div class="row g-4 mb-4">

        <div class="col-xl-3 col-md-6">

            <div class="summary-card">

                <div>

                    <small class="text-muted">

                        Total Packages

                    </small>

                    <h3 class="fw-bold mb-0">

                        {{ $packages->count() }}

                    </h3>

                </div>

                <div class="summary-icon bg-primary-soft">

                    <i class="bi bi-box-seam"></i>

                </div>

            </div>

        </div>

        <div class="col-xl-3 col-md-6">

            <div class="summary-card">

                <div>

                    <small class="text-muted">

                        Active Profiles

                    </small>

                    <h3 class="fw-bold mb-0">

                        {{ $packages->where('status','ACTIVE')->count() }}

                    </h3>

                </div>

                <div class="summary-icon bg-success-soft">

                    <i class="bi bi-wifi"></i>

                </div>

            </div>

        </div>

        <div class="col-xl-3 col-md-6">

            <div class="summary-card">

                <div>

                    <small class="text-muted">

                        Avg Price

                    </small>

                    <h3 class="fw-bold mb-0">

                        Rp
                        {{ number_format($packages->avg('price')) }}

                    </h3>

                </div>

                <div class="summary-icon bg-warning-soft">

                    <i class="bi bi-cash-stack"></i>

                </div>

            </div>

        </div>

        <div class="col-xl-3 col-md-6">

            <div class="summary-card">

                <div>

                    <small class="text-muted">

                        Highest Speed

                    </small>

                    <h3 class="fw-bold mb-0">

                        {{ $packages->max('download_rate') }}
                        Kbps

                    </h3>

                </div>

                <div class="summary-icon bg-info-soft">

                    <i class="bi bi-lightning-charge"></i>

                </div>

            </div>

        </div>

    </div>

    <!-- PACKAGE GRID -->

    <div class="row g-4">

        @foreach($packages as $package)

        <div class="col-xl-3 col-lg-4 col-md-6">

            <div class="package-card">

                <!-- HEADER -->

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

                    @if($package->status == 'ACTIVE')

                        <span class="status-active">

                            ACTIVE

                        </span>

                    @else

                        <span class="status-inactive">

                            INACTIVE

                        </span>

                    @endif

                </div>

                <!-- SPEED -->

                <div class="speed-wrapper mb-4">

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

                <!-- PRICE -->

                <div class="mb-4">

                    <small class="text-muted">

                        Monthly Price

                    </small>

                    <h3 class="fw-bold text-dark mb-0">

                        Rp
                        {{ number_format($package->price) }}

                    </h3>

                </div>

                <!-- PROFILE -->

                <div class="mb-4">

                    <div class="profile-badge">

                        {{ $package->group_name }}

                    </div>

                    <small class="text-muted d-block mt-2">

                        {{ $package->mikrotik_profile }}

                    </small>

                </div>

                <!-- FOOTER -->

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
                            class="btn-action btn-edit"
                            data-bs-toggle="modal"
                            data-bs-target="#editPackage{{ $package->id }}"
                        >

                            <i class="bi bi-pencil-square"></i>

                        </button>

                        <form
                            action="/packages/{{ $package->id }}"
                            method="POST"
                        >

                            @csrf
                            @method('DELETE')

                            <button
                                class="btn-action btn-delete"
                            >

                                <i class="bi bi-trash3"></i>

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

        <!-- MODAL -->

<div
    class="modal fade"
    id="createPackageModal"
>

    <div class="modal-dialog modal-xl">

        <div class="modal-content border-0 shadow-lg rounded-4">

            <form
                method="POST"
                action="/packages"
            >

                @csrf

                <div class="modal-header border-bottom">

                    <h5 class="modal-title fw-bold">

                        Create Service Package

                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                    ></button>

                </div>

                <div class="modal-body p-4">

                    <div class="row g-4">

                        <div class="col-md-6">

                            <label class="form-label">

                                Package Code

                            </label>

                            <input
                                type="text"
                                name="package_code"
                                class="form-control input-custom"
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
                                required
                            >

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">

                                Upload Rate

                            </label>

                            <input
                                type="number"
                                name="upload_rate"
                                class="form-control input-custom"
                                required
                            >

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">

                                Download Rate

                            </label>

                            <input
                                type="number"
                                name="download_rate"
                                class="form-control input-custom"
                                required
                            >

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">

                                Price

                            </label>

                            <input
                                type="number"
                                name="price"
                                class="form-control input-custom"
                                required
                            >

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">

                                Radius Group

                            </label>

                            <input
                                type="text"
                                name="group_name"
                                class="form-control input-custom"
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

                                    <option value="{{ $i }}">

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

                            <option value="ACTIVE">

                                ACTIVE

                            </option>

                            <option value="INACTIVE">

                                INACTIVE

                            </option>

                        </select>

                    </div>

                    </div>

                </div>

                <div class="modal-footer border-top">

                        <button
                            class="btn btn-primary btn-create"
                        >

                            Create Package

                            </button>

                        </div>

                     </form>

                </div>

            </div>

        </div>

        <!-- EDIT MODAL -->

<div
    class="modal fade"
    id="editPackage{{ $package->id }}"
>

    <div class="modal-dialog modal-xl">

        <div class="modal-content border-0 shadow-lg rounded-4">

            <form
                method="POST"
                action="/packages/{{ $package->id }}"
            >

                @csrf
                @method('PUT')

                <div class="modal-header border-bottom">

                    <h5 class="modal-title fw-bold">

                        Edit Service Package

                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                    ></button>

                </div>

                <div class="modal-body p-4">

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
                                readonly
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
                                readonly
                            >

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">

                                Upload Rate

                            </label>

                            <input
                                type="number"
                                name="upload_rate"
                                class="form-control input-custom"
                                value="{{ $package->upload_rate }}"
                                required
                            >

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">

                                Download Rate

                            </label>

                            <input
                                type="number"
                                name="download_rate"
                                class="form-control input-custom"
                                value="{{ $package->download_rate }}"
                                required
                            >

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">

                                Price

                            </label>

                            <input
                                type="number"
                                name="price"
                                class="form-control input-custom"
                                value="{{ $package->price }}"
                                required
                            >

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">

                                Radius Group

                            </label>

                            <input
                                type="text"
                                name="group_name"
                                class="form-control input-custom"
                                value="{{ $package->group_name }}"
                                readonly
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
                                readonly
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
                                        @if($package->priority == $i)
                                            selected
                                        @endif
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
                                    @if($package->status == 'ACTIVE')
                                        selected
                                    @endif
                                >

                                    ACTIVE

                                </option>

                                <option
                                    value="INACTIVE"
                                    @if($package->status == 'INACTIVE')
                                        selected
                                    @endif
                                >

                                    INACTIVE

                                </option>

                            </select>

                        </div>

                    </div>

                </div>

                <div class="modal-footer border-top">

                    <button
                        class="btn btn-primary btn-create"
                    >

                        Update Package

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


        @endforeach

    </div>

</div>


<style>

body {

    background: #f4f7fb;
}

/* SEARCH */

.search-box {

    width: 250px;

    border-radius: 14px;

    border: 1px solid #dbeafe;

    height: 46px;
}

.search-box:focus {

    border-color: #2563eb;

    box-shadow:
        0 0 0 0.2rem rgba(
            37,
            99,
            235,
            0.12
        );
}

/* SUMMARY */

.summary-card {

    background: white;

    border-radius: 22px;

    padding: 24px;

    border: 1px solid #edf2f7;

    display: flex;

    justify-content: space-between;

    align-items: center;

    box-shadow:
        0 10px 25px rgba(
            15,
            23,
            42,
            0.04
        );
}

.summary-icon {

    width: 58px;

    height: 58px;

    border-radius: 18px;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 22px;
}

.bg-primary-soft {

    background: #dbeafe;

    color: #2563eb;
}

.bg-success-soft {

    background: #dcfce7;

    color: #16a34a;
}

.bg-warning-soft {

    background: #fef3c7;

    color: #d97706;
}

.bg-info-soft {

    background: #cffafe;

    color: #0891b2;
}

/* PACKAGE CARD */

.package-card {

    background: white;

    border-radius: 22px;

    padding: 24px;

    border: 1px solid #edf2f7;

    box-shadow:
        0 10px 25px rgba(
            15,
            23,
            42,
            0.04
        );

    transition: 0.3s;
}

.package-card:hover {

    transform: translateY(-5px);

    box-shadow:
        0 20px 40px rgba(
            37,
            99,
            235,
            0.08
        );
}

/* STATUS */

.status-active {

    background: #dcfce7;

    color: #16a34a;

    padding: 6px 12px;

    border-radius: 12px;

    font-size: 12px;

    font-weight: 600;
}

.status-inactive {

    background: #fee2e2;

    color: #dc2626;

    padding: 6px 12px;

    border-radius: 12px;

    font-size: 12px;

    font-weight: 600;
}

/* SPEED */

.speed-wrapper {

    display: flex;

    gap: 14px;
}

.speed-box {

    flex: 1;

    background: #f8fbff;

    border: 1px solid #dbeafe;

    border-radius: 18px;

    padding: 14px;

    display: flex;

    align-items: center;

    gap: 12px;
}

.speed-icon {

    width: 42px;

    height: 42px;

    border-radius: 14px;

    background: #2563eb;

    color: white;

    display: flex;

    align-items: center;

    justify-content: center;
}

/* PROFILE */

.profile-badge {

    display: inline-flex;

    align-items: center;

    background: #dbeafe;

    color: #2563eb;

    padding: 8px 14px;

    border-radius: 12px;

    font-size: 13px;

    font-weight: 600;
}

/* PRIORITY */

.priority-badge {

    width: 36px;

    height: 36px;

    border-radius: 12px;

    background: #fef3c7;

    color: #d97706;

    display: flex;

    align-items: center;

    justify-content: center;

    font-weight: bold;
}

/* ACTION */

.btn-action {

    width: 38px;

    height: 38px;

    border: none;

    border-radius: 12px;

    display: flex;

    align-items: center;

    justify-content: center;

    transition: 0.3s;
}

.btn-edit {

    background: #eff6ff;

    color: #2563eb;
}

.btn-edit:hover {

    background: #2563eb;

    color: white;
}

.btn-delete {

    background: #fef2f2;

    color: #dc2626;
}

.btn-delete:hover {

    background: #dc2626;

    color: white;
}

/* BUTTON */

.btn-create {

    border-radius: 14px;

    padding: 10px 18px;

    font-weight: 600;
}

/* INPUT */

.input-custom {

    border-radius: 14px;

    height: 48px;

    border: 1px solid #dbeafe;
}

.input-custom:focus {

    border-color: #2563eb;

    box-shadow:
        0 0 0 0.2rem rgba(
            37,
            99,
            235,
            0.12
        );
}

</style>

@endsection