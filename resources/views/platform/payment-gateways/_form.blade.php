@if($errors->any())

    <div class="alert alert-danger">

        <div class="fw-semibold mb-2">
            Periksa kembali data berikut:
        </div>

        <ul class="mb-0">

            @foreach($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

@endif

@php

    $isEdit = isset($paymentGateway);

    $supportedProviders = [
        'TRIPAY' => 'Tripay',
        'MIDTRANS' => 'Midtrans',
        'XENDIT' => 'Xendit',
    ];

    $selectedProvider = old(
        'provider',
        $paymentGateway->provider ?? ''
    );

    $selectedEnvironment = old(
        'environment',
        $paymentGateway->environment ?? 'SANDBOX'
    );

    $selectedStatus = old(
        'status',
        $paymentGateway->status ?? 'INACTIVE'
    );

    $allowedCallbackIps = old(
        'allowed_callback_ips',
        $isEdit
            ? implode(
                PHP_EOL,
                $paymentGateway->allowed_callback_ips ?? []
            )
            : ''
    );

    $apiUrl = old(
        'api_url',
        $paymentGateway->config['api_url'] ?? ''
    );

    $paymentExpiredMinutes = old(
        'payment_expired_minutes',
        $paymentGateway
            ->config['payment_expired_minutes']
            ?? 1440
    );

@endphp

<div class="row g-3">

    <div class="col-md-6">

        <label
            for="provider"
            class="form-label"
        >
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
                Pilih Payment Gateway
            </option>

            @foreach(
                $supportedProviders
                as $providerCode => $providerName
            )

                <option
                    value="{{ $providerCode }}"
                    @selected(
                        $selectedProvider === $providerCode
                    )
                >
                    {{ $providerName }}
                </option>

            @endforeach

        </select>

        @error('provider')

            <div class="invalid-feedback">
                {{ $message }}
            </div>

        @enderror

        <small class="text-muted">
            Provider yang tersedia: Tripay, Midtrans, dan Xendit.
        </small>

    </div>

    <div class="col-md-6">

        <label
            for="name"
            class="form-label"
        >
            Display Name
            <span class="text-danger">*</span>
        </label>

        <input
            type="text"
            name="name"
            id="name"
            class="form-control @error('name') is-invalid @enderror"
            value="{{
                old(
                    'name',
                    $paymentGateway->name ?? ''
                )
            }}"
            placeholder="Contoh: Tripay Sandbox"
            required
        >

        @error('name')

            <div class="invalid-feedback">
                {{ $message }}
            </div>

        @enderror

    </div>

    <div class="col-md-4">

        <label
            for="environment"
            class="form-label"
        >
            Environment
            <span class="text-danger">*</span>
        </label>

        <select
            name="environment"
            id="environment"
            class="form-select @error('environment') is-invalid @enderror"
            required
        >

            @foreach([
                'SANDBOX' => 'Sandbox',
                'PRODUCTION' => 'Production',
            ] as $environmentCode => $environmentName)

                <option
                    value="{{ $environmentCode }}"
                    @selected(
                        $selectedEnvironment === $environmentCode
                    )
                >
                    {{ $environmentName }}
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

        <label
            for="status"
            class="form-label"
        >
            Status
            <span class="text-danger">*</span>
        </label>

        <select
            name="status"
            id="status"
            class="form-select @error('status') is-invalid @enderror"
            required
        >

            @foreach([
                'ACTIVE' => 'Active',
                'INACTIVE' => 'Inactive',
            ] as $statusCode => $statusName)

                <option
                    value="{{ $statusCode }}"
                    @selected(
                        $selectedStatus === $statusCode
                    )
                >
                    {{ $statusName }}
                </option>

            @endforeach

        </select>

        @error('status')

            <div class="invalid-feedback">
                {{ $message }}
            </div>

        @enderror

    </div>

    <div class="col-md-4 d-flex align-items-end">

        <div class="form-check mb-2">

            <input
                type="checkbox"
                name="is_default"
                value="1"
                class="form-check-input"
                id="is-default"
                @checked(
                    old(
                        'is_default',
                        $paymentGateway->is_default ?? false
                    )
                )
            >

            <label
                class="form-check-label"
                for="is-default"
            >
                Jadikan default gateway
            </label>

        </div>

    </div>

    <div class="col-md-6">

        <label
            for="merchant-code"
            class="form-label"
        >
            Merchant Code / Business ID
        </label>

        <input
            type="text"
            name="merchant_code"
            id="merchant-code"
            class="form-control @error('merchant_code') is-invalid @enderror"
            value="{{
                old(
                    'merchant_code',
                    $paymentGateway->merchant_code ?? ''
                )
            }}"
            placeholder="Merchant code atau business ID"
            autocomplete="off"
        >

        @error('merchant_code')

            <div class="invalid-feedback">
                {{ $message }}
            </div>

        @enderror

    </div>

    <div class="col-md-6">

        <label
            for="api-url"
            class="form-label"
        >
            API URL
        </label>

        <input
            type="url"
            name="api_url"
            id="api-url"
            class="form-control @error('api_url') is-invalid @enderror"
            value="{{ $apiUrl }}"
            placeholder="URL API provider"
        >

        @error('api_url')

            <div class="invalid-feedback">
                {{ $message }}
            </div>

        @enderror

    </div>

    <div class="col-md-6">

        <label
            for="api-key"
            class="form-label"
        >
            API Key / Server Key / Secret Key
        </label>

        <input
            type="password"
            name="api_key"
            id="api-key"
            class="form-control @error('api_key') is-invalid @enderror"
            autocomplete="new-password"
            placeholder="{{
                $isEdit
                    ? 'Kosongkan jika tidak diubah'
                    : 'Masukkan credential utama'
            }}"
        >

        @error('api_key')

            <div class="invalid-feedback">
                {{ $message }}
            </div>

        @enderror

        @if($isEdit)

            <small class="text-muted">
                Credential lama tetap digunakan jika dikosongkan.
            </small>

        @endif

    </div>

    <div class="col-md-6">

        <label
            for="private-key"
            class="form-label"
        >
            Private Key / Client Key
        </label>

        <input
            type="password"
            name="private_key"
            id="private-key"
            class="form-control @error('private_key') is-invalid @enderror"
            autocomplete="new-password"
            placeholder="{{
                $isEdit
                    ? 'Kosongkan jika tidak diubah'
                    : 'Masukkan private atau client key'
            }}"
        >

        @error('private_key')

            <div class="invalid-feedback">
                {{ $message }}
            </div>

        @enderror

    </div>

    <div class="col-md-6">

        <label
            for="callback-token"
            class="form-label"
        >
            Callback Token
        </label>

        <input
            type="password"
            name="callback_token"
            id="callback-token"
            class="form-control @error('callback_token') is-invalid @enderror"
            autocomplete="new-password"
            placeholder="{{
                $isEdit
                    ? 'Kosongkan jika tidak diubah'
                    : 'Opsional'
            }}"
        >

        @error('callback_token')

            <div class="invalid-feedback">
                {{ $message }}
            </div>

        @enderror

    </div>

    <div class="col-md-6">

        <label
            for="payment-expired-minutes"
            class="form-label"
        >
            Payment Expired Minutes
        </label>

        <input
            type="number"
            name="payment_expired_minutes"
            id="payment-expired-minutes"
            class="form-control @error('payment_expired_minutes') is-invalid @enderror"
            value="{{ $paymentExpiredMinutes }}"
            min="5"
            max="10080"
        >

        @error('payment_expired_minutes')

            <div class="invalid-feedback">
                {{ $message }}
            </div>

        @enderror

    </div>

    <div class="col-12">

        <label
            for="callback-url"
            class="form-label"
        >
            Callback URL
        </label>

        <input
            type="url"
            name="callback_url"
            id="callback-url"
            class="form-control @error('callback_url') is-invalid @enderror"
            value="{{
                old(
                    'callback_url',
                    $paymentGateway->callback_url ?? ''
                )
            }}"
            placeholder="https://domain.com/api/payments/provider/callback"
        >

        @error('callback_url')

            <div class="invalid-feedback">
                {{ $message }}
            </div>

        @enderror

    </div>

    <div class="col-12">

        <label
            for="return-url"
            class="form-label"
        >
            Return URL
        </label>

        <input
            type="url"
            name="return_url"
            id="return-url"
            class="form-control @error('return_url') is-invalid @enderror"
            value="{{
                old(
                    'return_url',
                    $paymentGateway->return_url ?? ''
                )
            }}"
            placeholder="https://domain.com/portal/subscription/billing"
        >

        @error('return_url')

            <div class="invalid-feedback">
                {{ $message }}
            </div>

        @enderror

    </div>

    <div class="col-12">

        <label
            for="allowed-callback-ips"
            class="form-label"
        >
            Allowed Callback IPs
        </label>

        <textarea
            name="allowed_callback_ips"
            id="allowed-callback-ips"
            class="form-control font-monospace @error('allowed_callback_ips') is-invalid @enderror"
            rows="5"
            placeholder="103.10.129.10&#10;103.10.129.11"
        >{{ $allowedCallbackIps }}</textarea>

        @error('allowed_callback_ips')

            <div class="invalid-feedback">
                {{ $message }}
            </div>

        @enderror

        <small class="text-muted">
            Satu IP per baris atau pisahkan dengan koma.
        </small>

    </div>

