@extends('layouts.app')

@section('title', 'Online Users')

@push('styles')
<style>
    .online-users-page {
        padding: 4px 0 28px;
    }

    .online-users-hero {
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

    .online-users-hero::before,
    .online-users-hero::after {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, .08);
        content: "";
    }

    .online-users-hero::before {
        top: -100px;
        right: 165px;
        width: 250px;
        height: 250px;
    }

    .online-users-hero::after {
        right: -70px;
        bottom: -150px;
        width: 330px;
        height: 330px;
    }

    .online-users-hero-content {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .online-users-badge {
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

    .online-users-title {
        margin: 0 0 7px;
        color: #ffffff;
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .online-users-subtitle {
        max-width: 650px;
        margin: 0;
        color: rgba(255, 255, 255, .76);
        font-size: 13px;
        line-height: 1.7;
    }

    .online-users-hero-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(135px, 1fr));
        gap: 9px;
        min-width: 690px;
    }

    .online-users-hero-stat {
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

    .online-users-hero-stat-icon {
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

    .online-users-hero-stat span {
        display: block;
        margin-bottom: 3px;
        color: rgba(255, 255, 255, .70);
        font-size: 8px;
        font-weight: 700;
    }

    .online-users-hero-stat strong {
        display: block;
        max-width: 150px;
        overflow: hidden;
        color: #ffffff;
        font-size: 12px;
        font-weight: 800;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .online-users-card {
        overflow: hidden;
        border: 1px solid #e8edf3;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.05);
    }

    .online-users-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 18px 20px;
        border-bottom: 1px solid #eef2f7;
        background:
            linear-gradient(
                135deg,
                rgba(248, 250, 252, .98),
                rgba(255, 255, 255, .98)
            );
    }

    .online-users-card-heading {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .online-users-card-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        min-width: 42px;
        height: 42px;
        border-radius: 13px;
        background: #dcfce7;
        color: #15803d;
        font-size: 19px;
    }

    .online-users-card-title {
        margin: 0;
        color: #0f172a;
        font-size: 16px;
        font-weight: 800;
    }

    .online-users-card-description {
        margin: 2px 0 0;
        color: #94a3b8;
        font-size: 12px;
    }

    .online-users-table {
        margin: 0;
    }

    .online-users-table thead th {
        padding: 13px 14px;
        border-bottom: 1px solid #e5e7eb;
        background: #f8fafc;
        color: #64748b;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .05em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .online-users-table tbody td {
        padding: 15px 14px;
        border-color: #f1f5f9;
        color: #334155;
        font-size: 13px;
        vertical-align: middle;
    }

    .online-users-table tbody tr {
        transition:
            background-color .18s ease,
            transform .18s ease;
    }

    .online-users-table tbody tr:hover {
        background: #f8fbff;
    }

    .online-user-name {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        color: #0f172a;
        font-weight: 800;
        white-space: nowrap;
    }

    .online-user-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        min-width: 32px;
        height: 32px;
        border-radius: 10px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 14px;
    }

    .online-user-ip,
    .online-user-nas {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 9px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #f8fafc;
        color: #334155;
        font-family: monospace;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .online-user-uptime {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #475569;
        font-weight: 700;
        white-space: nowrap;
    }

    .online-user-traffic {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-weight: 800;
        white-space: nowrap;
    }

    .online-user-upload {
        color: #7c3aed;
    }

    .online-user-download {
        color: #0284c7;
    }

    .online-user-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 10px;
        border-radius: 999px;
        background: #dcfce7;
        color: #15803d;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .online-user-status::before {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
        box-shadow: 0 0 0 3px rgba(21, 128, 61, .10);
        content: "";
    }

    .online-users-empty {
        padding: 56px 20px;
        text-align: center;
    }

    .online-users-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 66px;
        height: 66px;
        margin: 0 auto 14px;
        border-radius: 18px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 29px;
    }

    .online-users-empty-title {
        margin-bottom: 5px;
        color: #0f172a;
        font-size: 16px;
        font-weight: 800;
    }

    .online-users-empty-description {
        margin: 0;
        color: #94a3b8;
        font-size: 13px;
    }

    @media (max-width: 1199.98px) {
        .online-users-hero-content {
            align-items: stretch;
            flex-direction: column;
        }

        .online-users-hero-stats {
            width: 100%;
            min-width: 0;
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }

    @media (max-width: 767.98px) {
        .online-users-hero {
            padding: 22px;
        }

        .online-users-title {
            font-size: 24px;
        }

        .online-users-hero-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 480px) {
        .online-users-hero-stats {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')

<div class="container-fluid online-users-page">

    <section class="online-users-hero">

        <div class="online-users-hero-content">

            <div>

                <div class="online-users-badge">
                    <i class="bi bi-wifi"></i>
                    Realtime Session
                </div>

                <h1 class="online-users-title">
                    Online Users
                </h1>

                <p class="online-users-subtitle">
                    Monitor sesi PPPoE aktif, alamat IP, NAS, uptime,
                    dan penggunaan trafik secara realtime.
                </p>

            </div>

            <div class="online-users-hero-stats">

                <div class="online-users-hero-stat">

                    <div class="online-users-hero-stat-icon">
                        <i class="bi bi-people"></i>
                    </div>

                    <div>
                        <span>Online Users</span>
                        <strong>{{ $sessions->count() }}</strong>
                    </div>

                </div>

                <div class="online-users-hero-stat">

                    <div class="online-users-hero-stat-icon">
                        <i class="bi bi-router"></i>
                    </div>

                    <div>
                        <span>Active NAS</span>
                        <strong>
                            {{ $sessions->pluck('nasipaddress')->filter()->unique()->count() }}
                        </strong>
                    </div>

                </div>

                <div class="online-users-hero-stat">

                    <div class="online-users-hero-stat-icon">
                        <i class="bi bi-arrow-up-circle"></i>
                    </div>

                    <div>
                        <span>Total Upload</span>
                        <strong>
                            {{
                                number_format(
                                    $sessions->sum('acctinputoctets')
                                    / 1024 / 1024,
                                    2
                                )
                            }} MB
                        </strong>
                    </div>

                </div>

                <div class="online-users-hero-stat">

                    <div class="online-users-hero-stat-icon">
                        <i class="bi bi-arrow-down-circle"></i>
                    </div>

                    <div>
                        <span>Total Download</span>
                        <strong>
                            {{
                                number_format(
                                    $sessions->sum('acctoutputoctets')
                                    / 1024 / 1024,
                                    2
                                )
                            }} MB
                        </strong>
                    </div>

                </div>

            </div>

        </div>

    </section>

    <div class="online-users-card">

        <div class="online-users-card-header">

            <div class="online-users-card-heading">
                <div class="online-users-card-icon">
                    <i class="bi bi-wifi"></i>
                </div>

                <div>
                    <h5 class="online-users-card-title">
                        Active PPP Sessions
                    </h5>

                    <p class="online-users-card-description">
                        Daftar user PPPoE yang sedang aktif secara realtime.
                    </p>
                </div>
            </div>

        </div>

        <div class="table-responsive">

            <table class="table online-users-table align-middle">

                <thead>

                    <tr>
                        <th>Username</th>
                        <th>IP Address</th>
                        <th>NAS</th>
                        <th>Uptime</th>
                        <th>Upload</th>
                        <th>Download</th>
                        <th>Status</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($sessions as $session)

                        <tr>

                            <td>
                                <span class="online-user-name">
                                    <span class="online-user-icon">
                                        <i class="bi bi-person-fill"></i>
                                    </span>

                                    {{ $session->username }}
                                </span>
                            </td>

                            <td>
                                <span class="online-user-ip">
                                    <i class="bi bi-hdd-network"></i>
                                    {{ $session->framedipaddress }}
                                </span>
                            </td>

                            <td>
                                <span class="online-user-nas">
                                    <i class="bi bi-router"></i>
                                    {{ $session->nasipaddress }}
                                </span>
                            </td>

                            <td>

                                @php
                                    $uptime = gmdate(
                                        "H:i:s",
                                        $session->acctsessiontime ?? 0
                                    );
                                @endphp

                                <span class="online-user-uptime">
                                    <i class="bi bi-clock-history"></i>
                                    {{ $uptime }}
                                </span>

                            </td>

                            <td>
                                <span class="online-user-traffic online-user-upload">
                                    <i class="bi bi-arrow-up-circle"></i>

                                    {{
                                        number_format(
                                            ($session->acctinputoctets ?? 0)
                                            / 1024 / 1024,
                                            2
                                        )
                                    }} MB
                                </span>
                            </td>

                            <td>
                                <span class="online-user-traffic online-user-download">
                                    <i class="bi bi-arrow-down-circle"></i>

                                    {{
                                        number_format(
                                            ($session->acctoutputoctets ?? 0)
                                            / 1024 / 1024,
                                            2
                                        )
                                    }} MB
                                </span>
                            </td>

                            <td>
                                <span class="online-user-status">
                                    Online
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">
                                <div class="online-users-empty">

                                    <div class="online-users-empty-icon">
                                        <i class="bi bi-wifi-off"></i>
                                    </div>

                                    <div class="online-users-empty-title">
                                        Tidak ada sesi aktif
                                    </div>

                                    <p class="online-users-empty-description">
                                        User PPPoE yang sedang online akan tampil di halaman ini.
                                    </p>

                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection