@extends('layouts.app')

@section('title', 'Tenant Detail')

@section('content')

<section class="tenant-detail-hero">

    <div class="tenant-detail-hero-content">

        <div>

            <div class="tenant-detail-badge">
                <i class="bi bi-buildings"></i>
                Tenant Overview
            </div>

            <h1 class="tenant-detail-title">
                {{ $account->name }}
            </h1>

            <p class="tenant-detail-subtitle">
                Pantau informasi tenant, user, customer, invoice,
                pendapatan, master admin, dan integrasi WhatsApp.
            </p>

        </div>

        <div class="tenant-detail-hero-stats">

            <div class="tenant-detail-hero-stat">

                <div class="tenant-detail-hero-stat-icon">
                    <i class="bi bi-people"></i>
                </div>

                <div>
                    <span>Total Users</span>
                    <strong>{{ $totalUsers }}</strong>
                </div>

            </div>

            <div class="tenant-detail-hero-stat">

                <div class="tenant-detail-hero-stat-icon">
                    <i class="bi bi-person-vcard"></i>
                </div>

                <div>
                    <span>Total Customers</span>
                    <strong>{{ $totalCustomers }}</strong>
                    <small>{{ $activeCustomers }} active</small>
                </div>

            </div>

            <div class="tenant-detail-hero-stat">

                <div class="tenant-detail-hero-stat-icon">
                    <i class="bi bi-receipt"></i>
                </div>

                <div>
                    <span>Total Invoices</span>
                    <strong>{{ $totalInvoices }}</strong>
                    <small>
                        {{ $paidInvoices }} paid ·
                        {{ $unpaidInvoices }} unpaid
                    </small>
                </div>

            </div>

            <div class="tenant-detail-hero-stat">

                <div class="tenant-detail-hero-stat-icon">
                    <i class="bi bi-cash-stack"></i>
                </div>

                <div>
                    <span>Paid Revenue</span>
                    <strong class="tenant-detail-revenue">
                        Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                    </strong>
                </div>

            </div>

        </div>

    </div>

    <div class="tenant-detail-hero-actions">

        <a
            href="{{ route('platform.tenants.index') }}"
            class="tenant-detail-back-btn"
        >
            <i class="bi bi-arrow-left"></i>
            Back
        </a>

        <a
            href="{{ route('platform.tenants.edit', $account) }}"
            class="tenant-detail-edit-btn"
        >
            <i class="bi bi-pencil-square"></i>
            Edit Tenant
        </a>

    </div>

</section>

<div class="row g-4 mb-4">

    <div class="col-lg-6">

        <div class="content-card tenant-detail-card h-100">

            <div class="content-card-header tenant-detail-card-header">

                <div class="tenant-detail-header-icon">
                    <i class="bi bi-building"></i>
                </div>

                <div>
                    <strong>Tenant Information</strong>
                    <small>Identitas dan status tenant.</small>
                </div>

            </div>

            <div class="content-card-body">

                <div class="row g-3">

                    <div class="col-md-6">

                        <small class="text-muted">
                            Tenant Name
                        </small>

                        <div class="fw-semibold">
                            {{ $account->name }}
                        </div>

                    </div>

                    <div class="col-md-6">

                        <small class="text-muted">
                            Tenant Code
                        </small>

                        <div class="fw-semibold">
                            {{ $account->code }}
                        </div>

                    </div>

                    <div class="col-md-6">

                        <small class="text-muted">
                            Email
                        </small>

                        <div class="fw-semibold">
                            {{ $account->email ?? '-' }}
                        </div>

                    </div>

                    <div class="col-md-6">

                        <small class="text-muted">
                            Phone
                        </small>

                        <div class="fw-semibold">
                            {{ $account->phone ?? '-' }}
                        </div>

                    </div>

                    <div class="col-md-6">

                        <small class="text-muted">
                            Status
                        </small>

                        <div class="mt-1">

                            @if($account->status === 'ACTIVE')

                                <span class="badge bg-success">
                                    ACTIVE
                                </span>

                            @else

                                <span class="badge bg-secondary">
                                    INACTIVE
                                </span>

                            @endif

                        </div>

                    </div>

                    <div class="col-md-6">

                        <small class="text-muted">
                            Created
                        </small>

                        <div class="fw-semibold">
                            {{ $account->created_at?->format('d M Y H:i') }}
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="col-lg-6">

        <div class="content-card tenant-detail-card h-100">

            <div class="content-card-header tenant-detail-card-header">

                <div class="tenant-detail-header-icon whatsapp">
                    <i class="bi bi-whatsapp"></i>
                </div>

                <div>
                    <strong>WhatsApp Gateway</strong>
                    <small>Status session tenant.</small>
                </div>

            </div>

            <div class="content-card-body">

                @if($whatsAppStatus['connected'] ?? false)

                    <div class="alert alert-success rounded-4">

                        <div class="fw-bold mb-1">
                            CONNECTED
                        </div>

                        <div>
                            {{
                                data_get(
                                    $whatsAppStatus,
                                    'device.name',
                                    '-'
                                )
                            }}
                        </div>

                        <small>
                            {{
                                data_get(
                                    $whatsAppStatus,
                                    'device.jid',
                                    '-'
                                )
                            }}
                        </small>

                    </div>

                @else

                    <div class="alert alert-warning rounded-4">

                        <div class="fw-bold mb-1">
                            DISCONNECTED
                        </div>

                        <div>
                            Tenant belum menghubungkan WhatsApp.
                        </div>

                        @if(!empty($whatsAppStatus['error']))

                            <small>
                                {{ $whatsAppStatus['error'] }}
                            </small>

                        @endif

                    </div>

                @endif

                <a
                    href="{{ url('/settings/whatsapp') }}"
                    class="btn btn-outline-success"
                >

                    <i class="bi bi-whatsapp"></i>
                    Open WhatsApp Gateway

                </a>

            </div>

        </div>

    </div>

