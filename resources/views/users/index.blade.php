@extends('layouts.app')

@section('content')


<!-- PAGE HEADER -->

<section class="users-page-hero">

    <div class="users-page-hero-content">

        <div>

            <div class="users-page-eyebrow">
                <i class="bi bi-person-vcard"></i>
                PPP / RADIUS MANAGEMENT
            </div>

            <h1 class="users-page-title">
                User Accounts
            </h1>

            <p class="users-page-subtitle">
                Kelola akun PPP, status koneksi, paket layanan,
                dan tindakan layanan pelanggan.
            </p>

        </div>

        <div class="users-page-hero-stats">

            <div class="users-page-hero-stat">

                <div class="users-page-hero-stat-icon">
                    <i class="bi bi-people"></i>
                </div>

                <div>
                    <span>Total PPP Users</span>
                    <strong>{{ $totalUsers }}</strong>
                    <small>Registered Accounts</small>
                </div>

            </div>

            <div class="users-page-hero-stat">

                <div class="users-page-hero-stat-icon">
                    <i class="bi bi-wifi"></i>
                </div>

                <div>
                    <span>Online Users</span>
                    <strong>{{ $onlineUsers }}</strong>
                    <small>Connected Session</small>
                </div>

            </div>

            <div class="users-page-hero-stat">

                <div class="users-page-hero-stat-icon">
                    <i class="bi bi-wifi-off"></i>
                </div>

                <div>
                    <span>Offline Users</span>
                    <strong>{{ $offlineUsers }}</strong>
                    <small>Not Connected</small>
                </div>

            </div>

            <div class="users-page-hero-stat">

                <div class="users-page-hero-stat-icon">
                    <i class="bi bi-person-x"></i>
                </div>

                <div>
                    <span>Suspended</span>
                    <strong>{{ $suspendedUsers }}</strong>
                    <small>Need Follow Up</small>
                </div>

            </div>

        </div>

    </div>

    <div class="users-page-hero-actions">

        <button
            class="users-add-button"
            data-bs-toggle="modal"
            data-bs-target="#createCustomerModal"
        >
            <i class="bi bi-plus-lg"></i>
            Add PPP User
        </button>

    </div>

</section>

<!-- USER TABLE -->

