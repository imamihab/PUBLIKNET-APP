@extends('layouts.app')


@push('styles')
<style>
    .member-detail-page {
        padding: 0 0 30px;
    }

    .member-detail-header {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        margin-bottom: 22px;
        padding: 26px 28px;
        border-radius: 20px;
        background:
            radial-gradient(circle at 82% 2%, rgba(255,255,255,.09) 0 15%, transparent 15.5%),
            radial-gradient(circle at 92% 92%, rgba(255,255,255,.07) 0 18%, transparent 18.5%),
            linear-gradient(105deg, #182758 0%, #1d347b 34%, #294ba4 63%, #3569dc 100%);
        box-shadow: 0 16px 38px rgba(24, 39, 88, .18);
    }

    .member-detail-header::after {
        position: absolute;
        right: -50px;
        bottom: -95px;
        width: 220px;
        height: 220px;
        border: 1px solid rgba(255,255,255,.07);
        border-radius: 50%;
        content: "";
    }

    .member-profile-wrap {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 18px;
    }

    .member-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 72px;
        min-width: 72px;
        height: 72px;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 18px;
        background: rgba(255,255,255,.16);
        color: #fff;
        font-size: 30px;
        backdrop-filter: blur(8px);
    }

    .member-header-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 5px;
        color: rgba(255,255,255,.72);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .09em;
        text-transform: uppercase;
    }

    .member-name {
        margin: 0 0 7px;
        color: #fff;
        font-size: 28px;
        font-weight: 800;
        letter-spacing: -.02em;
    }

    .member-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px 14px;
        color: rgba(255,255,255,.82);
        font-size: 12px;
    }

    .member-meta-item {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .member-meta-item strong {
        color: #fff;
    }

    .member-back-btn {
        position: relative;
        z-index: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 42px;
        padding: 0 16px;
        border: 1px solid rgba(255,255,255,.28);
        border-radius: 12px;
        background: rgba(255,255,255,.12);
        color: #fff;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        backdrop-filter: blur(8px);
        transition: .2s ease;
    }

    .member-back-btn:hover {
        background: #fff;
        color: #1d4ed8;
        transform: translateY(-1px);
    }

    .member-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .member-status-pill::before {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
        content: "";
    }

    .member-status-active {
        background: #dcfce7;
        color: #15803d;
    }

    .member-status-danger {
        background: #fee2e2;
        color: #b91c1c;
    }

    .member-status-secondary {
        background: #e2e8f0;
        color: #475569;
    }

    .member-status-online {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .member-status-offline {
        background: #e2e8f0;
        color: #334155;
    }

    .member-summary-card {
        overflow: hidden;
        margin-bottom: 24px;
        border: 1px solid #e8edf3;
        border-radius: 20px;
        background: #fff;
        box-shadow: 0 10px 28px rgba(15, 23, 42, .05);
    }

    .member-summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
    }

    .member-summary-item {
        display: flex;
        align-items: center;
        gap: 14px;
        min-height: 110px;
        padding: 20px;
        border-right: 1px solid #eef2f7;
    }

    .member-summary-item:last-child {
        border-right: 0;
    }

    .member-summary-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 46px;
        min-width: 46px;
        height: 46px;
        border-radius: 14px;
        font-size: 20px;
    }

    .summary-blue {
        background: #dbeafe;
        color: #2563eb;
    }

    .summary-green {
        background: #dcfce7;
        color: #15803d;
    }

    .summary-amber {
        background: #fef3c7;
        color: #b45309;
    }

    .summary-red {
        background: #fee2e2;
        color: #dc2626;
    }

    .member-summary-label {
        margin-bottom: 5px;
        color: #94a3b8;
        font-size: 12px;
        font-weight: 600;
    }

    .member-summary-value {
        color: #0f172a;
        font-size: 15px;
        font-weight: 800;
    }

    .member-summary-value-danger {
        color: #dc2626;
        font-size: 19px;
    }

    .member-info-card {
        height: 100%;
        overflow: hidden;
        border: 1px solid #e8edf3;
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 8px 24px rgba(15, 23, 42, .05);
    }

    .member-info-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        min-height: 72px;
        padding: 16px 18px;
        border-bottom: 1px solid #dbeafe;
        background: linear-gradient(180deg, #eff6ff 0%, #f8fbff 100%);
    }

    .member-info-heading {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .member-info-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        min-width: 40px;
        height: 40px;
        border-radius: 12px;
        font-size: 18px;
    }

    .icon-profile {
        background: #dbeafe;
        color: #2563eb;
    }

    .icon-payment {
        background: #dcfce7;
        color: #15803d;
    }

    .icon-internet {
        background: #e2e8f0;
        color: #334155;
    }

    .member-info-title {
        margin: 0;
        color: #0f172a;
        font-size: 15px;
        font-weight: 800;
        letter-spacing: -.01em;
    }

    .member-info-subtitle {
        margin-top: 2px;
        color: #64748b;
        font-size: 11px;
        font-weight: 500;
    }

    .member-info-body {
        padding: 8px 20px 20px;
    }

    .member-detail-table {
        margin-bottom: 0;
    }

    .member-detail-table td {
        padding: 13px 0;
        border-bottom: 1px solid #f1f5f9;
        color: #0f172a;
        font-size: 13px;
        vertical-align: top;
    }

    .member-detail-table tr:last-child td {
        border-bottom: 0;
    }

    .member-detail-table td:first-child {
        color: #94a3b8;
        font-size: 12px;
        font-weight: 600;
    }

    .member-detail-table td:last-child {
        font-weight: 700;
        text-align: right;
        word-break: break-word;
    }

    .member-info-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        padding: 14px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .member-info-row:last-child {
        border-bottom: 0;
    }

    .member-info-label {
        color: #94a3b8;
        font-size: 12px;
        font-weight: 600;
    }

    .member-info-value {
        max-width: 62%;
        color: #0f172a;
        font-size: 13px;
        font-weight: 700;
        text-align: right;
        word-break: break-word;
    }

    .member-code {
        display: inline-flex;
        align-items: center;
        padding: 6px 9px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #f8fafc;
        color: #334155;
        font-family: monospace;
        font-size: 12px;
        font-weight: 700;
    }

    .member-action-card {
        margin-top: 24px;
        overflow: hidden;
        border: 1px solid #e8edf3;
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 8px 24px rgba(15, 23, 42, .05);
    }

    .member-action-header {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 16px 20px;
        border-bottom: 1px solid rgba(255,255,255,.12);
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #fff;
        font-size: 15px;
        font-weight: 800;
    }

    .member-action-body {
        padding: 20px;
    }

    .member-action-card .btn {
        min-height: 42px;
        padding-inline: 16px;
        border-radius: 11px !important;
        font-size: 13px;
        font-weight: 700;
    }

    .member-action-card .btn i {
        margin-right: 4px;
    }

    .member-action-note {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-top: 18px;
        padding: 13px 14px;
        border: 1px solid #bfdbfe;
        border-radius: 12px;
        background: #eff6ff;
        color: #1e40af;
        font-size: 13px;
    }

    .member-edit-modal .modal-content,
    .edit-member-modal .modal-content {
        overflow: hidden;
        border-radius: 24px;
    }

    .member-modal-header {
        padding: 20px 24px;
        border-bottom: 1px solid #eef2f7;
    }

    .member-modal-body {
        padding: 24px;
    }

    .member-modal-footer {
        padding: 16px 24px;
        border-top: 1px solid #eef2f7;
    }

    @media (max-width: 991.98px) {
        .member-summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .member-summary-item:nth-child(2) {
            border-right: 0;
        }

        .member-summary-item:nth-child(-n+2) {
            border-bottom: 1px solid #eef2f7;
        }
    }

    @media (max-width: 767.98px) {
        .member-detail-header {
            flex-direction: column;
            align-items: stretch;
            padding: 22px 20px;
        }

        .member-profile-wrap {
            align-items: flex-start;
        }

        .member-name {
            font-size: 23px;
        }

        .member-back-btn {
            width: 100%;
        }

        .member-summary-grid {
            grid-template-columns: 1fr;
        }

        .member-summary-item,
        .member-summary-item:nth-child(2) {
            border-right: 0;
            border-bottom: 1px solid #eef2f7;
        }

        .member-summary-item:last-child {
            border-bottom: 0;
        }

        .member-info-row {
            flex-direction: column;
            gap: 6px;
        }

        .member-info-value {
            max-width: 100%;
            text-align: left;
        }
    }
