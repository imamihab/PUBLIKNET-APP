@extends('layouts.app')

@section('title', 'WhatsApp Gateway')

@section('content')

<div class="wa-page">

    {{-- PAGE HEADER --}}

    <section class="wa-page-hero">

        <div class="wa-page-hero-content">

            <div>

                <div class="wa-page-badge">
                    <i class="bi bi-whatsapp"></i>
                    Notification Engine
                </div>

                <h1 class="wa-page-title">
                    WhatsApp Gateway
                </h1>

                <p class="wa-page-subtitle">
                    Kelola koneksi perangkat WhatsApp, histori pesan,
                    template, broadcast, dan pengiriman ulang notifikasi
                    dari satu halaman.
                </p>

            </div>

            <div class="wa-page-hero-summary">

                <span>Gateway Status</span>

                <strong id="wa-hero-status">
                    Checking...
                </strong>

                <small>
                    Self-hosted WhatsApp connection
                </small>

            </div>

        </div>

        <div class="wa-header-actions">

            <button
                type="button"
                class="wa-action-btn wa-action-btn-success"
                onclick="generateQR()"
            >
                <i class="bi bi-qr-code"></i>
                Generate QR
            </button>

            <button
                type="button"
                class="wa-action-btn wa-action-btn-danger"
                onclick="disconnectWA()"
            >
                <i class="bi bi-power"></i>
                Disconnect
            </button>

        </div>

    </section>

    @if(session('success'))

        <div class="wa-alert wa-alert-success">
            <i class="bi bi-check-circle-fill"></i>
            <div>{{ session('success') }}</div>
        </div>

    @endif

    @if(session('error'))

        <div class="wa-alert wa-alert-danger">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div>{{ session('error') }}</div>
        </div>

    @endif

    @if($errors->any())

        <div class="wa-alert wa-alert-danger">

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

    <div class="row g-4">

        {{-- LEFT COLUMN --}}

        <div class="col-xl-4">

            <div class="wa-side-stack">

                <section class="wa-card">

                    <div class="wa-card-header">

                        <div class="wa-card-heading">

                            <div class="wa-card-icon wa-card-icon-success">
                                <i class="bi bi-link-45deg"></i>
                            </div>

                            <div>

                                <h2>
                                    Connection Status
                                </h2>

                                <p>
                                    Scan a QR code to connect WhatsApp.
                                </p>

                            </div>

                        </div>

                    </div>

                    <div class="wa-connection-body">

                        <div
                            id="connection-status"
                            class="wa-connection-status"
                        >
                            <span class="wa-status-pill wa-status-neutral">
                                <i class="bi bi-circle-fill"></i>
                                DISCONNECTED
                            </span>
                        </div>

                        <div
                            id="qr-container"
                            class="wa-qr-container"
                        >
                            <div class="wa-qr-empty">

                                <div class="wa-qr-empty-icon">
                                    <i class="bi bi-qr-code"></i>
                                </div>

                                <strong>
                                    QR Not Generated
                                </strong>

                                <span>
                                    Click Generate QR to start pairing.
                                </span>

                            </div>
                        </div>

                    </div>

                </section>

                <section class="wa-card">

                    <div class="wa-card-header">

                        <div class="wa-card-heading">

                            <div class="wa-card-icon">
                                <i class="bi bi-phone"></i>
                            </div>

                            <div>

                                <h2>
                                    Device Information
                                </h2>

                                <p>
                                    Details of the connected WhatsApp device.
                                </p>

                            </div>

                        </div>

                    </div>

                    <div class="wa-device-list">

                        <div class="wa-device-row">

                            <div>
                                <span>WhatsApp Name</span>
                                <strong id="wa-name">-</strong>
                            </div>

                            <i class="bi bi-person-circle"></i>

                        </div>

                        <div class="wa-device-row">

                            <div>
                                <span>WhatsApp JID</span>
                                <strong id="wa-jid">-</strong>
                            </div>

                            <i class="bi bi-at"></i>

                        </div>

                        <div class="wa-device-row">

                            <div>
                                <span>Connection</span>
                                <strong id="wa-connection">DISCONNECTED</strong>
                            </div>

                            <i class="bi bi-broadcast-pin"></i>

                        </div>

                    </div>

                </section>

            </div>

        </div>

        {{-- RIGHT COLUMN --}}

        <div class="col-xl-8">

            <section class="wa-card h-100">

                <div class="wa-card-header wa-history-header">

                    <div class="wa-card-heading">

                        <div class="wa-card-icon">
                            <i class="bi bi-chat-left-text"></i>
                        </div>

                        <div>

                            <h2>
                                Historical Chat
                            </h2>

                            <p>
                                Review sent and failed WhatsApp messages.
                            </p>

                        </div>

                    </div>

                    <div class="wa-history-actions">

                        <form
                            method="POST"
                            action="/settings/whatsapp/resend"
                            id="resendForm"
                            class="d-inline"
                        >
                            @csrf

                            <button
                                type="submit"
                                class="wa-small-btn wa-small-btn-primary"
                            >
                                <i class="bi bi-arrow-repeat"></i>
                                Resend
                            </button>
                        </form>

                        <form
                            method="POST"
                            action="/settings/whatsapp/delete"
                            id="deleteForm"
                            class="d-inline"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="wa-small-btn wa-small-btn-danger"
                            >
                                <i class="bi bi-trash"></i>
                                Delete
                            </button>
                        </form>

                        <button
                            type="button"
                            class="wa-small-btn wa-small-btn-success"
                            data-bs-toggle="modal"
                            data-bs-target="#broadcastModal"
                        >
                            <i class="bi bi-broadcast"></i>
                            Broadcast
                        </button>

                        <a
                            href="/settings/whatsapp/templates"
                            class="wa-small-btn wa-small-btn-dark"
                        >
                            <i class="bi bi-chat-square-text"></i>
                            Template
                        </a>

                    </div>

                </div>

                <div class="wa-table-wrap">

                    <div class="table-responsive">

                        <table class="table wa-table align-middle mb-0">

                            <thead>

                                <tr>

                                    <th class="wa-checkbox-column">
                                        <input
                                            type="checkbox"
                                            id="main-checkbox"
                                            class="form-check-input"
                                        >
                                    </th>

                                    <th>Customer</th>
                                    <th>Number</th>
                                    <th>Message</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th class="text-end">Action</th>

                                </tr>

                            </thead>

                            <tbody>

                                @forelse($logs as $log)

                                    <tr>

                                        <td>

                                            <input
                                                type="checkbox"
                                                class="form-check-input message-checkbox"
                                                value="{{ $log->id }}"
                                                data-status="{{ $log->status }}"
                                                @if($log->status === 'SENT')
                                                    title="Pesan SENT tidak akan dipilih oleh Select All untuk resend."
                                                @endif
                                            >

                                        </td>

                                        <td>

                                            <div class="wa-customer-cell">

                                                <div class="wa-customer-avatar">
                                                    {{
                                                        strtoupper(
                                                            mb_substr(
                                                                trim(
                                                                    $log->customer_name
                                                                    ?? 'C'
                                                                ),
                                                                0,
                                                                1
                                                            )
                                                        )
                                                    }}
                                                </div>

                                                <strong>
                                                    {{ $log->customer_name ?? '-' }}
                                                </strong>

                                            </div>

                                        </td>

                                        <td>
                                            <span class="wa-phone">
                                                {{ $log->phone_number ?? '-' }}
                                            </span>
                                        </td>

                                        <td>
                                            <div class="wa-message-preview">
                                                {{ $log->message ?? '-' }}
                                            </div>
                                        </td>

                                        <td>

                                            @if($log->status === 'SENT')

                                                <span class="wa-log-status wa-log-status-success">
                                                    <i class="bi bi-check-circle-fill"></i>
                                                    SENT
                                                </span>

                                            @else

                                                <span class="wa-log-status wa-log-status-danger">
                                                    <i class="bi bi-x-circle-fill"></i>
                                                    FAILED
                                                </span>

                                            @endif

                                        </td>

                                        <td>
                                            <span class="wa-created">
                                                {{
                                                    optional(
                                                        $log->created_at
                                                    )->format(
                                                        'd M Y H:i:s'
                                                    ) ?? '-'
                                                }}
                                            </span>
                                        </td>

                                        <td class="text-end">

                                            <div class="wa-row-actions">

                                                <button
                                                    type="button"
                                                    class="wa-reminder-btn"
                                                    data-log-id="{{ $log->id }}"
                                                    data-log-status="{{ $log->status }}"
                                                    data-customer="{{ $log->customer_name ?? '-' }}"
                                                    title="{{
                                                        $log->status === 'FAILED'
                                                            ? 'Kirim ulang reminder ini'
                                                            : 'Reminder hanya dapat dikirim ulang untuk pesan FAILED'
                                                    }}"
                                                    @if($log->status !== 'FAILED')
                                                        disabled
                                                    @endif
                                                >
                                                    <i class="bi bi-bell"></i>
                                                    Reminder
                                                </button>

                                                <button
                                                    type="button"
                                                    class="wa-detail-btn log-detail-button"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#logDetailModal"
                                                    data-customer="{{ $log->customer_name ?? '-' }}"
                                                    data-phone="{{ $log->phone_number ?? '-' }}"
                                                    data-reference="{{ $log->reference ?? '-' }}"
                                                    data-message="{{ $log->message ?? '-' }}"
                                                    data-status="{{ $log->status ?? 'UNKNOWN' }}"
                                                    data-created-at="{{
                                                        optional(
                                                            $log->created_at
                                                        )->format(
                                                            'Y-m-d H:i:s'
                                                        ) ?? '-'
                                                    }}"
                                                >
                                                    Detail
                                                </button>

                                            </div>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="7">

                                            <div class="wa-empty-state">

                                                <div class="wa-empty-icon">
                                                    <i class="bi bi-chat-dots"></i>
                                                </div>

                                                <strong>
                                                    No historical message
                                                </strong>

                                                <span>
                                                    WhatsApp message logs will
                                                    appear here.
                                                </span>

                                            </div>

                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </section>

        </div>

    </div>

