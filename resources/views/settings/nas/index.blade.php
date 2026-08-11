@extends('layouts.app')

@section('title', 'Router NAS')

@section('content')

<div class="nas-page">

    <section class="nas-page-hero">

        <div class="nas-page-hero-content">

            <div>

                <div class="nas-eyebrow">
                    <i class="bi bi-router"></i>
                    Network Access Server
                </div>

                <h1 class="nas-page-title">
                    Router NAS
                </h1>

                <p class="nas-page-subtitle">
                    Kelola router yang digunakan sebagai NAS untuk autentikasi
                    FreeRADIUS dan layanan pelanggan.
                </p>

            </div>

            <div class="nas-page-hero-stats">

                <div class="nas-page-hero-stat">

                    <div class="nas-page-hero-stat-icon">
                        <i class="bi bi-router-fill"></i>
                    </div>

                    <div>
                        <span>Total Router</span>
                        <strong>{{ $nas->count() }}</strong>
                    </div>

                </div>

                <div class="nas-page-hero-stat">

                    <div class="nas-page-hero-stat-icon">
                        <i class="bi bi-wifi"></i>
                    </div>

                    <div>
                        <span>Online</span>
                        <strong>
                            {{ $nas->where('status', 'ONLINE')->count() }}
                        </strong>
                    </div>

                </div>

                <div class="nas-page-hero-stat">

                    <div class="nas-page-hero-stat-icon">
                        <i class="bi bi-wifi-off"></i>
                    </div>

                    <div>
                        <span>Offline</span>
                        <strong>
                            {{ $nas->where('status', '!=', 'ONLINE')->count() }}
                        </strong>
                    </div>

                </div>

            </div>

        </div>

    </section>

    @if ($errors->any())

        <div class="nas-alert nas-alert-danger">

            <i class="bi bi-exclamation-triangle-fill"></i>

            <div>

                <strong>Data gagal disimpan.</strong>

                <ul class="mb-0 mt-2">

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        </div>

    @endif

    @if(session('success'))

        <div class="nas-alert nas-alert-success">
            <i class="bi bi-check-circle-fill"></i>
            <div>{{ session('success') }}</div>
        </div>

    @endif

    @if(session('error'))

        <div class="nas-alert nas-alert-danger">
            <i class="bi bi-exclamation-circle-fill"></i>
            <div>{{ session('error') }}</div>
        </div>

    @endif

    <div class="row g-4">

        <div class="col-xl-4">

            @if(auth()->user()->role !== 'SUPER_ADMIN')

                <section class="nas-card nas-create-card">

                    <div class="nas-card-header">

                        <div>

                            <h2>
                                Create Account NAS
                            </h2>

                            <p>
                                Tambahkan router baru ke FreeRADIUS.
                            </p>

                        </div>

                        <div class="nas-card-icon">
                            <i class="bi bi-plus-lg"></i>
                        </div>

                    </div>

                    <div class="nas-card-body">

                        <div class="nas-info-box">

                            <i class="bi bi-info-circle-fill"></i>

                            <div>
                                Gunakan IP VPN router atau IP publik yang dapat
                                dijangkau server RADIUS.
                            </div>

                        </div>

                        <form
                            method="POST"
                            action="{{ url('/settings/nas') }}"
                            id="createNasForm"
                        >

                            @csrf

                            <div class="mb-3">

                                <label
                                    for="name"
                                    class="form-label"
                                >
                                    Router Name
                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    id="name"
                                    value="{{ old('name') }}"
                                    class="form-control @error('name') is-invalid @enderror"
                                    placeholder="Contoh: CORE ROUTER"
                                    autocomplete="off"
                                    required
                                >

                                @error('name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <input
                                type="hidden"
                                name="short_name"
                                id="short_name"
                                value="{{ old('short_name') }}"
                            >

                            <div class="mb-3">

                                <label
                                    for="ip_address"
                                    class="form-label"
                                >
                                    IP Address
                                </label>

                                <input
                                    type="text"
                                    name="ip_address"
                                    id="ip_address"
                                    value="{{ old('ip_address') }}"
                                    class="form-control @error('ip_address') is-invalid @enderror"
                                    placeholder="Contoh: 172.31.109.42"
                                    required
                                >

                                <div class="form-text">
                                    IP router yang mengirim request RADIUS.
                                </div>

                                @error('ip_address')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <div class="mb-3">

                                <label
                                    for="radius_secret"
                                    class="form-label"
                                >
                                    Secret
                                </label>

                                <div class="nas-password-input">

                                    <input
                                        type="password"
                                        name="radius_secret"
                                        id="radius_secret"
                                        value="{{ old('radius_secret') }}"
                                        class="form-control @error('radius_secret') is-invalid @enderror"
                                        placeholder="Masukkan Radius secret"
                                        autocomplete="new-password"
                                        required
                                    >

                                    <button
                                        type="button"
                                        id="toggleRadiusSecret"
                                        title="Tampilkan secret"
                                    >
                                        <i
                                            class="bi bi-eye"
                                            id="radiusSecretIcon"
                                        ></i>
                                    </button>

                                </div>

                                @error('radius_secret')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <div class="mb-4">

                                <label
                                    for="timezone"
                                    class="form-label"
                                >
                                    Time Zone
                                </label>

                                <select
                                    name="timezone"
                                    id="timezone"
                                    class="form-select"
                                >
                                    <option
                                        value="Asia/Jakarta"
                                        selected
                                    >
                                        UTC+7 — Asia/Jakarta
                                    </option>

                                    <option value="Asia/Makassar">
                                        UTC+8 — Asia/Makassar
                                    </option>

                                    <option value="Asia/Jayapura">
                                        UTC+9 — Asia/Jayapura
                                    </option>
                                </select>

                            </div>

                            <div class="accordion nas-advanced mb-4" id="nasAdvanced">

                                <div class="accordion-item">

                                    <h2 class="accordion-header">

                                        <button
                                            class="accordion-button collapsed"
                                            type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#nasAdvancedFields"
                                        >
                                            Advanced Settings
                                        </button>

                                    </h2>

                                    <div
                                        id="nasAdvancedFields"
                                        class="accordion-collapse collapse"
                                        data-bs-parent="#nasAdvanced"
                                    >

                                        <div class="accordion-body">

                                            <div class="mb-3">

                                                <label
                                                    for="location"
                                                    class="form-label"
                                                >
                                                    Location
                                                </label>

                                                <input
                                                    type="text"
                                                    name="location"
                                                    id="location"
                                                    value="{{ old('location') }}"
                                                    class="form-control"
                                                    placeholder="Contoh: Bandung"
                                                >

                                            </div>

                                            <div class="mb-3">

                                                <label
                                                    for="vpn_ip"
                                                    class="form-label"
                                                >
                                                    VPN IP
                                                </label>

                                                <input
                                                    type="text"
                                                    name="vpn_ip"
                                                    id="vpn_ip"
                                                    value="{{ old('vpn_ip') }}"
                                                    class="form-control"
                                                    placeholder="Contoh: 10.10.10.2"
                                                >

                                            </div>

                                            <div class="row g-3">

                                                <div class="col-md-8">

                                                    <label
                                                        for="snmp_community"
                                                        class="form-label"
                                                    >
                                                        SNMP Community
                                                    </label>

                                                    <input
                                                        type="text"
                                                        name="snmp_community"
                                                        id="snmp_community"
                                                        value="{{ old('snmp_community') }}"
                                                        class="form-control"
                                                        placeholder="public"
                                                    >

                                                </div>

                                                <div class="col-md-4">

                                                    <label
                                                        for="snmp_port"
                                                        class="form-label"
                                                    >
                                                        Port
                                                    </label>

                                                    <input
                                                        type="number"
                                                        name="snmp_port"
                                                        id="snmp_port"
                                                        value="{{ old('snmp_port', 161) }}"
                                                        class="form-control"
                                                        min="1"
                                                        max="65535"
                                                    >

                                                </div>

                                            </div>

                                            <div class="mt-3">

                                                <label
                                                    for="router_model"
                                                    class="form-label"
                                                >
                                                    Router Model
                                                </label>

                                                <input
                                                    type="text"
                                                    name="router_model"
                                                    id="router_model"
                                                    value="{{ old('router_model') }}"
                                                    class="form-control"
                                                    placeholder="MikroTik CCR2004"
                                                >

                                            </div>

                                            <div class="mt-3">

                                                <label
                                                    for="router_os_version"
                                                    class="form-label"
                                                >
                                                    RouterOS Version
                                                </label>

                                                <input
                                                    type="text"
                                                    name="router_os_version"
                                                    id="router_os_version"
                                                    value="{{ old('router_os_version') }}"
                                                    class="form-control"
                                                    placeholder="RouterOS 7.20"
                                                >

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <button
                                type="submit"
                                class="nas-submit-btn"
                            >
                                <i class="bi bi-plus-circle"></i>
                                Create Router NAS
                            </button>

                        </form>

                    </div>

                </section>

            @else

                <section class="nas-card">

                    <div class="nas-card-header">

                        <div>
                            <h2>Create Account NAS</h2>
                            <p>Informasi akses pembuatan NAS.</p>
                        </div>

                    </div>

                    <div class="nas-card-body">

                        <div class="nas-info-box mb-0">

                            <i class="bi bi-info-circle-fill"></i>

                            <div>
                                Super Admin dapat melihat seluruh NAS.
                                Pembuatan NAS dilakukan melalui akun Admin tenant.
                            </div>

                        </div>

                    </div>

                </section>

            @endif

        </div>

        <div class="col-xl-8">

            <section class="nas-card">

                <div class="nas-card-header nas-list-header">

                    <div>

                        <h2>
                            Data Router NAS
                        </h2>

                        <p>
                            Router yang telah terdaftar pada tenant.
                        </p>

                    </div>

                    <div class="nas-search">

                        <i class="bi bi-search"></i>

                        <input
                            type="text"
                            id="nasSearch"
                            placeholder="Search router..."
                        >

                    </div>

                </div>

                <div class="nas-card-body">

                    <div
                        id="nasRouterList"
                        class="nas-router-list"
                    >

                        @forelse($nas as $router)

                            <article class="nas-router-item nas-row">

                                <div class="nas-router-top">

                                    <div class="nas-router-heading">

                                        <div class="nas-router-icon">
                                            <i class="bi bi-router-fill"></i>
                                        </div>

                                        <div>

                                            <h3>
                                                {{ $router->name }}
                                            </h3>

                                            <div class="nas-router-meta">

                                                <span>
                                                    {{ $router->short_name }}
                                                </span>

                                                @if($router->location)

                                                    <span>
                                                        <i class="bi bi-geo-alt"></i>
                                                        {{ $router->location }}
                                                    </span>

                                                @endif

                                            </div>

                                        </div>

                                    </div>

                                    <div class="nas-router-actions">

                                        <form
                                            method="POST"
                                            action="{{ url('/settings/nas/' . $router->id) }}"
                                            class="d-inline"
                                            onsubmit="return confirm(
                                                'Hapus router {{ addslashes($router->name) }}? Data NAS pada FreeRADIUS juga akan dihapus.'
                                            )"
                                        >

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="nas-delete-btn"
                                                title="Delete Router NAS"
                                            >
                                                <i class="bi bi-trash3"></i>
                                            </button>

                                        </form>

                                    </div>

                                </div>

                                <div class="nas-router-details">

                                    <div class="nas-detail-row">

                                        <span>IP Router</span>

                                        <strong>
                                            {{ $router->ip_address }}
                                        </strong>

                                    </div>

                                    @if($router->vpn_ip)

                                        <div class="nas-detail-row">

                                            <span>VPN IP</span>

                                            <strong>
                                                {{ $router->vpn_ip }}
                                            </strong>

                                        </div>

                                    @endif

                                    <div class="nas-detail-row">

                                        <span>Secret</span>

                                        <div class="secret-wrapper">

                                            <code
                                                class="radius-secret"
                                                data-secret="{{ $router->radius_secret }}"
                                            >
                                                ••••••••••••
                                            </code>

                                            <button
                                                type="button"
                                                class="toggle-row-secret"
                                                title="Show or hide secret"
                                            >
                                                <i class="bi bi-eye"></i>
                                            </button>

                                        </div>

                                    </div>

                                    <div class="nas-detail-row">

                                        <span>Status</span>

                                        @if($router->status === 'ONLINE')

                                            <span class="nas-status nas-status-online">
                                                <i class="bi bi-circle-fill"></i>
                                                ONLINE
                                            </span>

                                        @else

                                            <span class="nas-status nas-status-offline">
                                                <i class="bi bi-circle-fill"></i>
                                                {{ $router->status ?? 'OFFLINE' }}
                                            </span>

                                        @endif

                                    </div>

                                    @if($router->router_model || $router->router_os_version)

                                        <div class="nas-detail-row">

                                            <span>Router</span>

                                            <strong>
                                                {{ $router->router_model ?? '-' }}

                                                @if($router->router_os_version)
                                                    · {{ $router->router_os_version }}
                                                @endif
                                            </strong>

                                        </div>

                                    @endif

                                    @if($router->snmp_community)

                                        <div class="nas-detail-row">

                                            <span>SNMP</span>

                                            <strong>
                                                {{ $router->snmp_community }}
                                                :{{ $router->snmp_port ?? 161 }}
                                            </strong>

                                        </div>

                                    @endif

                                </div>

                            </article>

                        @empty

                            <div class="nas-empty-state">

                                <div class="nas-empty-icon">
                                    <i class="bi bi-router"></i>
                                </div>

                                <h3>
                                    Belum ada Router NAS
                                </h3>

                                <p>
                                    Tambahkan router pertama untuk tenant ini.
                                </p>

                            </div>

                        @endforelse

                    </div>

                    <div
                        id="noSearchResult"
                        class="nas-empty-state d-none"
                    >

                        <div class="nas-empty-icon">
                            <i class="bi bi-search"></i>
                        </div>

                        <h3>
                            Router tidak ditemukan
                        </h3>

                        <p>
                            Gunakan nama, short name, atau IP lain.
                        </p>

                    </div>

                </div>

            </section>

        </div>

    </div>

