@extends('layouts.app')

@section('title', 'WhatsApp Platform')

@section('content')

<div class="container-fluid py-3">

    <section class="wa-platform-hero">

        <div class="wa-platform-hero-content">

            <div>

                <div class="wa-platform-badge">
                    <i class="bi bi-whatsapp"></i>
                    Platform Notification
                </div>

                <h1 class="wa-platform-title">
                    WhatsApp Platform
                </h1>

                <p class="wa-platform-subtitle">
                    Kelola session WhatsApp khusus Super Admin untuk
                    notifikasi subscription tenant dan log pengiriman platform.
                </p>

            </div>

            <div class="wa-platform-hero-stats">

                <div class="wa-platform-hero-stat">
                    <div class="wa-platform-hero-stat-icon">
                        <i class="bi bi-broadcast-pin"></i>
                    </div>

                    <div>
                        <span>Session ID</span>
                        <strong>
                            {{ config('services.whatsapp.platform_session_id', 999999) }}
                        </strong>
                    </div>
                </div>

                <div class="wa-platform-hero-stat">
                    <div class="wa-platform-hero-stat-icon">
                        <i class="bi bi-journal-text"></i>
                    </div>

                    <div>
                        <span>Total Log</span>
                        <strong>{{ $logs->total() }}</strong>
                    </div>
                </div>

                <div class="wa-platform-hero-stat">
                    <div class="wa-platform-hero-stat-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>

                    <div>
                        <span>Sent</span>
                        <strong>
                            {{ $logs->getCollection()->where('status', 'SENT')->count() }}
                        </strong>
                    </div>
                </div>

                <div class="wa-platform-hero-stat">
                    <div class="wa-platform-hero-stat-icon">
                        <i class="bi bi-x-circle"></i>
                    </div>

                    <div>
                        <span>Failed</span>
                        <strong>
                            {{ $logs->getCollection()->where('status', 'FAILED')->count() }}
                        </strong>
                    </div>
                </div>

            </div>

        </div>

        <div class="wa-platform-hero-actions">

            <button
                type="button"
                class="wa-platform-refresh-btn"
                id="refreshStatusButton"
            >
                <i class="bi bi-arrow-clockwise"></i>
                Refresh Status
            </button>

        </div>

    </section>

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

    <div class="row g-4">

        <div class="col-xl-4 col-lg-5">

            <div class="wa-platform-card h-100">

                <div class="wa-platform-card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1">
                                Status Session
                            </h5>

                            <small class="text-muted">
                                Session ID:
                                {{ config('services.whatsapp.platform_session_id', 999999) }}
                            </small>
                        </div>

                        <span
                            class="badge bg-secondary"
                            id="connectionBadge"
                        >
                            Memuat...
                        </span>
                    </div>
                </div>

                <div class="wa-platform-card-body">

                    <div
                        class="alert alert-light border"
                        id="statusMessage"
                    >
                        Mengambil status WhatsApp Gateway...
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted">
                            Nomor WhatsApp
                        </label>

                        <div
                            class="fw-semibold"
                            id="deviceNumber"
                        >
                            -
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted">
                            Nama Perangkat
                        </label>

                        <div
                            class="fw-semibold"
                            id="deviceName"
                        >
                            -
                        </div>
                    </div>

                    <div
                        id="qrSection"
                        class="text-center"
                    >
                        <div class="spinner-border text-primary mb-3">
                            <span class="visually-hidden">
                                Loading...
                            </span>
                        </div>

                        <p class="text-muted">
                            Menyiapkan QR WhatsApp...
                        </p>
                    </div>

                    <div
                        id="connectedSection"
                        class="d-none"
                    >
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle-fill me-1"></i>
                            WhatsApp Platform sudah terhubung.
                        </div>

                        <button
                            type="button"
                            class="btn btn-outline-danger w-100"
                            id="disconnectButton"
                        >
                            <i class="bi bi-box-arrow-right me-1"></i>
                            Disconnect WhatsApp
                        </button>
                    </div>

                </div>

            </div>

        </div>

        <div class="col-xl-8 col-lg-7">

            <div class="wa-platform-card">

                <div class="wa-platform-card-header">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <h5 class="mb-1">
                                Log Pengiriman Platform
                            </h5>

                            <small class="text-muted">
                                Pesan subscription yang dikirim oleh Super Admin.
                            </small>
                        </div>

                        <span class="badge bg-light text-dark border">
                            {{ $logs->total() }} log
                        </span>
                    </div>
                </div>

                <div class="wa-platform-card-body p-0">

                    <div class="table-responsive">

                        <table class="table wa-platform-table align-middle mb-0">

                            <thead class="table-light">
                                <tr>
                                    <th class="px-4">
                                        Waktu
                                    </th>

                                    <th>
                                        Tujuan
                                    </th>

                                    <th>
                                        Pesan
                                    </th>

                                    <th>
                                        Status
                                    </th>

                                    <th class="text-end px-4">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($logs as $log)

                                    <tr>

                                        <td class="px-4 text-nowrap">
                                            <div class="fw-semibold">
                                                {{ optional($log->created_at)->format('d M Y') }}
                                            </div>

                                            <small class="text-muted">
                                                {{ optional($log->created_at)->format('H:i:s') }}
                                            </small>
                                        </td>

                                        <td>
                                            <div class="fw-semibold">
                                                {{ $log->customer_name ?: '-' }}
                                            </div>

                                            <small class="text-muted">
                                                {{ $log->phone_number }}
                                            </small>
                                        </td>

                                        <td style="min-width: 260px;">
                                            <div
                                                class="text-truncate"
                                                style="max-width: 360px;"
                                                title="{{ $log->message }}"
                                            >
                                                {{ $log->message }}
                                            </div>

                                            @if($log->reference)
                                                <small class="text-muted">
                                                    Ref: {{ $log->reference }}
                                                </small>
                                            @endif
                                        </td>

                                        <td>
                                            @if($log->status === 'SENT')
                                                <span class="badge bg-success">
                                                    SENT
                                                </span>
                                            @else
                                                <span class="badge bg-danger">
                                                    FAILED
                                                </span>
                                            @endif
                                        </td>

                                        <td class="text-end px-4 text-nowrap">

                                            <button
                                                type="button"
                                                class="btn btn-sm btn-outline-secondary log-detail-button"
                                                data-log-id="{{ $log->id }}"
                                                data-bs-toggle="modal"
                                                data-bs-target="#logDetailModal"
                                                title="Lihat detail"
                                            >
                                                <i class="bi bi-eye"></i>
                                            </button>

                                            <form
                                                action="{{
                                                    route(
                                                        'platform.whatsapp.resend',
                                                        $log
                                                    )
                                                }}"
                                                method="POST"
                                                class="d-inline"
                                            >
                                                @csrf

                                                <button
                                                    type="submit"
                                                    class="btn btn-sm btn-outline-primary"
                                                    title="Kirim ulang"
                                                >
                                                    <i class="bi bi-send"></i>
                                                </button>
                                            </form>

                                            <form
                                                action="{{
                                                    route(
                                                        'platform.whatsapp.destroy',
                                                        $log
                                                    )
                                                }}"
                                                method="POST"
                                                class="d-inline"
                                                onsubmit="
                                                    return confirm(
                                                        'Hapus log WhatsApp ini?'
                                                    );
                                                "
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Hapus log"
                                                >
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td
                                            colspan="5"
                                            class="text-center py-5 text-muted"
                                        >
                                            Belum ada log pengiriman WhatsApp Platform.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

                @if($logs->hasPages())

                    <div class="card-footer bg-white border-0 px-4 py-3">
                        {{ $logs->links() }}
                    </div>

                @endif

            </div>

        </div>

    </div>

