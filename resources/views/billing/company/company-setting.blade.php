@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="fw-bold mb-1">

                Company Setting

            </h3>

            <small class="text-muted">

                Configure company identity for invoice & billing system

            </small>

        </div>

    </div>

    <form
        method="POST"
        enctype="multipart/form-data"
        class="row g-4"
    >

        @csrf

        <!-- LEFT -->

        <div class="col-lg-4">

            <div class="card border-0 shadow-sm rounded-4 h-100">

                <div class="card-header bg-white border-0">

                    <h5 class="fw-bold mb-0">

                        Branding

                    </h5>

                </div>

                <div class="card-body text-center">

                    <div class="mb-4">

                        @if($setting->company_logo)

                            <img
                                src="{{ asset('storage/' . $setting->company_logo) }}"
                                class="img-fluid rounded-4 border"
                                style="
                                    max-height: 180px;
                                    object-fit: contain;
                                "
                            >

                        @else

                            <div
                                class="border rounded-4 d-flex align-items-center justify-content-center bg-light"
                                style="height:180px;"
                            >

                                <div>

                                    <i
                                        class="bi bi-buildings"
                                        style="
                                            font-size: 48px;
                                            color:#94a3b8;
                                        "
                                    ></i>

                                    <div class="text-muted mt-2">

                                        No Logo Uploaded

                                    </div>

                                </div>

                            </div>

                        @endif

                    </div>

                    <div class="mb-3 text-start">

                        <label class="form-label fw-semibold">

                            Company Logo

                        </label>

                        <input
                            type="file"
                            class="form-control rounded-3"
                            name="company_logo"
                        >

                    </div>

                    <div class="alert alert-primary rounded-4 text-start">

                        <div class="fw-semibold mb-2">

                            Recommended

                        </div>

                        <small>

                            PNG transparent background with minimum width 500px.

                        </small>

                    </div>

                </div>

            </div>

        </div>

        <!-- RIGHT -->

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-header bg-white border-0">

                    <h5 class="fw-bold mb-0">

                        Company Information

                    </h5>

                </div>

                <div class="card-body">

                    <div class="row g-4">

                        <div class="col-md-6">

                            <label class="form-label fw-semibold">

                                Company Name

                            </label>

                            <input
                                type="text"
                                class="form-control rounded-3"
                                name="company_name"
                                value="{{ $setting->company_name }}"
                            >

                        </div>

                        <div class="col-md-6">

                            <label class="form-label fw-semibold">

                                Phone Number

                            </label>

                            <input
                                type="text"
                                class="form-control rounded-3"
                                name="company_phone"
                                value="{{ $setting->company_phone }}"
                            >

                        </div>

                        <div class="col-md-6">

                            <label class="form-label fw-semibold">

                                Email Address

                            </label>

                            <input
                                type="text"
                                class="form-control rounded-3"
                                name="company_email"
                                value="{{ $setting->company_email }}"
                            >

                        </div>

                        <div class="col-md-6">

                            <label class="form-label fw-semibold">

                                Website

                            </label>

                            <input
                                type="text"
                                class="form-control rounded-3"
                                name="company_website"
                                value="{{ $setting->company_website }}"
                            >

                        </div>

                        <div class="col-12">

                            <label class="form-label fw-semibold">

                                Company Address

                            </label>

                            <textarea
                                class="form-control rounded-3"
                                rows="4"
                                name="company_address"
                            >{{ $setting->company_address }}</textarea>

                        </div>

                    </div>

                </div>

            </div>

            <div class="card border-0 shadow-sm rounded-4 mt-4">

                <div class="card-header bg-white border-0">

                    <h5 class="fw-bold mb-0">

                        Payment Information

                    </h5>

                </div>

                <div class="card-body">

                    <div class="mb-4">

                        <label class="form-label fw-semibold">

                            Payment Info

                        </label>

                        <textarea
                            class="form-control rounded-3"
                            rows="4"
                            name="payment_info"
                        >{{ $setting->payment_info }}</textarea>

                    </div>

                    <div>

                        <label class="form-label fw-semibold">

                            Invoice Footer

                        </label>

                        <textarea
                            class="form-control rounded-3"
                            rows="4"
                            name="invoice_footer"
                        >{{ $setting->invoice_footer }}</textarea>

                    </div>

                </div>

            </div>

            <div class="d-flex justify-content-end mt-4">

                <button
                    class="btn btn-primary-custom px-4 py-2"
                >

                    <i class="bi bi-save me-2"></i>

                    Save Company Setting

                </button>

            </div>

        </div>

    </form>

</div>

@endsection