</div>

<style>
    .nas-page {
        padding: 6px 0 30px;
    }

    .nas-page-hero {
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

    .nas-page-hero::before,
    .nas-page-hero::after {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, .08);
        content: "";
    }

    .nas-page-hero::before {
        top: -100px;
        right: 150px;
        width: 240px;
        height: 240px;
    }

    .nas-page-hero::after {
        right: -65px;
        bottom: -145px;
        width: 320px;
        height: 320px;
    }

    .nas-page-hero-content {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .nas-eyebrow {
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

    .nas-page-title {
        margin: 0 0 7px;
        color: #ffffff;
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .nas-page-subtitle {
        max-width: 680px;
        margin: 0;
        color: rgba(255, 255, 255, .76);
        font-size: 13px;
        line-height: 1.7;
    }

    .nas-page-hero-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(135px, 1fr));
        gap: 10px;
        min-width: 500px;
    }

    .nas-page-hero-stat {
        display: flex;
        align-items: center;
        gap: 10px;
        min-height: 76px;
        padding: 13px 14px;
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 15px;
        background: rgba(255, 255, 255, .12);
        backdrop-filter: blur(10px);
    }

    .nas-page-hero-stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        min-width: 36px;
        height: 36px;
        border-radius: 11px;
        background: rgba(255, 255, 255, .14);
        color: #ffffff;
        font-size: 15px;
    }

    .nas-page-hero-stat span {
        display: block;
        margin-bottom: 3px;
        color: rgba(255, 255, 255, .70);
        font-size: 8px;
        font-weight: 700;
    }

    .nas-page-hero-stat strong {
        display: block;
        color: #ffffff;
        font-size: 20px;
        font-weight: 800;
        line-height: 1;
    }

    .nas-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 16px;
        padding: 13px 15px;
        border-radius: 13px;
        font-size: 11px;
        line-height: 1.6;
    }

    .nas-alert-danger {
        border: 1px solid #fecaca;
        background: #fff7f7;
        color: #b91c1c;
    }

    .nas-alert-success {
        border: 1px solid #bbf7d0;
        background: #f0fdf4;
        color: #15803d;
    }

    .nas-card {
        overflow: hidden;
        border: 1px solid #e6ebf2;
        border-radius: 18px;
        background: #ffffff;
        box-shadow: 0 8px 26px rgba(15, 23, 42, .05);
    }

    .nas-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 18px 20px;
        border-bottom: 1px solid #eef2f7;
    }

    .nas-card-header h2 {
        margin: 0 0 3px;
        color: #0f172a;
        font-size: 15px;
        font-weight: 800;
    }

    .nas-card-header p {
        margin: 0;
        color: #94a3b8;
        font-size: 10px;
    }

    .nas-card-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: #dbeafe;
        color: #2563eb;
    }

    .nas-card-body {
        padding: 20px;
    }

    .nas-info-box {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        margin-bottom: 18px;
        padding: 12px 13px;
        border: 1px solid #bfdbfe;
        border-radius: 12px;
        background: #eff6ff;
        color: #1e40af;
        font-size: 10px;
        line-height: 1.6;
    }

    .nas-card .form-label {
        margin-bottom: 7px;
        color: #334155;
        font-size: 11px;
        font-weight: 700;
    }

    .nas-card .form-control,
    .nas-card .form-select {
        min-height: 45px;
        border: 1px solid #dbe4ef;
        border-radius: 11px;
        font-size: 12px;
    }

    .nas-card .form-control:focus,
    .nas-card .form-select:focus {
        border-color: #93b4ff;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, .08);
    }

    .nas-card .form-text {
        color: #94a3b8;
        font-size: 9px;
    }

    .nas-password-input {
        position: relative;
    }

    .nas-password-input input {
        padding-right: 46px;
    }

    .nas-password-input button {
        position: absolute;
        top: 50%;
        right: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 31px;
        height: 31px;
        border: 0;
        border-radius: 8px;
        background: #f1f5f9;
        color: #64748b;
        transform: translateY(-50%);
    }

    .nas-submit-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        width: 100%;
        min-height: 45px;
        border: 0;
        border-radius: 11px;
        background: #2563eb;
        color: #ffffff;
        font-size: 11px;
        font-weight: 800;
        box-shadow: 0 10px 22px rgba(37, 99, 235, .18);
    }

    .nas-submit-btn:hover {
        background: #1d4ed8;
    }

    .nas-advanced .accordion-item {
        overflow: hidden;
        border: 1px solid #e2e8f0;
        border-radius: 11px;
    }

    .nas-advanced .accordion-button {
        padding: 12px 14px;
        background: #f8fafc;
        color: #475569;
        font-size: 10px;
        font-weight: 700;
        box-shadow: none;
    }

    .nas-advanced .accordion-body {
        padding: 15px;
    }

    .nas-list-header {
        flex-wrap: wrap;
    }

    .nas-search {
        position: relative;
        width: 220px;
    }

    .nas-search i {
        position: absolute;
        z-index: 2;
        top: 50%;
        left: 12px;
        color: #94a3b8;
        transform: translateY(-50%);
    }

    .nas-search input {
        width: 100%;
        min-height: 38px;
        padding: 0 12px 0 35px;
        border: 1px solid #dbe4ef;
        border-radius: 10px;
        outline: none;
        font-size: 10px;
    }

    .nas-router-list {
        display: grid;
        gap: 14px;
    }

    .nas-router-item {
        overflow: hidden;
        border: 1px solid #e6ebf2;
        border-radius: 15px;
        background: #ffffff;
    }

    .nas-router-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 15px 16px;
        border-bottom: 1px solid #eef2f7;
        background: #fbfdff;
    }

    .nas-router-heading {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .nas-router-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        min-width: 38px;
        height: 38px;
        border-radius: 11px;
        background: #dbeafe;
        color: #2563eb;
        font-size: 15px;
    }

    .nas-router-heading h3 {
        margin: 0 0 3px;
        color: #0f172a;
        font-size: 13px;
        font-weight: 800;
    }

    .nas-router-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 7px 12px;
        color: #94a3b8;
        font-size: 9px;
    }

    .nas-delete-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border: 0;
        border-radius: 9px;
        background: #fee2e2;
        color: #dc2626;
    }

    .nas-delete-btn:hover {
        background: #dc2626;
        color: #ffffff;
    }

    .nas-router-details {
        padding: 6px 16px 11px;
    }

    .nas-detail-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 10px 0;
        border-bottom: 1px solid #f1f5f9;
        font-size: 10px;
    }

    .nas-detail-row:last-child {
        border-bottom: 0;
    }

    .nas-detail-row > span:first-child {
        color: #94a3b8;
        font-weight: 600;
    }

    .nas-detail-row strong {
        max-width: 65%;
        color: #334155;
        font-weight: 700;
        text-align: right;
        word-break: break-word;
    }

    .secret-wrapper {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .radius-secret {
        display: inline-block;
        max-width: 180px;
        overflow: hidden;
        color: #475569;
        font-size: 10px;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .toggle-row-secret {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        border: 1px solid #dbe4ef;
        border-radius: 8px;
        background: #f8fafc;
        color: #64748b;
    }

    .nas-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 8px;
        border-radius: 999px;
        font-size: 8px;
        font-weight: 800;
    }

    .nas-status i {
        font-size: 5px;
    }

    .nas-status-online {
        background: #dcfce7;
        color: #15803d;
    }

    .nas-status-offline {
        background: #fee2e2;
        color: #b91c1c;
    }

    .nas-empty-state {
        padding: 45px 20px;
        text-align: center;
    }

    .nas-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 58px;
        height: 58px;
        margin: 0 auto 12px;
        border-radius: 16px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 22px;
    }

    .nas-empty-state h3 {
        margin: 0 0 4px;
        color: #334155;
        font-size: 13px;
        font-weight: 800;
    }

    .nas-empty-state p {
        margin: 0;
        color: #94a3b8;
        font-size: 10px;
    }

    @media (max-width: 991.98px) {
        .nas-page-hero-content {
            align-items: stretch;
            flex-direction: column;
        }

        .nas-page-hero-stats {
            width: 100%;
            min-width: 0;
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 767.98px) {
        .nas-page-hero {
            padding: 22px;
        }

        .nas-page-title {
            font-size: 24px;
        }

        .nas-page-hero-stats {
            grid-template-columns: 1fr;
        }

        .nas-list-header {
            align-items: stretch;
            flex-direction: column;
        }

        .nas-search {
            width: 100%;
        }

        .nas-router-top {
            align-items: flex-start;
        }
    }
</style>

@endsection

@push('scripts')

<script>
document.addEventListener(
    'DOMContentLoaded',
    function () {
        const routerName =
            document.getElementById(
                'name'
            );

        const shortName =
            document.getElementById(
                'short_name'
            );

        const syncShortName = function () {
            if (!routerName || !shortName) {
                return;
            }

            shortName.value =
                routerName.value
                    .trim()
                    .toUpperCase()
                    .replace(
                        /[^A-Z0-9]+/g,
                        '-'
                    )
                    .replace(
                        /^-+|-+$/g,
                        ''
                    )
                    .slice(
                        0,
                        50
                    );
        };

        routerName?.addEventListener(
            'input',
            syncShortName
        );

        syncShortName();

        const toggleRadiusSecret =
            document.getElementById(
                'toggleRadiusSecret'
            );

        const radiusSecret =
            document.getElementById(
                'radius_secret'
            );

        const radiusSecretIcon =
            document.getElementById(
                'radiusSecretIcon'
            );

        toggleRadiusSecret?.addEventListener(
            'click',
            function () {
                const isPassword =
                    radiusSecret.type === 'password';

                radiusSecret.type =
                    isPassword
                        ? 'text'
                        : 'password';

                radiusSecretIcon.className =
                    isPassword
                        ? 'bi bi-eye-slash'
                        : 'bi bi-eye';
            }
        );

        document.querySelectorAll(
            '.toggle-row-secret'
        ).forEach(function (button) {
            button.addEventListener(
                'click',
                function () {
                    const wrapper =
                        this.closest(
                            '.secret-wrapper'
                        );

                    const secretElement =
                        wrapper?.querySelector(
                            '.radius-secret'
                        );

                    const icon =
                        this.querySelector('i');

                    if (!secretElement) {
                        return;
                    }

                    const visible =
                        secretElement.dataset.visible
                        === 'true';

                    secretElement.textContent =
                        visible
                            ? '••••••••••••'
                            : secretElement.dataset.secret;

                    secretElement.dataset.visible =
                        visible
                            ? 'false'
                            : 'true';

                    icon.className =
                        visible
                            ? 'bi bi-eye'
                            : 'bi bi-eye-slash';
                }
            );
        });

        const searchInput =
            document.getElementById(
                'nasSearch'
            );

        const rows =
            document.querySelectorAll(
                '.nas-row'
            );

        const noSearchResult =
            document.getElementById(
                'noSearchResult'
            );

        const routerList =
            document.getElementById(
                'nasRouterList'
            );

        searchInput?.addEventListener(
            'input',
            function () {
                const keyword =
                    this.value
                        .toLowerCase()
                        .trim();

                let visibleRows = 0;

                rows.forEach(function (row) {
                    const visible =
                        row.textContent
                            .toLowerCase()
                            .includes(
                                keyword
                            );

                    row.style.display =
                        visible
                            ? ''
                            : 'none';

                    if (visible) {
                        visibleRows++;
                    }
                });

                if (
                    rows.length > 0
                    && visibleRows === 0
                ) {
                    routerList.classList.add(
                        'd-none'
                    );

                    noSearchResult.classList.remove(
                        'd-none'
                    );
                } else {
                    routerList.classList.remove(
                        'd-none'
                    );

                    noSearchResult.classList.add(
                        'd-none'
                    );
                }
            }
        );
    }
);
</script>

@endpush