</div>

<style>
    .wa-page {
        padding-bottom: 28px;
    }

    .wa-page-hero {
        position: relative;
        overflow: hidden;
        margin-bottom: 20px;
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

    .wa-page-hero::before,
    .wa-page-hero::after {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, .08);
        content: "";
    }

    .wa-page-hero::before {
        top: -100px;
        right: 150px;
        width: 240px;
        height: 240px;
    }

    .wa-page-hero::after {
        right: -65px;
        bottom: -145px;
        width: 320px;
        height: 320px;
    }

    .wa-page-hero-content {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .wa-page-badge {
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

    .wa-page-title {
        margin: 0 0 7px;
        color: #ffffff;
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .wa-page-subtitle {
        max-width: 720px;
        margin: 0;
        color: rgba(255, 255, 255, .76);
        font-size: 13px;
        line-height: 1.7;
    }

    .wa-page-hero-summary {
        min-width: 255px;
        padding: 18px 20px;
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 17px;
        background: rgba(255, 255, 255, .12);
        backdrop-filter: blur(10px);
    }

    .wa-page-hero-summary span,
    .wa-page-hero-summary small {
        display: block;
        color: rgba(255, 255, 255, .70);
        font-size: 9px;
    }

    .wa-page-hero-summary strong {
        display: block;
        margin: 5px 0;
        color: #ffffff;
        font-size: 22px;
        font-weight: 800;
    }

    .wa-header-actions {
        position: relative;
        z-index: 2;
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        margin-top: 20px;
        padding-top: 18px;
        border-top: 1px solid rgba(255, 255, 255, .13);
    }

    .wa-action-btn,
    .wa-small-btn,
    .wa-detail-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        border: 0;
        text-decoration: none;
        font-weight: 800;
    }

    .wa-action-btn {
        min-height: 42px;
        padding: 0 15px;
        border-radius: 11px;
        font-size: 11px;
    }

    .wa-action-btn-success {
        border: 1px solid rgba(255, 255, 255, .18);
        background: #16a34a;
        color: #ffffff;
        box-shadow: 0 10px 22px rgba(22, 163, 74, .22);
    }

    .wa-action-btn-danger {
        border: 1px solid rgba(255, 255, 255, .28);
        background: rgba(255, 255, 255, .12);
        color: #ffffff;
    }

    .wa-action-btn-danger:hover {
        border-color: #fecaca;
        background: #fff1f2;
        color: #dc2626;
    }

    .wa-action-btn:hover {
        transform: translateY(-1px);
    }

    .wa-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 16px;
        padding: 13px 15px;
        border-radius: 13px;
        font-size: 11px;
        line-height: 1.6;
    }

    .wa-alert-success {
        border: 1px solid #bbf7d0;
        background: #f0fdf4;
        color: #15803d;
    }

    .wa-alert-danger {
        border: 1px solid #fecaca;
        background: #fff7f7;
        color: #b91c1c;
    }

    .wa-side-stack {
        display: grid;
        gap: 16px;
    }

    .wa-card {
        overflow: hidden;
        border: 1px solid #e6ebf2;
        border-radius: 18px;
        background: #ffffff;
        box-shadow: 0 8px 24px rgba(15, 23, 42, .05);
    }

    .wa-card-header {
        padding: 18px 20px;
        border-bottom: 1px solid #eef2f7;
    }

    .wa-card-heading {
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .wa-card-icon {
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

    .wa-card-icon-success {
        background: #dcfce7;
        color: #16a34a;
    }

    .wa-card-heading h2 {
        margin: 0 0 3px;
        color: #0f172a;
        font-size: 15px;
        font-weight: 800;
    }

    .wa-card-heading p {
        margin: 0;
        color: #64748b;
        font-size: 10px;
        line-height: 1.6;
    }

    .wa-connection-body {
        padding: 20px;
        text-align: center;
    }

    .wa-connection-status {
        margin-bottom: 16px;
    }

    .wa-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 11px;
        border-radius: 999px;
        font-size: 9px;
        font-weight: 800;
    }

    .wa-status-pill i {
        font-size: 6px;
    }

    .wa-status-neutral {
        background: #e2e8f0;
        color: #475569;
    }

    .wa-qr-container {
        min-height: 230px;
    }

    .wa-qr-empty {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        min-height: 230px;
        padding: 24px;
        border: 1px dashed #cbd5e1;
        border-radius: 15px;
        background: #f8fafc;
    }

    .wa-qr-empty-icon,
    .wa-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 56px;
        height: 56px;
        margin-bottom: 12px;
        border-radius: 16px;
        background: #e2e8f0;
        color: #64748b;
        font-size: 22px;
    }

    .wa-qr-empty strong,
    .wa-empty-state strong {
        margin-bottom: 4px;
        color: #334155;
        font-size: 12px;
    }

    .wa-qr-empty span,
    .wa-empty-state span {
        color: #94a3b8;
        font-size: 10px;
    }

    .wa-device-list {
        padding: 5px 20px 14px;
    }

    .wa-device-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 13px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .wa-device-row:last-child {
        border-bottom: 0;
    }

    .wa-device-row span,
    .wa-device-row strong {
        display: block;
    }

    .wa-device-row span {
        margin-bottom: 3px;
        color: #94a3b8;
        font-size: 8px;
        font-weight: 800;
        letter-spacing: .04em;
        text-transform: uppercase;
    }

    .wa-device-row strong {
        max-width: 250px;
        color: #0f172a;
        font-size: 11px;
        overflow-wrap: anywhere;
    }

    .wa-device-row > i {
        color: #cbd5e1;
        font-size: 17px;
    }

    .wa-history-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
    }

    .wa-history-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
    }

    .wa-small-btn {
        min-height: 34px;
        padding: 0 10px;
        border-radius: 9px;
        font-size: 9px;
    }

    .wa-small-btn-primary {
        background: #dbeafe;
        color: #2563eb;
    }

    .wa-small-btn-danger {
        background: #fee2e2;
        color: #dc2626;
    }

    .wa-small-btn-success {
        background: #dcfce7;
        color: #15803d;
    }

    .wa-small-btn-dark {
        background: #e2e8f0;
        color: #334155;
    }

    .wa-small-btn:hover {
        filter: brightness(.97);
        transform: translateY(-1px);
    }

    .wa-table-wrap {
        overflow: hidden;
    }

    .wa-table thead th {
        padding: 11px 12px;
        border-bottom: 1px solid #e6ebf2;
        background: #f8fafc;
        color: #64748b;
        font-size: 8px;
        font-weight: 800;
        letter-spacing: .05em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .wa-table tbody td {
        padding: 12px;
        border-color: #eef2f7;
        color: #334155;
        font-size: 10px;
        vertical-align: middle;
    }

    .wa-table tbody tr:hover {
        background: #fbfdff;
    }

    .wa-checkbox-column {
        width: 42px;
    }

    .wa-customer-cell {
        display: flex;
        align-items: center;
        gap: 9px;
        min-width: 150px;
    }

    .wa-customer-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        min-width: 30px;
        height: 30px;
        border-radius: 9px;
        background: #dbeafe;
        color: #2563eb;
        font-size: 10px;
        font-weight: 800;
    }

    .wa-customer-cell strong {
        color: #0f172a;
        font-size: 10px;
    }

    .wa-phone,
    .wa-created {
        white-space: nowrap;
    }

    .wa-phone {
        color: #334155;
        font-weight: 700;
    }

    .wa-created {
        color: #64748b;
        font-size: 9px;
    }

    .wa-message-preview {
        display: -webkit-box;
        min-width: 190px;
        max-width: 320px;
        overflow: hidden;
        color: #64748b;
        line-height: 1.55;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
    }

    .wa-log-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 8px;
        border-radius: 999px;
        font-size: 8px;
        font-weight: 800;
    }

    .wa-log-status-success {
        background: #dcfce7;
        color: #15803d;
    }

    .wa-log-status-danger {
        background: #fee2e2;
        color: #b91c1c;
    }

    .wa-row-actions {
        display: inline-flex;
        align-items: center;
        justify-content: flex-end;
        gap: 6px;
        white-space: nowrap;
    }

    .wa-reminder-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        min-height: 31px;
        padding: 0 10px;
        border: 0;
        border-radius: 8px;
        background: #fff7ed;
        color: #ea580c;
        font-size: 8px;
        font-weight: 800;
    }

    .wa-reminder-btn:hover:not(:disabled) {
        background: #ea580c;
        color: #ffffff;
    }

    .wa-reminder-btn:disabled {
        cursor: not-allowed;
        background: #f1f5f9;
        color: #94a3b8;
        opacity: .75;
    }

    .wa-detail-btn {
        min-height: 31px;
        padding: 0 10px;
        border-radius: 8px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 8px;
    }

    .wa-detail-btn:hover {
        background: #2563eb;
        color: #ffffff;
    }

    .wa-empty-state {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        min-height: 280px;
        padding: 30px;
        text-align: center;
    }

    #qr-container img {
        display: block;
        max-width: 100%;
        margin: 0 auto;
    }

    #qr-container .alert,
    #qr-container .border {
        font-size: 10px;
    }

    @media (max-width: 991.98px) {
        .wa-page-hero-content,
        .wa-history-header {
            align-items: stretch;
            flex-direction: column;
        }

        .wa-page-hero-summary {
            width: 100%;
            min-width: 0;
        }

        .wa-header-actions,
        .wa-history-actions {
            width: 100%;
        }

        .wa-action-btn {
            flex: 1 1 auto;
        }
    }

    @media (max-width: 575.98px) {
        .wa-page-hero {
            padding: 22px;
        }

        .wa-page-title {
            font-size: 24px;
        }

        .wa-action-btn {
            flex: 1 1 100%;
        }

        .wa-small-btn {
            flex: 1 1 calc(50% - 7px);
        }
    }