</div>

<div class="row g-4 mb-4">

    <div class="col-lg-6">

        <div class="content-card tenant-detail-card h-100">

            <div class="content-card-header tenant-detail-card-header">

                <div class="tenant-detail-header-icon admin">
                    <i class="bi bi-person-gear"></i>
                </div>

                <div>
                    <strong>Master Admin</strong>
                    <small>Administrator utama tenant.</small>
                </div>

            </div>

            <div class="content-card-body">

                @if($masterAdmin)

                    <div class="mb-3">

                        <small class="text-muted">
                            Name
                        </small>

                        <div class="fw-semibold">
                            {{ $masterAdmin->name }}
                        </div>

                    </div>

                    <div class="mb-3">

                        <small class="text-muted">
                            Email
                        </small>

                        <div class="fw-semibold">
                            {{ $masterAdmin->email }}
                        </div>

                    </div>

                    <a
                        href="{{ route('settings.users.edit', $masterAdmin) }}"
                        class="btn btn-outline-primary"
                    >

                        <i class="bi bi-person-gear"></i>
                        Manage Master Admin

                    </a>

                @else

                    <div class="alert alert-danger mb-0">
                        Master admin belum tersedia.
                    </div>

                @endif

            </div>

        </div>

    </div>

    <div class="col-lg-6">

        <div class="content-card tenant-detail-card h-100">

            <div class="content-card-header tenant-detail-card-header">

                <div class="tenant-detail-header-icon composition">
                    <i class="bi bi-pie-chart"></i>
                </div>

                <div>
                    <strong>User Composition</strong>
                    <small>Distribusi role user tenant.</small>
                </div>

            </div>

            <div class="content-card-body">

                <div class="d-flex justify-content-between mb-3">

                    <span>Admin</span>

                    <strong>
                        {{ $totalAdmins }}
                    </strong>

                </div>

                <div class="d-flex justify-content-between mb-3">

                    <span>Customer Care</span>

                    <strong>
                        {{ $totalCustomerCare }}
                    </strong>

                </div>

                <div class="d-flex justify-content-between mb-3">

                    <span>Technician</span>

                    <strong>
                        {{ $totalTechnicians }}
                    </strong>

                </div>

                <a
                    href="{{
                        route(
                            'settings.users.index',
                            [
                                'account_id' =>
                                    $account->id
                            ]
                        )
                    }}"
                    class="btn btn-outline-primary"
                >

                    <i class="bi bi-people"></i>
                    View Tenant Users

                </a>

            </div>

        </div>

    </div>

</div>

