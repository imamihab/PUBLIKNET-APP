@extends('layouts.app')

@section('title', 'VPN Connections')

@push('styles')
<style>
    .vpn-page-hero {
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

    .vpn-page-hero::before,
    .vpn-page-hero::after {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, .08);
        content: "";
    }

    .vpn-page-hero::before {
        top: -105px;
        right: 170px;
        width: 250px;
        height: 250px;
    }

    .vpn-page-hero::after {
        right: -70px;
        bottom: -150px;
        width: 330px;
        height: 330px;
    }

    .vpn-page-hero-content {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .vpn-page-badge {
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

    .vpn-page-title {
        margin: 0 0 7px;
        color: #ffffff;
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .vpn-page-description {
        max-width: 650px;
        margin: 0;
        color: rgba(255, 255, 255, .76);
        font-size: 13px;
        line-height: 1.7;
    }

    .vpn-page-hero-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(125px, 1fr));
        gap: 9px;
        min-width: 610px;
    }

    .vpn-page-hero-stat {
        display: flex;
        align-items: center;
        gap: 9px;
        min-height: 74px;
        padding: 12px 13px;
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 15px;
        background: rgba(255, 255, 255, .12);
        backdrop-filter: blur(10px);
    }

    .vpn-page-hero-stat-icon {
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

    .vpn-page-hero-stat span {
        display: block;
        margin-bottom: 3px;
        color: rgba(255, 255, 255, .70);
        font-size: 8px;
        font-weight: 700;
    }

    .vpn-page-hero-stat strong {
        display: block;
        color: #ffffff;
        font-size: 19px;
        font-weight: 800;
        line-height: 1;
    }

    .vpn-page-hero-actions {
        position: relative;
        z-index: 2;
        display: flex;
        margin-top: 20px;
        padding-top: 18px;
        border-top: 1px solid rgba(255, 255, 255, .13);
    }

    .vpn-page-add-btn {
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

    .vpn-page-add-btn:hover {
        border-color: #ffffff;
        background: #ffffff;
        color: #1d4ed8;
    }

    .vpn-table thead th {
        padding: 13px 12px;
        background: #f8fafc;
        border-bottom: 1px solid #e5e7eb;
        color: #64748b;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.05em;
        white-space: nowrap;
        text-transform: uppercase;
    }

    .vpn-table tbody td {
        padding: 15px 12px;
        border-color: #f1f5f9;
        vertical-align: middle;
    }

    .vpn-table tbody tr:hover {
        background: #f8fbff;
    }

    .vpn-name-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        min-width: 40px;
        height: 40px;
        border-radius: 12px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 18px;
    }

    .vpn-primary-text {
        color: #0f172a;
        font-size: 14px;
        font-weight: 600;
    }

    .vpn-secondary-text {
        margin-top: 3px;
        color: #94a3b8;
        font-size: 12px;
    }

    .vpn-ip-code {
        display: inline-block;
        padding: 6px 9px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #f8fafc;
        color: #334155;
        font-family: monospace;
        font-size: 12px;
    }

    .vpn-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .vpn-status::before {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
        content: "";
    }

    .vpn-status-success {
        background: #dcfce7;
        color: #15803d;
    }

    .vpn-status-warning {
        background: #fef3c7;
        color: #b45309;
    }

    .vpn-status-danger {
        background: #fee2e2;
        color: #b91c1c;
    }

    .vpn-status-secondary {
        background: #e2e8f0;
        color: #475569;
    }

    .vpn-status-info {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .vpn-action-group {
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }

    .vpn-action-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        padding: 0;
        border-radius: 10px;
    }

    .vpn-empty-state {
        padding: 55px 20px;
        text-align: center;
    }

    .vpn-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 65px;
        height: 65px;
        margin: 0 auto 15px;
        border-radius: 20px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 29px;
    }

    .vpn-auto-info {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 15px;
        border: 1px solid #bfdbfe;
        border-radius: 14px;
        background: #eff6ff;
    }

    .vpn-auto-info-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        min-width: 40px;
        height: 40px;
        border-radius: 12px;
        background: #2563eb;
        color: #ffffff;
        font-size: 18px;
    }

    .vpn-modal-header {
        padding: 20px 24px;
        border-bottom: 1px solid #eef2f7;
    }

    .vpn-modal-body {
        padding: 24px;
    }

    .vpn-modal-footer {
        padding: 16px 24px;
        border-top: 1px solid #eef2f7;
    }

    @media (max-width: 1199.98px) {
        .vpn-page-hero-content {
            align-items: stretch;
            flex-direction: column;
        }

        .vpn-page-hero-stats {
            width: 100%;
            min-width: 0;
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }

    @media (max-width: 767.98px) {
        .vpn-page-hero {
            padding: 22px;
        }

        .vpn-page-title {
            font-size: 24px;
        }

        .vpn-page-hero-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .vpn-page-add-btn {
            width: 100%;
        }
    }

    @media (max-width: 480px) {
        .vpn-page-hero-stats {
            grid-template-columns: 1fr;
        }
    }

    .vpn-confirm-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 54px;
        min-width: 54px;
        height: 54px;
        border-radius: 16px;
        background: #fee2e2;
        color: #dc2626;
        font-size: 24px;
    }

    .vpn-confirm-note {
        padding: 12px 14px;
        border: 1px solid #fecaca;
        border-radius: 12px;
        background: #fff7f7;
        color: #991b1b;
        font-size: 13px;
        line-height: 1.6;
    }

