@php
    $gateway =
        $tenantPaymentGateway
        ?? null;

    $config =
        $gateway?->config
        ?? [];

    $allowedCallbackIps =
        old(
            'allowed_callback_ips',
            implode(
                PHP_EOL,
                $gateway?->allowed_callback_ips
                ?? []
            )
        );
@endphp

<div class="row g-3">

    <div class="col-md-6">

        <label class="form-label">
            Provider
            <span class="text-danger">*</span>
        </label>

        <select
            name="provider"
            id="provider"
            class="form-select @error('provider') is-invalid @enderror"
            required
        >
            <option value="">
                Pilih Provider
            </option>

            @foreach([
                'TRIPAY' => 'Tripay',
                'XENDIT' => 'Xendit',
                'MIDTRANS' => 'Midtrans',
            ] as $value => $label)

                <option
                    value="{{ $value }}"
                    @selected(
                        old(
                            'provider',
                            $gateway?->provider ?? ''
                        ) === $value
                    )
                >
                    {{ $label }}
                </option>

            @endforeach
        </select>

        @error('provider')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>

    <div class="col-md-6">

        <label class="form-label">
            Nama Gateway
            <span class="text-danger">*</span>
        </label>

        <input
            type="text"
            name="name"
            class="form-control @error('name') is-invalid @enderror"
            value="{{ old('name', $gateway?->name) }}"
            placeholder="Contoh: Tripay Utama"
            maxlength="100"
            required
        >

        @error('name')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>

    <div class="col-md-4">

        <label class="form-label">
            Environment
            <span class="text-danger">*</span>
        </label>

        <select
            name="environment"
            class="form-select @error('environment') is-invalid @enderror"
            required
        >
            @foreach([
                'SANDBOX' => 'Sandbox',
                'PRODUCTION' => 'Production',
            ] as $value => $label)

                <option
                    value="{{ $value }}"
                    @selected(
                        old(
                            'environment',
                            $gateway?->environment
                            ?? 'SANDBOX'
                        ) === $value
                    )
                >
                    {{ $label }}
                </option>

            @endforeach
        </select>

        @error('environment')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>

    <div class="col-md-4">

        <label class="form-label">
            Status
            <span class="text-danger">*</span>
        </label>

        <select
            name="status"
            class="form-select @error('status') is-invalid @enderror"
            required
        >
            @foreach([
                'ACTIVE' => 'Active',
                'INACTIVE' => 'Inactive',
            ] as $value => $label)

                <option
                    value="{{ $value }}"
                    @selected(
                        old(
                            'status',
                            $gateway?->status
                            ?? 'INACTIVE'
                        ) === $value
                    )
                >
                    {{ $label }}
                </option>

            @endforeach
        </select>

        @error('status')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>

    <div class="col-md-4">

        <label class="form-label d-block">
            Default Gateway
        </label>

        <div class="form-check form-switch pt-2">

            <input
                type="hidden"
                name="is_default"
                value="0"
            >

            <input
                type="checkbox"
                class="form-check-input"
                id="is_default"
                name="is_default"
                value="1"
                @checked(
                    old(
                        'is_default',
                        $gateway?->is_default
                        ?? false
                    )
                )
            >

            <label
                class="form-check-label"
                for="is_default"
            >
                Gunakan sebagai gateway utama
            </label>

        </div>

    </div>

    <div class="col-md-6">

        <label class="form-label">
            Merchant Code
        </label>

        <input
            type="text"
            name="merchant_code"
            class="form-control @error('merchant_code') is-invalid @enderror"
            value="{{ old('merchant_code', $gateway?->merchant_code) }}"
            autocomplete="off"
        >

        @error('merchant_code')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>

    <div class="col-md-6">

        <label class="form-label">
            API Key
        </label>

        <input
            type="password"
            name="api_key"
            class="form-control @error('api_key') is-invalid @enderror"
            autocomplete="new-password"
            placeholder="{{
                $gateway
                    ? 'Kosongkan untuk mempertahankan API Key'
                    : 'Masukkan API Key'
            }}"
        >

        @error('api_key')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>

    <div class="col-md-6">

        <label class="form-label">
            Private Key
        </label>

        <input
            type="password"
            name="private_key"
            class="form-control @error('private_key') is-invalid @enderror"
            autocomplete="new-password"
            placeholder="{{
                $gateway
                    ? 'Kosongkan untuk mempertahankan Private Key'
                    : 'Masukkan Private Key'
            }}"
        >

        @error('private_key')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>

    <div class="col-md-6">

        <label class="form-label">
            Callback Token
        </label>

        <input
            type="password"
            name="callback_token"
            class="form-control @error('callback_token') is-invalid @enderror"
            autocomplete="new-password"
            placeholder="{{
                $gateway
                    ? 'Kosongkan untuk mempertahankan token'
                    : 'Opsional'
            }}"
        >

        @error('callback_token')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>

    <div class="col-12">

        <label class="form-label">
            API URL
        </label>

        <input
            type="url"
            name="api_url"
            class="form-control @error('api_url') is-invalid @enderror"
            value="{{
                old(
                    'api_url',
                    $config['api_url']
                    ?? ''
                )
            }}"
            placeholder="https://tripay.co.id/api-sandbox/merchant/payment-channel"
        >

        @error('api_url')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>

    <div class="col-md-6">

        <label class="form-label">
            Callback URL
        </label>

        <input
            type="url"
            name="callback_url"
            class="form-control @error('callback_url') is-invalid @enderror"
            value="{{ old('callback_url', $gateway?->callback_url) }}"
            placeholder="URL callback pembayaran customer"
        >

        @error('callback_url')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>

    <div class="col-md-6">

        <label class="form-label">
            Return URL
        </label>

        <input
            type="url"
            name="return_url"
            class="form-control @error('return_url') is-invalid @enderror"
            value="{{ old('return_url', $gateway?->return_url) }}"
            placeholder="URL tujuan setelah pembayaran"
        >

        @error('return_url')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>

    <div class="col-md-6">

        <label class="form-label">
            Masa Berlaku Pembayaran
        </label>

        <div class="input-group">

            <input
                type="number"
                name="payment_expired_minutes"
                class="form-control @error('payment_expired_minutes') is-invalid @enderror"
                value="{{
                    old(
                        'payment_expired_minutes',
                        $config['payment_expired_minutes']
                        ?? 60
                    )
                }}"
                min="5"
                max="10080"
            >

            <span class="input-group-text">
                menit
            </span>

            @error('payment_expired_minutes')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

        </div>

    </div>

    <div class="col-md-6">

        <label class="form-label">
            Allowed Callback IP
        </label>

        <textarea
            name="allowed_callback_ips"
            class="form-control @error('allowed_callback_ips') is-invalid @enderror"
            rows="4"
            placeholder="Satu IP per baris"
        >{{ $allowedCallbackIps }}</textarea>

        @error('allowed_callback_ips')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>

</div>