<div class="content-card">

    <div class="content-card-header">

        <div class="users-table-heading">
            <div class="fw-semibold users-table-title">
                PPP / RADIUS Accounts
            </div>

            <div class="small text-muted">
                Daftar akun pelanggan dan status session terbaru
            </div>
        </div>

        <div class="users-filter-toolbar">

            <div class="users-search-box">
                <i class="bi bi-search"></i>

                <input
                    type="text"
                    id="radiusUserSearch"
                    class="form-control"
                    placeholder="Search customer, username, package..."
                    autocomplete="off"
                >
            </div>

            <select
                id="radiusStatusFilter"
                class="form-select users-filter-select"
            >
                <option value="">All Status</option>
                <option value="online">Online</option>
                <option value="offline">Offline</option>
                <option value="suspend">Suspend</option>
                <option value="terminated">Terminated</option>
            </select>

            <select
                id="radiusProfileFilter"
                class="form-select users-filter-select"
            >
                <option value="">All Profiles</option>

                @foreach($profileOptions as $profile)
                    <option value="{{ strtolower($profile) }}">
                        {{ $profile }}
                    </option>
                @endforeach
            </select>

            <button
                type="button"
                id="radiusFilterReset"
                class="btn btn-outline-secondary users-filter-reset"
            >
                <i class="bi bi-arrow-counterclockwise"></i>
                Reset
            </button>

        </div>

    </div>

    <div class="content-card-body p-0">

        <div class="table-responsive">

            <table class="table align-middle mb-0 users-radius-table">

                <thead>

                    <tr>

                        <th class="ps-4">
                            #
                        </th>

                        <th>
                            Customer
                        </th>

                        <th>
                            Username
                        </th>

                        <th>
                            PPPoE Password
                        </th>

                        <th>
                            Package
                        </th>

                        <th>
                            NAS IP
                        </th>

                        <th>
                            Session IP
                        </th>

                        <th>
                            Uptime
                        </th>

                        <th>
                            Billing
                        </th>

                        <th>
                            Status
                        </th>

                        <th class="text-end pe-4">
                            Action
                        </th>

                    </tr>

                </thead>

                <tbody id="radiusUserTableBody">

                    @forelse($services as $service)

                        @php
                            $sessionKey =
                                strtolower(
                                    trim($service->username)
                                )
                                . '|'
                                . trim(
                                    $service->nas_ip ?? ''
                                );

                            $radiusSession =
                                isset($radiusSessions)
                                    ? $radiusSessions->get(
                                        $sessionKey
                                    )
                                    : null;

                            $isOnline =
                                $radiusSession !== null;
                        @endphp

                    <tr
                        data-status="{{
                            $service->status === 'INACTIVE'
                                || $service->status === 'SUSPENDED'
                                    ? 'suspend'
                                    : (
                                        $service->status === 'TERMINATED'
                                            ? 'terminated'
                                            : (
                                                $isOnline
                                                    ? 'online'
                                                    : 'offline'
                                            )
                                    )
                        }}"
                        data-profile="{{ strtolower($service->package_name ?? '') }}"
                    >

                        <td class="ps-4">

                            {{ $loop->iteration }}

                        </td>

                        <td>

                            <div class="fw-semibold">

                                {{ $service->customer?->full_name ?? '-' }}

                            </div>

                            <div class="small text-muted">

                                {{ $service->customer?->phone ?? '-' }}

                            </div>

                        </td>

                        <td>

                            {{ $service->username }}

                        </td>

                        <td>

                            @php
                                $pppoePassword =
                                    $service->password
                                    ?? $service->pppoe_password
                                    ?? '-';
                            @endphp

                            <div class="radius-password-wrap">

                                <span
                                    class="radius-password-value"
                                    data-password="{{ $pppoePassword }}"
                                >
                                    {{
                                        $pppoePassword !== '-'
                                            ? str_repeat(
                                                '•',
                                                max(
                                                    8,
                                                    min(
                                                        mb_strlen(
                                                            (string) $pppoePassword
                                                        ),
                                                        16
                                                    )
                                                )
                                            )
                                            : '-'
                                    }}
                                </span>

                                @if($pppoePassword !== '-')

                                    <button
                                        type="button"
                                        class="radius-password-toggle"
                                        title="Tampilkan password PPPoE"
                                        aria-label="Tampilkan password PPPoE"
                                    >
                                        <i class="bi bi-eye"></i>
                                    </button>

                                @endif

                            </div>

                        </td>

                        <td>

                            {{ $service->package_name ?: '-' }}

                        </td>

                        <td>

                            {{ $radiusSession->nasipaddress ?? $service->nas_ip ?? '-' }}

                        </td>

                        <td>

                            {{ $radiusSession->framedipaddress ?? '-' }}

                        </td>

                        <td>

                            @if($service->status === 'INACTIVE')

                                <span class="badge bg-warning text-dark">

                                    Suspend

                                </span>

                            @elseif($isOnline)

                                <span class="badge-online">

                                    {{ gmdate(
                                        'H:i:s',
                                        (int) (
                                            $radiusSession->acctsessiontime
                                            ?? 0
                                        )
                                    ) }}

                                </span>

                            @elseif($service->status === 'TERMINATED')

                                <span class="badge bg-danger">

                                    Terminated

                                </span>

                            @else

                                <span class="badge bg-secondary">

                                    Offline

                                </span>

                            @endif
                        </td>

                        <td>

                            <div class="small">

                                {{ $service->billing_type }}

                            </div>

                            <div class="small text-muted">

                                {{ $service->billing_mode }}

                            </div>

                        </td>

                        <td>

                            @if($isOnline)

                                <span class="badge-online">

                                    Online

                                </span>

                            @elseif($service->status === 'INACTIVE')

                                <span class="badge bg-warning text-dark">

                                    Suspend

                                </span>

                            @elseif($service->status === 'TERMINATED')

                                <span class="badge bg-danger">

                                    Terminated

                                </span>

                            @else

                                <span class="badge bg-secondary">

                                    Offline

                                </span>

                            @endif

                        </td>

                        <td class="text-end pe-4">

                            <div class="d-flex justify-content-end gap-2">

                                <!-- DETAIL -->

                                <a
                                    href="/customers/{{ $service->id }}"
                                    class="btn btn-sm btn-outline-primary"
                                    title="Detail"
                                >

                                    <i class="bi bi-eye"></i>

                                </a>

                                <!-- DELETE -->

                               <form
                                    method="POST"
                                    action="/customers/{{ $service->id }}"
                                    onsubmit="return confirm('Delete customer?')"
                                >

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        class="btn btn-sm btn-outline-danger"
                                        title="Delete"
                                    >
                                        <i class="bi bi-trash"></i>
                                    </button>

                                

                                </form>

                                <!-- SUSPEND -->

                                @if($service->status === 'ACTIVE')

                                <form
                                    method="POST"
                                    action="/customers/{{ $service->id }}/suspend"
                                >

                                    @csrf

                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-outline-danger"
                                        title="Suspend"
                                    >

                                        <i class="bi bi-pause-circle"></i>

                                    </button>

                                </form>

                                @else

                                <!-- UNSUSPEND -->

                                <form
                                    method="POST"
                                    action="/customers/{{ $service->id }}/unsuspend"
                                >

                                    @csrf

                                   <button
                                        type="submit"
                                        class="btn btn-sm btn-outline-success"
                                        title="Activate"

                                    >

                                        <i class="bi bi-play-circle"></i>

                                    </button>

                                </form>

                                @endif

                            </div>

                        </td>

                    </tr>

                    <tr
                        id="radiusFilterEmptyRow"
                        style="display:none;"
                    >
                        <td colspan="11" class="text-center py-5">
                            <div class="text-muted">
                                Tidak ada data yang sesuai dengan filter.
                            </div>
                        </td>
                    </tr>

                    @empty

                    <tr>

                        <td colspan="11" class="text-center py-5">

                            <div class="text-muted">

                                No customer found

                            </div>

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