</style>

<div
    class="modal fade"
    id="appAlertModal"
    tabindex="-1"
    aria-labelledby="appAlertModalLabel"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-0 pb-0">
                <div class="d-flex align-items-center gap-3">
                    <div
                        id="appAlertIcon"
                        class="d-flex align-items-center justify-content-center rounded-circle"
                        style="
                            width: 46px;
                            height: 46px;
                            background: rgba(13, 110, 253, .12);
                        "
                    >
                        <i class="bi bi-info-circle-fill fs-4 text-primary"></i>
                    </div>

                    <div>
                        <h5
                            class="modal-title fw-bold mb-1"
                            id="appAlertModalLabel"
                        >
                            Informasi
                        </h5>

                        <small
                            class="text-muted"
                            id="appAlertSubtitle"
                        >
                            PublikNet WhatsApp
                        </small>
                    </div>
                </div>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close"
                ></button>
            </div>

            <div class="modal-body pt-4 pb-4">
                <p
                    id="appAlertMessage"
                    class="mb-0 text-secondary"
                    style="line-height: 1.7;"
                >
                    -
                </p>
            </div>

            <div class="modal-footer border-0 pt-0">
                <button
                    type="button"
                    class="btn btn-primary px-4 rounded-3"
                    data-bs-dismiss="modal"
                    id="appAlertOkButton"
                >
                    Mengerti
                </button>
            </div>
        </div>
    </div>
