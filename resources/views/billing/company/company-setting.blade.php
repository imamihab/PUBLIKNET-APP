@extends('layouts.app')

@section('title', 'Company Setting')

@section('content')

<div class="company-setting-page">

    {{-- PAGE HEADER --}}

    <section class="company-setting-hero">

        <div class="company-setting-hero-content">

            <div>

                <div class="company-setting-badge">
                    <i class="bi bi-buildings"></i>
                    Billing Configuration
                </div>

                <h1 class="company-setting-title">
                    Company Setting
                </h1>

                <p class="company-setting-subtitle">
                    Kelola identitas perusahaan, branding, informasi pembayaran,
                    dan footer invoice.
                </p>

            </div>

            <div class="company-setting-hero-stats">

                <div class="company-setting-hero-stat">

                    <div class="company-setting-hero-stat-icon">
                        <i class="bi bi-building-check"></i>
                    </div>

                    <div>
                        <span>Company</span>
                        <strong>
                            {{ $setting->company_name ?: 'Not Set' }}
                        </strong>
                    </div>

                </div>

                <div class="company-setting-hero-stat">

                    <div class="company-setting-hero-stat-icon">
                        <i class="bi bi-image"></i>
                    </div>

                    <div>
                        <span>Logo</span>
                        <strong>
                            {{ $setting->company_logo ? 'Uploaded' : 'Missing' }}
                        </strong>
                    </div>

                </div>

                <div class="company-setting-hero-stat">

                    <div class="company-setting-hero-stat-icon">
                        <i class="bi bi-credit-card-2-front"></i>
                    </div>

                    <div>
                        <span>Payment Info</span>
                        <strong>
                            {{ $setting->payment_info ? 'Configured' : 'Missing' }}
                        </strong>
                    </div>

                </div>

            </div>

        </div>

    </section>

    @if(session('success'))

        <div class="company-setting-alert company-setting-alert-success">

            <i class="bi bi-check-circle-fill"></i>

            <div>
                {{ session('success') }}
            </div>

        </div>

    @endif

    @if(session('error'))

        <div class="company-setting-alert company-setting-alert-danger">

            <i class="bi bi-exclamation-triangle-fill"></i>

            <div>
                {{ session('error') }}
            </div>

        </div>

    @endif

    @if($errors->any())

        <div class="company-setting-alert company-setting-alert-danger">

            <i class="bi bi-exclamation-octagon-fill"></i>

            <div>

                <strong>
                    Please check your input.
                </strong>

                <ul class="mb-0 mt-2">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        </div>

    @endif

    <form
        method="POST"
        enctype="multipart/form-data"
        class="company-setting-form"
    >
        @csrf

        <div class="row g-4">

            {{-- LEFT COLUMN --}}

            <div class="col-xl-4">

                <section class="company-setting-card h-100">

                    <div class="company-setting-card-header">

                        <div class="company-setting-card-icon">
                            <i class="bi bi-image"></i>
                        </div>

                        <div>

                            <h2>
                                Branding
                            </h2>

                            <p>
                                Manage the company logo used on invoices.
                            </p>

                        </div>

                    </div>

                    <div class="company-logo-preview">

                        @if($setting->company_logo)

                            <img
                                src="{{ asset(
                                    'storage/' . $setting->company_logo
                                ) }}"
                                alt="Company Logo"
                            >

                        @else

                            <div class="company-logo-empty">

                                <div class="company-logo-empty-icon">
                                    <i class="bi bi-buildings"></i>
                                </div>

                                <strong>
                                    No Logo Uploaded
                                </strong>

                                <span>
                                    Upload your company logo below.
                                </span>

                            </div>

                        @endif

                    </div>

                    <div class="mb-3">

                        <label
                            for="company_logo"
                            class="company-setting-label"
                        >
                            Company Logo
                        </label>

                        <input
                            type="file"
                            class="form-control company-setting-control"
                            name="company_logo"
                            id="company_logo"
                            accept=".jpg,.jpeg,.png,.webp"
                        >

                    </div>

                    <div class="company-setting-note">

                        <div class="company-setting-note-icon">
                            <i class="bi bi-lightbulb"></i>
                        </div>

                        <div>

                            <strong>
                                Recommended
                            </strong>

                            <span>
                                Use a transparent PNG with a minimum width of
                                500 pixels.
                            </span>

                        </div>

                    </div>

                </section>

            </div>

            {{-- RIGHT COLUMN --}}

            <div class="col-xl-8">

                <div class="company-setting-stack">

                    {{-- COMPANY INFORMATION --}}

                    <section class="company-setting-card">

                        <div class="company-setting-card-header">

                            <div class="company-setting-card-icon">
                                <i class="bi bi-building-gear"></i>
                            </div>

                            <div>

                                <h2>
                                    Company Information
                                </h2>

                                <p>
                                    Identity and contact information shown on
                                    billing documents.
                                </p>

                            </div>

                        </div>

                        <div class="row g-4">

                            <div class="col-md-6">

                                <label
                                    for="company_name"
                                    class="company-setting-label"
                                >
                                    Company Name
                                </label>

                                <div class="company-input-wrap">

                                    <i class="bi bi-buildings company-input-icon"></i>

                                    <input
                                        type="text"
                                        class="form-control company-setting-control"
                                        name="company_name"
                                        id="company_name"
                                        value="{{ old(
                                            'company_name',
                                            $setting->company_name
                                        ) }}"
                                        placeholder="Company name"
                                    >

                                </div>

                            </div>

                            <div class="col-md-6">

                                <label
                                    for="company_phone"
                                    class="company-setting-label"
                                >
                                    Phone Number
                                </label>

                                <div class="company-input-wrap">

                                    <i class="bi bi-telephone company-input-icon"></i>

                                    <input
                                        type="text"
                                        class="form-control company-setting-control"
                                        name="company_phone"
                                        id="company_phone"
                                        value="{{ old(
                                            'company_phone',
                                            $setting->company_phone
                                        ) }}"
                                        placeholder="62xxxxxxxxxxx"
                                    >

                                </div>

                            </div>

                            <div class="col-md-6">

                                <label
                                    for="company_email"
                                    class="company-setting-label"
                                >
                                    Email Address
                                </label>

                                <div class="company-input-wrap">

                                    <i class="bi bi-envelope company-input-icon"></i>

                                    <input
                                        type="email"
                                        class="form-control company-setting-control"
                                        name="company_email"
                                        id="company_email"
                                        value="{{ old(
                                            'company_email',
                                            $setting->company_email
                                        ) }}"
                                        placeholder="billing@company.com"
                                    >

                                </div>

                            </div>

                            <div class="col-md-6">

                                <label
                                    for="company_website"
                                    class="company-setting-label"
                                >
                                    Website
                                </label>

                                <div class="company-input-wrap">

                                    <i class="bi bi-globe2 company-input-icon"></i>

                                    <input
                                        type="url"
                                        class="form-control company-setting-control"
                                        name="company_website"
                                        id="company_website"
                                        value="{{ old(
                                            'company_website',
                                            $setting->company_website
                                        ) }}"
                                        placeholder="https://company.com"
                                    >

                                </div>

                            </div>

                            <div class="col-12">

                                <label
                                    for="company_address"
                                    class="company-setting-label"
                                >
                                    Company Address
                                </label>

                                <textarea
                                    class="form-control company-setting-control company-setting-textarea"
                                    rows="5"
                                    name="company_address"
                                    id="company_address"
                                    placeholder="Company address"
                                >{{ old(
                                    'company_address',
                                    $setting->company_address
                                ) }}</textarea>

                            </div>

                        </div>

                    </section>

                    {{-- PAYMENT INFORMATION --}}

                    <section class="company-setting-card">

                        <div class="company-setting-card-header">

                            <div class="company-setting-card-icon">
                                <i class="bi bi-credit-card-2-front"></i>
                            </div>

                            <div>

                                <h2>
                                    Payment Information
                                </h2>

                                <p>
                                    Configure payment instructions and invoice
                                    footer text.
                                </p>

                            </div>

                        </div>

                        <div class="mb-4">

                            <label
                                for="payment_info"
                                class="company-setting-label"
                            >
                                Payment Info
                            </label>

                            <textarea
                                class="form-control company-setting-control company-setting-textarea"
                                rows="5"
                                name="payment_info"
                                id="payment_info"
                                placeholder="Example: Transfer to BCA 1234567890 a.n. Company Name"
                            >{{ old(
                                'payment_info',
                                $setting->payment_info
                            ) }}</textarea>

                            <div class="company-setting-help">
                                This information will appear on the invoice
                                payment section.
                            </div>

                        </div>

                        <div>

                            <label
                                for="invoice_footer"
                                class="company-setting-label"
                            >
                                Invoice Footer
                            </label>

                            <textarea
                                class="form-control company-setting-control company-setting-textarea"
                                rows="5"
                                name="invoice_footer"
                                id="invoice_footer"
                                placeholder="Thank you for your payment."
                            >{{ old(
                                'invoice_footer',
                                $setting->invoice_footer
                            ) }}</textarea>

                            <div class="company-setting-help">
                                This text will appear at the bottom of the
                                invoice.
                            </div>

                        </div>

                    </section>

                    <div class="company-setting-actions">

                        <button
                            type="submit"
                            class="company-setting-save-btn"
                        >
                            <i class="bi bi-save"></i>
                            Save Company Setting
                        </button>

                    </div>

                </div>

            </div>

        </div>

    </form>