</div>

@push('scripts')

<script>

    document.addEventListener(
        'DOMContentLoaded',
        function () {

            const providerField =
                document.getElementById('provider');

            const environmentField =
                document.getElementById('environment');

            const nameField =
                document.getElementById('name');

            const apiUrlField =
                document.getElementById('api-url');

            function setProviderDefaults(forceUpdate = false) {

                if (
                    !providerField
                    || !environmentField
                    || !apiUrlField
                ) {
                    return;
                }

                const provider =
                    providerField.value;

                const environment =
                    environmentField.value;

                let apiUrl = '';
                let displayName = '';

                if (provider === 'TRIPAY') {

                    apiUrl =
                        environment === 'PRODUCTION'
                            ? 'https://tripay.co.id/api/merchant/payment-channel'
                            : 'https://tripay.co.id/api-sandbox/merchant/payment-channel';

                    displayName =
                        environment === 'PRODUCTION'
                            ? 'Tripay Production'
                            : 'Tripay Sandbox';

                }

                if (provider === 'MIDTRANS') {

                    apiUrl =
                        environment === 'PRODUCTION'
                            ? 'https://api.midtrans.com'
                            : 'https://api.sandbox.midtrans.com';

                    displayName =
                        environment === 'PRODUCTION'
                            ? 'Midtrans Production'
                            : 'Midtrans Sandbox';

                }

                if (provider === 'XENDIT') {

                    apiUrl =
                        'https://api.xendit.co';

                    displayName =
                        environment === 'PRODUCTION'
                            ? 'Xendit Production'
                            : 'Xendit Test';

                }

                if (
                    forceUpdate
                    || apiUrlField.value.trim() === ''
                ) {
                    apiUrlField.value = apiUrl;
                }

                if (
                    nameField
                    && (
                        forceUpdate
                        || nameField.value.trim() === ''
                    )
                ) {
                    nameField.value = displayName;
                }

            }

            providerField?.addEventListener(
                'change',
                function () {
                    setProviderDefaults(true);
                }
            );

            environmentField?.addEventListener(
                'change',
                function () {
                    setProviderDefaults(true);
                }
            );

            setProviderDefaults(false);

        }
    );

</script>

@endpush