</div>


<div
    class="modal fade"
    id="appConfirmModal"
    tabindex="-1"
    aria-labelledby="appConfirmModalLabel"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">

            <div class="modal-header border-0 pb-0">

                <div class="d-flex align-items-center gap-3">

                    <div
                        id="appConfirmIcon"
                        class="d-flex align-items-center justify-content-center rounded-circle"
                        style="
                            width: 46px;
                            min-width: 46px;
                            height: 46px;
                            background: rgba(220, 53, 69, .12);
                        "
                    >
                        <i class="bi bi-exclamation-triangle-fill fs-4 text-danger"></i>
                    </div>

                    <div>

                        <h5
                            class="modal-title fw-bold mb-1"
                            id="appConfirmModalLabel"
                        >
                            Konfirmasi
                        </h5>

                        <small class="text-muted">
                            PublikNet WhatsApp
                        </small>

                    </div>

                </div>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close"
                ></button>

            </div>

            <div class="modal-body pt-4 pb-4">

                <p
                    id="appConfirmMessage"
                    class="mb-0 text-secondary"
                    style="line-height: 1.7;"
                >
                    Apakah Anda yakin?
                </p>

            </div>

            <div class="modal-footer border-0 pt-0">

                <button
                    type="button"
                    class="btn btn-light border px-4 rounded-3"
                    data-bs-dismiss="modal"
                    id="appConfirmCancelButton"
                >
                    Batal
                </button>

                <button
                    type="button"
                    class="btn btn-danger px-4 rounded-3"
                    id="appConfirmOkButton"
                >
                    Ya, Lanjutkan
                </button>

            </div>

        </div>
    </div>
</div>

<script>

