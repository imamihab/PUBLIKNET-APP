@extends('layouts.app')

@section('title', 'Tenant User Management')

@section('content')

@php
    $loginUser = auth()->user();
    $isSuperAdmin = $loginUser->role === 'SUPER_ADMIN';
@endphp

<section class="user-index-hero">

    <div class="user-index-hero-content">

        <div>

            <div class="user-index-badge">
                <i class="bi bi-people"></i>
                Access Management
            </div>

            <h1 class="user-index-title">
                {{ $isSuperAdmin ? 'Tenant User Management' : 'User Management' }}
            </h1>

            <p class="user-index-subtitle">
                {{
                    $isSuperAdmin
                        ? 'Kelola user, role, tenant, dan akses pada seluruh platform.'
                        : 'Kelola user dan role pada tenant Anda.'
                }}
            </p>

        </div>

        <div class="user-index-hero-stats">

            <div class="user-index-hero-stat">

                <div class="user-index-hero-stat-icon">
                    <i class="bi bi-people"></i>
                </div>

                <div>
                    <span>Total User</span>
                    <strong>{{ $totalUsers }}</strong>
                </div>

            </div>

            <div class="user-index-hero-stat">

                <div class="user-index-hero-stat-icon">
                    <i class="bi bi-person-gear"></i>
                </div>

                <div>
                    <span>Tenant Admin</span>
                    <strong>{{ $totalAdmins }}</strong>
                </div>

            </div>

            <div class="user-index-hero-stat">

                <div class="user-index-hero-stat-icon">
                    <i class="bi bi-headset"></i>
                </div>

                <div>
                    <span>Operator</span>
                    <strong>{{ $totalOperators }}</strong>
                </div>

            </div>

        </div>

    </div>

    <div class="user-index-hero-actions">

        <a
            href="{{ route('settings.users.create') }}"
            class="user-index-add-btn"
        >
            <i class="bi bi-person-plus"></i>
            Add User
        </a>

    </div>

</section>

<div class="content-card mb-4 user-index-filter-card">
    <div class="content-card-header">Filter User</div>

    <div class="content-card-body">
        <form method="GET" action="{{ route('settings.users.index') }}">
            <div class="row g-3">
                <div class="col-lg-4">
                    <label class="form-label">Search</label>
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        value="{{ request('search') }}"
                        placeholder="Nama atau email"
                    >
                </div>

                @if($isSuperAdmin)
                    <div class="col-lg-3">
                        <label class="form-label">Tenant</label>
                        <select name="account_id" class="form-select">
                            <option value="">Semua Tenant</option>

                            @foreach($accounts as $account)
                                <option
                                    value="{{ $account->id }}"
                                    @selected(
                                        (string) request('account_id')
                                        ===
                                        (string) $account->id
                                    )
                                >
                                    {{ $account->name }}
                                    @if($account->code)
                                        ({{ $account->code }})
                                    @endif
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="col-lg-3">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-select">
                        <option value="">Semua Role</option>
                        <option value="ADMIN" @selected(request('role') === 'ADMIN')>
                            ADMIN
                        </option>
                        <option
                            value="CUSTOMER_CARE"
                            @selected(request('role') === 'CUSTOMER_CARE')
                        >
                            CUSTOMER CARE
                        </option>
                        <option
                            value="TECHNICIAN"
                            @selected(request('role') === 'TECHNICIAN')
                        >
                            TECHNICIAN
                        </option>
                    </select>
                </div>

                <div class="col-lg-2 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i>
                        Filter
                    </button>

                    <a
                        href="{{ route('settings.users.index') }}"
                        class="btn btn-light"
                        title="Reset filter"
                    >
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="content-card user-index-list-card">
    <div class="content-card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
        <span>User List</span>

    </div>

    <div class="content-card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        @if($isSuperAdmin)
                            <th>Tenant</th>
                        @endif
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Created By</th>
                        <th>Created</th>
                        <th width="180">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $user)
                        <tr>
                            @if($isSuperAdmin)
                                <td>
                                    <div class="fw-semibold">
                                        {{ $user->account?->name ?? '-' }}
                                    </div>
                                    <small class="text-muted">
                                        {{ $user->account?->code ?? '-' }}
                                    </small>
                                </td>
                            @endif

                            <td>

                                <div class="user-index-person">

                                    <div class="user-index-avatar">
                                        {{
                                            strtoupper(
                                                mb_substr(
                                                    trim($user->name ?? 'U'),
                                                    0,
                                                    1
                                                )
                                            )
                                        }}
                                    </div>

                                    <strong>
                                        {{ $user->name }}
                                    </strong>

                                </div>

                            </td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if($user->role === 'ADMIN')
                                    <span class="user-index-role user-index-role-admin">ADMIN</span>
                                @elseif($user->role === 'CUSTOMER_CARE')
                                    <span class="user-index-role user-index-role-care">CUSTOMER CARE</span>
                                @elseif($user->role === 'TECHNICIAN')
                                    <span class="user-index-role user-index-role-tech">TECHNICIAN</span>
                                @else
                                    <span class="user-index-role user-index-role-neutral">{{ $user->role }}</span>
                                @endif
                            </td>
                            <td>{{ $user->creator?->name ?? 'Master Tenant' }}</td>
                            <td>{{ $user->created_at?->format('d M Y H:i') }}</td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a
                                        href="{{ route('settings.users.edit', $user) }}"
                                        class="user-index-action-btn user-index-action-edit"
                                    >
                                        <i class="bi bi-pencil-square"></i>
                                        Edit
                                    </a>

                                    @if($user->id !== $loginUser->id)
                                        <form
                                            action="{{ route('settings.users.destroy', $user) }}"
                                            method="POST"
                                            class="d-inline"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="user-index-action-btn user-index-action-delete"
                                                onclick="return confirm('Hapus user ini?')"
                                            >
                                                <i class="bi bi-trash"></i>
                                                Delete
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td
                                colspan="{{ $isSuperAdmin ? 7 : 6 }}"
                                class="text-center py-4"
                            >
                                No Users Found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $users->links() }}
        </div>
    </div>