</div>

<div
    class="modal fade"
    id="logDetailModal"
    tabindex="-1"
    aria-labelledby="logDetailModalLabel"
    aria-hidden="true"
>
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">

        <div class="modal-content wa-platform-modal">

            <div class="modal-header wa-platform-modal-header">

                <div>
                    <h5
                        class="modal-title"
                        id="logDetailModalLabel"
                    >
                        Detail Pesan WhatsApp
                    </h5>

                    <small
                        class="text-muted"
                        id="modalLogId"
                    >
                        Log ID: -
                    </small>
                </div>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close"
                ></button>

            </div>

            <div class="modal-body wa-platform-modal-body">

                <div class="row g-3 mb-4">

                    <div class="col-md-6">
                        <label class="form-label text-muted mb-1">
                            Nama Tujuan
                        </label>

                        <div
                            class="fw-semibold"
                            id="modalCustomerName"
                        >
                            -
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label text-muted mb-1">
                            Nomor WhatsApp
                        </label>

                        <div
                            class="fw-semibold"
                            id="modalPhoneNumber"
                        >
                            -
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label text-muted mb-1">
                            Waktu Pengiriman
                        </label>

                        <div
                            class="fw-semibold"
                            id="modalCreatedAt"
                        >
                            -
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label text-muted mb-1">
                            Status
                        </label>

                        <div id="modalStatus">
                            -
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label text-muted mb-1">
                            Reference
                        </label>

                        <div
                            class="font-monospace small bg-light border rounded p-2"
                            id="modalReference"
                        >
                            -
                        </div>
                    </div>

                </div>

                <div>
                    <label class="form-label fw-semibold">
                        Isi Pesan
                    </label>

                    <div
                        class="border rounded bg-light p-3"
                        style="
                            white-space: pre-wrap;
                            word-break: break-word;
                            min-height: 180px;
                            max-height: 420px;
                            overflow-y: auto;
                            line-height: 1.65;
                        "
                        id="modalMessage"
                    >
                        -
                    </div>
                </div>

            </div>

            <div class="modal-footer wa-platform-modal-footer">

                <button
                    type="button"
                    class="btn btn-outline-secondary"
                    id="copyMessageButton"
                >
                    <i class="bi bi-copy me-1"></i>
                    Salin Pesan
                </button>

                <button
                    type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal"
                >
                    Tutup
                </button>

            </div>

        </div>

    </div>