function showAppConfirm(
    message,
    options = {}
) {
    return new Promise(function (resolve) {
        const modalElement =
            document.getElementById(
                'appConfirmModal'
            );

        if (!modalElement) {
            resolve(false);
            return;
        }

        const titleElement =
            document.getElementById(
                'appConfirmModalLabel'
            );

        const messageElement =
            document.getElementById(
                'appConfirmMessage'
            );

        const okButton =
            document.getElementById(
                'appConfirmOkButton'
            );

        const cancelButton =
            document.getElementById(
                'appConfirmCancelButton'
            );

        const iconElement =
            document.getElementById(
                'appConfirmIcon'
            );

        const config = {
            danger: {
                title: 'Konfirmasi Hapus',
                icon: 'bi-trash3-fill',
                textClass: 'text-danger',
                buttonClass: 'btn-danger',
                background: 'rgba(220, 53, 69, .12)',
                confirmText: 'Ya, Hapus',
            },
            warning: {
                title: 'Konfirmasi',
                icon: 'bi-exclamation-triangle-fill',
                textClass: 'text-warning',
                buttonClass: 'btn-warning',
                background: 'rgba(255, 193, 7, .16)',
                confirmText: 'Ya, Lanjutkan',
            },
            primary: {
                title: 'Konfirmasi Kirim Ulang',
                icon: 'bi-arrow-repeat',
                textClass: 'text-primary',
                buttonClass: 'btn-primary',
                background: 'rgba(13, 110, 253, .12)',
                confirmText: 'Ya, Kirim Ulang',
            },
        };

        const selected =
            config[options.type] || config.warning;

        titleElement.textContent =
            options.title || selected.title;

        messageElement.textContent =
            message;

        okButton.textContent =
            options.confirmText
            || selected.confirmText;

        cancelButton.textContent =
            options.cancelText || 'Batal';

        okButton.className =
            `btn ${selected.buttonClass} px-4 rounded-3`;

        iconElement.style.background =
            selected.background;

        iconElement.innerHTML = `
            <i class="bi ${selected.icon} fs-4 ${selected.textClass}"></i>
        `;

        const modal =
            bootstrap.Modal.getOrCreateInstance(
                modalElement
            );

        let finished = false;

        const cleanup = function () {
            okButton.removeEventListener(
                'click',
                handleConfirm
            );

            modalElement.removeEventListener(
                'hidden.bs.modal',
                handleHidden
            );
        };

        const complete = function (result) {
            if (finished) {
                return;
            }

            finished = true;
            cleanup();
            resolve(result);
        };

        const handleConfirm = function () {
            complete(true);
            modal.hide();
        };

        const handleHidden = function () {
            complete(false);
        };

        okButton.addEventListener(
            'click',
            handleConfirm
        );

        modalElement.addEventListener(
            'hidden.bs.modal',
            handleHidden
        );

        modal.show();
    });
}

function showAppAlert(
    message,
    type = 'info',
    title = null
)
{
    const modalElement =
        document.getElementById('appAlertModal');

    if (!modalElement) {
        return;
    }

    const titleElement =
        document.getElementById('appAlertModalLabel');

    const messageElement =
        document.getElementById('appAlertMessage');

    const iconElement =
        document.getElementById('appAlertIcon');

    const okButton =
        document.getElementById('appAlertOkButton');

    const config = {
        info: {
            title: 'Informasi',
            icon: 'bi-info-circle-fill',
            textClass: 'text-primary',
            buttonClass: 'btn-primary',
            background: 'rgba(13, 110, 253, .12)',
        },
        warning: {
            title: 'Perhatian',
            icon: 'bi-exclamation-triangle-fill',
            textClass: 'text-warning',
            buttonClass: 'btn-warning',
            background: 'rgba(255, 193, 7, .16)',
        },
        error: {
            title: 'Gagal',
            icon: 'bi-x-circle-fill',
            textClass: 'text-danger',
            buttonClass: 'btn-danger',
            background: 'rgba(220, 53, 69, .12)',
        },
        success: {
            title: 'Berhasil',
            icon: 'bi-check-circle-fill',
            textClass: 'text-success',
            buttonClass: 'btn-success',
            background: 'rgba(25, 135, 84, .12)',
        },
    };

    const selected =
        config[type] || config.info;

    titleElement.textContent =
        title || selected.title;

    messageElement.textContent =
        message;

    iconElement.style.background =
        selected.background;

    iconElement.innerHTML = `
        <i class="bi ${selected.icon} fs-4 ${selected.textClass}"></i>
    `;

    okButton.className =
        `btn ${selected.buttonClass} px-4 rounded-3`;

    bootstrap.Modal
        .getOrCreateInstance(modalElement)
        .show();
}

const WA_GATEWAY_STATUS_URL =
    @json(route('settings.whatsapp.gateway.status', [], false));

const WA_GATEWAY_QR_URL =
    @json(route('settings.whatsapp.gateway.qr', [], false));

const WA_GATEWAY_DISCONNECT_URL =
    @json(route('settings.whatsapp.gateway.disconnect', [], false));

const CSRF_TOKEN =
    @json(csrf_token());

const connectionStatusElement =
    document.getElementById(
        'connection-status'
    );

const qrContainerElement =
    document.getElementById(
        'qr-container'
    );

const waConnectionElement =
    document.getElementById(
        'wa-connection'
    );

const waJidElement =
    document.getElementById(
        'wa-jid'
    );

const waNameElement =
    document.getElementById(
        'wa-name'
    );

const waHeroStatusElement =
    document.getElementById(
        'wa-hero-status'
    );

let gatewayPollingActive = false;
let gatewayRequestRunning = false;

/*
|--------------------------------------------------------------------------
| DISPLAY QR
|--------------------------------------------------------------------------
*/

function showQRCode(qr)
{
    if (
        !qr
        ||
        !qr.startsWith(
            'data:image/'
        )
    ) {
        return;
    }

    qrContainerElement.innerHTML = `
        <div class="border rounded-4 p-3 bg-white">
            <img
                src="${qr}"
                alt="WhatsApp QR Code"
                class="img-fluid rounded-4"
                style="
                    width: 100%;
                    max-width: 320px;
                "
            >

            <div class="small text-muted mt-3">
                Scan QR menggunakan menu Linked Devices
                pada aplikasi WhatsApp.
            </div>
        </div>
    `;
}