</div>


<style>
    .user-index-hero {
        position: relative;
        overflow: hidden;
        margin-bottom: 20px;
        padding: 28px;
        border-radius: 22px;
        background: linear-gradient(135deg, #172554, #1e3a8a 52%, #2563eb);
        color: #ffffff;
        box-shadow: 0 18px 40px rgba(37, 99, 235, .22);
    }

    .user-index-hero::before,
    .user-index-hero::after {
        position: absolute;
        border-radius: 50%;
        background: rgba(255,255,255,.08);
        content: "";
    }

    .user-index-hero::before {
        top: -100px;
        right: 150px;
        width: 240px;
        height: 240px;
    }

    .user-index-hero::after {
        right: -65px;
        bottom: -145px;
        width: 320px;
        height: 320px;
    }

    .user-index-hero-content {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .user-index-badge {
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

    .user-index-title {
        margin: 0 0 7px;
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .user-index-subtitle {
        max-width: 700px;
        margin: 0;
        color: rgba(255,255,255,.76);
        font-size: 13px;
        line-height: 1.7;
    }

    .user-index-hero-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(145px, 1fr));
        gap: 10px;
        min-width: 520px;
    }

    .user-index-hero-stat {
        display: flex;
        align-items: center;
        gap: 10px;
        min-height: 76px;
        padding: 13px 14px;
        border: 1px solid rgba(255,255,255,.18);
        border-radius: 15px;
        background: rgba(255,255,255,.12);
        backdrop-filter: blur(10px);
    }

    .user-index-hero-stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        min-width: 36px;
        height: 36px;
        border-radius: 11px;
        background: rgba(255,255,255,.14);
        color: #ffffff;
        font-size: 15px;
    }

    .user-index-hero-stat span {
        display: block;
        margin-bottom: 3px;
        color: rgba(255,255,255,.70);
        font-size: 8px;
        font-weight: 700;
    }

    .user-index-hero-stat strong {
        display: block;
        color: #ffffff;
        font-size: 20px;
        font-weight: 800;
        line-height: 1;
    }

    .user-index-hero-actions {
        position: relative;
        z-index: 2;
        display: flex;
        margin-top: 20px;
        padding-top: 18px;
        border-top: 1px solid rgba(255,255,255,.13);
    }

    .user-index-add-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 0 16px;
        border: 1px solid rgba(255,255,255,.18);
        border-radius: 11px;
        background: rgba(255,255,255,.14);
        color: #ffffff;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
    }

    .user-index-add-btn:hover {
        border-color: #ffffff;
        background: #ffffff;
        color: #1d4ed8;
    }

    .user-index-filter-card,
    .user-index-list-card {
        overflow: hidden;
        border: 1px solid #e6ebf2;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0 10px 30px rgba(15,23,42,.05);
    }

    .user-index-filter-card .content-card-header,
    .user-index-list-card .content-card-header {
        padding: 17px 20px;
        border-bottom: 1px solid #eef2f7;
        background: linear-gradient(135deg, #f8fafc, #ffffff);
        color: #0f172a;
        font-size: 14px;
        font-weight: 800;
    }

    .user-index-filter-card .content-card-body,
    .user-index-list-card .content-card-body {
        padding: 20px;
    }

    .user-index-filter-card .form-label {
        margin-bottom: 7px;
        color: #475569;
        font-size: 10px;
        font-weight: 800;
    }

    .user-index-filter-card .form-control,
    .user-index-filter-card .form-select {
        min-height: 42px;
        border: 1px solid #dbe3ee;
        border-radius: 10px;
        background: #f8fafc;
        font-size: 11px;
    }

    .user-index-list-card table {
        margin: 0;
    }

    .user-index-list-card thead th {
        padding: 12px 13px;
        border-bottom: 1px solid #e6ebf2;
        background: #f8fafc;
        color: #64748b;
        font-size: 8px;
        font-weight: 800;
        letter-spacing: .05em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .user-index-list-card tbody td {
        padding: 13px;
        border-color: #eef2f7;
        color: #334155;
        font-size: 10px;
        vertical-align: middle;
    }

    .user-index-list-card tbody tr:hover {
        background: #fbfdff;
    }

    .user-index-person {
        display: flex;
        align-items: center;
        gap: 9px;
        min-width: 160px;
    }

    .user-index-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        min-width: 32px;
        height: 32px;
        border-radius: 10px;
        background: linear-gradient(135deg, #2563eb, #7c3aed);
        color: #ffffff;
        font-size: 10px;
        font-weight: 800;
    }

    .user-index-role {
        display: inline-flex;
        align-items: center;
        padding: 5px 8px;
        border-radius: 999px;
        font-size: 8px;
        font-weight: 800;
        white-space: nowrap;
    }

    .user-index-role-admin {
        background: #fee2e2;
        color: #b91c1c;
    }

    .user-index-role-care {
        background: #cffafe;
        color: #0e7490;
    }

    .user-index-role-tech {
        background: #dcfce7;
        color: #15803d;
    }

    .user-index-role-neutral {
        background: #e2e8f0;
        color: #475569;
    }

    .user-index-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 32px;
        padding: 0 10px;
        border: 0;
        border-radius: 8px;
        font-size: 8px;
        font-weight: 800;
        text-decoration: none;
    }

    .user-index-action-edit {
        background: #eff6ff;
        color: #2563eb;
    }

    .user-index-action-delete {
        background: #fee2e2;
        color: #b91c1c;
    }

    .user-index-action-edit:hover {
        background: #2563eb;
        color: #ffffff;
    }

    .user-index-action-delete:hover {
        background: #dc2626;
        color: #ffffff;
    }

    @media (max-width: 991.98px) {
        .user-index-hero-content {
            align-items: stretch;
            flex-direction: column;
        }

        .user-index-hero-stats {
            width: 100%;
            min-width: 0;
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 767.98px) {
        .user-index-hero {
            padding: 22px;
        }

        .user-index-title {
            font-size: 24px;
        }

        .user-index-hero-stats {
            grid-template-columns: 1fr;
        }

        .user-index-add-btn {
            width: 100%;
        }

        .user-index-filter-card .content-card-body,
        .user-index-list-card .content-card-body {
            padding: 16px;
        }
    }
</style>

@endsection