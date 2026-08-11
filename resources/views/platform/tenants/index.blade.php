@extends('layouts.app')

@section('title', 'Tenant Management')

@section('content')

<section class="tenant-management-hero">

    <div class="tenant-management-hero-content">

        <div>

            <div class="tenant-management-badge">
                <i class="bi bi-buildings"></i>
                Platform Management
            </div>

            <h1 class="tenant-management-title">
                Tenant Management
            </h1>

            <p class="tenant-management-subtitle">
                Kelola tenant, master admin, jumlah user,
                status layanan, dan informasi kontak perusahaan.
            </p>

        </div>

        <div class="tenant-management-hero-stats">

            <div class="tenant-management-hero-stat">

                <div class="tenant-management-hero-stat-icon">
                    <i class="bi bi-buildings"></i>
                </div>

                <div>
                    <span>Total Tenant</span>
                    <strong>{{ $totalTenants }}</strong>
                </div>

            </div>

            <div class="tenant-management-hero-stat">

                <div class="tenant-management-hero-stat-icon">
                    <i class="bi bi-check-circle"></i>
                </div>

                <div>
                    <span>Tenant Aktif</span>
                    <strong>{{ $activeTenants }}</strong>
                </div>

            </div>

            <div class="tenant-management-hero-stat">

                <div class="tenant-management-hero-stat-icon">
                    <i class="bi bi-slash-circle"></i>
                </div>

                <div>
                    <span>Tenant Nonaktif</span>
                    <strong>{{ $inactiveTenants }}</strong>
                </div>

            </div>

            <div class="tenant-management-hero-stat">

                <div class="tenant-management-hero-stat-icon">
                    <i class="bi bi-people"></i>
                </div>

                <div>
                    <span>Total User</span>
                    <strong>
                        {{ $accounts->getCollection()->sum('users_count') }}
                    </strong>
                </div>

            </div>

        </div>

    </div>

    <div class="tenant-management-hero-actions">

        <a
            href="{{ route('platform.tenants.create') }}"
            class="tenant-management-add-btn"
        >
            <i class="bi bi-plus-circle"></i>
            Add Tenant
        </a>

    </div>

</section>

<div class="content-card tenant-filter-card mb-4">

    <div class="content-card-header">
        Filter Tenant
    </div>

    <div class="content-card-body">

        <form
            method="GET"
            action="{{ route('platform.tenants.index') }}"
        >

            <div class="row g-3">

                <div class="col-lg-7">

                    <label class="form-label">
                        Search
                    </label>

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        value="{{ request('search') }}"
                        placeholder="Nama, kode, email, atau telepon"
                    >

                </div>

                <div class="col-lg-3">

                    <label class="form-label">
                        Status
                    </label>

                    <select
                        name="status"
                        class="form-select"
                    >

                        <option value="">
                            Semua Status
                        </option>

                        <option
                            value="ACTIVE"
                            @selected(
                                request('status')
                                ===
                                'ACTIVE'
                            )
                        >
                            ACTIVE
                        </option>

                        <option
                            value="INACTIVE"
                            @selected(
                                request('status')
                                ===
                                'INACTIVE'
                            )
                        >
                            INACTIVE
                        </option>

                    </select>

                </div>

                <div class="col-lg-2 d-flex align-items-end gap-2">

                    <button
                        type="submit"
                        class="btn btn-primary w-100"
                    >

                        <i class="bi bi-search"></i>
                        Filter

                    </button>

                    <a
                        href="{{ route('platform.tenants.index') }}"
                        class="btn btn-light"
                    >

                        <i class="bi bi-arrow-counterclockwise"></i>

                    </a>

                </div>

            </div>

        </form>

    </div>

</div>