/*
|--------------------------------------------------------------------------
| DISPLAY CONNECTED
|--------------------------------------------------------------------------
*/

function showConnectedStatus(data)
{
    connectionStatusElement.innerHTML = `
        <span class="wa-status-pill wa-log-status-success">
            <i class="bi bi-circle-fill"></i>
            CONNECTED
        </span>
    `;

    waConnectionElement.textContent =
        'CONNECTED';

    if (waHeroStatusElement) {
        waHeroStatusElement.textContent =
            'Connected';
    }

    waJidElement.textContent =
        data?.device?.jid ?? '-';

    waNameElement.textContent =
        data?.device?.name ?? '-';

    qrContainerElement.innerHTML = `
        <div class="alert alert-success rounded-4 mb-0">
            <i class="bi bi-check-circle me-2"></i>
            WhatsApp Connected
        </div>
    `;
}

/*
|--------------------------------------------------------------------------
| DISPLAY DISCONNECTED
|--------------------------------------------------------------------------
*/

function showDisconnectedStatus()
{
    connectionStatusElement.innerHTML = `
        <span class="wa-status-pill wa-log-status-danger">
            <i class="bi bi-circle-fill"></i>
            DISCONNECTED
        </span>
    `;

    waConnectionElement.textContent =
        'DISCONNECTED';

    if (waHeroStatusElement) {
        waHeroStatusElement.textContent =
            'Disconnected';
    }

    waJidElement.textContent =
        '-';

    waNameElement.textContent =
        '-';
}

/*
|--------------------------------------------------------------------------
| DISPLAY GATEWAY ERROR
|--------------------------------------------------------------------------
*/

function showGatewayError(message)
{
    connectionStatusElement.innerHTML = `
        <span class="wa-status-pill bg-warning-subtle text-warning-emphasis">
            <i class="bi bi-circle-fill"></i>
            GATEWAY UNREACHABLE
        </span>
    `;

    waConnectionElement.textContent =
        'UNREACHABLE';

    if (waHeroStatusElement) {
        waHeroStatusElement.textContent =
            'Unreachable';
    }

    waJidElement.textContent =
        '-';

    waNameElement.textContent =
        '-';

    qrContainerElement.innerHTML = `
        <div class="alert alert-danger rounded-4 mb-0">
            ${message}
        </div>
    `;
}

/*
|--------------------------------------------------------------------------
| LOAD STATUS VIA LARAVEL PROXY
|--------------------------------------------------------------------------
*/

async function loadStatus()
{
    try {
        const response = await fetch(
            WA_GATEWAY_STATUS_URL,
            {
                method: 'GET',
                headers: {
                    'Accept':
                        'application/json',

                    'X-Requested-With':
                        'XMLHttpRequest'
                },
                cache: 'no-store',
                credentials: 'same-origin'
            }
        );

        const contentType =
            response.headers.get('content-type') || '';

        if (!contentType.includes('application/json')) {
            throw new Error(
                'Respons status bukan JSON. HTTP '
                + response.status
            );
        }

        const data = await response.json();

        if (!response.ok) {
            throw new Error(
                data?.message
                ?? data?.error
                ?? 'HTTP ' + response.status
            );
        }

        if (data.connected) {
            showConnectedStatus(
                data
            );
        } else {
            showDisconnectedStatus();
        }

        return data;
    } catch (error) {
        console.error(
            'Failed loading WhatsApp status:',
            error
        );

        showGatewayError(
            'Gagal mengambil status WhatsApp Gateway.'
        );

        return null;
    }
}

/*
|--------------------------------------------------------------------------
| LOAD QR VIA LARAVEL PROXY
|--------------------------------------------------------------------------
*/

async function loadQR()
{
    try {
        const response = await fetch(
            WA_GATEWAY_QR_URL,
            {
                method: 'GET',
                headers: {
                    'Accept':
                        'application/json',

                    'X-Requested-With':
                        'XMLHttpRequest'
                },
                cache: 'no-store',
                credentials: 'same-origin'
            }
        );

        const contentType =
            response.headers.get('content-type') || '';

        if (!contentType.includes('application/json')) {
            throw new Error(
                'Respons QR bukan JSON. HTTP '
                + response.status
            );
        }

        const data = await response.json();

        if (!response.ok) {
            throw new Error(
                data?.message
                ?? data?.error
                ?? 'HTTP ' + response.status
            );
        }

        if (data.qr) {
            showQRCode(
                data.qr
            );

            return true;
        }

        qrContainerElement.innerHTML = `
            <div class="border rounded-4 p-5 bg-light">
                <div
                    class="spinner-border spinner-border-sm me-2"
                    role="status"
                ></div>

                Menunggu QR dari WhatsApp Gateway...
            </div>
        `;

        return false;
    } catch (error) {
        console.error(
            'Failed loading WhatsApp QR:',
            error
        );

        showGatewayError(
            'Gagal mengambil QR dari WhatsApp Gateway.'
        );

        return false;
    }
}

/*
|--------------------------------------------------------------------------
| GENERATE / REFRESH QR
|--------------------------------------------------------------------------
*/

async function generateQR()
{
    const status =
        await loadStatus();

    if (status?.connected) {
        showAppAlert(
            'WhatsApp sudah terhubung dan siap digunakan.',
            'info',
            'Sudah Terhubung'
        );

        return;
    }

    qrContainerElement.innerHTML = `
        <div class="border rounded-4 p-5 bg-light">
            <div
                class="spinner-border spinner-border-sm me-2"
                role="status"
            ></div>

            Mengambil QR...
        </div>
    `;

    await loadQR();
}

/*
|--------------------------------------------------------------------------
| DISCONNECT WHATSAPP
|--------------------------------------------------------------------------
*/

