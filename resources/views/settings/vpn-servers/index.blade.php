@extends('layouts.app')

@section('title', 'VPN Server Management')

@section('content')
<div class="container-fluid">

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Close"
            ></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Close"
            ></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Data belum dapat disimpan.</strong>

            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="vpn-server-hero">

        <div class="vpn-server-hero-content">

            <div>
                <div class="vpn-server-badge">
                    <i class="bi bi-server"></i>
                    VPN Infrastructure
                </div>

                <h1 class="vpn-server-title">VPN Server Management</h1>

                <p class="vpn-server-subtitle">
                    Kelola server CHR, protokol VPN, local address,
                    koneksi aktif, dan akses API MikroTik.
                </p>
            </div>

            <div class="vpn-server-hero-stats">
                <div class="vpn-server-hero-stat"><div class="vpn-server-hero-stat-icon"><i class="bi bi-server"></i></div><div><span>Total Server</span><strong>{{ $totalServers }}</strong></div></div>
                <div class="vpn-server-hero-stat"><div class="vpn-server-hero-stat-icon"><i class="bi bi-check-circle"></i></div><div><span>Active</span><strong>{{ $activeServers }}</strong></div></div>
                <div class="vpn-server-hero-stat"><div class="vpn-server-hero-stat-icon"><i class="bi bi-pencil-square"></i></div><div><span>Draft</span><strong>{{ $draftServers }}</strong></div></div>
                <div class="vpn-server-hero-stat"><div class="vpn-server-hero-stat-icon"><i class="bi bi-slash-circle"></i></div><div><span>Disabled</span><strong>{{ $disabledServers }}</strong></div></div>
            </div>

        </div>

        <div class="vpn-server-hero-actions">
            <button type="button" class="vpn-server-add-btn" data-bs-toggle="modal" data-bs-target="#createVpnServerModal">
                <i class="bi bi-plus-circle"></i> Tambah VPN Server
            </button>
        </div>

    </section>

    <div class="content-card vpn-server-card">
        <div class="content-card-header vpn-server-card-header">
            <div>
                <h5 class="mb-1">
                    Daftar VPN Server
                </h5>

                <small class="text-muted">
                    Konfigurasi server CHR dan API MikroTik.
                </small>
            </div>
        </div>

        <div class="content-card-body p-0">
            <div class="table-responsive">
                <table class="table vpn-server-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Server</th>
                            <th>Host/API</th>
                            <th>Protokol</th>
                            <th>Local Address</th>
                            <th>Koneksi</th>
                            <th>IP Pool</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($vpnServers as $vpnServer)
                            <tr>
                                <td>
                                    <div class="fw-semibold">
                                        {{ $vpnServer->name }}
                                    </div>

                                    <small class="text-muted">
                                        {{ $vpnServer->code }}
                                    </small>
                                </td>

                                <td>
                                    @if ($vpnServer->host)
                                        <div>
                                            {{ $vpnServer->host }}
                                        </div>

                                        <small class="text-muted">
                                            API:
                                            {{ $vpnServer->api_port }}

                                            @if ($vpnServer->api_ssl)
                                                SSL
                                            @else
                                                Non-SSL
                                            @endif
                                        </small>
                                    @else
                                        <span class="text-muted">
                                            Belum dikonfigurasi
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <span class="badge bg-primary">
                                        {{ $vpnServer->default_protocol }}
                                    </span>

                                    <div class="small text-muted mt-1">
                                        SSTP {{ $vpnServer->sstp_port }}
                                        /
                                        L2TP {{ $vpnServer->l2tp_port }}
                                    </div>
                                </td>

                                <td>
                                    {{ $vpnServer->local_address ?: '-' }}
                                </td>

                                <td>
                                    {{ $vpnServer->connections_count }}
                                </td>

                                <td>
                                    {{ $vpnServer->ip_addresses_count }}
                                </td>

                                <td>
                                    @switch($vpnServer->status)
                                        @case('ACTIVE')
                                            <span class="badge bg-success">
                                                ACTIVE
                                            </span>
                                            @break

                                        @case('DISABLED')
                                            <span class="badge bg-danger">
                                                DISABLED
                                            </span>
                                            @break

                                        @default
                                            <span class="badge bg-warning text-dark">
                                                DRAFT
                                            </span>
                                    @endswitch
                                </td>

                                <td class="text-end">
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-primary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editVpnServerModal{{ $vpnServer->id }}"
                                    >
                                        <i class="bi bi-pencil"></i>
                                    </button>

                                    <form
                                        action="{{ route('platform.vpn-servers.destroy', $vpnServer) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Hapus VPN server ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                        >
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td
                                    colspan="8"
                                    class="text-center py-5"
                                >
                                    <i class="bi bi-server fs-1 text-muted"></i>

                                    <div class="mt-3 fw-semibold">
                                        Belum ada VPN server
                                    </div>

                                    <div class="text-muted">
                                        Tambahkan server CHR pertama untuk memulai.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div
    class="modal fade"
    id="createVpnServerModal"
    tabindex="-1"
    aria-hidden="true"