</style>
@endpush

@section('content')

<div class="container-fluid member-detail-page">

    <div class="member-detail-header">

        <div class="member-profile-wrap">

            <div class="member-avatar">
                <i class="bi bi-person-fill"></i>
            </div>

            <div>

                <div class="member-header-eyebrow">
                    <i class="bi bi-people-fill"></i>
                    Member Detail
                </div>

                <h1 class="member-name">
                    {{ $service->customer->full_name ?? $service->customer->name ?? '-' }}
                </h1>

                <div class="member-meta">

                    <span class="member-meta-item">
                        <i class="bi bi-person-badge"></i>
                        ID Pelanggan:
                        <strong>
                            CUST-{{ str_pad($service->customer_id, 4, '0', STR_PAD_LEFT) }}
                        </strong>
                    </span>

                    <span class="member-meta-item">
                        <i class="bi bi-router"></i>
                        Username:
                        <strong>
                            {{ $service->username }}
                        </strong>
                    </span>

                    @if($service->status == 'ACTIVE')

                        <span class="member-status-pill member-status-active">
                            ACTIVE
                        </span>

                    @elseif($service->status == 'INACTIVE')

                        <span class="member-status-pill member-status-danger">
                            SUSPEND
                        </span>

                    @else

                        <span class="member-status-pill member-status-secondary">
                            {{ $service->status }}
                        </span>

                    @endif

                    @if($session)

                        <span class="member-status-pill member-status-online">
                            PPP ONLINE
                        </span>

                    @else

                        <span class="member-status-pill member-status-offline">
                            PPP OFFLINE
                        </span>

                    @endif

                </div>

            </div>

        </div>

        <a
            href="/billing/member"
            class="member-back-btn"
        >
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>

    </div>

    <div class="member-summary-card">

        <div class="member-summary-grid">

            <div class="member-summary-item">

                <div class="member-summary-icon summary-blue">
                    <i class="bi bi-wifi"></i>
                </div>

                <div>
                    <div class="member-summary-label">
                        Paket
                    </div>

                    <div class="member-summary-value">
                        {{ $service->package_name }}
                    </div>
                </div>

            </div>

            <div class="member-summary-item">

                <div class="member-summary-icon summary-green">
                    <i class="bi bi-credit-card"></i>
                </div>

                <div>
                    <div class="member-summary-label">
                        Billing Type
                    </div>

                    <div class="member-summary-value">
                        {{ $service->billing_type }}
                    </div>
                </div>

            </div>

            <div class="member-summary-item">

                <div class="member-summary-icon summary-amber">
                    <i class="bi bi-calendar-event"></i>
                </div>

                <div>
                    <div class="member-summary-label">
                        Due Date
                    </div>

                    <div class="member-summary-value">
                        @if($currentInvoice)

                            {{
                                \Carbon\Carbon::parse(
                                    $currentInvoice->due_date
                                )->format('d F Y')
                            }}

                        @else

                            -

                        @endif
                    </div>
                </div>

            </div>

            <div class="member-summary-item">

                <div class="member-summary-icon summary-red">
                    <i class="bi bi-cash-stack"></i>
                </div>

                <div>
                    <div class="member-summary-label">
                        Outstanding
                    </div>

                    <div class="member-summary-value member-summary-value-danger">
                        Rp {{
                            number_format(
                                $currentInvoice?->amount ?? 0,
                                0,
                                ',',
                                '.'
                            )
                        }}
                    </div>
                </div>

            </div>

        </div>

    </div>

    <!-- DETAIL CARDS -->