async function disconnectWA()
{
    const confirmed = await showAppConfirm(
        'Putuskan koneksi WhatsApp Gateway dari perangkat ini?',
        {
            type: 'warning',
            title: 'Putuskan WhatsApp',
            confirmText: 'Ya, Putuskan'
        }
    );

    if (!confirmed) {
        return;
    }

    try {
        const response = await fetch(
            WA_GATEWAY_DISCONNECT_URL,
            {
                method: 'POST',
                headers: {
                    'Accept':
                        'application/json',

                    'Content-Type':
                        'application/json',

                    'X-CSRF-TOKEN':
                        CSRF_TOKEN,

                    'X-Requested-With':
                        'XMLHttpRequest'
                },
                credentials: 'same-origin',
                body: JSON.stringify({})
            }
        );

        const contentType =
            response.headers.get('content-type') || '';

        if (!contentType.includes('application/json')) {
            throw new Error(
                'Respons disconnect bukan JSON. HTTP '
                + response.status
            );
        }

        const data = await response.json();

        if (!response.ok) {
            throw new Error(
                data?.message
                ?? data?.error
                ?? 'HTTP ' + response.status
            );
        }

        showDisconnectedStatus();

        qrContainerElement.innerHTML = `
            <div class="border rounded-4 p-5 bg-light">
                Menunggu QR baru...
            </div>
        `;

        setTimeout(
            loadQR,
            2000
        );
    } catch (error) {
        console.error(
            'Failed disconnecting WhatsApp:',
            error
        );

        showAppAlert(
            error?.message
            ?? 'Gagal memutuskan WhatsApp Gateway.',
            'error',
            'Disconnect Gagal'
        );
    }
}

/*
|--------------------------------------------------------------------------
| SELECT ALL MESSAGE
|--------------------------------------------------------------------------
*/

document.getElementById(
    'main-checkbox'
)?.addEventListener(
    'change',
    function () {
        const checked =
            this.checked;

        document.querySelectorAll(
            '.message-checkbox'
        ).forEach(
            function (item) {
                const isFailed =
                    item.dataset.status === 'FAILED';

                item.checked =
                    checked && isFailed;
            }
        );
    }
);

/*
|--------------------------------------------------------------------------
| INITIAL LOAD
|--------------------------------------------------------------------------
*/

document.addEventListener(
    'DOMContentLoaded',
    async function () {
        const status =
            await loadStatus();

        if (!status?.connected) {
            await loadQR();
        }

        gatewayPollingActive =
            true;
    }
);

/*
|--------------------------------------------------------------------------
| PERIODIC REFRESH
|--------------------------------------------------------------------------
|
| Tidak menggunakan Socket.IO langsung dari browser.
| Browser mengambil status dan QR melalui route proxy Laravel.
|
*/

setInterval(
    async function () {
        if (
            !gatewayPollingActive
            || gatewayRequestRunning
            || document.visibilityState !== 'visible'
        ) {
            return;
        }

        gatewayRequestRunning = true;

        try {
            const status =
                await loadStatus();

            if (!status?.connected) {
                await loadQR();
            }
        } finally {
            gatewayRequestRunning = false;
        }
    },
    5000
);
</script>

<div
    class="modal fade"
    id="broadcastModal"
    tabindex="-1"
>

    <div class="modal-dialog modal-lg">

        <div class="modal-content rounded-4 border-0">

            <form
                method="POST"
                action="/settings/whatsapp/broadcast"
            >

                @csrf

                <div class="modal-header">

                    <h5 class="modal-title">

                        Broadcast Message

                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                    ></button>

                </div>

                <div class="modal-body">

                    <div class="mb-3">

                        <label class="form-label">

                            Target Member

                        </label>

                        <select
                            class="form-select"
                            name="target"
                            required
                        >

                            <option value="ALL">

                                ALL MEMBER

                            </option>

                            <option value="ACTIVE">

                                ACTIVE MEMBER

                            </option>

                            <option value="SUSPEND">

                                SUSPEND MEMBER

                            </option>

                            <option value="UNPAID">

                                UNPAID MEMBER

                            </option>

                        </select>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">

                            Message

                        </label>

                        <textarea
                            class="form-control"
                            rows="6"
                            name="message"
                            required
                        ></textarea>

                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        class="btn btn-success rounded-3"
                    >

                        Send Broadcast

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<div
    class="modal fade"
    id="logDetailModal"
    tabindex="-1"
