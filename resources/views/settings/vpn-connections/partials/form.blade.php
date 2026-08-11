@php
    $editing = isset($vpnConnection);

    $loginUser = auth()->user();

    $isSuperAdmin =
        $loginUser?->hasRole('SUPER_ADMIN')
        || $loginUser?->role === 'SUPER_ADMIN';
@endphp

<div class="row g-4">

    {{-- TENANT --}}
    @if ($isSuperAdmin)
        <div class="col-12">
            <label class="form-label fw-semibold">
                Tenant
                <span class="text-danger">*</span>
            </label>

            @if ($editing)
                <input
                    type="text"
                    class="form-control"
                    value="{{ $vpnConnection->account?->name ?? '-' }}"
                    disabled
                >

                <input
                    type="hidden"
                    name="account_id"
                    value="{{ $vpnConnection->account_id }}"
                >

                <div class="form-text">
                    Tenant pemilik VPN tidak dapat diubah setelah koneksi dibuat.
                </div>
            @else
                <select
                    name="account_id"
                    class="form-select @error('account_id') is-invalid @enderror"
                    required
                >
                    <option value="">
                        Pilih Tenant
                    </option>

                    @foreach ($accounts as $account)
                        <option
                            value="{{ $account->id }}"
                            @selected(
                                old('account_id') == $account->id
                            )
                        >
                            {{ $account->name }}
                        </option>
                    @endforeach
                </select>

                @error('account_id')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

                <div class="form-text">
                    VPN dan alamat IP akan dicatat sebagai milik tenant ini.
                </div>
            @endif
        </div>
    @endif

    {{-- CONNECTION NAME --}}
    <div class="col-12">
        <label class="form-label fw-semibold">
            Nama Koneksi VPN
            <span class="text-danger">*</span>
        </label>

        <div class="input-group">
            <span class="input-group-text">
                <i class="bi bi-shield-lock"></i>
            </span>

            <input
                type="text"
                name="connection_name"
                class="form-control @error('connection_name') is-invalid @enderror"
                value="{{ old(
                    'connection_name',
                    $editing
                        ? $vpnConnection->connection_name
                        : ''
                ) }}"
                placeholder="Contoh: VPN Router Kantor Bandung"
                maxlength="255"
                required
            >

            @error('connection_name')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="form-text">
            Nama ini digunakan untuk membedakan tujuan setiap koneksi VPN.
        </div>
    </div>

    {{-- USERNAME --}}
    <div class="col-md-6">
        <label class="form-label fw-semibold">
            Username VPN
            <span class="text-danger">*</span>
        </label>

        <div class="input-group">
            <span class="input-group-text">
                <i class="bi bi-person"></i>
            </span>

            <input
                type="text"
                name="username"
                class="form-control @error('username') is-invalid @enderror"
                value="{{ old(
                    'username',
                    $editing
                        ? $vpnConnection->username
                        : ''
                ) }}"
                placeholder="Contoh: router-bandung-01"
                maxlength="255"
                autocomplete="off"
                required
            >

            @error('username')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="form-text">
            Username akan dibuat sebagai PPP Secret pada MikroTik.
        </div>
    </div>

    {{-- PASSWORD --}}
    <div class="col-md-6">
        <label class="form-label fw-semibold">
            Password VPN

            @if (!$editing)
                <span class="text-danger">*</span>
            @endif
        </label>

        <div class="input-group">
            <span class="input-group-text">
                <i class="bi bi-key"></i>
            </span>

            <input
                type="password"
                name="password"
                id="{{
                    $editing
                        ? 'passwordVpnEdit' . $vpnConnection->id
                        : 'passwordVpnCreate'
                }}"
                class="form-control @error('password') is-invalid @enderror"
                placeholder="{{
                    $editing
                        ? 'Kosongkan jika tidak diubah'
                        : 'Minimal 8 karakter'
                }}"
                minlength="8"
                autocomplete="new-password"
                {{ $editing ? '' : 'required' }}
            >

            <button
                type="button"
                class="btn btn-outline-secondary"
                onclick="toggleVpnPassword(
                    '{{
                        $editing
                            ? 'passwordVpnEdit' . $vpnConnection->id
                            : 'passwordVpnCreate'
                    }}',
                    this
                )"
                title="Tampilkan atau sembunyikan password"
            >
                <i class="bi bi-eye"></i>
            </button>

            @error('password')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="form-text">
            @if ($editing)
                Kosongkan apabila password lama tetap digunakan.
            @else
                Gunakan minimal 8 karakter.
            @endif
        </div>
    </div>

    {{-- AUTOMATIC SETTINGS --}}
    @if (!$editing)
        <div class="col-12">
            <div class="vpn-auto-info">
                <div class="vpn-auto-info-icon">
                    <i class="bi bi-magic"></i>
                </div>

                <div>
                    <div class="fw-semibold mb-1">
                        Konfigurasi otomatis
                    </div>

                    <div class="small text-muted">
                        Sistem otomatis memilih VPN Server aktif,
                        mengambil IP tersedia dari IPAM, membuat PPP Secret
                        melalui SSH, lalu memperbarui status provisioning.
                    </div>
                </div>
            </div>
        </div>
    @else
        {{-- SERVER INFO --}}
        <div class="col-12">
            <div class="border rounded-4 p-3 bg-light">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-hdd-network text-primary"></i>

                    <div class="fw-semibold">
                        Informasi Konfigurasi
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small text-muted">
                            VPN Server
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            value="{{
                                $vpnConnection->vpnServer?->name
                                ?? '-'
                            }}"
                            disabled
                        >
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small text-muted">
                            Endpoint Server
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            value="{{
                                $vpnConnection->server_address
                                ?? $vpnConnection->vpnServer?->host
                                ?? '-'
                            }}"
                            disabled
                        >
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small text-muted">
                            Protocol
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            value="{{ $vpnConnection->vpn_type ?? '-' }}"
                            disabled
                        >
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small text-muted">
                            Local IP
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            value="{{ $vpnConnection->local_ip ?? '-' }}"
                            disabled
                        >
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small text-muted">
                            Remote IP
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            value="{{ $vpnConnection->remote_ip ?? '-' }}"
                            disabled
                        >
                    </div>
                </div>
            </div>
        </div>
    @endif

</div>