<div class="content-card tenant-users-card">

    <div class="content-card-header tenant-users-header">

        <div class="tenant-users-heading">

            <div class="tenant-detail-header-icon">
                <i class="bi bi-people"></i>
            </div>

            <div>
                <strong>Tenant Users</strong>
                <small>Daftar user yang terdaftar pada tenant ini.</small>
            </div>

        </div>

        <span class="tenant-users-count">
            {{ $account->users->count() }} User
        </span>

    </div>

    <div class="content-card-body">

        <div class="table-responsive">

            <table class="table tenant-users-table mb-0">

                <thead>

                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Created By</th>
                        <th>Created</th>
                        <th>Action</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($account->users as $user)

                        <tr>

                            <td>

                                <div class="tenant-user-info">

                                    <span class="tenant-user-avatar">
                                        {{
                                            strtoupper(
                                                mb_substr(
                                                    trim($user->name),
                                                    0,
                                                    1
                                                )
                                            )
                                        }}
                                    </span>

                                    <strong>{{ $user->name }}</strong>

                                </div>

                            </td>

                            <td>
                                {{ $user->email }}
                            </td>

                            <td>

                                <span class="badge bg-primary">
                                    {{ str_replace('_', ' ', $user->role) }}
                                </span>

                            </td>

                            <td>
                                {{ $user->creator?->name ?? 'Master Tenant' }}
                            </td>

                            <td>
                                {{ $user->created_at?->format('d M Y H:i') }}
                            </td>

                            <td>

                                <a
                                    href="{{ route('settings.users.edit', $user) }}"
                                    class="btn btn-sm btn-primary"
                                >
                                    Edit
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="6"
                                class="text-center py-4"
                            >
                                User tenant belum tersedia.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>


