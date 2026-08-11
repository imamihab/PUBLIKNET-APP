@extends('layouts.app')

@section('title', 'VPN IP Pool')

@section('content')

<div class="container-fluid vpn-pool-page">

    <section class="vpn-pool-hero">

        <div class="vpn-pool-hero-content">

            <div>
                <div class="vpn-pool-badge">
                    <i class="bi bi-diagram-3"></i>
                    VPN Infrastructure
                </div>

                <h1 class="vpn-pool-title">
                    VPN IP Pool / IPAM
                </h1>

                <p class="vpn-pool-subtitle">
                    Kelola subnet, local IP, kapasitas alamat,
                    dan alokasi IP otomatis untuk akun VPN.
                </p>
            </div>

            <div class="vpn-pool-hero-stats">

                <div class="vpn-pool-hero-stat">
                    <div class="vpn-pool-hero-stat-icon">
                        <i class="bi bi-collection"></i>
                    </div>
                    <div>
                        <span>Total Pool</span>
                        <strong>{{ $vpnIpPools->count() }}</strong>
                    </div>
                </div>

                <div class="vpn-pool-hero-stat">
                    <div class="vpn-pool-hero-stat-icon">
                        <i class="bi bi-hdd-network"></i>
                    </div>
                    <div>
                        <span>Total Address</span>
                        <strong>{{ $vpnIpPools->sum('ip_addresses_count') }}</strong>
                    </div>
                </div>

                <div class="vpn-pool-hero-stat">
                    <div class="vpn-pool-hero-stat-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div>
                        <span>Available</span>
                        <strong>{{ $vpnIpPools->sum('available_count') }}</strong>
                    </div>
                </div>

                <div class="vpn-pool-hero-stat">
                    <div class="vpn-pool-hero-stat-icon">
                        <i class="bi bi-link-45deg"></i>
                    </div>
                    <div>
                        <span>Assigned</span>
                        <strong>{{ $vpnIpPools->sum('assigned_count') }}</strong>
                    </div>
                </div>

            </div>

        </div>

        <div class="vpn-pool-hero-actions">

            <button
                type="button"
                class="vpn-pool-add-btn"
                data-bs-toggle="modal"
                data-bs-target="#createVpnIpPoolModal"
            >
                <i class="bi bi-plus-circle"></i>
                Tambah IP Pool
            </button>

        </div>

    </section>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <div class="fw-semibold mb-2">
                Data belum valid.
            </div>

            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="vpn-pool-card">

        <div class="vpn-pool-card-header">

            <div class="vpn-pool-card-heading">
                <div class="vpn-pool-card-icon">
                    <i class="bi bi-router"></i>
                </div>

                <div>
                    <h2>Daftar IP Pool</h2>
                    <p>Ringkasan subnet dan pemakaian alamat IP VPN.</p>
                </div>
            </div>

            <span class="vpn-pool-count">
                {{ $vpnIpPools->count() }} Pool
            </span>

        </div>

        <div class="vpn-pool-card-body">

            <div class="table-responsive">

                <table class="table vpn-pool-table align-middle mb-0">

                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>VPN Server</th>
                            <th>CIDR</th>
                            <th>Local IP</th>
                            <th>Total</th>
                            <th>Tersedia</th>
                            <th>Terpakai</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($vpnIpPools as $pool)

                            <tr>

                                <td>
                                    <div class="vpn-pool-name">
                                        <span class="vpn-pool-name-icon">
                                            <i class="bi bi-diagram-3"></i>
                                        </span>

                                        <div>
                                            <strong>{{ $pool->name }}</strong>
                                            <small>IP Address Management</small>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <span class="vpn-pool-server">
                                        <i class="bi bi-hdd-network"></i>
                                        {{ $pool->vpnServer?->name ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="vpn-pool-code">
                                        {{ $pool->network_cidr }}
                                    </span>
                                </td>

                                <td>
                                    <span class="vpn-pool-code">
                                        {{ $pool->local_ip }}
                                    </span>
                                </td>

                                <td>
                                    <span class="vpn-pool-metric">
                                        {{ $pool->ip_addresses_count }}
                                    </span>
                                </td>

                                <td>
                                    <span class="vpn-pool-metric available">
                                        {{ $pool->available_count }}
                                    </span>
                                </td>

                                <td>
                                    <span class="vpn-pool-metric assigned">
                                        {{ $pool->assigned_count }}
                                    </span>
                                </td>

                                <td>
                                    @if(strtoupper((string) $pool->status) === 'ACTIVE')
                                        <span class="vpn-pool-status active">
                                            ACTIVE
                                        </span>
                                    @else
                                        <span class="vpn-pool-status inactive">
                                            {{ $pool->status }}
                                        </span>
                                    @endif
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="vpn-pool-empty">

                                    <div class="vpn-pool-empty-icon">
                                        <i class="bi bi-diagram-3"></i>
                                    </div>

                                    <h3>Belum ada IP Pool</h3>

                                    <p>
                                        Tambahkan pool pertama untuk mulai
                                        mengelola alokasi IP VPN.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </section>

</div>

<div
    class="modal fade"
    id="createVpnIpPoolModal"
    tabindex="-1"
    aria-labelledby="createVpnIpPoolModalLabel"
    aria-hidden="true"
>
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">

        <div class="modal-content vpn-pool-modal">

            <form
                action="{{ route('platform.vpn-ip-pools.store') }}"
                method="POST"
            >
                @csrf

                <div class="modal-header vpn-pool-modal-header">

                    <div>
                        <h5
                            class="modal-title"
                            id="createVpnIpPoolModalLabel"
                        >
                            Tambah IP Pool
                        </h5>

                        <p>Generate subnet dan alokasi IP VPN baru.</p>
                    </div>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"
                    ></button>

                </div>

                <div class="modal-body vpn-pool-modal-body">

                    <div class="vpn-pool-modal-intro">

                        <div class="vpn-pool-modal-intro-icon">
                            <i class="bi bi-diagram-3-fill"></i>
                        </div>

                        <div>
                            <strong>New IP Address Pool</strong>
                            <p>
                                Pastikan subnet tidak bertabrakan dengan
                                pool lain atau jaringan internal.
                            </p>
                        </div>

                    </div>

                    <div class="vpn-pool-form-wrap">
                        @include('settings.vpn-ip-pools.partials.form')
                    </div>

                </div>

                <div class="modal-footer vpn-pool-modal-footer">

                    <button
                        type="button"
                        class="btn vpn-pool-cancel-btn"
                        data-bs-dismiss="modal"
                    >
                        <i class="bi bi-x-circle"></i>
                        Batal
                    </button>

                    <button
                        type="submit"
                        class="btn vpn-pool-generate-btn"
                    >
                        <i class="bi bi-magic"></i>
                        Generate Pool
                    </button>

                </div>

            </form>

        </div>

    </div>
</div>

<style>
    .vpn-pool-page {
        padding: 4px 0 28px;
    }

    .vpn-pool-hero {
        position: relative;
        overflow: hidden;
        margin-bottom: 22px;
        padding: 28px;
        border-radius: 22px;
        background: linear-gradient(135deg, #172554 0%, #1e3a8a 50%, #2563eb 100%);
        color: #ffffff;
        box-shadow: 0 18px 40px rgba(37, 99, 235, .22);
    }

    .vpn-pool-hero::before,
    .vpn-pool-hero::after {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, .08);
        content: "";
    }

    .vpn-pool-hero::before {
        top: -100px;
        right: 170px;
        width: 250px;
        height: 250px;
    }

    .vpn-pool-hero::after {
        right: -70px;
        bottom: -150px;
        width: 330px;
        height: 330px;
    }

    .vpn-pool-hero-content {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .vpn-pool-badge {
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

    .vpn-pool-title {
        margin: 0 0 7px;
        color: #ffffff;
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .vpn-pool-subtitle {
        max-width: 650px;
        margin: 0;
        color: rgba(255, 255, 255, .76);
        font-size: 13px;
        line-height: 1.7;
    }

    .vpn-pool-hero-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(125px, 1fr));
        gap: 9px;
        min-width: 620px;
    }

    .vpn-pool-hero-stat {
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

    .vpn-pool-hero-stat-icon {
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

    .vpn-pool-hero-stat span {
        display: block;
        margin-bottom: 3px;
        color: rgba(255, 255, 255, .70);
        font-size: 8px;
        font-weight: 700;
    }

    .vpn-pool-hero-stat strong {
        display: block;
        color: #ffffff;
        font-size: 18px;
        font-weight: 800;
        line-height: 1;
    }

    .vpn-pool-hero-actions {
        position: relative;
        z-index: 2;
        display: flex;
        margin-top: 20px;
        padding-top: 18px;
        border-top: 1px solid rgba(255, 255, 255, .13);
    }

    .vpn-pool-add-btn {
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

    .vpn-pool-add-btn:hover {
        border-color: #ffffff;
        background: #ffffff;
        color: #1d4ed8;
    }

    .vpn-pool-card {
        overflow: hidden;
        border: 1px solid #e6ebf2;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0 10px 30px rgba(15, 23, 42, .05);
    }

    .vpn-pool-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 18px 20px;
        border-bottom: 1px solid #eef2f7;
        background: linear-gradient(135deg, #f8fafc, #ffffff);
    }

    .vpn-pool-card-heading {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .vpn-pool-card-icon,
    .vpn-pool-name-icon,
    .vpn-pool-empty-icon,
    .vpn-pool-modal-intro-icon {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .vpn-pool-card-icon {
        width: 42px;
        min-width: 42px;
        height: 42px;
        border-radius: 13px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 18px;
    }

    .vpn-pool-card-header h2 {
        margin: 0 0 2px;
        color: #0f172a;
        font-size: 16px;
        font-weight: 800;
    }

    .vpn-pool-card-header p {
        margin: 0;
        color: #94a3b8;
        font-size: 11px;
    }

    .vpn-pool-count {
        display: inline-flex;
        align-items: center;
        padding: 7px 10px;
        border-radius: 999px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 10px;
        font-weight: 800;
    }

    .vpn-pool-card-body {
        padding: 20px;
    }

    .vpn-pool-table thead th {
        padding: 12px 13px;
        background: #f8fafc;
        color: #64748b;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .05em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .vpn-pool-table tbody td {
        padding: 13px;
        border-color: #eef2f7;
        color: #334155;
        font-size: 11px;
        vertical-align: middle;
    }

    .vpn-pool-table tbody tr:hover {
        background: #fbfdff;
    }

    .vpn-pool-name {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 180px;
    }

    .vpn-pool-name-icon {
        width: 34px;
        min-width: 34px;
        height: 34px;
        border-radius: 10px;
        background: #ede9fe;
        color: #7c3aed;
        font-size: 14px;
    }

    .vpn-pool-name strong,
    .vpn-pool-name small {
        display: block;
    }

    .vpn-pool-name strong {
        color: #0f172a;
        font-size: 11px;
        font-weight: 800;
    }

    .vpn-pool-name small {
        margin-top: 2px;
        color: #94a3b8;
        font-size: 9px;
    }

    .vpn-pool-server,
    .vpn-pool-code {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 9px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #f8fafc;
        color: #334155;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .vpn-pool-code {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    }

    .vpn-pool-metric {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 38px;
        padding: 6px 9px;
        border-radius: 9px;
        background: #f1f5f9;
        color: #475569;
        font-size: 10px;
        font-weight: 800;
    }

    .vpn-pool-metric.available {
        background: #dcfce7;
        color: #15803d;
    }

    .vpn-pool-metric.assigned {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .vpn-pool-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 9px;
        border-radius: 999px;
        font-size: 9px;
        font-weight: 800;
    }

    .vpn-pool-status::before {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
        content: "";
    }

    .vpn-pool-status.active {
        background: #dcfce7;
        color: #15803d;
    }

    .vpn-pool-status.inactive {
        background: #fee2e2;
        color: #b91c1c;
    }

    .vpn-pool-empty {
        padding: 50px 20px !important;
        text-align: center;
    }

    .vpn-pool-empty-icon {
        width: 62px;
        height: 62px;
        margin: 0 auto 14px;
        border-radius: 17px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 25px;
    }

    .vpn-pool-empty h3 {
        margin: 0 0 5px;
        color: #0f172a;
        font-size: 15px;
        font-weight: 800;
    }

    .vpn-pool-empty p {
        margin: 0;
        color: #94a3b8;
        font-size: 11px;
    }

    .vpn-pool-modal {
        overflow: hidden;
        border: 0;
        border-radius: 22px;
        box-shadow: 0 22px 60px rgba(15, 23, 42, .18);
    }

    .vpn-pool-modal-header {
        padding: 21px 24px;
        border-bottom: 0;
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #ffffff;
    }

    .vpn-pool-modal-header h5 {
        margin: 0 0 3px;
        font-size: 16px;
        font-weight: 800;
    }

    .vpn-pool-modal-header p {
        margin: 0;
        color: rgba(255, 255, 255, .76);
        font-size: 10px;
    }

    .vpn-pool-modal-header .btn-close {
        filter: brightness(0) invert(1);
    }

    .vpn-pool-modal-body {
        padding: 22px;
        background: #f8fafc;
    }

    .vpn-pool-modal-intro {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 18px;
        padding: 15px 16px;
        border: 1px solid #dbeafe;
        border-radius: 16px;
        background: #eff6ff;
    }

    .vpn-pool-modal-intro-icon {
        width: 42px;
        min-width: 42px;
        height: 42px;
        border-radius: 12px;
        background: #2563eb;
        color: #ffffff;
        font-size: 17px;
    }

    .vpn-pool-modal-intro strong {
        display: block;
        margin-bottom: 3px;
        color: #0f172a;
        font-size: 12px;
    }

    .vpn-pool-modal-intro p {
        margin: 0;
        color: #64748b;
        font-size: 10px;
        line-height: 1.6;
    }

    .vpn-pool-form-wrap {
        padding: 18px;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        background: #ffffff;
    }

    .vpn-pool-form-wrap .form-label {
        margin-bottom: 7px;
        color: #334155;
        font-size: 11px;
        font-weight: 800;
    }

    .vpn-pool-form-wrap .form-control,
    .vpn-pool-form-wrap .form-select {
        min-height: 46px;
        border: 1px solid #dbe3ee;
        border-radius: 12px;
        background: #f8fafc;
        font-size: 11px;
    }

    .vpn-pool-modal-footer {
        padding: 15px 22px;
        border-top: 1px solid #eef2f7;
        background: #ffffff;
    }

    .vpn-pool-cancel-btn,
    .vpn-pool-generate-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 42px;
        padding: 0 15px;
        border-radius: 11px;
        font-size: 11px;
        font-weight: 800;
    }

    .vpn-pool-cancel-btn {
        border: 1px solid #dbe3ee;
        background: #ffffff;
        color: #64748b;
    }

    .vpn-pool-generate-btn {
        border: 0;
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #ffffff;
        box-shadow: 0 10px 22px rgba(37, 99, 235, .20);
    }

    @media (max-width: 1199.98px) {
        .vpn-pool-hero-content {
            align-items: stretch;
            flex-direction: column;
        }

        .vpn-pool-hero-stats {
            width: 100%;
            min-width: 0;
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }

    @media (max-width: 767.98px) {
        .vpn-pool-hero {
            padding: 22px;
        }

        .vpn-pool-title {
            font-size: 24px;
        }

        .vpn-pool-hero-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .vpn-pool-add-btn,
        .vpn-pool-cancel-btn,
        .vpn-pool-generate-btn {
            width: 100%;
        }

        .vpn-pool-card-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .vpn-pool-card-body {
            padding: 15px;
        }

        .vpn-pool-modal-footer {
            flex-direction: column-reverse;
        }
    }

    @media (max-width: 480px) {
        .vpn-pool-hero-stats {
            grid-template-columns: 1fr;
        }
    }
</style>

@if ($errors->any())
    @push('scripts')
        <script>
            document.addEventListener(
                'DOMContentLoaded',
                function () {
                    const modalElement =
                        document.getElementById('createVpnIpPoolModal');

                    if (modalElement) {
                        bootstrap
                            .Modal
                            .getOrCreateInstance(modalElement)
                            .show();
                    }
                }
            );
        </script>
    @endpush
@endif

@endsection