<!-- CREATE CUSTOMER MODAL -->

<div
    class="modal fade"
    id="createCustomerModal"
    tabindex="-1"
>

    <div class="modal-dialog modal-xl modal-dialog-scrollable">

      <div
            class="modal-content border-0 shadow-lg add-user-modal"
            style="
                border-radius:28px;
                overflow:hidden;
            "
        >

    <div
        class="modal-header border-0 text-white"
        style="
            background:
                linear-gradient(
                    135deg,
                    #2563eb,
                    #1d4ed8
                );
            padding:25px 30px;
        "
    >

        <div>

            <h4
                class="modal-title fw-bold d-flex align-items-center gap-2"
            >

                <i class="bi bi-person-plus-fill"></i>

                Add PPP-DHCP User

            </h4>

            <small class="opacity-75">

                Provision new PPP / RADIUS account

            </small>

        </div>

        <button
            type="button"
            class="btn-close btn-close-white"
            data-bs-dismiss="modal"
        ></button>

    </div>

          <div class="modal-body p-4 bg-light">

                @include(
                    'customers.partials.create-form'
                )

            </div>

        </div>

    </div>

</div>
<style>
.users-page-hero {
    position: relative;
    overflow: hidden;
    margin: 4px 0 22px;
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
    box-shadow: 0 18px 40px rgba(37, 99, 235, .22);
}

.users-page-hero::before,
.users-page-hero::after {
    position: absolute;
    border-radius: 50%;
    background: rgba(255, 255, 255, .08);
    content: "";
}

.users-page-hero::before {
    top: -100px;
    right: 170px;
    width: 250px;
    height: 250px;
}

.users-page-hero::after {
    right: -70px;
    bottom: -150px;
    width: 330px;
    height: 330px;
}

.users-page-hero-content {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
}

.users-page-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    margin-bottom: 11px;
    padding: 6px 10px;
    border: 1px solid rgba(255,255,255,.18);
    border-radius: 999px;
    background: rgba(255,255,255,.10);
    color: rgba(255,255,255,.92);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .05em;
}

.users-page-title {
    margin: 0 0 7px;
    color: #ffffff;
    font-size: 30px;
    font-weight: 800;
    letter-spacing: -.03em;
}

.users-page-subtitle {
    max-width: 650px;
    margin: 0;
    color: rgba(255,255,255,.76);
    font-size: 13px;
    line-height: 1.7;
}

.users-page-hero-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(135px, 1fr));
    gap: 9px;
    min-width: 690px;
}

.users-page-hero-stat {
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

.users-page-hero-stat-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 34px;
    min-width: 34px;
    height: 34px;
    border-radius: 10px;
    background: rgba(255,255,255,.14);
    color: #ffffff;
    font-size: 14px;
}

.users-page-hero-stat span {
    display: block;
    margin-bottom: 3px;
    color: rgba(255,255,255,.70);
    font-size: 8px;
    font-weight: 700;
}

.users-page-hero-stat strong {
    display: block;
    color: #ffffff;
    font-size: 18px;
    font-weight: 800;
    line-height: 1;
}

.users-page-hero-stat small {
    display: block;
    margin-top: 5px;
    color: rgba(255,255,255,.68);
    font-size: 8px;
    white-space: nowrap;
}