<div class="content-card tenant-list-card">

    <div class="content-card-header tenant-list-header">

        <div class="tenant-list-heading">

            <div class="tenant-list-icon">
                <i class="bi bi-building-check"></i>
            </div>

            <div>
                <span>Tenant List</span>
                <small>
                    Daftar tenant dan status layanan platform.
                </small>
            </div>

        </div>

        <span class="tenant-list-count">
            {{ $accounts->total() }} Tenant
        </span>

    </div>

    <div class="content-card-body">

        <div class="table-responsive">

            <table class="table tenant-management-table mb-0">

                <thead>

                    <tr>
                        <th>Tenant</th>
                        <th>Contact</th>
                        <th>Users</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th width="280">Action</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($accounts as $account)

                        <tr>

                            <td>

                                <div class="tenant-info-cell">

                                    <span class="tenant-avatar">
                                        {{
                                            strtoupper(
                                                mb_substr(
                                                    trim($account->name),
                                                    0,
                                                    1
                                                )
                                            )
                                        }}
                                    </span>

                                    <div>
                                        <strong>{{ $account->name }}</strong>
                                        <small>{{ $account->code }}</small>
                                    </div>

                                </div>

                            </td>

                            <td>

                                <div class="tenant-contact">

                                    <span>
                                        <i class="bi bi-envelope"></i>
                                        {{ $account->email ?? '-' }}
                                    </span>

                                    <small>
                                        <i class="bi bi-telephone"></i>
                                        {{ $account->phone ?? '-' }}
                                    </small>

                                </div>

                            </td>

                            <td>

                                <span class="tenant-user-count">
                                    <i class="bi bi-people"></i>
                                    {{ $account->users_count }} User
                                </span>

                            </td>

                            <td>

                                @if($account->status === 'ACTIVE')

                                    <span class="badge bg-success">
                                        ACTIVE
                                    </span>

                                @else

                                    <span class="badge bg-secondary">
                                        INACTIVE
                                    </span>

                                @endif

                            </td>

                            <td>
                                {{ $account->created_at?->format('d M Y H:i') }}
                            </td>

                            <td>

                                <div class="tenant-action-group">

                                    <a
                                        href="{{ route('platform.tenants.show', $account) }}"
                                        class="btn btn-sm btn-dark"
                                    >

                                        <i class="bi bi-eye"></i>
                                        Detail

                                    </a>

                                    <a
                                        href="{{ route('platform.tenants.edit', $account) }}"
                                        class="btn btn-sm btn-primary"
                                    >

                                        <i class="bi bi-pencil-square"></i>
                                        Edit

                                    </a>

                                    <form
                                        method="POST"
                                        action="{{ route('platform.tenants.toggle-status', $account) }}"
                                    >

                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="btn btn-sm {{
                                                $account->status === 'ACTIVE'
                                                    ? 'btn-warning'
                                                    : 'btn-success'
                                            }}"
                                            onclick="return confirm('Ubah status tenant ini?')"
                                        >

                                            <i class="bi bi-power"></i>

                                            {{
                                                $account->status === 'ACTIVE'
                                                    ? 'Disable'
                                                    : 'Enable'
                                            }}

                                        </button>

                                    </form>

                                    <form
                                        method="POST"
                                        action="{{ route('platform.tenants.destroy', $account) }}"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Hapus tenant {{ addslashes($account->name) }}?')"
                                        >

                                            <i class="bi bi-trash"></i>
                                            Delete

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="6"
                                class="text-center py-4"
                            >
                                Tenant tidak ditemukan.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-3">
            {{ $accounts->links() }}
        </div>

    </div>

</div>