<div class="row g-4">

    <!-- CONTACT DETAIL -->
    <div class="col-lg-4">

        <div class="member-info-card">

            <div class="member-info-card-header">

                <div class="member-info-heading">

                    <div class="member-info-icon icon-profile">
                        <i class="bi bi-person-lines-fill"></i>
                    </div>

                    <div>
                        <h5 class="member-info-title">Contact Detail</h5>
                        <div class="member-info-subtitle">Informasi pelanggan dan kontak</div>
                    </div>

                </div>

                    <button
                        class="btn btn-light btn-sm rounded-3"
                        data-bs-toggle="modal"
                        data-bs-target="#editContactModal"
                    >

                        <i class="bi bi-pencil-square"></i>

                        Edit

                    </button>

                </div>

            <div class="member-info-body">

                <table class="table table-borderless align-middle mb-0 member-detail-table">

                    <tr>

                        <td width="40%">

                            Nama

                        </td>

                        <td>

                            {{ $service->customer->full_name }}

                        </td>

                    </tr>

                    <tr>

                        <td>

                            Telepon

                        </td>

                        <td>

                            {{ $service->customer->phone ?? '-' }}

                        </td>

                    </tr>

                    <tr>

                        <td>

                            WhatsApp

                        </td>

                        <td>

                            {{ $service->customer->phone ?? '-' }}

                        </td>

                    </tr>

                    <tr>

                        <td>

                            Email

                        </td>

                        <td>

                            {{ $service->customer->email ?? '-' }}

                        </td>

                    </tr>

                    <tr>

                        <td>

                            Address

                        </td>

                        <td>

                            {{ $service->customer->address ?? '-' }}

                        </td>

                    </tr>

                </table>

            </div>

        </div>

    </div>

        <!-- PAYMENT DETAIL -->
        <div class="col-lg-4">

            <div class="member-info-card">

                <div class="member-info-card-header">

                    <div class="member-info-heading">

                        <div class="member-info-icon icon-payment">
                            <i class="bi bi-credit-card-2-front"></i>
                        </div>

                        <div>
                            <h5 class="member-info-title">Payment Detail</h5>
                            <div class="member-info-subtitle">Ringkasan tagihan dan pembayaran</div>
                        </div>

                    </div>

                </div>

                <div class="member-info-body">

                    <table class="table table-borderless align-middle member-detail-table">

                        <tr>
                            <td width="45%">Profile</td>
                            <td>{{ $service->package_name }}</td>
                        </tr>

                        <tr>
                            <td>Billing Type</td>
                            <td>{{ $service->billing_type }}</td>
                        </tr>

                        <tr>

                            <td>

                                Next Invoice

                            </td>

                            <td>

                                {{ $nextBillingPeriod ?? '-' }}

                            </td>

                        </tr>

                        <tr>
                            <td>Due Date</td>
                            <td>

                                @if($currentInvoice)

                                    {{
                                        \Carbon\Carbon::parse(
                                            $currentInvoice->due_date
                                        )->format('d F Y')
                                    }}

                                @else

                                    -

                                @endif

                            </td>
                        </tr>

                        <tr>
                            <td>Amount</td>

                            <td>

                                Rp {{ number_format(

                                    $currentInvoice?->amount ?? 0,

                                    0,

                                    ',',

                                    '.'

                                ) }}

                            </td>

                        </tr>

                        <tr>

                            <td>Status</td>

                            <td>

                                @if($currentInvoice)

                                    <span class="badge bg-warning text-dark">

                                        {{ $currentInvoice->status }}

                                    </span>

                                @else

                                    -

                                @endif

                            </td>

                        </tr>

                        <tr>
                            <td>Total Outstanding</td>

                            <td class="fw-bold text-danger">

                                Rp {{ number_format(

                                    \App\Models\Invoice::where(
                                        'service_id',
                                        $service->id
                                    )
                                    ->where(
                                        'status',
                                        'UNPAID'
                                    )
                                    ->sum('amount'),

                                    0,

                                    ',',

                                    '.'

                                ) }}

                            </td>

                        </tr>

                    </table>

                </div>

            </div>

        </div>

        <!-- INTERNET DETAIL -->
        <div class="col-lg-4">

            <div class="member-info-card">

                <div class="member-info-card-header">

                    <div class="member-info-heading">

                        <div class="member-info-icon icon-internet">
                            <i class="bi bi-router-fill"></i>
                        </div>

                        <div>
                            <h5 class="member-info-title">Internet Detail</h5>
                            <div class="member-info-subtitle">Informasi PPPoE dan sesi aktif</div>
                        </div>

                    </div>

                </div>

                <div class="member-info-body">

                    <table class="table table-borderless align-middle member-detail-table">

                        <tr>
                            <td width="45%">PPPoE Username</td>
                            <td>{{ $service->username }}</td>
                        </tr>

                        <tr>
                            <td>PPPoE Password</td>
                            <td>{{ $service->password }}</td>
                        </tr>

                        <tr>
                            <td>NAS Router</td>
                            <td>
                                {{
                                    $service->nas?->name
                                    ?? $service->nas?->shortname
                                    ?? $service->nas_ip
                                    ?? $session?->nasipaddress
                                    ?? '-'
                                }}
                            </td>
                        </tr>

                        <tr>
                            <td>IP Address</td>
                            <td>{{ $session->framedipaddress ?? '-' }}</td>
                        </tr>

                        <tr>

                            <td>Status</td>

                            <td>

                                @if($session)

                                    <span class="badge bg-success">

                                        ONLINE

                                    </span>

                                @else

                                    <span class="badge bg-secondary">

                                        OFFLINE

                                    </span>

                                @endif

                            </td>

                        </tr>

                        <tr>

                            <td>Session Time</td>

                            <td>

                                @if($session)

                                    {{ gmdate('H:i:s', $session->acctsessiontime) }}

                                @else

                                    -

                                @endif

                            </td>

                        </tr>

                        <tr>

                            <td>Upload Usage</td>

                            <td>

                                @if($session)

                                    {{
                                        number_format(
                                            $session->acctinputoctets
                                            / 1024 / 1024 / 1024,
                                            2
                                        )
                                    }} GB

                                @else

                                    -

                                @endif

                            </td>

                        </tr>

                        <tr>

                            <td>Download Usage</td>

                            <td>

                                @if($session)

                                    {{
                                        number_format(
                                            $session->acctoutputoctets
                                            / 1024 / 1024 / 1024,
                                            2
                                        )
                                    }} GB

                                @else

                                    -

                                @endif

                            </td>

                        </tr>

                        <tr>

                            <td>Last Seen</td>

                            <td>

                                @if($session)

                                    {{
                                        \Carbon\Carbon::createFromTimestamp(
                                            $session->acctupdatetime
                                        )->diffForHumans()
                                    }}

                                @else

                                    Offline

                                @endif

                            </td>

                        </tr>

                    </table>

                </div>

            </div>

        </div>

    </div>

    <!-- ACTION -->
    <div class="member-action-card">

        <div class="member-action-header">

            <strong>

                <i class="bi bi-lightning-charge"></i>

                Action

            </strong>

        </div>

        <div class="member-info-body">

            <div class="d-flex flex-wrap gap-3">

                @if($currentInvoice)

                    <a
                        href="{{ route(
                            'billing.invoice.show',
                            $currentInvoice->id
                        ) }}"
                        class="btn btn-primary"
                    >

                        <i class="bi bi-receipt"></i>

                        Invoice Detail

                    </a>

                    @else

                    <button
                        class="btn btn-primary"
                        disabled
                    >

                        <i class="bi bi-receipt"></i>

                        No Invoice

                    </button>

                    @endif

                <a
                    href="{{ route(
                        'billing.member.history',
                        $service->id
                    ) }}"
                    class="btn btn-info text-white rounded-3"
                >
                    <i class="bi bi-clock-history"></i>
                    Historical Pembayaran
                </a>

                <button class="btn btn-success rounded-3">

                    <i class="bi bi-cash-coin"></i>

                    Make Payment

                </button>

                <button
                    class="btn btn-primary rounded-3"
                    data-bs-toggle="modal"
                    data-bs-target="#editMemberModal"
                >

                    <i class="bi bi-pencil-square"></i>

                    Edit Member

                </button>

               

                

                   

                    

               

            </div>

            <div class="member-action-note">

                <i class="bi bi-info-circle"></i>

                Klik tombol di atas untuk melihat detail invoice,
                histori pembayaran, atau melakukan pembayaran.

            </div>

        </div>

    </div>