>
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content vpn-server-modal">
            <form
                action="{{ route('platform.vpn-servers.store') }}"
                method="POST"
            >
                @csrf

                <div class="modal-header vpn-server-modal-header">
                    <h5 class="modal-title">
                        Tambah VPN Server
                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                    ></button>
                </div>

                <div class="modal-body vpn-server-modal-body">
                    @include(
                        'settings.vpn-servers.partials.form',
                        [
                            'vpnServer' => null,
                            'formPrefix' => 'create',
                        ]
                    )
                </div>

                <div class="modal-footer vpn-server-modal-footer">
                    <button
                        type="button"
                        class="btn vpn-server-cancel-btn"
                        data-bs-dismiss="modal"
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        class="btn vpn-server-save-btn"
                    >
                        Simpan VPN Server
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@foreach ($vpnServers as $vpnServer)
    <div
        class="modal fade"
        id="editVpnServerModal{{ $vpnServer->id }}"
        tabindex="-1"
        aria-hidden="true"
    >
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content vpn-server-modal">
                <form
                    action="{{ route('platform.vpn-servers.update', $vpnServer) }}"
                    method="POST"
                >
                    @csrf
                    @method('PUT')

                    <div class="modal-header vpn-server-modal-header">
                        <h5 class="modal-title">
                            Edit VPN Server
                        </h5>

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                        ></button>
                    </div>

                    <div class="modal-body vpn-server-modal-body">
                        @include(
                            'settings.vpn-servers.partials.form',
                            [
                                'vpnServer' => $vpnServer,
                                'formPrefix' => 'edit-' . $vpnServer->id,
                            ]
                        )
                    </div>

                    <div class="modal-footer vpn-server-modal-footer">
                        <button
                            type="button"
                            class="btn vpn-server-cancel-btn"
                            data-bs-dismiss="modal"
                        >
                            Batal
                        </button>

                        <button
                            type="submit"
                            class="btn vpn-server-save-btn"
                        >
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