.users-page-hero-actions {
    position: relative;
    z-index: 2;
    display: flex;
    margin-top: 20px;
    padding-top: 18px;
    border-top: 1px solid rgba(255,255,255,.13);
}

.users-add-button {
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
}

.users-add-button:hover {
    border-color: #ffffff;
    background: #ffffff;
    color: #1d4ed8;
}

.content-card {
    overflow: hidden;
    border: 1px solid #e7edf5;
    border-radius: 20px;
    background: #fff;
    box-shadow: 0 10px 32px rgba(15, 23, 42, .05);
}

.content-card-header {
    display: grid;
    grid-template-columns: minmax(220px, 1fr) auto;
    align-items: center;
    gap: 20px;
    padding: 18px 20px;
    border-bottom: 1px solid #edf2f7;
    background: #fff;
}

.users-table-heading {
    min-width: 0;
}

.users-table-title {
    color: #0f172a;
    font-size: 16px;
}


.users-filter-toolbar {
    display: grid;
    grid-template-columns:
        minmax(280px, 360px)
        minmax(150px, 170px)
        minmax(150px, 170px)
        auto;
    align-items: center;
    gap: 10px;
}

.users-filter-select {
    width: 100%;
    min-height: 42px;
    border-color: #dbe4ef;
    border-radius: 12px;
    font-size: 13px;
}

.users-filter-reset {
    display: inline-flex;
    min-width: 88px;
    min-height: 42px;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding-right: 14px;
    padding-left: 14px;
    border-radius: 12px;
    font-size: 13px;
    white-space: nowrap;
}

.users-search-box {
    position: relative;
    width: 100%;
}

.users-search-box > i {
    position: absolute;
    z-index: 2;
    top: 50%;
    left: 14px;
    color: #94a3b8;
    transform: translateY(-50%);
}

.users-search-box .form-control {
    min-height: 42px;
    padding-left: 40px;
    border-color: #dbe4ef;
    border-radius: 12px;
    font-size: 13px;
}

.users-search-box .form-control:focus {
    border-color: #93b4ff;
    box-shadow: 0 0 0 4px rgba(37, 99, 235, .08);
}

.users-radius-table {
    --bs-table-hover-bg: #f8fbff;
}

.users-radius-table thead th {
    padding-top: 13px;
    padding-bottom: 13px;
    border-bottom: 1px solid #e7edf5;
    background: #f8fafc;
    color: #64748b;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: .04em;
    text-transform: uppercase;
    white-space: nowrap;
}

.users-radius-table tbody td {
    padding-top: 14px;
    padding-bottom: 14px;
    border-color: #eef2f7;
    color: #334155;
    font-size: 13px;
    vertical-align: middle;
}

.users-radius-table tbody tr {
    transition: background-color .15s ease;
}

.radius-password-wrap {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    min-width: 120px;
}