>

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content border-0 rounded-4 shadow-lg">

            <div class="modal-header border-0">

                <h4
                    class="modal-title fw-bold"
                    id="detail-title"
                >

                    WhatsApp Detail

                </h4>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                ></button>

            </div>

            <div class="modal-body p-4">

                <div class="mb-3">

                    <div class="row mb-2">

                        <div class="col-3 text-muted fw-semibold">

                            To

                        </div>

                        <div class="col-9">

                            :
                            <span id="detail-phone"></span>

                        </div>

                    </div>

                    <div class="row mb-2">

                        <div class="col-3 text-muted fw-semibold">

                            Customer

                        </div>

                        <div class="col-9">

                            :
                            <span id="detail-customer"></span>

                        </div>

                    </div>

                    <div class="row mb-2">

                        <div class="col-3 text-muted fw-semibold">

                            Subject

                        </div>

                        <div class="col-9">

                            :
                            <span id="detail-reference"></span>

                        </div>

                    </div>

                    <div class="row mb-2">

                        <div class="col-3 text-muted fw-semibold">

                            Status

                        </div>

                        <div class="col-9">

                            :
                            <span id="detail-status"></span>

                        </div>

                    </div>

                    <div class="row mb-2">

                        <div class="col-3 text-muted fw-semibold">

                            Created At

                        </div>

                        <div class="col-9">

                            :
                            <span id="detail-created-at"></span>

                        </div>

                    </div>

                </div>

                <div class="border rounded-4 p-4 bg-light">

                    <div
                        id="detail-message"
                        style="
                            white-space: pre-wrap;
                            line-height: 1.8;
                        "
                    ></div>

                </div>

            </div>

            <div class="modal-footer border-0">

                <button
                    type="button"
                    class="btn btn-primary rounded-3"
                    data-bs-dismiss="modal"
                >

                    Close

                </button>

            </div>

        </div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll(
        '.log-detail-button'
    ).forEach(function (button) {
        button.addEventListener(
            'click',
            function () {
                const customer =
                    this.dataset.customer || '-';

                const phone =
                    this.dataset.phone || '-';

                const reference =
                    this.dataset.reference || '-';

                const message =
                    this.dataset.message || '-';

                const status =
                    (this.dataset.status || 'UNKNOWN').toUpperCase();

                const createdAt =
                    this.dataset.createdAt || '-';

                document.getElementById(
                    'detail-title'
                ).textContent =
                    reference !== '-'
                        ? reference
                        : 'WhatsApp Detail';

                document.getElementById(
                    'detail-phone'
                ).textContent =
                    phone;

                document.getElementById(
                    'detail-reference'
                ).textContent =
                    reference;

                document.getElementById(
                    'detail-message'
                ).textContent =
                    message;

                const customerElement =
                    document.getElementById(
                        'detail-customer'
                    );

                if (customerElement) {
                    customerElement.textContent =
                        customer;
                }

                const createdAtElement =
                    document.getElementById(
                        'detail-created-at'
                    );

                if (createdAtElement) {
                    createdAtElement.textContent =
                        createdAt;
                }

                const statusElement =
                    document.getElementById(
                        'detail-status'
                    );

                if (status === 'SENT') {
                    statusElement.innerHTML =
                        '<span class="badge bg-success">SENT</span>';
                } else if (status === 'FAILED') {
                    statusElement.innerHTML =
                        '<span class="badge bg-danger">FAILED</span>';
                } else {
                    statusElement.innerHTML =
                        '<span class="badge bg-secondary">'
                        + status
                        + '</span>';
                }
            }
        );
    });
});
</script>
<script>
function getSelectedIds(options = {})
{
    const failedOnly =
        options.failedOnly === true;

    return Array.from(
        document.querySelectorAll(
            '.message-checkbox:checked'
        )
    )
        .filter(function (item) {
            if (!failedOnly) {
                return true;
            }

            return item.dataset.status === 'FAILED';
        })
        .map(function (item) {
            return item.value;
        });
}

function appendIdsToForm(
    formId,
    options = {}
)
{
    const form =
        document.getElementById(formId);

    if (!form) {
        return false;
    }

    const ids =
        getSelectedIds(options);

    form.querySelectorAll(
        'input[name="ids[]"]'
    ).forEach(function (element) {
        element.remove();
    });

    if (ids.length === 0) {
        showAppAlert(
            options.failedOnly
                ? 'Tidak ada pesan berstatus FAILED yang dipilih. Pilih minimal satu pesan FAILED untuk dikirim ulang.'
                : 'Pilih minimal satu pesan terlebih dahulu.',
            'warning',
            options.failedOnly
                ? 'Tidak Ada Pesan FAILED'
                : 'Belum Ada Pilihan'
        );

        return false;
    }

    ids.forEach(function (id) {
        const input =
            document.createElement('input');

        input.type = 'hidden';
        input.name = 'ids[]';
        input.value = id;

        form.appendChild(input);
    });

    return true;
}

document.getElementById(
    'resendForm'
)?.addEventListener(
    'submit',
    async function (event) {
        event.preventDefault();

        if (
            !appendIdsToForm(
                'resendForm',
                {
                    failedOnly: true
                }
            )
        ) {
            return;
        }

        const confirmed =
            await showAppConfirm(
                'Kirim ulang semua pesan FAILED yang dipilih?',
                {
                    type: 'primary',
                    title: 'Konfirmasi Kirim Ulang',
                    confirmText: 'Ya, Kirim Ulang'
                }
            );

        if (!confirmed) {
            return;
        }

        this.submit();
    }
);

document.querySelectorAll(
    '.wa-reminder-btn'
).forEach(function (button) {
    button.addEventListener(
        'click',
        async function () {
            if (this.disabled) {
                return;
            }

            const logId =
                this.dataset.logId;

            const customer =
                this.dataset.customer || '-';

            const confirmed =
                await showAppConfirm(
                    `Kirim ulang reminder WhatsApp kepada ${customer}?`,
                    {
                        type: 'primary',
                        title: 'Kirim Reminder',
                        confirmText: 'Ya, Kirim'
                    }
                );

            if (!confirmed) {
                return;
            }

            const form =
                document.getElementById(
                    'resendForm'
                );

            if (!form) {
                showAppAlert(
                    'Form resend tidak ditemukan.',
                    'error',
                    'Gagal'
                );

                return;
            }

            form.querySelectorAll(
                'input[name="ids[]"]'
            ).forEach(function (element) {
                element.remove();
            });

            const input =
                document.createElement(
                    'input'
                );

            input.type =
                'hidden';

            input.name =
                'ids[]';

            input.value =
                logId;

            form.appendChild(
                input
            );

            form.submit();
        }
    );
});

document.getElementById(
    'deleteForm'
)?.addEventListener(
    'submit',
    async function (event) {
        event.preventDefault();

        if (!appendIdsToForm('deleteForm')) {
            return;
        }

        const selectedCount =
            getSelectedIds().length;

        const confirmed =
            await showAppConfirm(
                `Hapus ${selectedCount} log WhatsApp yang dipilih? Data yang sudah dihapus tidak dapat dikembalikan.`,
                {
                    type: 'danger',
                    title: 'Hapus Log WhatsApp',
                    confirmText: 'Ya, Hapus'
                }
            );

        if (!confirmed) {
            return;
        }

        this.submit();
    }
);
</script>

@endsection