<style>
.vpn-server-hero{position:relative;overflow:hidden;margin-bottom:22px;padding:28px;border-radius:22px;background:linear-gradient(135deg,#172554 0%,#1e3a8a 50%,#2563eb 100%);color:#fff;box-shadow:0 18px 40px rgba(37,99,235,.22)}
.vpn-server-hero:before,.vpn-server-hero:after{position:absolute;border-radius:50%;background:rgba(255,255,255,.08);content:""}.vpn-server-hero:before{top:-100px;right:170px;width:250px;height:250px}.vpn-server-hero:after{right:-70px;bottom:-150px;width:330px;height:330px}
.vpn-server-hero-content{position:relative;z-index:2;display:flex;align-items:center;justify-content:space-between;gap:24px}.vpn-server-badge{display:inline-flex;align-items:center;gap:7px;margin-bottom:11px;padding:6px 10px;border:1px solid rgba(255,255,255,.18);border-radius:999px;background:rgba(255,255,255,.10);font-size:10px;font-weight:800;letter-spacing:.05em;text-transform:uppercase}.vpn-server-title{margin:0 0 7px;font-size:30px;font-weight:800;letter-spacing:-.03em}.vpn-server-subtitle{max-width:650px;margin:0;color:rgba(255,255,255,.76);font-size:13px;line-height:1.7}
.vpn-server-hero-stats{display:grid;grid-template-columns:repeat(4,minmax(125px,1fr));gap:9px;min-width:620px}.vpn-server-hero-stat{display:flex;align-items:center;gap:9px;min-height:78px;padding:12px 13px;border:1px solid rgba(255,255,255,.18);border-radius:15px;background:rgba(255,255,255,.12);backdrop-filter:blur(10px)}.vpn-server-hero-stat-icon{display:flex;align-items:center;justify-content:center;width:34px;min-width:34px;height:34px;border-radius:10px;background:rgba(255,255,255,.14);font-size:14px}.vpn-server-hero-stat span{display:block;margin-bottom:3px;color:rgba(255,255,255,.70);font-size:8px;font-weight:700}.vpn-server-hero-stat strong{display:block;font-size:18px;font-weight:800;line-height:1}
.vpn-server-hero-actions{position:relative;z-index:2;display:flex;margin-top:20px;padding-top:18px;border-top:1px solid rgba(255,255,255,.13)}.vpn-server-add-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:42px;padding:0 16px;border:1px solid rgba(255,255,255,.18);border-radius:11px;background:rgba(255,255,255,.14);color:#fff;font-size:11px;font-weight:800}.vpn-server-add-btn:hover{border-color:#fff;background:#fff;color:#1d4ed8}
.vpn-server-card{overflow:hidden;border-radius:20px;box-shadow:0 10px 30px rgba(15,23,42,.05)}.vpn-server-card-header{background:linear-gradient(135deg,#f8fafc,#fff)}.vpn-server-table thead th{font-size:9px}.vpn-server-table tbody td{font-size:11px}.vpn-server-modal{overflow:hidden;border:0;border-radius:22px;box-shadow:0 22px 60px rgba(15,23,42,.18)}.vpn-server-modal-header{padding:21px 24px;border-bottom:0;background:linear-gradient(135deg,#2563eb,#1d4ed8);color:#fff}.vpn-server-modal-header .btn-close{filter:brightness(0) invert(1)}.vpn-server-modal-body{padding:22px;background:#f8fafc}.vpn-server-modal-body .form-control,.vpn-server-modal-body .form-select{min-height:46px;border-radius:12px;font-size:11px}.vpn-server-modal-footer{padding:15px 22px;border-top:1px solid #eef2f7;background:#fff}.vpn-server-cancel-btn,.vpn-server-save-btn{min-height:42px;padding:0 15px;border-radius:11px;font-size:11px;font-weight:800}.vpn-server-cancel-btn{border:1px solid #dbe3ee;background:#fff;color:#64748b}.vpn-server-save-btn{border:0;background:linear-gradient(135deg,#2563eb,#1d4ed8);color:#fff;box-shadow:0 10px 22px rgba(37,99,235,.20)}
@media(max-width:1199.98px){.vpn-server-hero-content{align-items:stretch;flex-direction:column}.vpn-server-hero-stats{width:100%;min-width:0;grid-template-columns:repeat(4,minmax(0,1fr))}}
@media(max-width:767.98px){.vpn-server-hero{padding:22px}.vpn-server-title{font-size:24px}.vpn-server-hero-stats{grid-template-columns:repeat(2,minmax(0,1fr))}.vpn-server-add-btn,.vpn-server-cancel-btn,.vpn-server-save-btn{width:100%}.vpn-server-modal-footer{flex-direction:column-reverse}}
@media(max-width:480px){.vpn-server-hero-stats{grid-template-columns:1fr}}
</style>

@if ($errors->any())
@push('scripts')
<script>document.addEventListener('DOMContentLoaded',function(){const modalElement=document.getElementById('createVpnServerModal');if(modalElement){bootstrap.Modal.getOrCreateInstance(modalElement).show();}});</script>
@endpush
@endif

@endsection