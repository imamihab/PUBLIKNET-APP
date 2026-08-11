@extends('portal.layouts.app')

@section('title', 'Customer Dashboard')

@section('content')

<div class="portal-dashboard">

    {{-- HERO --}}

    <div class="portal-hero">

        <div>

            <div class="portal-hero-badge">
                <i class="bi bi-stars"></i>
                Customer Portal
            </div>

            <h1 class="portal-hero-title">
                Welcome, {{ $customer->full_name }}
            </h1>

            <p class="portal-hero-subtitle">
                Monitor your service status, package, and billing information
                from one dashboard.
            </p>

        </div>

        <div class="portal-customer-id">

            <span>
                Customer ID
            </span>

            <strong>
                CUST-{{ str_pad($customer->id, 4, '0', STR_PAD_LEFT) }}
            </strong>

        </div>

    </div>

    {{-- SUMMARY CARDS --}}

    <div class="portal-summary-grid">

        {{-- PPP STATUS --}}

        <div class="portal-summary-card">

            <div class="portal-summary-top">

                <div class="portal-summary-icon portal-icon-blue">
                    <i class="bi bi-router"></i>
                </div>

                <span
                    class="portal-status-pill {{
                        $pppOnline
                            ? 'portal-status-online'
                            : 'portal-status-offline'
                    }}"
                >
                    <span class="portal-status-dot"></span>

                    {{
                        $pppOnline
                            ? 'ONLINE'
                            : 'OFFLINE'
                    }}
                </span>

            </div>

            <div class="portal-summary-label">
                PPP Status
            </div>

            <div class="portal-summary-value portal-summary-value-small">
                {{ $service?->username ?? '-' }}
            </div>

            <div class="portal-summary-description">
                PPP Username
            </div>

        </div>

        {{-- MEMBER STATUS --}}

        <div class="portal-summary-card">

            <div class="portal-summary-top">

                <div class="portal-summary-icon portal-icon-green">
                    <i class="bi bi-person-check"></i>
                </div>

                @if($service?->status === 'ACTIVE')

                    <span class="portal-status-pill portal-status-active">
                        <span class="portal-status-dot"></span>
                        ACTIVE
                    </span>

                @elseif($service?->status === 'INACTIVE')

                    <span class="portal-status-pill portal-status-suspend">
                        <span class="portal-status-dot"></span>
                        SUSPEND
                    </span>

                @else

                    <span class="portal-status-pill portal-status-neutral">
                        <span class="portal-status-dot"></span>
                        {{ $service?->status ?? '-' }}
                    </span>

                @endif

            </div>

            <div class="portal-summary-label">
                Member Status
            </div>

            <div class="portal-summary-value portal-summary-value-small">
                {{
                    $service?->status === 'ACTIVE'
                        ? 'Service Active'
                        : (
                            $service?->status === 'INACTIVE'
                                ? 'Service Suspended'
                                : ($service?->status ?? '-')
                        )
                }}
            </div>

            <div class="portal-summary-description">
                Billing service status
            </div>

        </div>

        {{-- PACKAGE --}}

        <div class="portal-summary-card">

            <div class="portal-summary-top">

                <div class="portal-summary-icon portal-icon-purple">
                    <i class="bi bi-wifi"></i>
                </div>

                <span class="portal-mini-label">
                    PACKAGE
                </span>

            </div>

            <div class="portal-summary-label">
                Active Package
            </div>

            <div class="portal-summary-value portal-summary-value-small">
                {{ $service?->package_name ?? '-' }}
            </div>

            <div class="portal-summary-description">
                Current customer package
            </div>

        </div>

        {{-- INVOICE --}}

        <div class="portal-summary-card">

            <div class="portal-summary-top">

                <div class="portal-summary-icon portal-icon-orange">
                    <i class="bi bi-receipt-cutoff"></i>
                </div>

                <span
                    class="portal-status-pill {{
                        $unpaidInvoice > 0
                            ? 'portal-status-warning'
                            : 'portal-status-clear'
                    }}"
                >
                    {{
                        $unpaidInvoice > 0
                            ? 'PAYMENT DUE'
                            : 'CLEAR'
                    }}
                </span>

            </div>

            <div class="portal-summary-label">
                Unpaid Invoice
            </div>

            <div class="portal-summary-value">
                {{ $unpaidInvoice }}
            </div>

            <div class="portal-summary-description">
                Pending payment
            </div>

        </div>

    </div>

    <div class="row g-4 mt-1">

        {{-- QUICK ACTION --}}

        <div class="col-xl-5">

            <div class="portal-panel h-100">

                <div class="portal-panel-header">

                    <div>

                        <h2 class="portal-panel-title">
                            Quick Action
                        </h2>

                        <p class="portal-panel-subtitle">
                            Access your most frequently used services.
                        </p>

                    </div>

                    <div class="portal-panel-icon">
                        <i class="bi bi-lightning-charge"></i>
                    </div>

                </div>

                <div class="portal-action-list">

                    <a
                        href="#"
                        class="portal-action-item"
                    >

                        <span class="portal-action-icon portal-action-blue">
                            <i class="bi bi-receipt"></i>
                        </span>

                        <span class="portal-action-content">

                            <strong>
                                Invoice
                            </strong>

                            <small>
                                View billing and payment history
                            </small>

                        </span>

                        <i class="bi bi-chevron-right portal-action-arrow"></i>

                    </a>

                    <a
                        href="#"
                        class="portal-action-item"
                    >

                        <span class="portal-action-icon portal-action-purple">
                            <i class="bi bi-ticket-perforated"></i>
                        </span>

                        <span class="portal-action-content">

                            <strong>
                                Open Ticket
                            </strong>

                            <small>
                                Submit a service support request
                            </small>

                        </span>

                        <i class="bi bi-chevron-right portal-action-arrow"></i>

                    </a>

                    <a
                        href="https://wa.me/628123456789"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="portal-action-item"
                    >

                        <span class="portal-action-icon portal-action-green">
                            <i class="bi bi-whatsapp"></i>
                        </span>

                        <span class="portal-action-content">

                            <strong>
                                WhatsApp Support
                            </strong>

                            <small>
                                Contact our customer support team
                            </small>

                        </span>

                        <i class="bi bi-box-arrow-up-right portal-action-arrow"></i>

                    </a>

                </div>

            </div>

        </div>

        {{-- CUSTOMER INFORMATION --}}

        <div class="col-xl-7">

            <div class="portal-panel h-100">

                <div class="portal-panel-header">

                    <div>

                        <h2 class="portal-panel-title">
                            Customer Information
                        </h2>

                        <p class="portal-panel-subtitle">
                            Your registered account and contact information.
                        </p>

                    </div>

                    <div class="portal-panel-icon">
                        <i class="bi bi-person-vcard"></i>
                    </div>

                </div>

                <div class="portal-info-grid">

                    <div class="portal-info-item">

                        <div class="portal-info-icon">
                            <i class="bi bi-person"></i>
                        </div>

                        <div>

                            <span class="portal-info-label">
                                Customer Name
                            </span>

                            <strong class="portal-info-value">
                                {{ $customer->full_name }}
                            </strong>

                        </div>

                    </div>

                    <div class="portal-info-item">

                        <div class="portal-info-icon">
                            <i class="bi bi-person-badge"></i>
                        </div>

                        <div>

                            <span class="portal-info-label">
                                Customer ID
                            </span>

                            <strong class="portal-info-value">
                                CUST-{{ str_pad($customer->id, 4, '0', STR_PAD_LEFT) }}
                            </strong>

                        </div>

                    </div>

                    <div class="portal-info-item">

                        <div class="portal-info-icon">
                            <i class="bi bi-telephone"></i>
                        </div>

                        <div>

                            <span class="portal-info-label">
                                Phone Number
                            </span>

                            <strong class="portal-info-value">
                                {{ $customer->phone ?? '-' }}
                            </strong>

                        </div>

                    </div>

                    <div class="portal-info-item portal-info-address">

                        <div class="portal-info-icon">
                            <i class="bi bi-geo-alt"></i>
                        </div>

                        <div>

                            <span class="portal-info-label">
                                Address
                            </span>

                            <strong class="portal-info-value">
                                {{ $customer->address ?? '-' }}
                            </strong>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<style>
    .portal-dashboard {
        padding-bottom: 28px;
    }

    .portal-hero {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        overflow: hidden;
        margin-bottom: 20px;
        padding: 28px;
        border-radius: 22px;
        background:
            linear-gradient(
                135deg,
                #0f172a,
                #1e3a8a 58%,
                #2563eb
            );
        color: #ffffff;
        box-shadow:
            0 18px 40px rgba(30, 58, 138, .18);
    }

    .portal-hero::before,
    .portal-hero::after {
        position: absolute;
        border-radius: 50%;
        content: "";
        pointer-events: none;
    }

    .portal-hero::before {
        top: -90px;
        right: 10%;
        width: 220px;
        height: 220px;
        background: rgba(96, 165, 250, .18);
    }

    .portal-hero::after {
        right: -70px;
        bottom: -120px;
        width: 260px;
        height: 260px;
        background: rgba(255, 255, 255, .08);
    }

    .portal-hero > * {
        position: relative;
        z-index: 2;
    }

    .portal-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 12px;
        padding: 7px 11px;
        border: 1px solid rgba(255, 255, 255, .14);
        border-radius: 999px;
        background: rgba(255, 255, 255, .09);
        color: rgba(255, 255, 255, .88);
        font-size: 11px;
        font-weight: 700;
    }

    .portal-hero-title {
        margin: 0 0 8px;
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .portal-hero-subtitle {
        max-width: 650px;
        margin: 0;
        color: rgba(255, 255, 255, .72);
        font-size: 14px;
        line-height: 1.7;
    }

    .portal-customer-id {
        min-width: 180px;
        padding: 14px 17px;
        border: 1px solid rgba(255, 255, 255, .15);
        border-radius: 15px;
        background: rgba(255, 255, 255, .09);
        backdrop-filter: blur(12px);
    }

    .portal-customer-id span {
        display: block;
        margin-bottom: 4px;
        color: rgba(255, 255, 255, .66);
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .portal-customer-id strong {
        font-size: 18px;
        letter-spacing: .03em;
    }

    .portal-summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
    }

    .portal-summary-card,
    .portal-panel {
        border: 1px solid #e6ebf2;
        background: #ffffff;
        box-shadow: 0 8px 24px rgba(15, 23, 42, .05);
    }

    .portal-summary-card {
        min-width: 0;
        padding: 18px;
        border-radius: 18px;
    }

    .portal-summary-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 18px;
    }

    .portal-summary-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        min-width: 42px;
        height: 42px;
        border-radius: 13px;
        font-size: 17px;
    }

    .portal-icon-blue {
        background: #dbeafe;
        color: #2563eb;
    }

    .portal-icon-green {
        background: #dcfce7;
        color: #15803d;
    }

    .portal-icon-purple {
        background: #ede9fe;
        color: #6d28d9;
    }

    .portal-icon-orange {
        background: #ffedd5;
        color: #c2410c;
    }

    .portal-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 9px;
        border-radius: 999px;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .04em;
    }

    .portal-status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .portal-status-online,
    .portal-status-active,
    .portal-status-clear {
        background: #dcfce7;
        color: #15803d;
    }

    .portal-status-offline,
    .portal-status-suspend {
        background: #fee2e2;
        color: #b91c1c;
    }

    .portal-status-warning {
        background: #fef3c7;
        color: #b45309;
    }

    .portal-status-neutral {
        background: #e2e8f0;
        color: #475569;
    }

    .portal-mini-label {
        padding: 5px 8px;
        border-radius: 8px;
        background: #f1f5f9;
        color: #64748b;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .08em;
    }

    .portal-summary-label {
        margin-bottom: 5px;
        color: #64748b;
        font-size: 11px;
        font-weight: 700;
    }

    .portal-summary-value {
        overflow: hidden;
        color: #0f172a;
        font-size: 28px;
        font-weight: 800;
        letter-spacing: -.03em;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .portal-summary-value-small {
        font-size: 17px;
        letter-spacing: -.01em;
    }

    .portal-summary-description {
        margin-top: 7px;
        color: #94a3b8;
        font-size: 11px;
    }

    .portal-panel {
        padding: 22px;
        border-radius: 20px;
    }

    .portal-panel-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 20px;
    }

    .portal-panel-title {
        margin: 0 0 5px;
        color: #0f172a;
        font-size: 18px;
        font-weight: 800;
        letter-spacing: -.02em;
    }

    .portal-panel-subtitle {
        margin: 0;
        color: #64748b;
        font-size: 12px;
        line-height: 1.6;
    }

    .portal-panel-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 39px;
        min-width: 39px;
        height: 39px;
        border-radius: 12px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 16px;
    }

    .portal-action-list {
        display: grid;
        gap: 10px;
    }

    .portal-action-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 13px;
        border: 1px solid #e8edf3;
        border-radius: 14px;
        background: #ffffff;
        color: inherit;
        text-decoration: none;
        transition:
            transform .18s ease,
            border-color .18s ease,
            box-shadow .18s ease;
    }

    .portal-action-item:hover {
        transform: translateY(-1px);
        border-color: #bfdbfe;
        color: inherit;
        box-shadow: 0 8px 18px rgba(37, 99, 235, .07);
    }

    .portal-action-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        min-width: 38px;
        height: 38px;
        border-radius: 11px;
        font-size: 15px;
    }

    .portal-action-blue {
        background: #dbeafe;
        color: #2563eb;
    }

    .portal-action-purple {
        background: #ede9fe;
        color: #6d28d9;
    }

    .portal-action-green {
        background: #dcfce7;
        color: #15803d;
    }

    .portal-action-content {
        min-width: 0;
        flex: 1 1 auto;
    }

    .portal-action-content strong,
    .portal-action-content small {
        display: block;
    }

    .portal-action-content strong {
        margin-bottom: 2px;
        color: #0f172a;
        font-size: 13px;
    }

    .portal-action-content small {
        overflow: hidden;
        color: #94a3b8;
        font-size: 10px;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .portal-action-arrow {
        color: #94a3b8;
        font-size: 12px;
    }

    .portal-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .portal-info-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        min-width: 0;
        padding: 14px;
        border: 1px solid #e8edf3;
        border-radius: 14px;
        background: #f8fafc;
    }

    .portal-info-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        min-width: 36px;
        height: 36px;
        border-radius: 11px;
        background: #ffffff;
        color: #2563eb;
        box-shadow: 0 4px 12px rgba(15, 23, 42, .05);
    }

    .portal-info-item > div:last-child {
        min-width: 0;
    }

    .portal-info-label,
    .portal-info-value {
        display: block;
    }

    .portal-info-label {
        margin-bottom: 4px;
        color: #94a3b8;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .portal-info-value {
        overflow-wrap: anywhere;
        color: #0f172a;
        font-size: 13px;
        line-height: 1.6;
    }

    .portal-info-address {
        grid-column: 1 / -1;
    }

    @media (max-width: 1199.98px) {
        .portal-summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 767.98px) {
        .portal-hero {
            flex-direction: column;
            align-items: flex-start;
            padding: 22px;
        }

        .portal-customer-id {
            width: 100%;
        }

        .portal-summary-grid,
        .portal-info-grid {
            grid-template-columns: 1fr;
        }

        .portal-info-address {
            grid-column: auto;
        }
    }

    @media (max-width: 575.98px) {
        .portal-hero-title {
            font-size: 24px;
        }

        .portal-panel,
        .portal-summary-card {
            padding: 16px;
        }
    }
</style>

@endsection