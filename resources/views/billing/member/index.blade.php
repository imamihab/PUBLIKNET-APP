@extends('layouts.app')

@section('title', 'Billing Member')

@push('styles')
<style>
    .billing-member-page {
        padding: 4px 0 24px;
    }

    .billing-member-hero {
        position: relative;
        overflow: hidden;
        margin-bottom: 22px;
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

    .billing-member-hero::before,
    .billing-member-hero::after {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, .08);
        content: "";
    }

    .billing-member-hero::before {
        top: -100px;
        right: 150px;
        width: 240px;
        height: 240px;
    }

    .billing-member-hero::after {
        right: -60px;
        bottom: -140px;
        width: 310px;
        height: 310px;
    }

    .billing-member-hero-content {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .billing-member-badge {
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

    .billing-member-title {
        margin: 0 0 7px;
        color: #ffffff;
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .billing-member-subtitle {
        max-width: 700px;
        margin: 0;
        color: rgba(255, 255, 255, .76);
        font-size: 13px;
        line-height: 1.7;
    }

    .billing-member-count {
        min-width: 240px;
        padding: 18px 20px;
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 17px;
        background: rgba(255, 255, 255, .12);
        color: #ffffff;
        backdrop-filter: blur(10px);
    }

    .billing-member-count span,
    .billing-member-count small {
        display: block;
        color: rgba(255, 255, 255, .70);
        font-size: 9px;
    }

    .billing-member-count strong {
        display: block;
        margin: 5px 0;
        color: #ffffff;
        font-size: 26px;
        font-weight: 800;
    }

    .billing-member-card {
        overflow: hidden;
        border: 1px solid #e6ebf2;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0 10px 30px rgba(15, 23, 42, .06);
    }

    .billing-member-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 18px 20px;
        border-bottom: 1px solid #eef2f7;
        background:
            linear-gradient(
                135deg,
                rgba(248, 250, 252, 0.98),
                rgba(255, 255, 255, 0.98)
            );
    }

    .billing-member-card-heading {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .billing-member-card-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        min-width: 42px;
        height: 42px;
        border-radius: 13px;
        background: #dbeafe;
        color: #2563eb;
        font-size: 19px;
    }

    .billing-member-card-title {
        margin: 0;
        color: #0f172a;
        font-size: 16px;
        font-weight: 800;
    }

    .billing-member-card-description {
        margin: 2px 0 0;
        color: #94a3b8;
        font-size: 12px;
    }

    .billing-member-table {
        margin: 0;
    }

    .billing-member-table thead th {
        padding: 13px 14px;
        border-bottom: 1px solid #e5e7eb;
        background: #f8fafc;
        color: #64748b;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .billing-member-table tbody td {
        padding: 15px 14px;
        border-color: #f1f5f9;
        color: #334155;
        font-size: 13px;
        vertical-align: middle;
    }

    .billing-member-table tbody tr {
        transition:
            background-color 0.18s ease,
            transform 0.18s ease;
    }

    .billing-member-table tbody tr:hover {
        background: #f8fbff;
    }

    .billing-member-id {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #2563eb;
        font-weight: 800;
        text-decoration: none;
        white-space: nowrap;
    }

    .billing-member-id:hover {
        color: #1d4ed8;
    }

    .billing-member-id-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        border-radius: 9px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 14px;
    }

    .billing-member-primary {
        color: #0f172a;
        font-weight: 700;
    }

    .billing-member-secondary {
        color: #64748b;
        font-size: 12px;
    }

    .billing-member-username {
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

    .billing-member-package {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 9px;
        border-radius: 9px;
        background: #f5f3ff;
        color: #6d28d9;
        font-size: 12px;
        font-weight: 700;
    }

    .billing-member-price {
        color: #15803d;
        font-weight: 800;
        white-space: nowrap;
    }

    .billing-member-date {
        color: #475569;
        white-space: nowrap;
    }

    .billing-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .billing-status::before {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
        content: "";
    }

    .billing-status-success {
        background: #dcfce7;
        color: #15803d;
    }

    .billing-status-danger {
        background: #fee2e2;
        color: #b91c1c;
    }

    .billing-status-secondary {
        background: #e2e8f0;
        color: #475569;
    }

    .billing-status-online {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .billing-status-offline {
        background: #e2e8f0;
        color: #334155;
    }

    .billing-empty-state {
        padding: 54px 20px;
        text-align: center;
    }

    .billing-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 64px;
        height: 64px;
        margin: 0 auto 14px;
        border-radius: 18px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 28px;
    }

    .billing-empty-title {
        margin-bottom: 5px;
        color: #0f172a;
        font-size: 16px;
        font-weight: 800;
    }

    .billing-empty-description {
        margin: 0;
        color: #94a3b8;
        font-size: 13px;
    }

    @media (max-width: 991.98px) {
        .billing-member-hero-content {
            align-items: stretch;
            flex-direction: column;
        }

        .billing-member-count {
            width: 100%;
            min-width: 0;
        }
    }

    @media (max-width: 767.98px) {
        .billing-member-hero {
            padding: 22px;
        }

        .billing-member-title {
            font-size: 24px;
        }

        .billing-member-card-header {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>
@endpush

@section('content')

<div class="container-fluid billing-member-page">

    <section class="billing-member-hero">

        <div class="billing-member-hero-content">

            <div>

                <div class="billing-member-badge">
                    <i class="bi bi-people-fill"></i>
                    Subscriber Billing
                </div>

                <h1 class="billing-member-title">
                    Billing Member
                </h1>

                <p class="billing-member-subtitle">
                    Kelola data pelanggan, layanan aktif, status member,
                    paket berlangganan, dan koneksi PPP.
                </p>

            </div>

            <div class="billing-member-count">

                <span>Total Member</span>

                <strong>
                    {{ $members->count() }}
                </strong>

                <small>
                    Subscriber terdaftar
                </small>

            </div>

        </div>

    </section>

    <div class="billing-member-card">

        <div class="billing-member-card-header">

            <div class="billing-member-card-heading">
                <div class="billing-member-card-icon">
                    <i class="bi bi-receipt-cutoff"></i>
                </div>

                <div>
                    <h5 class="billing-member-card-title">
                        Daftar Billing Member
                    </h5>

                    <p class="billing-member-card-description">
                        Informasi pelanggan, layanan, status member, dan koneksi PPP.
                    </p>
                </div>
            </div>

        </div>

        <div class="table-responsive">

            <table class="table billing-member-table align-middle">

                <thead>

                    <tr>
                        <th>ID Pelanggan</th>
                        <th>Nama</th>
                        <th>Nomor Telepon</th>
                        <th>Username</th>
                        <th>Paket</th>
                        <th>Harga</th>
                        <th>Active Date</th>
                        <th>Next Invoice</th>
                        <th>Member Status</th>
                        <th>PPP Status</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($members as $service)

                        @php
                            $sessionKey =
                                strtolower(
                                    trim($service->username)
                                )
                                . '|'
                                . trim(
                                    $service->nas_ip ?? ''
                                );

                            $session =
                                $radiusSessions->get(
                                    $sessionKey
                                );

                            $isOnline =
                                $session !== null;
                        @endphp

                        <tr>

                            <td>
                                <a
                                    href="/billing/member/{{ $service->id }}"
                                    class="billing-member-id"
                                >
                                    <span class="billing-member-id-icon">
                                        <i class="bi bi-person-badge"></i>
                                    </span>

                                    CUST-{{
                                        str_pad(
                                            $service->customer_id,
                                            4,
                                            '0',
                                            STR_PAD_LEFT
                                        )
                                    }}
                                </a>
                            </td>

                            <td>
                                <div class="billing-member-primary">
                                    {{ $service->customer->full_name ?? '-' }}
                                </div>
                            </td>

                            <td>
                                <div class="billing-member-secondary">
                                    <i class="bi bi-telephone me-1"></i>
                                    {{ $service->customer->phone ?? '-' }}
                                </div>
                            </td>

                            <td>
                                <span class="billing-member-username">
                                    {{ $service->username }}
                                </span>
                            </td>

                            <td>
                                <span class="billing-member-package">
                                    <i class="bi bi-box-seam"></i>
                                    {{ $service->package_name }}
                                </span>
                            </td>

                            <td>
                                <span class="billing-member-price">
                                    Rp {{
                                        number_format(
                                            $service->price,
                                            0,
                                            ',',
                                            '.'
                                        )
                                    }}
                                </span>
                            </td>

                            <td>
                                <span class="billing-member-date">
                                    {{ $service->activation_date ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="billing-member-date">
                                    {{ $nextBillingPeriod ?? '-' }}
                                </span>
                            </td>

                            <td>
                                @if($service->status === 'ACTIVE')

                                    <span class="billing-status billing-status-success">
                                        ACTIVE
                                    </span>

                                @elseif(
                                    in_array(
                                        $service->status,
                                        [
                                            'INACTIVE',
                                            'SUSPENDED',
                                        ]
                                    )
                                )

                                    <span class="billing-status billing-status-danger">
                                        SUSPEND
                                    </span>

                                @else

                                    <span class="billing-status billing-status-secondary">
                                        {{ $service->status }}
                                    </span>

                                @endif
                            </td>

                            <td>
                                @if($isOnline)

                                    <span class="billing-status billing-status-online">
                                        ONLINE
                                    </span>

                                @else

                                    <span class="billing-status billing-status-offline">
                                        OFFLINE
                                    </span>

                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="10">
                                <div class="billing-empty-state">
                                    <div class="billing-empty-icon">
                                        <i class="bi bi-people"></i>
                                    </div>

                                    <div class="billing-empty-title">
                                        Belum ada member
                                    </div>

                                    <p class="billing-empty-description">
                                        Data billing member akan tampil di halaman ini.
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