</div>
<div
    class="modal fade"
    id="editContactModal"
    tabindex="-1"
>

    <div class="modal-dialog modal-lg">

        <div class="modal-content rounded-4 border-0 shadow member-edit-modal">

            <form
                method="POST"
                action="/billing/member/update-contact/{{ $service->customer->id }}"
            >

                @csrf

                @method('PUT')

                <div class="modal-header member-modal-header">

                    <h5 class="modal-title">

                        Edit Contact Detail

                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                    ></button>

                </div>

                <div class="modal-body member-modal-body">

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label class="form-label">

                                Full Name

                            </label>

                            <input
                                type="text"
                                class="form-control"
                                name="name"
                                value="{{ $service->customer->full_name }}"
                                required
                            >

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">

                                Email

                            </label>

                            <input
                                type="email"
                                class="form-control"
                                name="email"
                                value="{{ $service->customer->email }}"
                            >

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">

                                Phone Number

                            </label>

                            <input
                                type="text"
                                class="form-control"
                                name="phone"
                                value="{{ $service->customer->phone }}"
                            >

                        </div>

                        <div class="col-md-12">

                            <label class="form-label">

                                Address

                            </label>

                            <textarea
                                class="form-control"
                                rows="4"
                                name="address"
                            >{{ $service->customer->address }}</textarea>

                        </div>

                    </div>

                </div>

                <div class="modal-footer member-modal-footer">

                    <button
                        class="btn btn-primary rounded-3"
                    >

                        Save Changes

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<div
    class="modal fade"
    id="editMemberModal"
    tabindex="-1"
>

    <div
        class="modal-dialog modal-xl modal-dialog-centered edit-member-modal"
    >

        <div class="modal-content border-0 shadow-lg">

            <!-- HEADER -->
            <div
                class="modal-header member-modal-header"
            >

                <h4
                    class="modal-title member-info-title d-flex align-items-center gap-2"
                >

                    <i class="bi bi-pencil-square"></i>

                    Edit Member

                </h4>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                ></button>

            </div>

            <!-- FORM -->
            <form
                method="POST"
                action="{{ route(
                    'billing.member.update',
                    $service->id
                ) }}"
            >

                @csrf

                @method('PUT')

                <!-- BODY -->
                <div class="modal-body member-modal-body bg-light">

                    <!-- CUSTOMER INFO -->
                    <div class="member-form-section mb-4">

                        <div
                            class="fw-bold mb-4 d-flex align-items-center gap-2"
                        >

                            <i class="bi bi-person-fill text-primary"></i>

                            Customer Information

                        </div>

                        <div class="row g-3">

                            <div class="col-md-6">

                                <label class="form-label">

                                    Full Name

                                </label>

                                <input
                                    type="text"
                                    name="full_name"
                                    class="form-control"
                                    value="{{ $service->customer->full_name }}"
                                >

                            </div>

                            <div class="col-md-6">

                                <label class="form-label">

                                    Phone

                                </label>

                                <input
                                    type="text"
                                    name="phone"
                                    class="form-control"
                                    value="{{ $service->customer->phone }}"
                                >

                            </div>

                            <div class="col-md-12">

                                <label class="form-label">

                                    Address

                                </label>

                                <textarea
                                    name="address"
                                    class="form-control"
                                    rows="3"
                                >{{ $service->customer->address }}</textarea>

                            </div>

                        </div>

                    </div>

                    <!-- PPP SERVICE -->
                    <div class="member-form-section">

                        <div
                            class="fw-bold mb-4 d-flex align-items-center gap-2"
                        >

                            <i class="bi bi-router-fill text-success"></i>

                            PPP Service

                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">

                                <label class="form-label">

                                    PPP Username

                                </label>

                                <input
                                    type="text"
                                    name="username"
                                    class="form-control"
                                    value="{{ $service->username }}"
                                >

                            </div>

                            <div class="col-md-6">

                                <label class="form-label">
                                    Package
                                </label>

                                @php
                                    /*
                                     * Data lama masih banyak yang service_package_id = null.
                                     * Karena itu selected fallback ke package_name.
                                     */
                                    $selectedPackageId = old(
                                        'package_id',
                                        $service->service_package_id
                                    );
                                @endphp

                                <select
                                    name="package_id"
                                    class="form-select"
                                    required
                                >
                                    <option value="">
                                        Pilih package
                                    </option>

                                    @foreach($packages as $package)
                                        @php
                                            $isSelected =
                                                filled($selectedPackageId)
                                                    ? (string) $selectedPackageId === (string) $package->id
                                                    : (string) $service->package_name === (string) $package->name;
                                        @endphp

                                        <option
                                            value="{{ $package->id }}"
                                            {{ $isSelected ? 'selected' : '' }}
                                        >
                                            {{ $package->name }}
                                            @if(isset($package->price))
                                                — Rp {{ number_format($package->price, 0, ',', '.') }}
                                            @endif
                                        </option>
                                    @endforeach
                                </select>

                                <div class="form-text">
                                    Package, harga layanan, dan profil Radius akan mengikuti package yang dipilih.
                                </div>

                            </div>

                            <div class="col-md-6">

                                <label class="form-label">

                                    PPP Password

                                </label>

                                <input
                                    type="text"
                                    name="password"
                                    class="form-control"
                                    value="{{ $service->password }}"
                                >

                            </div>

                            <div class="col-md-6">

                                <label class="form-label">

                                    NAS Router

                                </label>

                                @php
                                    $availableNas =
                                        $nasOptions
                                        ?? $nasList
                                        ?? $nasRouters
                                        ?? collect();

                                    $currentNasId =
                                        old(
                                            'nas_id',
                                            $service->nas_id
                                            ?? $service->nas?->id
                                        );
                                @endphp

                                <select
                                    name="nas_id"
                                    class="form-select"
                                    required
                                >
                                    <option value="">
                                        Pilih NAS tujuan
                                    </option>

                                    @foreach($availableNas as $nas)

                                        <option
                                            value="{{ $nas->id }}"
                                            {{
                                                (string) $currentNasId
                                                === (string) $nas->id
                                                    ? 'selected'
                                                    : ''
                                            }}
                                        >
                                            {{
                                                $nas->shortname
                                                ?? $nas->name
                                                ?? $nas->nasname
                                                ?? 'NAS #' . $nas->id
                                            }}

                                            @if(
                                                filled(
                                                    $nas->nasname
                                                    ?? $nas->ip_address
                                                    ?? null
                                                )
                                            )
                                                — {{
                                                    $nas->nasname
                                                    ?? $nas->ip_address
                                                }}
                                            @endif
                                        </option>

                                    @endforeach
                                </select>

                                <div class="form-text">
                                    Menentukan router/NAS tujuan autentikasi
                                    dan layanan PPP member ini.
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- FOOTER -->
                <div class="modal-footer member-modal-footer bg-white">

                    <button
                        type="button"
                        class="btn btn-light rounded-4 px-4"
                        data-bs-dismiss="modal"
                    >

                        Close

                    </button>

                    <button
                        type="submit"
                        class="btn btn-primary rounded-4 px-4"
                    >

                        <i class="bi bi-check-circle"></i>

                        Update Member

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<style>

.edit-member-modal .modal-content {

    border-radius: 28px;

    overflow: hidden;

}

.edit-member-modal .form-control,
.edit-member-modal .form-select {

    min-height: 52px;

    border-radius: 14px;

    border: 1px solid #dbe3ee;

}

.edit-member-modal textarea {

    border-radius: 14px;

}

.edit-member-modal label {

    font-weight: 600;

    margin-bottom: 8px;

}


.edit-member-modal .member-form-section {
    padding: 22px;
    border: 1px solid #e8edf3;
    border-radius: 18px;
    background: #fff;
    box-shadow: 0 8px 24px rgba(15, 23, 42, .04);
}

.edit-member-modal .modal-header {
    background: #fff;
}

.edit-member-modal .modal-title i {
    color: #2563eb;
}

.edit-member-modal .form-text {
    margin-top: 7px;
    color: #94a3b8;
    font-size: 11px;
}

.edit-member-modal .btn-primary {
    min-height: 44px;
    font-weight: 700;
}

@media (max-width: 767.98px) {
    .edit-member-modal .member-form-section {
        padding: 18px;
    }

    .edit-member-modal .modal-body {
        padding: 18px;
    }
}

</style>

@endsection