<style>
    .tenant-detail-hero {
        position: relative;
        overflow: hidden;
        margin-bottom: 22px;
        padding: 28px;
        border-radius: 22px;
        background: linear-gradient(135deg, #172554 0%, #1e3a8a 50%, #2563eb 100%);
        color: #ffffff;
        box-shadow: 0 18px 40px rgba(37, 99, 235, .22);
    }

    .tenant-detail-hero::before,
    .tenant-detail-hero::after {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, .08);
        content: "";
    }

    .tenant-detail-hero::before {
        top: -100px;
        right: 170px;
        width: 250px;
        height: 250px;
    }

    .tenant-detail-hero::after {
        right: -70px;
        bottom: -150px;
        width: 330px;
        height: 330px;
    }

    .tenant-detail-hero-content {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .tenant-detail-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 11px;
        padding: 6px 10px;
        border: 1px solid rgba(255,255,255,.18);
        border-radius: 999px;
        background: rgba(255,255,255,.10);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .05em;
        text-transform: uppercase;
    }

    .tenant-detail-title {
        margin: 0 0 7px;
        color: #ffffff;
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .tenant-detail-subtitle {
        max-width: 650px;
        margin: 0;
        color: rgba(255,255,255,.76);
        font-size: 13px;
        line-height: 1.7;
    }

    .tenant-detail-hero-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(135px, 1fr));
        gap: 9px;
        min-width: 690px;
    }

    .tenant-detail-hero-stat {
        display: flex;
        align-items: center;
        gap: 9px;
        min-height: 82px;
        padding: 12px 13px;
        border: 1px solid rgba(255,255,255,.18);
        border-radius: 15px;
        background: rgba(255,255,255,.12);
        backdrop-filter: blur(10px);
    }

    .tenant-detail-hero-stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        min-width: 34px;
        height: 34px;
        border-radius: 10px;
        background: rgba(255,255,255,.14);
        font-size: 14px;
    }

    .tenant-detail-hero-stat span,
    .tenant-detail-hero-stat small {
        display: block;
        color: rgba(255,255,255,.70);
        font-size: 8px;
        font-weight: 700;
    }

    .tenant-detail-hero-stat strong {
        display: block;
        margin: 3px 0;
        color: #ffffff;
        font-size: 18px;
        font-weight: 800;
        line-height: 1;
    }

    .tenant-detail-hero-stat .tenant-detail-revenue {
        max-width: 165px;
        overflow: hidden;
        font-size: 13px;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .tenant-detail-hero-actions {
        position: relative;
        z-index: 2;
        display: flex;
        gap: 10px;
        margin-top: 20px;
        padding-top: 18px;
        border-top: 1px solid rgba(255,255,255,.13);
    }

    .tenant-detail-back-btn,
    .tenant-detail-edit-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 0 16px;
        border-radius: 11px;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
    }

    .tenant-detail-back-btn {
        border: 1px solid rgba(255,255,255,.18);
        background: rgba(255,255,255,.14);
        color: #ffffff;
    }

    .tenant-detail-edit-btn {
        border: 1px solid #ffffff;
        background: #ffffff;
        color: #1d4ed8;
    }

    .tenant-detail-card,
    .tenant-users-card {
        overflow: hidden;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(15,23,42,.05);
    }

    .tenant-detail-card-header,
    .tenant-users-header {
        display: flex;
        align-items: center;
        gap: 12px;
        background: linear-gradient(135deg, #f8fafc, #ffffff);
    }

    .tenant-detail-card-header strong,
    .tenant-detail-card-header small,
    .tenant-users-heading strong,
    .tenant-users-heading small {
        display: block;
    }

    .tenant-detail-card-header strong,
    .tenant-users-heading strong {
        color: #0f172a;
        font-size: 13px;
        font-weight: 800;
    }

    .tenant-detail-card-header small,
    .tenant-users-heading small {
        margin-top: 2px;
        color: #94a3b8;
        font-size: 9px;
    }

    .tenant-detail-header-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        min-width: 40px;
        height: 40px;
        border-radius: 12px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 16px;
    }

    .tenant-detail-header-icon.whatsapp {
        background: #dcfce7;
        color: #16a34a;
    }

    .tenant-detail-header-icon.admin {
        background: #ede9fe;
        color: #7c3aed;
    }

    .tenant-detail-header-icon.composition {
        background: #fef3c7;
        color: #d97706;
    }

    .tenant-detail-card .content-card-body {
        padding: 20px;
    }

    .tenant-detail-card .content-card-body small.text-muted {
        display: block;
        margin-bottom: 5px;
        color: #94a3b8 !important;
        font-size: 9px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .tenant-detail-card .content-card-body .fw-semibold {
        color: #0f172a;
        font-size: 11px;
    }

    .tenant-users-header {
        justify-content: space-between;
    }

    .tenant-users-heading {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .tenant-users-count {
        display: inline-flex;
        align-items: center;
        padding: 7px 10px;
        border-radius: 999px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 10px;
        font-weight: 800;
    }

    .tenant-users-card .content-card-body {
        padding: 20px;
    }

    .tenant-users-table thead th {
        padding: 12px 13px;
        background: #f8fafc;
        color: #64748b;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .05em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .tenant-users-table tbody td {
        padding: 13px;
        border-color: #eef2f7;
        color: #334155;
        font-size: 11px;
        vertical-align: middle;
    }

    .tenant-users-table tbody tr:hover {
        background: #fbfdff;
    }

    .tenant-user-info {
        display: flex;
        align-items: center;
        gap: 9px;
        min-width: 170px;
    }

    .tenant-user-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        min-width: 34px;
        height: 34px;
        border-radius: 10px;
        background: linear-gradient(135deg, #2563eb, #7c3aed);
        color: #ffffff;
        font-size: 11px;
        font-weight: 800;
    }

    .tenant-user-info strong {
        color: #0f172a;
        font-size: 11px;
        font-weight: 800;
    }

    @media (max-width: 1199.98px) {
        .tenant-detail-hero-content {
            align-items: stretch;
            flex-direction: column;
        }

        .tenant-detail-hero-stats {
            width: 100%;
            min-width: 0;
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }

    @media (max-width: 767.98px) {
        .tenant-detail-hero {
            padding: 22px;
        }

        .tenant-detail-title {
            font-size: 24px;
        }

        .tenant-detail-hero-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .tenant-detail-hero-actions {
            flex-direction: column;
        }

        .tenant-detail-back-btn,
        .tenant-detail-edit-btn {
            width: 100%;
        }

        .tenant-users-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .tenant-users-card .content-card-body {
            padding: 16px;
        }
    }

    @media (max-width: 480px) {
        .tenant-detail-hero-stats {
            grid-template-columns: 1fr;
        }
    }
</style>

@endsection