</style>
@endpush

@section('content')
@php
    $loginUser = auth()->user();

    $isSuperAdmin =
        $loginUser?->hasRole('SUPER_ADMIN')
        || $loginUser?->role === 'SUPER_ADMIN';
@endphp

<div class="container-fluid py-4">

    {{-- HEADER --}}
    <section class="vpn-page-hero">

        <div class="vpn-page-hero-content">

            <div>

                <div class="vpn-page-badge">
                    <i class="bi bi-shield-lock"></i>
                    Secure Connectivity
                </div>

                <h1 class="vpn-page-title">
                    VPN Connections
                </h1>

                <p class="vpn-page-description">
                    Kelola akun VPN tenant, alokasi IPAM, dan provisioning
                    PPP Secret ke MikroTik.
                </p>

            </div>

            <div class="vpn-page-hero-stats">

                <div class="vpn-page-hero-stat">

                    <div class="vpn-page-hero-stat-icon">
                        <i class="bi bi-diagram-3"></i>
                    </div>

                    <div>
                        <span>Total Koneksi</span>
                        <strong>{{ number_format($totalConnections) }}</strong>
                    </div>

                </div>

                <div class="vpn-page-hero-stat">

                    <div class="vpn-page-hero-stat-icon">
                        <i class="bi bi-link-45deg"></i>
                    </div>

                    <div>
                        <span>Connected</span>
                        <strong>{{ number_format($connectedConnections) }}</strong>
                    </div>

                </div>

                <div class="vpn-page-hero-stat">

                    <div class="vpn-page-hero-stat-icon">
                        <i class="bi bi-check2-circle"></i>
                    </div>

                    <div>
                        <span>Provisioned</span>
                        <strong>{{ number_format($provisionedConnections) }}</strong>
                    </div>

                </div>

                <div class="vpn-page-hero-stat">

                    <div class="vpn-page-hero-stat-icon">
                        <i class="bi bi-hourglass-split"></i>
                    </div>

                    <div>
                        <span>Pending</span>
                        <strong>{{ number_format($draftConnections) }}</strong>
                    </div>

                </div>

            </div>

        </div>

        <div class="vpn-page-hero-actions">

            <button
                type="button"
                class="vpn-page-add-btn"
                data-bs-toggle="modal"
                data-bs-target="#createVpnConnectionModal"
            >
                <i class="bi bi-plus-circle"></i>
                Tambah Koneksi VPN
            </button>

        </div>

    </section>

    {{-- VALIDATION --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <div class="d-flex align-items-start gap-2">
                <i class="bi bi-exclamation-circle-fill mt-1"></i>

                <div>
                    <div class="fw-semibold">
                        Data belum dapat disimpan.
                    </div>

                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
            ></button>
        </div>
    @endif

    {{-- TABLE --}}
    <div class="content-card">
        <div class="content-card-header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-1">
                    Daftar Koneksi VPN
                </h5>

                <div class="small text-muted">
                    {{
                        $isSuperAdmin
                            ? 'Menampilkan koneksi dari seluruh tenant.'
                            : 'Menampilkan koneksi milik tenant Anda.'
                    }}
                </div>
            </div>

            <span class="badge bg-light text-dark border">
                {{ $vpnConnections->total() }} data
            </span>
        </div>

        <div class="content-card-body p-0">
            <div class="table-responsive">
                <table class="table vpn-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Connection</th>

                            @if ($isSuperAdmin)
                                <th>Tenant</th>
                            @endif

                            <th>VPN Server</th>
                            <th>Credential</th>
                            <th>Remote IP</th>
                            <th>Provisioning</th>
                            <th>Connection</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($vpnConnections as $connection)
                            @php
                                $provisioningClass = match (
                                    $connection->provisioning_status
                                ) {
                                    'PROVISIONED',
                                    'SUCCESS'
                                        => 'vpn-status-success',

                                    'PENDING'
                                        => 'vpn-status-warning',

                                    'FAILED'
                                        => 'vpn-status-danger',

                                    default
                                        => 'vpn-status-secondary',
                                };

                                $connectionClass = match (
                                    $connection->connection_status
                                ) {
                                    'CONNECTED'
                                        => 'vpn-status-success',

                                    'DISCONNECTED'
                                        => 'vpn-status-secondary',

                                    'DISABLED'
                                        => 'vpn-status-danger',

                                    default
                                        => 'vpn-status-info',
                                };
                            @endphp

                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="vpn-name-icon">
                                            <i class="bi bi-shield-lock"></i>
                                        </div>

                                        <div>
                                            <div class="vpn-primary-text">
                                                {{ $connection->connection_name }}
                                            </div>

                                            <div class="vpn-secondary-text">
                                                {{
                                                    $connection->vpn_type
                                                    ?? '-'
                                                }}

                                                @if ($connection->profile_name)
                                                    · Profile
                                                    {{ $connection->profile_name }}
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                @if ($isSuperAdmin)
                                    <td>
                                        <div class="vpn-primary-text">
                                            {{
                                                $connection->account?->name
                                                ?? '-'
                                            }}
                                        </div>

                                        <div class="vpn-secondary-text">
                                            Account ID:
                                            {{
                                                $connection->account_id
                                                ?? '-'
                                            }}
                                        </div>
                                    </td>
                                @endif

                                <td>
                                    <div class="vpn-primary-text">
                                        {{
                                            $connection->vpnServer?->name
                                            ?? '-'
                                        }}
                                    </div>

                                    <div class="vpn-secondary-text">
                                        {{
                                            $connection->server_address
                                            ?? $connection->vpnServer?->host
                                            ?? '-'
                                        }}
                                    </div>
                                </td>

                                <td>
                                    <div class="vpn-primary-text">
                                        {{ $connection->username }}
                                    </div>

                                    <div class="vpn-secondary-text">
                                        @if ($connection->nas)
                                            NAS:
                                            {{
                                                $connection->nas?->name
                                                ?? $connection->nas?->shortname
                                                ?? '-'
                                            }}
                                        @else
                                            NAS belum dihubungkan
                                        @endif
                                    </div>
                                </td>

                                <td>
                                    <span class="vpn-ip-code">
                                        {{ $connection->remote_ip ?? '-' }}
                                    </span>

                                    <div class="vpn-secondary-text">
                                        Local:
                                        {{ $connection->local_ip ?? '-' }}
                                    </div>
                                </td>

                                <td>
                                    <span class="vpn-status {{ $provisioningClass }}">
                                        {{ $connection->provisioning_status }}
                                    </span>

                                    @if ($connection->provision_error)
                                        <div
                                            class="vpn-secondary-text text-danger"
                                            title="{{ $connection->provision_error }}"
                                        >
                                            {{
                                                \Illuminate\Support\Str::limit(
                                                    $connection->provision_error,
                                                    45
                                                )
                                            }}
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    <span class="vpn-status {{ $connectionClass }}">
                                        {{ $connection->connection_status }}
                                    </span>
                                </td>

                                <td class="text-end">
                                    <div class="vpn-action-group">
                                        <button
                                            type="button"
                                            class="btn btn-outline-primary vpn-action-button"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editVpnConnectionModal{{ $connection->id }}"
                                            title="Edit VPN"
                                        >
                                            <i class="bi bi-pencil-square"></i>
                                        </button>

                                        <form
                                            action="{{ route(
                                                'platform.vpn-connections.destroy',
                                                $connection
                                            ) }}"
                                            method="POST"
                                            class="vpn-delete-form"
                                            data-connection-name="{{ $connection->connection_name }}"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn btn-outline-danger vpn-action-button"
                                                title="Hapus VPN"
                                                @disabled(
                                                    $connection->connection_status
                                                    === 'CONNECTED'
                                                )
                                            >
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td
                                    colspan="{{ $isSuperAdmin ? 8 : 7 }}"
                                >
                                    <div class="vpn-empty-state">
                                        <div class="vpn-empty-icon">
                                            <i class="bi bi-shield-plus"></i>
                                        </div>

                                        <h5>
                                            Belum ada koneksi VPN
                                        </h5>

                                        <p class="text-muted mb-3">
                                            Tambahkan koneksi VPN pertama untuk
                                            mengalokasikan IP dan membuat PPP Secret
                                            MikroTik.
                                        </p>

                                        <button
                                            type="button"
                                            class="btn btn-primary-custom"
                                            data-bs-toggle="modal"
                                            data-bs-target="#createVpnConnectionModal"
                                        >
                                            <i class="bi bi-plus-circle"></i>
                                            Tambah Koneksi
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($vpnConnections->hasPages())
                <div class="p-3 border-top">
                    {{ $vpnConnections->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

{{-- CREATE MODAL --}}
<div
    class="modal fade"
    id="createVpnConnectionModal"
    tabindex="-1"
    aria-hidden="true"
>
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 rounded-4">
            <form
                action="{{ route(
                    'platform.vpn-connections.store'
                ) }}"
                method="POST"
            >
                @csrf

                <div class="modal-header vpn-modal-header">
                    <div>
                        <h5 class="modal-title mb-1">
                            Tambah Koneksi VPN
                        </h5>

                        <div class="small text-muted">
                            Sistem akan mengalokasikan IP dan melakukan
                            provisioning secara otomatis.
                        </div>
                    </div>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                    ></button>
                </div>

                <div class="modal-body vpn-modal-body">
                    @include(
                        'settings.vpn-connections.partials.form'
                    )
                </div>

                <div class="modal-footer vpn-modal-footer">
                    <button
                        type="button"
                        class="btn btn-light border"
                        data-bs-dismiss="modal"
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        class="btn btn-primary-custom"
                    >
                        <i class="bi bi-cloud-arrow-up"></i>
                        Simpan dan Provision
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- EDIT MODALS --}}
@foreach ($vpnConnections as $vpnConnection)
    <div
        class="modal fade"
        id="editVpnConnectionModal{{ $vpnConnection->id }}"
        tabindex="-1"
        aria-hidden="true"
    >
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 rounded-4">
                <form
                    action="{{ route(
                        'platform.vpn-connections.update',
                        $vpnConnection
                    ) }}"
                    method="POST"
                >
                    @csrf
                    @method('PUT')

                    <div class="modal-header vpn-modal-header">
                        <div>
                            <h5 class="modal-title mb-1">
                                Edit Koneksi VPN
                            </h5>

                            <div class="small text-muted">
                                Perubahan username atau password akan
                                memprovision ulang PPP Secret MikroTik.
                            </div>
                        </div>

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                        ></button>
                    </div>

                    <div class="modal-body vpn-modal-body">
                        @include(
                            'settings.vpn-connections.partials.form',
                            [
                                'vpnConnection' => $vpnConnection,
                            ]
                        )
                    </div>

                    <div class="modal-footer vpn-modal-footer">
                        <button
                            type="button"
                            class="btn btn-light border"
                            data-bs-dismiss="modal"
                        >
                            Batal
                        </button>

                        <button
                            type="submit"
                            class="btn btn-primary-custom"
                        >
                            <i class="bi bi-arrow-repeat"></i>
                            Simpan dan Provision Ulang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

