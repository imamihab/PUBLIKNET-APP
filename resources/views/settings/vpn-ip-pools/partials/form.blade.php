@php
    $editing = isset($vpnIpPool);
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">VPN Server</label>

        <select
            name="vpn_server_id"
            class="form-select"
            required
        >
            <option value="">Pilih VPN Server</option>

            @foreach ($vpnServers as $server)
                <option
                    value="{{ $server->id }}"
                    @selected(
                        old(
                            'vpn_server_id',
                            $editing
                                ? $vpnIpPool->vpn_server_id
                                : null
                        ) == $server->id
                    )
                >
                    {{ $server->name }}
                    - {{ $server->code }}

                    @if ($server->host)
                        - {{ $server->host }}
                    @endif
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">Nama IP Pool</label>

        <input
            type="text"
            name="name"
            class="form-control"
            value="{{ old(
                'name',
                $editing
                    ? $vpnIpPool->name
                    : ''
            ) }}"
            placeholder="Contoh: Pool VPN Tenant"
            required
        >
    </div>

    <div class="col-md-6">
        <label class="form-label">Network CIDR</label>

        <input
            type="text"
            name="network_cidr"
            class="form-control"
            value="{{ old(
                'network_cidr',
                $editing
                    ? $vpnIpPool->network_cidr
                    : ''
            ) }}"
            placeholder="Contoh: 192.168.0.0/24"
            required
        >

        <small class="text-muted">
            Masukkan alamat network, bukan alamat host.
        </small>
    </div>

    <div class="col-md-6">
        <label class="form-label">Local IP VPN Server</label>

        <input
            type="text"
            name="local_ip"
            class="form-control"
            value="{{ old(
                'local_ip',
                $editing
                    ? $vpnIpPool->local_ip
                    : ''
            ) }}"
            placeholder="Contoh: 192.168.0.1"
            required
        >
    </div>

    <div class="col-md-6">
        <label class="form-label">Allocation Start</label>

        <input
            type="text"
            name="allocation_start"
            class="form-control"
            value="{{ old(
                'allocation_start',
                $editing
                    ? $vpnIpPool->allocation_start
                    : ''
            ) }}"
            placeholder="Kosongkan untuk otomatis"
        >
    </div>

    <div class="col-md-6">
        <label class="form-label">Allocation End</label>

        <input
            type="text"
            name="allocation_end"
            class="form-control"
            value="{{ old(
                'allocation_end',
                $editing
                    ? $vpnIpPool->allocation_end
                    : ''
            ) }}"
            placeholder="Kosongkan untuk otomatis"
        >
    </div>

    <div class="col-md-6">
        <label class="form-label">DNS Primary</label>

        <input
            type="text"
            name="dns_primary"
            class="form-control"
            value="{{ old(
                'dns_primary',
                $editing
                    ? $vpnIpPool->dns_primary
                    : ''
            ) }}"
            placeholder="Contoh: 1.1.1.1"
        >
    </div>

    <div class="col-md-6">
        <label class="form-label">DNS Secondary</label>

        <input
            type="text"
            name="dns_secondary"
            class="form-control"
            value="{{ old(
                'dns_secondary',
                $editing
                    ? $vpnIpPool->dns_secondary
                    : ''
            ) }}"
            placeholder="Contoh: 8.8.8.8"
        >
    </div>

    <div class="col-md-6">
        <label class="form-label">Status</label>

        <select
            name="status"
            class="form-select"
            required
        >
            @foreach (['ACTIVE', 'INACTIVE'] as $status)
                <option
                    value="{{ $status }}"
                    @selected(
                        old(
                            'status',
                            $editing
                                ? $vpnIpPool->status
                                : 'ACTIVE'
                        ) === $status
                    )
                >
                    {{ $status }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-12">
        <label class="form-label">Deskripsi</label>

        <textarea
            name="description"
            class="form-control"
            rows="3"
            placeholder="Catatan tambahan IP Pool"
        >{{ old(
            'description',
            $editing
                ? $vpnIpPool->description
                : ''
        ) }}</textarea>
    </div>
</div>