<style>
    .tenant-management-hero {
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

    .tenant-management-hero::before,
    .tenant-management-hero::after {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, .08);
        content: "";
    }

    .tenant-management-hero::before {
        top: -100px;
        right: 170px;
        width: 250px;
        height: 250px;
    }

    .tenant-management-hero::after {
        right: -70px;
        bottom: -150px;
        width: 330px;
        height: 330px;
    }

    .tenant-management-hero-content {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .tenant-management-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 11px;
        padding: 6px 10px;
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 999px;
        background: rgba(255, 255, 255, .10);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .05em;
        text-transform: uppercase;
    }

    .tenant-management-title {
        margin: 0 0 7px;
        color: #ffffff;
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .tenant-management-subtitle {
        max-width: 650px;
        margin: 0;
        color: rgba(255, 255, 255, .76);
        font-size: 13px;
        line-height: 1.7;
    }

    .tenant-management-hero-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(125px, 1fr));
        gap: 9px;
        min-width: 620px;
    }

    .tenant-management-hero-stat {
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

    .tenant-management-hero-stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        min-width: 34px;
        height: 34px;
        border-radius: 10px;
        background: rgba(255, 255, 255, .14);
        font-size: 14px;
    }

    .tenant-management-hero-stat span {
        display: block;
        margin-bottom: 3px;
        color: rgba(255, 255, 255, .70);
        font-size: 8px;
        font-weight: 700;
    }

    .tenant-management-hero-stat strong {
        display: block;
        color: #ffffff;
        font-size: 18px;
        font-weight: 800;
        line-height: 1;
    }

    .tenant-management-hero-actions {
        position: relative;
        z-index: 2;
        display: flex;
        margin-top: 20px;
        padding-top: 18px;
        border-top: 1px solid rgba(255, 255, 255, .13);
    }

    .tenant-management-add-btn {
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
        text-decoration: none;
    }

    .tenant-management-add-btn:hover {
        border-color: #ffffff;
        background: #ffffff;
        color: #1d4ed8;
    }

    .tenant-filter-card,
    .tenant-list-card {
        overflow: hidden;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, .05);
    }

    .tenant-filter-card .content-card-header,
    .tenant-list-header {
        padding: 17px 20px;
        background: linear-gradient(135deg, #f8fafc, #ffffff);
    }

    .tenant-filter-card .content-card-body,
    .tenant-list-card .content-card-body {
        padding: 20px;
    }

    .tenant-filter-card .form-label {
        margin-bottom: 7px;
        color: #334155;
        font-size: 10px;
        font-weight: 800;
    }

    .tenant-filter-card .form-control,
    .tenant-filter-card .form-select {
        min-height: 44px;
        border-radius: 11px;
        background: #f8fafc;
        font-size: 11px;
    }

    .tenant-list-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
    }

    .tenant-list-heading {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .tenant-list-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        min-width: 42px;
        height: 42px;
        border-radius: 13px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 18px;
    }

    .tenant-list-heading span,
    .tenant-list-heading small {
        display: block;
    }

    .tenant-list-heading span {
        color: #0f172a;
        font-size: 14px;
        font-weight: 800;
    }

    .tenant-list-heading small {
        margin-top: 2px;
        color: #94a3b8;
        font-size: 10px;
    }

    .tenant-list-count {
        display: inline-flex;
        align-items: center;
        padding: 7px 10px;
        border-radius: 999px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 10px;
        font-weight: 800;
    }

    .tenant-management-table thead th {
        padding: 12px 13px;
        background: #f8fafc;
        color: #64748b;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .05em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .tenant-management-table tbody td {
        padding: 13px;
        border-color: #eef2f7;
        color: #334155;
        font-size: 11px;
        vertical-align: middle;
    }

    .tenant-management-table tbody tr:hover {
        background: #fbfdff;
    }

    .tenant-info-cell {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 190px;
    }

    .tenant-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        min-width: 36px;
        height: 36px;
        border-radius: 11px;
        background: linear-gradient(135deg, #2563eb, #7c3aed);
        color: #ffffff;
        font-size: 12px;
        font-weight: 800;
    }

    .tenant-info-cell strong,
    .tenant-info-cell small {
        display: block;
    }

    .tenant-info-cell strong {
        color: #0f172a;
        font-size: 11px;
        font-weight: 800;
    }

    .tenant-info-cell small {
        margin-top: 2px;
        color: #94a3b8;
        font-size: 9px;
    }

    .tenant-contact span,
    .tenant-contact small {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .tenant-contact span {
        color: #334155;
        font-size: 10px;
        font-weight: 700;
    }

    .tenant-contact small {
        margin-top: 4px;
        color: #94a3b8;
        font-size: 9px;
    }

    .tenant-user-count {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 9px;
        border-radius: 9px;
        background: #dbeafe;
        color: #1d4ed8;
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
    }

    .tenant-action-group {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
    }

    .tenant-action-group .btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        min-height: 32px;
        border-radius: 8px;
        font-size: 9px;
        font-weight: 800;
    }

    @media (max-width: 1199.98px) {
        .tenant-management-hero-content {
            align-items: stretch;
            flex-direction: column;
        }

        .tenant-management-hero-stats {
            width: 100%;
            min-width: 0;
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }

    @media (max-width: 767.98px) {
        .tenant-management-hero {
            padding: 22px;
        }

        .tenant-management-title {
            font-size: 24px;
        }

        .tenant-management-hero-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .tenant-management-add-btn {
            width: 100%;
        }

        .tenant-list-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .tenant-filter-card .content-card-body,
        .tenant-list-card .content-card-body {
            padding: 16px;
        }
    }

    @media (max-width: 480px) {
        .tenant-management-hero-stats {
            grid-template-columns: 1fr;
        }
    }
</style>

@endsection