{{-- DELETE CONFIRMATION MODAL --}}
<div
    class="modal fade"
    id="deleteVpnConfirmationModal"
    tabindex="-1"
    aria-labelledby="deleteVpnConfirmationModalLabel"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <div class="modal-header border-0 pb-0">
                <div class="d-flex align-items-center gap-3">
                    <div class="vpn-confirm-icon">
                        <i class="bi bi-trash3-fill"></i>
                    </div>

                    <div>
                        <h5
                            class="modal-title fw-bold mb-1"
                            id="deleteVpnConfirmationModalLabel"
                        >
                            Hapus Koneksi VPN
                        </h5>

                        <div class="small text-muted">
                            Tindakan ini tidak dapat dibatalkan.
                        </div>
                    </div>
                </div>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close"
                ></button>
            </div>

            <div class="modal-body pt-4">
                <p class="mb-3 text-secondary">
                    Anda akan menghapus koneksi VPN
                    <strong id="deleteVpnConnectionName">-</strong>.
                </p>

                <div class="vpn-confirm-note">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    PPP Secret MikroTik dan alokasi IP yang terkait juga akan dilepaskan.
                </div>
            </div>

            <div class="modal-footer border-0 pt-0">
                <button
                    type="button"
                    class="btn btn-light border px-4 rounded-3"
                    data-bs-dismiss="modal"
                >
                    Batal
                </button>

                <button
                    type="button"
                    class="btn btn-danger px-4 rounded-3"
                    id="confirmDeleteVpnButton"
                >
                    <i class="bi bi-trash3 me-1"></i>
                    Ya, Hapus VPN
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function toggleVpnPassword(inputId, button) {
        const input = document.getElementById(inputId);

        if (!input) {
            return;
        }

        const icon = button.querySelector('i');

        if (input.type === 'password') {
            input.type = 'text';

            if (icon) {
                icon.className = 'bi bi-eye-slash';
            }
        } else {
            input.type = 'password';

            if (icon) {
                icon.className = 'bi bi-eye';
            }
        }
    }


    let pendingDeleteVpnForm = null;

    document
        .querySelectorAll('.vpn-delete-form')
        .forEach(function (form) {
            form.addEventListener(
                'submit',
                function (event) {
                    event.preventDefault();

                    pendingDeleteVpnForm = form;

                    const connectionName =
                        form.dataset.connectionName || '-';

                    const nameElement =
                        document.getElementById(
                            'deleteVpnConnectionName'
                        );

                    if (nameElement) {
                        nameElement.textContent =
                            connectionName;
                    }

                    const modalElement =
                        document.getElementById(
                            'deleteVpnConfirmationModal'
                        );

                    if (!modalElement) {
                        return;
                    }

                    bootstrap.Modal
                        .getOrCreateInstance(modalElement)
                        .show();
                }
            );
        });

    document
        .getElementById('confirmDeleteVpnButton')
        ?.addEventListener(
            'click',
            function () {
                if (!pendingDeleteVpnForm) {
                    return;
                }

                this.disabled = true;
                this.innerHTML = `
                    <span
                        class="spinner-border spinner-border-sm me-2"
                        role="status"
                        aria-hidden="true"
                    ></span>
                    Menghapus...
                `;

                pendingDeleteVpnForm.submit();
            }
        );

    document.addEventListener('DOMContentLoaded', function () {
        @if ($errors->any())
            const createModalElement =
                document.getElementById(
                    'createVpnConnectionModal'
                );

            if (createModalElement) {
                const createModal =
                    bootstrap.Modal.getOrCreateInstance(
                        createModalElement
                    );

                createModal.show();
            }
        @endif
    });
</script>
@endpush