.radius-password-value {
    display: inline-block;
    max-width: 130px;
    overflow: hidden;
    color: #334155;
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    font-size: 12px;
    font-weight: 700;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.radius-password-toggle {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 28px;
    min-width: 28px;
    height: 28px;
    padding: 0;
    border: 1px solid #dbe4ef;
    border-radius: 8px;
    background: #f8fafc;
    color: #64748b;
}

.radius-password-toggle:hover {
    border-color: #93c5fd;
    background: #eff6ff;
    color: #2563eb;
}

.badge-online {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 9px;
    border-radius: 999px;
    background: #dcfce7;
    color: #15803d;
    font-size: 11px;
    font-weight: 700;
}

.add-user-modal {
    overflow: hidden;
    border-radius: 28px;
}

.add-user-modal .form-control,
.add-user-modal .form-select {
    min-height: 52px;
    border: 1px solid #dbe3ee;
    border-radius: 14px;
}

.add-user-modal textarea {
    border-radius: 14px;
}

.add-user-modal label {
    margin-bottom: 8px;
    font-weight: 600;
}

.add-user-modal .card,
.add-user-modal .section-card {
    border: none;
    border-radius: 20px;
    box-shadow: 0 5px 20px rgba(0,0,0,.04);
}

@media (max-width: 1199.98px) {
    .content-card-header {
        grid-template-columns: 1fr;
        align-items: stretch;
    }

    .users-filter-toolbar {
        grid-template-columns:
            minmax(240px, 1fr)
            minmax(150px, 170px)
            minmax(150px, 170px)
            auto;
    }
}

@media (max-width: 991.98px) {
    .users-filter-toolbar {
        grid-template-columns: 1fr 1fr;
    }

    .users-search-box {
        grid-column: 1 / -1;
    }

    .users-filter-reset {
        width: 100%;
    }
}

@media (max-width: 1199.98px) {
    .users-page-hero-content {
        align-items: stretch;
        flex-direction: column;
    }

    .users-page-hero-stats {
        width: 100%;
        min-width: 0;
        grid-template-columns: repeat(4, minmax(0, 1fr));
    }
}

@media (max-width: 480px) {
    .users-page-hero-stats {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 767.98px) {
    .users-page-hero {
        padding: 22px;
    }

    .users-page-title {
        font-size: 24px;
    }

    .users-page-hero-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .users-add-button {
        width: 100%;
    }

    .content-card-header {
        grid-template-columns: 1fr;
        align-items: stretch;
        gap: 14px;
    }

    .users-filter-toolbar {
        grid-template-columns: 1fr;
        width: 100%;
    }

    .users-search-box,
    .users-filter-select,
    .users-filter-reset {
        width: 100%;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('radiusUserSearch');
    const statusFilter = document.getElementById('radiusStatusFilter');
    const profileFilter = document.getElementById('radiusProfileFilter');
    const resetButton = document.getElementById('radiusFilterReset');
    const tableBody = document.getElementById('radiusUserTableBody');
    const emptyRow = document.getElementById('radiusFilterEmptyRow');

    if (
        !searchInput
        || !statusFilter
        || !profileFilter
        || !tableBody
    ) {
        return;
    }

    const applyFilters = function () {
        const keyword = searchInput.value.toLowerCase().trim();
        const selectedStatus = statusFilter.value.toLowerCase().trim();
        const selectedProfile = profileFilter.value.toLowerCase().trim();

        let visibleRows = 0;

        tableBody
            .querySelectorAll('tr[data-status]')
            .forEach(function (row) {
                const rowText = row.innerText.toLowerCase();
                const rowStatus = (
                    row.dataset.status
                    || ''
                ).toLowerCase();

                const rowProfile = (
                    row.dataset.profile
                    || ''
                ).toLowerCase();

                const matchesKeyword =
                    !keyword
                    || rowText.includes(keyword);

                const matchesStatus =
                    !selectedStatus
                    || rowStatus === selectedStatus;

                const matchesProfile =
                    !selectedProfile
                    || rowProfile === selectedProfile;

                const isVisible =
                    matchesKeyword
                    && matchesStatus
                    && matchesProfile;

                row.style.display =
                    isVisible
                        ? ''
                        : 'none';

                if (isVisible) {
                    visibleRows++;
                }
            });

        if (emptyRow) {
            emptyRow.style.display =
                visibleRows === 0
                    ? ''
                    : 'none';
        }
    };

    searchInput.addEventListener('input', applyFilters);
    statusFilter.addEventListener('change', applyFilters);
    profileFilter.addEventListener('change', applyFilters);

    if (resetButton) {
        resetButton.addEventListener('click', function () {
            searchInput.value = '';
            statusFilter.value = '';
            profileFilter.value = '';

            applyFilters();
            searchInput.focus();
        });
    }

    document.querySelectorAll(
        '.radius-password-toggle'
    ).forEach(function (button) {
        button.addEventListener(
            'click',
            function () {
                const wrapper =
                    this.closest(
                        '.radius-password-wrap'
                    );

                const valueElement =
                    wrapper?.querySelector(
                        '.radius-password-value'
                    );

                if (!valueElement) {
                    return;
                }

                const password =
                    valueElement.dataset.password
                    || '-';

                const isVisible =
                    this.dataset.visible === 'true';

                if (isVisible) {
                    valueElement.textContent =
                        '•'.repeat(
                            Math.max(
                                8,
                                Math.min(
                                    password.length,
                                    16
                                )
                            )
                        );

                    this.innerHTML =
                        '<i class="bi bi-eye"></i>';

                    this.title =
                        'Tampilkan password PPPoE';

                    this.dataset.visible =
                        'false';
                } else {
                    valueElement.textContent =
                        password;

                    this.innerHTML =
                        '<i class="bi bi-eye-slash"></i>';

                    this.title =
                        'Sembunyikan password PPPoE';

                    this.dataset.visible =
                        'true';
                }

                this.setAttribute(
                    'aria-label',
                    this.title
                );
            }
        );
    });

    applyFilters();
});
</script>

@endsection