</div>

<style>
    .company-setting-page {
        padding-bottom: 28px;
    }

    .company-setting-hero {
        position: relative;
        overflow: hidden;
        margin-bottom: 20px;
        padding: 28px;
        border-radius: 22px;
        background:
            linear-gradient(
                135deg,
                #172554 0%,
                #1e3a8a 52%,
                #2563eb 100%
            );
        color: #ffffff;
        box-shadow:
            0 18px 40px rgba(37, 99, 235, .22);
    }

    .company-setting-hero::before,
    .company-setting-hero::after {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, .08);
        content: "";
    }

    .company-setting-hero::before {
        top: -100px;
        right: 150px;
        width: 240px;
        height: 240px;
    }

    .company-setting-hero::after {
        right: -65px;
        bottom: -145px;
        width: 320px;
        height: 320px;
    }

    .company-setting-hero-content {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .company-setting-badge {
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

    .company-setting-title {
        margin: 0 0 7px;
        color: #ffffff;
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .company-setting-subtitle {
        max-width: 680px;
        margin: 0;
        color: rgba(255, 255, 255, .76);
        font-size: 13px;
        line-height: 1.7;
    }

    .company-setting-hero-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(145px, 1fr));
        gap: 10px;
        min-width: 520px;
    }

    .company-setting-hero-stat {
        display: flex;
        align-items: center;
        gap: 10px;
        min-height: 76px;
        padding: 13px 14px;
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 15px;
        background: rgba(255, 255, 255, .12);
        backdrop-filter: blur(10px);
    }

    .company-setting-hero-stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        min-width: 36px;
        height: 36px;
        border-radius: 11px;
        background: rgba(255, 255, 255, .14);
        color: #ffffff;
        font-size: 15px;
    }

    .company-setting-hero-stat span {
        display: block;
        margin-bottom: 3px;
        color: rgba(255, 255, 255, .70);
        font-size: 8px;
        font-weight: 700;
    }

    .company-setting-hero-stat strong {
        display: block;
        max-width: 150px;
        overflow: hidden;
        color: #ffffff;
        font-size: 12px;
        font-weight: 800;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .company-setting-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 16px;
        padding: 13px 15px;
        border-radius: 13px;
        font-size: 11px;
        line-height: 1.6;
    }

    .company-setting-alert-success {
        border: 1px solid #bbf7d0;
        background: #f0fdf4;
        color: #15803d;
    }

    .company-setting-alert-danger {
        border: 1px solid #fecaca;
        background: #fff7f7;
        color: #b91c1c;
    }

    .company-setting-card {
        padding: 22px;
        border: 1px solid #e6ebf2;
        border-radius: 18px;
        background: #ffffff;
        box-shadow: 0 8px 24px rgba(15, 23, 42, .05);
    }

    .company-setting-stack {
        display: grid;
        gap: 16px;
    }

    .company-setting-card-header {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 1px solid #eef2f7;
    }

    .company-setting-card-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        min-width: 38px;
        height: 38px;
        border-radius: 11px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 15px;
    }

    .company-setting-card-header h2 {
        margin: 0 0 3px;
        color: #0f172a;
        font-size: 16px;
        font-weight: 800;
        letter-spacing: -.02em;
    }

    .company-setting-card-header p {
        margin: 0;
        color: #64748b;
        font-size: 10px;
        line-height: 1.6;
    }

    .company-logo-preview {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 220px;
        margin-bottom: 18px;
        padding: 18px;
        border: 1px dashed #cbd5e1;
        border-radius: 16px;
        background: #f8fafc;
    }

    .company-logo-preview img {
        display: block;
        max-width: 100%;
        max-height: 180px;
        object-fit: contain;
    }

    .company-logo-empty {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        text-align: center;
    }

    .company-logo-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 58px;
        height: 58px;
        margin-bottom: 12px;
        border-radius: 17px;
        background: #e2e8f0;
        color: #64748b;
        font-size: 23px;
    }

    .company-logo-empty strong {
        margin-bottom: 4px;
        color: #334155;
        font-size: 12px;
    }

    .company-logo-empty span {
        color: #94a3b8;
        font-size: 10px;
    }

    .company-setting-label {
        margin-bottom: 8px;
        color: #334155;
        font-size: 11px;
        font-weight: 800;
    }

    .company-input-wrap {
        position: relative;
    }

    .company-input-icon {
        position: absolute;
        top: 50%;
        left: 13px;
        z-index: 2;
        color: #94a3b8;
        transform: translateY(-50%);
    }

    .company-setting-control {
        min-height: 44px;
        border: 1px solid #dbe3ee;
        border-radius: 11px;
        background: #f8fafc;
        color: #0f172a;
        font-size: 12px;
    }

    .company-input-wrap .company-setting-control {
        padding-left: 39px;
    }

    .company-setting-control:focus {
        border-color: #93c5fd;
        background: #ffffff;
        box-shadow: 0 0 0 .2rem rgba(37, 99, 235, .10);
    }

    .company-setting-textarea {
        min-height: 130px;
        padding: 12px;
        line-height: 1.7;
        resize: vertical;
    }

    .company-setting-help {
        margin-top: 7px;
        color: #94a3b8;
        font-size: 9px;
        line-height: 1.6;
    }

    .company-setting-note {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 13px;
        border: 1px solid #bfdbfe;
        border-radius: 13px;
        background: #eff6ff;
        color: #1d4ed8;
    }

    .company-setting-note-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        min-width: 32px;
        height: 32px;
        border-radius: 9px;
        background: #dbeafe;
    }

    .company-setting-note strong,
    .company-setting-note span {
        display: block;
    }

    .company-setting-note strong {
        margin-bottom: 3px;
        font-size: 10px;
    }

    .company-setting-note span {
        font-size: 9px;
        line-height: 1.6;
    }

    .company-setting-actions {
        display: flex;
        justify-content: flex-end;
    }

    .company-setting-save-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 0 16px;
        border: 0;
        border-radius: 11px;
        background:
            linear-gradient(
                135deg,
                #2563eb,
                #1d4ed8
            );
        color: #ffffff;
        font-size: 11px;
        font-weight: 800;
        box-shadow: 0 10px 22px rgba(37, 99, 235, .20);
    }

    .company-setting-save-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 14px 26px rgba(37, 99, 235, .28);
    }

    @media (max-width: 991.98px) {
        .company-setting-hero-content {
            align-items: stretch;
            flex-direction: column;
        }

        .company-setting-hero-stats {
            width: 100%;
            min-width: 0;
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 767.98px) {
        .company-setting-hero {
            padding: 22px;
        }

        .company-setting-title {
            font-size: 24px;
        }

        .company-setting-hero-stats {
            grid-template-columns: 1fr;
        }

        .company-setting-card {
            padding: 18px;
        }

        .company-setting-actions {
            align-items: stretch;
        }

        .company-setting-save-btn {
            width: 100%;
        }
    }
</style>

@endsection