</div>


<style>
    .wa-platform-hero {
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

    .wa-platform-hero::before,
    .wa-platform-hero::after {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, .08);
        content: "";
    }

    .wa-platform-hero::before {
        top: -100px;
        right: 170px;
        width: 250px;
        height: 250px;
    }

    .wa-platform-hero::after {
        right: -70px;
        bottom: -150px;
        width: 330px;
        height: 330px;
    }

    .wa-platform-hero-content {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .wa-platform-badge {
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

    .wa-platform-title {
        margin: 0 0 7px;
        color: #ffffff;
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .wa-platform-subtitle {
        max-width: 650px;
        margin: 0;
        color: rgba(255, 255, 255, .76);
        font-size: 13px;
        line-height: 1.7;
    }

    .wa-platform-hero-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(125px, 1fr));
        gap: 9px;
        min-width: 640px;
    }

    .wa-platform-hero-stat {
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

    .wa-platform-hero-stat-icon {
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

    .wa-platform-hero-stat span {
        display: block;
        margin-bottom: 3px;
        color: rgba(255, 255, 255, .70);
        font-size: 8px;
        font-weight: 700;
    }

    .wa-platform-hero-stat strong {
        display: block;
        max-width: 140px;
        overflow: hidden;
        color: #ffffff;
        font-size: 14px;
        font-weight: 800;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .wa-platform-hero-actions {
        position: relative;
        z-index: 2;
        display: flex;
        margin-top: 20px;
        padding-top: 18px;
        border-top: 1px solid rgba(255, 255, 255, .13);
    }

    .wa-platform-refresh-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 0 16px;
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 11px;
        background: rgba(255, 255, 255, .14);
        color: #ffffff;
        font-size: 11px;
        font-weight: 800;
    }

    .wa-platform-refresh-btn:hover {
        border-color: #ffffff;
        background: #ffffff;
        color: #1d4ed8;
    }

    .wa-platform-card {
        overflow: hidden;
        border: 1px solid #e6ebf2;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0 10px 30px rgba(15, 23, 42, .05);
    }

    .wa-platform-card-header {
        padding: 18px 20px;
        border-bottom: 1px solid #eef2f7;
        background: linear-gradient(135deg, #f8fafc, #ffffff);
    }

    .wa-platform-card-header h5 {
        color: #0f172a;
        font-size: 16px;
        font-weight: 800;
    }

    .wa-platform-card-header small {
        font-size: 10px;
    }

    .wa-platform-card-body {
        padding: 20px;
    }

    #statusMessage {
        border-radius: 13px;
        font-size: 11px;
    }

    #deviceNumber,
    #deviceName {
        padding: 10px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 11px;
        background: #f8fafc;
        color: #0f172a;
        font-size: 12px;
    }

    #qrSection {
        padding: 16px;
        border: 1px dashed #bfdbfe;
        border-radius: 15px;
        background: #f8fbff;
    }

    #connectedSection .alert {
        border-radius: 13px;
        font-size: 11px;
    }

    .wa-platform-table thead th {
        padding: 12px 13px;
        background: #f8fafc;
        color: #64748b;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .05em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .wa-platform-table tbody td {
        padding: 13px;
        border-color: #eef2f7;
        color: #334155;
        font-size: 11px;
        vertical-align: middle;
    }

    .wa-platform-table tbody tr:hover {
        background: #fbfdff;
    }

    .wa-platform-modal {
        overflow: hidden;
        border: 0;
        border-radius: 22px;
        box-shadow: 0 22px 60px rgba(15, 23, 42, .18);
    }

    .wa-platform-modal-header {
        padding: 20px 24px;
        border-bottom: 0;
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #ffffff;
    }

    .wa-platform-modal-header .btn-close {
        filter: brightness(0) invert(1);
    }

    .wa-platform-modal-header small {
        color: rgba(255, 255, 255, .75) !important;
    }

    .wa-platform-modal-body {
        padding: 22px;
        background: #f8fafc;
    }

    .wa-platform-modal-footer {
        padding: 15px 22px;
        border-top: 1px solid #eef2f7;
        background: #ffffff;
    }

    #modalMessage {
        border-radius: 14px !important;
        background: #ffffff !important;
        font-size: 11px;
    }

    @media (max-width: 1199.98px) {
        .wa-platform-hero-content {
            align-items: stretch;
            flex-direction: column;
        }

        .wa-platform-hero-stats {
            width: 100%;
            min-width: 0;
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }

    @media (max-width: 767.98px) {
        .wa-platform-hero {
            padding: 22px;
        }

        .wa-platform-title {
            font-size: 24px;
        }

        .wa-platform-hero-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .wa-platform-refresh-btn {
            width: 100%;
        }

        .wa-platform-card-header {
            padding: 16px;
        }

        .wa-platform-card-body {
            padding: 16px;
        }
    }

    @media (max-width: 480px) {
        .wa-platform-hero-stats {
            grid-template-columns: 1fr;
        }
    }
</style>

@php
    $platformWhatsAppLogs = $logs
        ->mapWithKeys(function ($log) {
            return [
                (string) $log->id => [
                    'id' => $log->id,
                    'customer_name' => $log->customer_name ?: '-',
                    'phone_number' => $log->phone_number ?: '-',
                    'message' => $log->message ?: '-',
                    'status' => $log->status ?: 'FAILED',
                    'reference' => $log->reference ?: '-',
                    'created_at' => optional($log->created_at)
                        ->format('d M Y H:i:s') ?: '-',
                ],
            ];
        })
        ->all();
@endphp

<script>
document.addEventListener('DOMContentLoaded', function () {

    const platformWhatsAppLogs = @json($platformWhatsAppLogs);
    const statusUrl = @json(
        route('platform.whatsapp.status', [], false)
    );

    const qrUrl = @json(
        route('platform.whatsapp.qr', [], false)
    );

    const disconnectUrl = @json(
        route('platform.whatsapp.disconnect', [], false)
    );

    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute('content');

    const connectionBadge =
        document.getElementById('connectionBadge');

    const statusMessage =
        document.getElementById('statusMessage');

    const deviceNumber =
        document.getElementById('deviceNumber');

    const deviceName =
        document.getElementById('deviceName');

    const qrSection =
        document.getElementById('qrSection');

    const connectedSection =
        document.getElementById('connectedSection');

    const refreshStatusButton =
        document.getElementById('refreshStatusButton');

    const disconnectButton =
        document.getElementById('disconnectButton');

    const modalLogId =
        document.getElementById('modalLogId');

    const modalCustomerName =
        document.getElementById('modalCustomerName');

    const modalPhoneNumber =
        document.getElementById('modalPhoneNumber');

    const modalCreatedAt =
        document.getElementById('modalCreatedAt');

    const modalStatus =
        document.getElementById('modalStatus');

    const modalReference =
        document.getElementById('modalReference');

    const modalMessage =
        document.getElementById('modalMessage');

    const copyMessageButton =
        document.getElementById('copyMessageButton');

    function setDisconnectedState(message) {
        connectionBadge.className =
            'badge bg-warning text-dark';

        connectionBadge.textContent =
            'DISCONNECTED';

        statusMessage.className =
            'alert alert-warning';

        statusMessage.textContent =
            message || 'WhatsApp belum terhubung.';

        deviceNumber.textContent =
            '-';

        deviceName.textContent =
            '-';

        connectedSection.classList.add('d-none');

        loadQr();
    }

    function setConnectedState(data) {
        connectionBadge.className =
            'badge bg-success';

        connectionBadge.textContent =
            'CONNECTED';

        statusMessage.className =
            'alert alert-success';

        statusMessage.textContent =
            'WhatsApp Platform sudah terhubung dan siap digunakan.';

        const jid =
            data?.device?.jid || '-';

        deviceNumber.textContent =
            jid !== '-'
                ? jid.split('@')[0].split(':')[0]
                : '-';

        deviceName.textContent =
            data?.device?.name || '-';

        qrSection.innerHTML = '';

        qrSection.classList.add('d-none');

        connectedSection.classList.remove('d-none');
    }

    async function loadStatus() {
        refreshStatusButton.disabled = true;

        try {
            const response = await fetch(
                statusUrl,
                {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin'
                }
            );

            const data = await response.json();

            if (
                response.ok
                && data.connected === true
            ) {
                setConnectedState(data);
            } else {
                setDisconnectedState(
                    data.message
                    || 'WhatsApp Platform belum terhubung.'
                );
            }
        } catch (error) {
            console.error(
                'Failed loading WhatsApp status:',
                error
            );

            setDisconnectedState(
                'WhatsApp Gateway tidak dapat dihubungi.'
            );
        } finally {
            refreshStatusButton.disabled = false;
        }
    }

    async function loadQr() {
        qrSection.classList.remove('d-none');

        qrSection.innerHTML = `
            <div class="spinner-border text-primary mb-3">
                <span class="visually-hidden">
                    Loading...
                </span>
            </div>

            <p class="text-muted">
                Menyiapkan QR WhatsApp...
            </p>
        `;

        try {
            const response = await fetch(
                qrUrl,
                {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin'
                }
            );

            const data = await response.json();

            if (
                response.ok
                && data.connected === true
            ) {
                setConnectedState(data);

                return;
            }

            if (!data.qr) {
                qrSection.innerHTML = `
                    <div class="alert alert-danger">
                        QR WhatsApp tidak tersedia.
                    </div>
                `;

                return;
            }

            qrSection.innerHTML = `
                <div class="mb-3">
                    <img
                        src="${data.qr}"
                        alt="QR WhatsApp Platform"
                        class="img-fluid border rounded p-2 bg-white"
                        style="max-width: 290px;"
                    >
                </div>

                <p class="text-muted mb-2">
                    Scan melalui WhatsApp:
                </p>

                <div class="small text-muted">
                    Perangkat tertaut
                    → Tautkan perangkat
                    → Scan QR
                </div>
            `;
        } catch (error) {
            console.error(
                'Failed loading WhatsApp QR:',
                error
            );

            qrSection.innerHTML = `
                <div class="alert alert-danger">
                    QR WhatsApp tidak dapat diambil.
                </div>
            `;
        }
    }

    async function disconnectSession() {
        if (
            !confirm(
                'Putuskan session WhatsApp Platform?'
            )
        ) {
            return;
        }

        disconnectButton.disabled = true;

        try {
            const response = await fetch(
                disconnectUrl,
                {
                    method: 'POST',

                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    },

                    credentials: 'same-origin',
                    body: JSON.stringify({})
                }
            );

            const data = await response.json();

            if (!response.ok) {
                alert(
                    data.message
                    || 'Gagal memutus session WhatsApp.'
                );

                return;
            }

            alert(
                data.message
                || 'Session WhatsApp berhasil diputus.'
            );

            await loadStatus();
        } catch (error) {
            console.error(
                'Failed disconnecting WhatsApp session:',
                error
            );

            alert(
                'WhatsApp Gateway tidak dapat dihubungi.'
            );
        } finally {
            disconnectButton.disabled = false;
        }
    }

    document
        .querySelectorAll('.log-detail-button')
        .forEach(function (button) {
            button.addEventListener(
                'click',
                function () {
                    const logId =
                        this.dataset.logId;

                    const log =
                        platformWhatsAppLogs[
                            String(logId)
                        ];

                    if (!log) {
                        modalLogId.textContent =
                            'Log ID: -';

                        modalCustomerName.textContent =
                            '-';

                        modalPhoneNumber.textContent =
                            '-';

                        modalCreatedAt.textContent =
                            '-';

                        modalReference.textContent =
                            '-';

                        modalMessage.textContent =
                            'Data log tidak ditemukan.';

                        modalStatus.innerHTML =
                            '<span class="badge bg-secondary">UNKNOWN</span>';

                        return;
                    }

                    modalLogId.textContent =
                        `Log ID: ${log.id}`;

                    modalCustomerName.textContent =
                        log.customer_name;

                    modalPhoneNumber.textContent =
                        log.phone_number;

                    modalCreatedAt.textContent =
                        log.created_at;

                    modalReference.textContent =
                        log.reference;

                    modalMessage.textContent =
                        log.message;

                    modalStatus.innerHTML =
                        log.status === 'SENT'
                            ? '<span class="badge bg-success">SENT</span>'
                            : '<span class="badge bg-danger">FAILED</span>';
                }
            );
        });

    copyMessageButton.addEventListener(
        'click',
        async function () {
            const message =
                modalMessage.textContent.trim();

            if (
                !message
                || message === '-'
            ) {
                return;
            }

            try {
                await navigator.clipboard.writeText(
                    message
                );

                const originalHtml =
                    copyMessageButton.innerHTML;

                copyMessageButton.innerHTML =
                    '<i class="bi bi-check-lg me-1"></i> Tersalin';

                copyMessageButton.classList.remove(
                    'btn-outline-secondary'
                );

                copyMessageButton.classList.add(
                    'btn-success'
                );

                setTimeout(
                    function () {
                        copyMessageButton.innerHTML =
                            originalHtml;

                        copyMessageButton.classList.remove(
                            'btn-success'
                        );

                        copyMessageButton.classList.add(
                            'btn-outline-secondary'
                        );
                    },
                    1500
                );
            } catch (error) {
                alert(
                    'Pesan tidak dapat disalin.'
                );
            }
        }
    );

    refreshStatusButton.addEventListener(
        'click',
        loadStatus
    );

    disconnectButton.addEventListener(
        'click',
        disconnectSession
    );

    loadStatus();

    setInterval(
        loadStatus,
        15000
    );
});
</script>

@endsection