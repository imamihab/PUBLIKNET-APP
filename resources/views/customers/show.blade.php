@extends('layouts.app')

@section('title', 'Customer Detail')

@push('styles')
<style>
    .customer-detail-page {
        padding: 6px 0 24px;
    }

    .customer-detail-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 24px;
    }

    .customer-detail-title {
        margin: 0 0 6px;
        color: #0f172a;
        font-size: 28px;
        font-weight: 800;
        letter-spacing: -0.02em;
    }

    .customer-detail-subtitle {
        margin: 0;
        color: #64748b;
        font-size: 14px;
    }

    .customer-hero {
        position: relative;
        overflow: hidden;
        margin-bottom: 24px;
        padding: 24px;
        border: 1px solid #dbeafe;
        border-radius: 20px;
        background:
            linear-gradient(
                135deg,
                rgba(239, 246, 255, 0.98),
                rgba(255, 255, 255, 0.98)
            );
        box-shadow: 0 10px 30px rgba(37, 99, 235, 0.06);
    }

    .customer-hero::after {
        position: absolute;
        top: -55px;
        right: -45px;
        width: 180px;
        height: 180px;
        border-radius: 50%;
        background: rgba(37, 99, 235, 0.06);
        content: "";
    }

    .customer-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 66px;
        min-width: 66px;
        height: 66px;
        border-radius: 20px;
        background: #2563eb;
        color: #ffffff;
        font-size: 28px;
        box-shadow: 0 10px 22px rgba(37, 99, 235, 0.22);
    }

    .customer-hero-name {
        margin-bottom: 5px;
        color: #0f172a;
        font-size: 22px;
        font-weight: 800;
    }

    .customer-hero-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 8px 14px;
        color: #64748b;
        font-size: 13px;
    }

    .customer-hero-meta-item {
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }

    .customer-detail-card {
        height: 100%;
        overflow: hidden;
        border: 1px solid #e8edf3;
        border-radius: 18px;
        background: #ffffff;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
    }

    .customer-detail-card-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 18px 20px;
        border-bottom: 1px solid #eef2f7;
        background: #ffffff;
    }

    .customer-detail-card-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        min-width: 42px;
        height: 42px;
        border-radius: 13px;
        font-size: 19px;
    }

    .customer-icon-profile {
        background: #dbeafe;
        color: #2563eb;
    }

    .customer-icon-service {
        background: #ede9fe;
        color: #7c3aed;
    }

    .customer-icon-billing {
        background: #dcfce7;
        color: #15803d;
    }

    .customer-detail-card-title {
        margin: 0;
        color: #0f172a;
        font-size: 16px;
        font-weight: 800;
    }

    .customer-detail-card-description {
        margin: 2px 0 0;
        color: #94a3b8;
        font-size: 12px;
    }

    .customer-detail-card-body {
        padding: 8px 20px 20px;
    }

    .customer-detail-item {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        padding: 15px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .customer-detail-item:last-child {
        border-bottom: 0;
    }

    .customer-detail-label {
        color: #94a3b8;
        font-size: 12px;
        font-weight: 600;
    }

    .customer-detail-value {
        max-width: 62%;
        color: #0f172a;
        font-size: 14px;
        font-weight: 700;
        text-align: right;
        word-break: break-word;
    }

    .customer-detail-value-muted {
        color: #475569;
        font-weight: 600;
    }

    .customer-price {
        color: #15803d;
        font-size: 18px;
        font-weight: 800;
    }

    .customer-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 11px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.02em;
        text-transform: uppercase;
    }

    .customer-status::before {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
        content: "";
    }

    .customer-status-active {
        background: #dcfce7;
        color: #15803d;
    }

    .customer-status-danger {
        background: #fee2e2;
        color: #b91c1c;
    }

    .customer-status-warning {
        background: #fef3c7;
        color: #b45309;
    }

    .customer-status-secondary {
        background: #e2e8f0;
        color: #475569;
    }

    .customer-coordinate {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #2563eb;
        text-decoration: none;
    }

    .customer-coordinate:hover {
        color: #1d4ed8;
        text-decoration: underline;
    }

    .customer-badge-yes {
        background: #dcfce7;
        color: #15803d;
    }

    .customer-badge-no {
        background: #e2e8f0;
        color: #475569;
    }

    .customer-password-wrap {
        display: inline-flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        max-width: 100%;
    }

    .customer-password-value {
        display: inline-block;
        max-width: 180px;
        overflow: hidden;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .customer-password-toggle {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        min-width: 30px;
        height: 30px;
        padding: 0;
        border: 1px solid #dbe4ef;
        border-radius: 8px;
        background: #f8fafc;
        color: #475569;
    }

    .customer-password-toggle:hover {
        border-color: #93c5fd;
        background: #eff6ff;
        color: #2563eb;
    }

    @media (max-width: 767.98px) {
        .customer-detail-header {
            flex-direction: column;
            align-items: stretch;
        }

        .customer-detail-header .btn {
            width: 100%;
        }

        .customer-hero {
            padding: 20px;
        }

        .customer-hero-content {
            align-items: flex-start !important;
        }

        .customer-detail-item {
            flex-direction: column;
            gap: 6px;
        }

        .customer-detail-value {
            max-width: 100%;
            text-align: left;
        }
    }
</style>
@endpush

@section('content')
@php
    $customer = $service->customer;

    $serviceStatus = strtoupper(
        (string) ($service->status ?? 'UNKNOWN')
    );

    $serviceStatusClass = match ($serviceStatus) {
        'ACTIVE' => 'customer-status-active',
        'SUSPEND',
        'SUSPENDED',
        'INACTIVE',
        'TERMINATED' => 'customer-status-danger',
        'PENDING' => 'customer-status-warning',
        default => 'customer-status-secondary',
    };

    $invoiceStatus = strtoupper(
        (string) ($service->invoice_status ?? 'UNKNOWN')
    );

    $invoiceStatusClass = match ($invoiceStatus) {
        'PAID',
        'SUCCESS' => 'customer-status-active',
        'UNPAID',
        'OVERDUE',
        'FAILED' => 'customer-status-danger',
        'PENDING' => 'customer-status-warning',
        default => 'customer-status-secondary',
    };

    $latitude = $customer?->latitude;
    $longitude = $customer?->longitude;

    $hasCoordinate =
        filled($latitude)
        && filled($longitude);

    $mapUrl = $hasCoordinate
        ? 'https://www.google.com/maps?q='
            . urlencode($latitude . ',' . $longitude)
        : null;
@endphp

<div class="customer-detail-page">

    <div class="customer-detail-header">
        <div>
            <h1 class="customer-detail-title">
                Customer Detail
            </h1>

            <p class="customer-detail-subtitle">
                Informasi pelanggan, layanan PPP-DHCP, dan billing.
            </p>
        </div>

        <a
            href="{{ url()->previous() }}"
            class="btn btn-outline-primary rounded-3 px-4"
        >
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    <div class="customer-hero">
        <div class="d-flex align-items-center gap-3 customer-hero-content">
            <div class="customer-avatar">
                <i class="bi bi-person-fill"></i>
            </div>

            <div class="position-relative">
                <div class="customer-hero-name">
                    {{ $customer?->full_name ?? '-' }}
                </div>

                <div class="customer-hero-meta">
                    <span class="customer-hero-meta-item">
                        <i class="bi bi-telephone"></i>
                        {{ $customer?->phone ?? '-' }}
                    </span>

                    <span class="customer-hero-meta-item">
                        <i class="bi bi-person-badge"></i>
                        {{ $service->username ?? '-' }}
                    </span>

                    <span class="customer-hero-meta-item">
                        <i class="bi bi-box-seam"></i>
                        {{ $service->package_name ?? '-' }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">

        {{-- CUSTOMER PROFILE --}}
        <div class="col-12 col-lg-4">
            <div class="customer-detail-card">
                <div class="customer-detail-card-header">
                    <div class="customer-detail-card-icon customer-icon-profile">
                        <i class="bi bi-person-vcard"></i>
                    </div>

                    <div>
                        <h5 class="customer-detail-card-title">
                            Customer Profile
                        </h5>

                        <p class="customer-detail-card-description">
                            Identitas dan lokasi pelanggan.
                        </p>
                    </div>
                </div>

                <div class="customer-detail-card-body">

                    <div class="customer-detail-item">
                        <div class="customer-detail-label">
                            Customer Name
                        </div>

                        <div class="customer-detail-value">
                            {{ $customer?->full_name ?? '-' }}
                        </div>
                    </div>

                    <div class="customer-detail-item">
                        <div class="customer-detail-label">
                            Phone
                        </div>

                        <div class="customer-detail-value customer-detail-value-muted">
                            {{ $customer?->phone ?? '-' }}
                        </div>
                    </div>

                    <div class="customer-detail-item">
                        <div class="customer-detail-label">
                            Address
                        </div>

                        <div class="customer-detail-value customer-detail-value-muted">
                            {{ $customer?->address ?? '-' }}
                        </div>
                    </div>

                    <div class="customer-detail-item">
                        <div class="customer-detail-label">
                            Coordinate
                        </div>

                        <div class="customer-detail-value">
                            @if ($hasCoordinate)
                                <a
                                    href="{{ $mapUrl }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="customer-coordinate"
                                >
                                    <i class="bi bi-geo-alt-fill"></i>
                                    {{ $latitude }}, {{ $longitude }}
                                </a>
                            @else
                                <span class="text-muted">
                                    -
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="customer-detail-item">
                        <div class="customer-detail-label">
                            Status
                        </div>

                        <div class="customer-detail-value">
                            <span class="customer-status {{ $serviceStatusClass }}">
                                {{ $serviceStatus }}
                            </span>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- PPP SERVICE --}}
        <div class="col-12 col-lg-4">
            <div class="customer-detail-card">
                <div class="customer-detail-card-header">
                    <div class="customer-detail-card-icon customer-icon-service">
                        <i class="bi bi-router"></i>
                    </div>

                    <div>
                        <h5 class="customer-detail-card-title">
                            PPP Service
                        </h5>

                        <p class="customer-detail-card-description">
                            Informasi akun dan profil layanan.
                        </p>
                    </div>
                </div>

                <div class="customer-detail-card-body">

                    <div class="customer-detail-item">
                        <div class="customer-detail-label">
                            Username
                        </div>

                        <div class="customer-detail-value">
                            {{ $service->username ?? '-' }}
                        </div>
                    </div>

                    <div class="customer-detail-item">
                        <div class="customer-detail-label">
                            PPPoE Password
                        </div>

                        <div class="customer-detail-value">

                            @php
                                $pppoePassword =
                                    $service->password
                                    ?? $service->pppoe_password
                                    ?? '-';
                            @endphp

                            <div class="customer-password-wrap">

                                <span
                                    id="pppoePasswordValue"
                                    class="customer-password-value"
                                    data-password="{{ $pppoePassword }}"
                                >
                                    {{
                                        $pppoePassword !== '-'
                                            ? str_repeat(
                                                '•',
                                                max(
                                                    8,
                                                    min(
                                                        mb_strlen(
                                                            (string) $pppoePassword
                                                        ),
                                                        16
                                                    )
                                                )
                                            )
                                            : '-'
                                    }}
                                </span>

                                @if($pppoePassword !== '-')

                                    <button
                                        type="button"
                                        id="togglePppoePassword"
                                        class="customer-password-toggle"
                                        title="Tampilkan password PPPoE"
                                        aria-label="Tampilkan password PPPoE"
                                    >
                                        <i class="bi bi-eye"></i>
                                    </button>

                                @endif

                            </div>

                        </div>
                    </div>

                    <div class="customer-detail-item">
                        <div class="customer-detail-label">
                            Package
                        </div>

                        <div class="customer-detail-value customer-detail-value-muted">
                            {{ $service->package_name ?? '-' }}
                        </div>
                    </div>

                    <div class="customer-detail-item">
                        <div class="customer-detail-label">
                            Billing Type
                        </div>

                        <div class="customer-detail-value customer-detail-value-muted">
                            {{ $service->billing_type ?? '-' }}
                        </div>
                    </div>

                    <div class="customer-detail-item">
                        <div class="customer-detail-label">
                            Billing Period
                        </div>

                        <div class="customer-detail-value customer-detail-value-muted">
                            {{ $service->billing_period ?? '-' }}
                        </div>
                    </div>

                    <div class="customer-detail-item">
                        <div class="customer-detail-label">
                            Activation Date
                        </div>

                        <div class="customer-detail-value customer-detail-value-muted">
                            {{
                                filled($service->activation_date)
                                    ? \Illuminate\Support\Carbon::parse(
                                        $service->activation_date
                                    )->format('d M Y')
                                    : '-'
                            }}
                        </div>
                    </div>

                    <div class="customer-detail-item">
                        <div class="customer-detail-label">
                            NAS Mode
                        </div>

                        <div class="customer-detail-value customer-detail-value-muted">
                            {{ $service->nas_mode ?? '-' }}
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- BILLING --}}
        <div class="col-12 col-lg-4">
            <div class="customer-detail-card">
                <div class="customer-detail-card-header">
                    <div class="customer-detail-card-icon customer-icon-billing">
                        <i class="bi bi-receipt"></i>
                    </div>

                    <div>
                        <h5 class="customer-detail-card-title">
                            Billing Information
                        </h5>

                        <p class="customer-detail-card-description">
                            Harga paket dan status tagihan.
                        </p>
                    </div>
                </div>

                <div class="customer-detail-card-body">

                    <div class="customer-detail-item">
                        <div class="customer-detail-label">
                            Package Price
                        </div>

                        <div class="customer-detail-value customer-price">
                            Rp {{
                                number_format(
                                    (float) ($service->price ?? 0),
                                    0,
                                    ',',
                                    '.'
                                )
                            }}
                        </div>
                    </div>

                    <div class="customer-detail-item">
                        <div class="customer-detail-label">
                            VAT
                        </div>

                        <div class="customer-detail-value customer-detail-value-muted">
                            {{ $service->vat_percent ?? 0 }}%
                        </div>
                    </div>

                    <div class="customer-detail-item">
                        <div class="customer-detail-label">
                            Discount
                        </div>

                        <div class="customer-detail-value customer-detail-value-muted">
                            Rp {{
                                number_format(
                                    (float) ($service->discount_amount ?? 0),
                                    0,
                                    ',',
                                    '.'
                                )
                            }}
                        </div>
                    </div>

                   

                        
                    

                    <div class="customer-detail-item">
                        <div class="customer-detail-label">
                            Generate Invoice
                        </div>

                        <div class="customer-detail-value">
                            <span
                                class="badge rounded-pill px-3 py-2 {{
                                    $service->generate_invoice
                                        ? 'customer-badge-yes'
                                        : 'customer-badge-no'
                                }}"
                            >
                                <i
                                    class="bi {{
                                        $service->generate_invoice
                                            ? 'bi-check-circle-fill'
                                            : 'bi-x-circle-fill'
                                    }} me-1"
                                ></i>

                                {{
                                    $service->generate_invoice
                                        ? 'YES'
                                        : 'NO'
                                }}
                            </span>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>
<script>
document.addEventListener(
    'DOMContentLoaded',
    function () {
        const toggleButton =
            document.getElementById(
                'togglePppoePassword'
            );

        const passwordValue =
            document.getElementById(
                'pppoePasswordValue'
            );

        if (!toggleButton || !passwordValue) {
            return;
        }

        let visible = false;

        toggleButton.addEventListener(
            'click',
            function () {
                visible = !visible;

                const password =
                    passwordValue.dataset.password
                    || '-';

                passwordValue.textContent =
                    visible
                        ? password
                        : '•'.repeat(
                            Math.max(
                                8,
                                Math.min(
                                    password.length,
                                    16
                                )
                            )
                        );

                this.innerHTML =
                    visible
                        ? '<i class="bi bi-eye-slash"></i>'
                        : '<i class="bi bi-eye"></i>';

                this.title =
                    visible
                        ? 'Sembunyikan password PPPoE'
                        : 'Tampilkan password PPPoE';

                this.setAttribute(
                    'aria-label',
                    this.title
                );
            }
        );
    }
);
</script>

@endsection