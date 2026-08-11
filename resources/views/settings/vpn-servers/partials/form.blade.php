@php
    $isEdit = !is_null($vpnServer);
@endphp

<div class="row g-3">

    <div class="col-md-6">
        <label class="form-label">
            Nama Server
        </label>

        <input
            type="text"
            name="name"
            class="form-control"
            value="{{ old('name', $vpnServer?->name) }}"
            required
        >
    </div>

    <div class="col-md-6">
        <label class="form-label">
            Code
        </label>

        <input
            type="text"
            name="code"
            class="form-control text-uppercase"
            value="{{ old('code', $vpnServer?->code) }}"
            placeholder="CHR-JAKARTA-01"
            required
        >
    </div>

    <div class="col-md-6">
        <label class="form-label">
            Host / IP CHR
        </label>

        <input
            type="text"
            name="host"
            class="form-control"
            value="{{ old('host', $vpnServer?->host) }}"
            placeholder="vpn.example.com atau 203.0.113.10"
        >
    </div>

    <div class="col-md-3">
        <label class="form-label">
            API Port
        </label>

        <input
            type="number"
            name="api_port"
            class="form-control"
            min="1"
            max="65535"
            value="{{ old('api_port', $vpnServer?->api_port ?? 8728) }}"
            required
        >
    </div>

    <div class="col-md-3">
        <label class="form-label d-block">
            API SSL
        </label>

        <div class="form-check form-switch mt-2">
            <input
                type="hidden"
                name="api_ssl"
                value="0"
            >

            <input
                class="form-check-input"
                type="checkbox"
                name="api_ssl"
                value="1"
                id="{{ $formPrefix }}-api-ssl"
                @checked(old('api_ssl', $vpnServer?->api_ssl ?? false))
            >

            <label
                class="form-check-label"
                for="{{ $formPrefix }}-api-ssl"
            >
                Gunakan SSL
            </label>
        </div>
    </div>

    <div class="col-md-6">
        <label class="form-label">
            API Username
        </label>

        <input
            type="text"
            name="api_username"
            class="form-control"
            value="{{ old('api_username', $vpnServer?->api_username) }}"
        >
    </div>

    <div class="col-md-6">
        <label class="form-label">
            API Password
        </label>

        <input
            type="password"
            name="api_password"
            class="form-control"
            autocomplete="new-password"
        >

        @if ($isEdit)
            <small class="text-muted">
                Kosongkan jika password tidak diubah.
            </small>
        @endif
    </div>

    <div class="col-md-4">
        <label class="form-label">
            Default Protocol
        </label>

        <select
            name="default_protocol"
            class="form-select"
            required
        >
            <option
                value="SSTP"
                @selected(
                    old(
                        'default_protocol',
                        $vpnServer?->default_protocol ?? 'SSTP'
                    ) === 'SSTP'
                )
            >
                SSTP
            </option>

            <option
                value="L2TP"
                @selected(
                    old(
                        'default_protocol',
                        $vpnServer?->default_protocol
                    ) === 'L2TP'
                )
            >
                L2TP
            </option>
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label">
            Local Address
        </label>

        <input
            type="text"
            name="local_address"
            class="form-control"
            value="{{ old('local_address', $vpnServer?->local_address) }}"
            placeholder="10.250.0.1"
        >
    </div>

    <div class="col-md-4">
        <label class="form-label">
            PPP Profile Name
        </label>

        <input
            type="text"
            name="profile_name"
            class="form-control"
            value="{{ old('profile_name', $vpnServer?->profile_name) }}"
            placeholder="publiknet-vpn"
        >
    </div>

    <div class="col-md-6">
        <label class="form-label">
            SSTP Domain
        </label>

        <input
            type="text"
            name="sstp_domain"
            class="form-control"
            value="{{ old('sstp_domain', $vpnServer?->sstp_domain) }}"
            placeholder="vpn.example.com"
        >
    </div>

    <div class="col-md-3">
        <label class="form-label">
            SSTP Port
        </label>

        <input
            type="number"
            name="sstp_port"
            class="form-control"
            min="1"
            max="65535"
            value="{{ old('sstp_port', $vpnServer?->sstp_port ?? 443) }}"
            required
        >
    </div>

    <div class="col-md-3">
        <label class="form-label">
            L2TP Port
        </label>

        <input
            type="number"
            name="l2tp_port"
            class="form-control"
            min="1"
            max="65535"
            value="{{ old('l2tp_port', $vpnServer?->l2tp_port ?? 1701) }}"
            required
        >
    </div>

    <div class="col-md-4">
        <label class="form-label">
            Status
        </label>

        <select
            name="status"
            class="form-select"
            required
        >
            @foreach (['DRAFT', 'ACTIVE', 'DISABLED'] as $status)
                <option
                    value="{{ $status }}"
                    @selected(
                        old(
                            'status',
                            $vpnServer?->status ?? 'DRAFT'
                        ) === $status
                    )
                >
                    {{ $status }}
                </option>
            @endforeach
        </select>
    </div>

</div>