@php
    $packages = collect($packages ?? []);
    $nas = collect($nas ?? []);
    $accounts = collect($accounts ?? []);

    $isSuperAdmin =
        auth()->check()
        && auth()->user()->role === 'SUPER_ADMIN';

    $tenantCannotCreate =
        !$isSuperAdmin
        && (
            $packages->isEmpty()
            || $nas->isEmpty()
        );

    $superAdminCannotCreate =
        $isSuperAdmin
        && $accounts->isEmpty();
@endphp

<div class="container py-2">

    {{-- WARNING DATA MASTER --}}

    @if($tenantCannotCreate || $superAdminCannotCreate)

        <div class="alert alert-warning border-0 rounded-4 mb-4">

            <div class="fw-bold mb-2">

                <i class="bi bi-exclamation-triangle-fill me-2"></i>

                Customer belum dapat dibuat

            </div>

            @if($isSuperAdmin && $accounts->isEmpty())

                <div>
                    Belum ada tenant aktif yang dapat dipilih.
                </div>

            @endif

            @if(!$isSuperAdmin && $packages->isEmpty())

                <div>
                    Tenant ini belum mempunyai Service Package.
                </div>

            @endif

            @if(!$isSuperAdmin && $nas->isEmpty())

                <div>
                    Tenant ini belum mempunyai Router NAS.
                </div>

            @endif

        </div>

    @endif

    <form id="provisioningForm">

        {{-- NAVIGATION --}}

        <div
            class="d-flex gap-3 mb-5 flex-wrap justify-content-center"
        >

            <button
                type="button"
                class="btn step-btn-modern active-step"
                data-step="1"
            >
                <span class="step-number">1</span>
                Account
            </button>

            <button
                type="button"
                class="btn step-btn-modern"
                data-step="2"
            >
                <span class="step-number">2</span>
                Member
            </button>

            <button
                type="button"
                class="btn step-btn-modern"
                data-step="3"
            >
                <span class="step-number">3</span>
                Payment
            </button>

            <button
                type="button"
                class="btn step-btn-modern"
                data-step="4"
            >
                <span class="step-number">4</span>
                Review
            </button>

        </div>

        {{-- STEP 1 --}}

        <div class="step" id="step-1">

            <div class="section-card">

                <div class="section-title">

                    <i class="bi bi-router-fill"></i>

                    PPP Account Configuration

                </div>

                <div class="row g-3">

                    {{-- TENANT SELECTOR KHUSUS SUPER ADMIN --}}

                    @if($isSuperAdmin)

                        <div class="col-12">

                            <label
                                for="tenant_account_id"
                                class="form-label"
                            >
                                Tenant
                                <span class="text-danger">*</span>
                            </label>

                            <select
                                class="form-select"
                                id="tenant_account_id"
                                required
                                @disabled($accounts->isEmpty())
                            >

                                <option value="">
                                    Select Tenant
                                </option>

                                @forelse($accounts as $account)

                                    <option
                                        value="{{ data_get($account, 'id') }}"
                                        data-name="{{ data_get($account, 'name') }}"
                                    >
                                        {{ data_get($account, 'name', 'Tenant') }}

                                        @if(data_get($account, 'code'))
                                            — {{ data_get($account, 'code') }}
                                        @endif
                                    </option>

                                @empty

                                    <option value="" disabled>
                                        No active tenant available
                                    </option>

                                @endforelse

                            </select>

                            <div class="form-text">

                                Package dan Router NAS akan otomatis mengikuti tenant yang dipilih.

                            </div>

                            <div
                                id="tenantResourceStatus"
                                class="small mt-2"
                            ></div>

                        </div>

                    @endif

                    <div class="col-md-6">

                        <label
                            for="username"
                            class="form-label"
                        >
                            Username
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="username"
                            autocomplete="off"
                            placeholder="Contoh: customer001"
                            required
                        >

                        <div
                            id="usernameStatus"
                            class="small mt-1"
                        ></div>

                    </div>

                    <div class="col-md-6">

                        <label
                            for="password"
                            class="form-label"
                        >
                            Password
                            <span class="text-danger">*</span>
                        </label>

                        <div class="input-group">

                            <input
                                type="password"
                                class="form-control"
                                id="password"
                                autocomplete="new-password"
                                placeholder="Password PPPoE"
                                required
                            >

                            <button
                                type="button"
                                class="btn btn-outline-secondary password-button"
                                id="togglePassword"
                            >

                                <i
                                    class="bi bi-eye"
                                    id="passwordIcon"
                                ></i>

                            </button>

                        </div>

                    </div>

                    {{-- SERVICE PACKAGE --}}

                    <div class="col-md-6">

                        <label
                            for="service_package_id"
                            class="form-label"
                        >
                            Package
                            <span class="text-danger">*</span>
                        </label>

                        <select
                            class="form-select"
                            id="service_package_id"
                            required
                            @disabled(
                                $isSuperAdmin
                                || $packages->isEmpty()
                            )
                        >

                            <option value="">
                                Select Package
                            </option>

                            @forelse($packages as $package)

                                @php
                                    $packageId =
                                        data_get(
                                            $package,
                                            'id'
                                        );

                                    $packageAccountId =
                                        data_get(
                                            $package,
                                            'account_id'
                                        );

                                    $packageName =
                                        data_get(
                                            $package,
                                            'name'
                                        )
                                        ?? data_get(
                                            $package,
                                            'package_name'
                                        )
                                        ?? 'Service Package';

                                    $packagePrice =
                                        data_get(
                                            $package,
                                            'price'
                                        )
                                        ?? data_get(
                                            $package,
                                            'monthly_price'
                                        )
                                        ?? 0;
                                @endphp

                                <option
                                    value="{{ $packageId }}"
                                    data-account-id="{{ $packageAccountId }}"
                                    data-name="{{ $packageName }}"
                                >

                                    {{ $packageName }}

                                    @if((float) $packagePrice > 0)

                                        — Rp
                                        {{
                                            number_format(
                                                $packagePrice,
                                                0,
                                                ',',
                                                '.'
                                            )
                                        }}

                                    @endif

                                </option>

                            @empty

                                <option value="" disabled>
                                    No package available
                                </option>

                            @endforelse

                        </select>

                        <div
                            id="packageAvailabilityText"
                            class="form-text"
                        >

                            @if($isSuperAdmin)

                                Pilih tenant terlebih dahulu.

                            @elseif($packages->isEmpty())

                                <span class="text-danger">
                                    Buat Service Package untuk tenant ini terlebih dahulu.
                                </span>

                            @else

                                Tersedia {{ $packages->count() }} service package.

                            @endif

                        </div>

                        <div
                            id="packagePreview"
                            class="mt-3"
                        ></div>

                    </div>

                    {{-- ROUTER NAS --}}

                    <div class="col-md-6">

                        <label
                            for="nas_id"
                            class="form-label"
                        >
                            Router NAS
                            <span class="text-danger">*</span>
                        </label>

                        <select
                            class="form-select"
                            id="nas_id"
                            required
                            @disabled(
                                $isSuperAdmin
                                || $nas->isEmpty()
                            )
                        >

                            <option value="">
                                Select Router NAS
                            </option>

                            @forelse($nas as $router)

                                @php
                                    $routerId =
                                        data_get(
                                            $router,
                                            'id'
                                        );

                                    $routerAccountId =
                                        data_get(
                                            $router,
                                            'account_id'
                                        );

                                    $routerName =
                                        data_get(
                                            $router,
                                            'name'
                                        )
                                        ?? data_get(
                                            $router,
                                            'description'
                                        )
                                        ?? 'Router NAS';

                                    $routerShortName =
                                        data_get(
                                            $router,
                                            'short_name'
                                        )
                                        ?? data_get(
                                            $router,
                                            'shortname'
                                        )
                                        ?? $routerName;

                                    $routerIp =
                                        data_get(
                                            $router,
                                            'ip_address'
                                        )
                                        ?? data_get(
                                            $router,
                                            'nasname'
                                        )
                                        ?? '-';

                                    $routerStatus =
                                        strtoupper(
                                            data_get(
                                                $router,
                                                'status'
                                            )
                                            ?? 'ACTIVE'
                                        );

                                    $routerLabel =
                                        collect([
                                            $routerShortName,
                                            $routerIp,
                                            $routerName,
                                        ])
                                        ->filter(
                                            function ($value) {
                                                return filled($value)
                                                    && $value !== '-';
                                            }
                                        )
                                        ->unique()
                                        ->implode(' — ');
                                @endphp

                                <option
                                    value="{{ $routerId }}"
                                    data-account-id="{{ $routerAccountId }}"
                                    data-name="{{ $routerName }}"
                                    data-short-name="{{ $routerShortName }}"
                                    data-ip="{{ $routerIp }}"
                                    data-status="{{ $routerStatus }}"
                                >

                                    {{ $routerLabel }}

                                    @if(
                                        !in_array(
                                            $routerStatus,
                                            [
                                                'ACTIVE',
                                                'ONLINE',
                                            ]
                                        )
                                    )

                                        ({{ $routerStatus }})

                                    @endif

                                </option>

                            @empty

                                <option value="" disabled>
                                    No Router NAS available
                                </option>

                            @endforelse

                        </select>

                        <div
                            id="nasAvailabilityText"
                            class="form-text"
                        >

                            @if($isSuperAdmin)

                                Pilih tenant terlebih dahulu.

                            @elseif($nas->isEmpty())

                                <span class="text-danger">
                                    Tambahkan Router NAS untuk tenant ini terlebih dahulu.
                                </span>

                            @else

                                Tersedia {{ $nas->count() }} Router NAS.

                            @endif

                        </div>

                    </div>

                </div>

            </div>

        </div>

        {{-- STEP 2 --}}

        <div
            class="step d-none"
            id="step-2"
        >

            <div class="section-card">

                <div class="section-title">

                    <i class="bi bi-person-fill"></i>

                    Customer Information

                </div>

                <div class="row g-3">

                    <div class="col-md-6">

                        <label
                            for="full_name"
                            class="form-label"
                        >
                            Full Name
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="full_name"
                            placeholder="Nama lengkap customer"
                            required
                        >

                    </div>

                    <div class="col-md-6">

                        <label
                            for="phone"
                            class="form-label"
                        >
                            WhatsApp
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="phone"
                            placeholder="Contoh: 628123456789"
                            required
                        >

                    </div>

                    <div class="col-md-12">

                        <label
                            for="address"
                            class="form-label"
                        >
                            Address
                            <span class="text-danger">*</span>
                        </label>

                        <textarea
                            class="form-control"
                            id="address"
                            rows="4"
                            placeholder="Alamat pemasangan customer"
                            required
                        ></textarea>

                    </div>

                </div>

            </div>

        </div>

        {{-- STEP 3 --}}

        <div
            class="step d-none"
            id="step-3"
        >

            <div class="section-card">

                <div class="section-title">

                    <i class="bi bi-credit-card"></i>

                    Billing Configuration

                </div>

                <div class="row g-3">

                    <div class="col-md-6">

                        <label
                            for="payment_type"
                            class="form-label"
                        >
                            Payment Type
                        </label>

                        <select
                            class="form-select"
                            id="payment_type"
                        >

                            <option value="POSTPAID">
                                POSTPAID
                            </option>

                            <option value="PREPAID">
                                PREPAID
                            </option>

                        </select>

                    </div>

                    <div class="col-md-6">

                        <label
                            for="billing_period"
                            class="form-label"
                        >
                            Billing Period
                        </label>

                        <select
                            class="form-select"
                            id="billing_period"
                        >

                            <option value="FIXED">
                                FIXED
                            </option>

                            <option value="RECYCLE">
                                RECYCLE
                            </option>

                        </select>

                    </div>

                    <div class="col-md-6">

                        <label
                            for="activation_date"
                            class="form-label"
                        >
                            Activation Date
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="date"
                            class="form-control"
                            id="activation_date"
                            value="{{ now()->format('Y-m-d') }}"
                            required
                        >

                    </div>

                    <div class="col-md-3">

                        <label
                            for="vat_percent"
                            class="form-label"
                        >
                            VAT %
                        </label>

                        <input
                            type="number"
                            class="form-control"
                            id="vat_percent"
                            value="11"
                            min="0"
                            max="100"
                        >

                    </div>

                    <div class="col-md-3">

                        <label
                            for="discount_amount"
                            class="form-label"
                        >
                            Discount
                        </label>

                        <input
                            type="number"
                            class="form-control"
                            id="discount_amount"
                            value="0"
                            min="0"
                        >

                    </div>

                    <div class="col-md-12">

                        <div
                            id="billingPreview"
                            class="mt-3"
                        ></div>

                    </div>

                </div>

            </div>

        </div>

        {{-- STEP 4 --}}

        <div
            class="step d-none"
            id="step-4"
        >

            <div class="section-card">

                <div class="section-title">

                    <i class="bi bi-check2-square"></i>

                    Review Customer Data

                </div>

                <div id="reviewBox"></div>

            </div>

        </div>

        {{-- BUTTON --}}

        <div class="mt-4 d-flex justify-content-between">

            <button
                type="button"
                class="btn rounded-4 px-4 back-btn"
                id="prevBtn"
            >

                <i class="bi bi-arrow-left me-1"></i>

                Back

            </button>

            <button
                type="button"
                class="btn rounded-4 px-4 next-btn"
                id="nextBtn"
                @disabled(
                    $tenantCannotCreate
                    || $superAdminCannotCreate
                )
            >

                Next

                <i class="bi bi-arrow-right ms-1"></i>

            </button>

        </div>

    </form>

</div>

<div id="toastContainer"></div>

<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {

        const isSuperAdmin =
            @json($isSuperAdmin);

        const fixedAccountId =
            @json(auth()->user()->account_id);

        const tenantSelect =
            document.getElementById(
                'tenant_account_id'
            );

        const tenantResourceStatus =
            document.getElementById(
                'tenantResourceStatus'
            );

        const username =
            document.getElementById(
                'username'
            );

        const password =
            document.getElementById(
                'password'
            );

        const fullName =
            document.getElementById(
                'full_name'
            );

        const phone =
            document.getElementById(
                'phone'
            );

        const address =
            document.getElementById(
                'address'
            );

        const packageSelect =
            document.getElementById(
                'service_package_id'
            );

        const nasSelect =
            document.getElementById(
                'nas_id'
            );

        const packageAvailabilityText =
            document.getElementById(
                'packageAvailabilityText'
            );

        const nasAvailabilityText =
            document.getElementById(
                'nasAvailabilityText'
            );

        const paymentType =
            document.getElementById(
                'payment_type'
            );

        const billingPeriod =
            document.getElementById(
                'billing_period'
            );

        const activationDate =
            document.getElementById(
                'activation_date'
            );

        const vatPercent =
            document.getElementById(
                'vat_percent'
            );

        const discountAmount =
            document.getElementById(
                'discount_amount'
            );

        const usernameStatus =
            document.getElementById(
                'usernameStatus'
            );

        const packagePreview =
            document.getElementById(
                'packagePreview'
            );

        const billingPreview =
            document.getElementById(
                'billingPreview'
            );

        const reviewBox =
            document.getElementById(
                'reviewBox'
            );

        const prevButton =
            document.getElementById(
                'prevBtn'
            );

        const nextButton =
            document.getElementById(
                'nextBtn'
            );

        const togglePassword =
            document.getElementById(
                'togglePassword'
            );

        const passwordIcon =
            document.getElementById(
                'passwordIcon'
            );

        const csrfToken =
            document
                .querySelector(
                    'meta[name="csrf-token"]'
                )
                ?.getAttribute(
                    'content'
                );

        const packageOptions =
            Array.from(
                packageSelect.querySelectorAll(
                    'option[data-account-id]'
                )
            );

        const nasOptions =
            Array.from(
                nasSelect.querySelectorAll(
                    'option[data-account-id]'
                )
            );

        let currentStep = 1;

        const totalSteps = 4;

        let usernameAvailable = false;

        let usernameTimer = null;

        let submitting = false;

        function selectedAccountId()
        {
            if (isSuperAdmin) {

                return tenantSelect
                    ? Number(
                        tenantSelect.value
                    )
                    : null;
            }

            return fixedAccountId
                ? Number(fixedAccountId)
                : null;
        }

        function selectedTenantName()
        {
            if (!isSuperAdmin) {
                return '';
            }

            const option =
                tenantSelect.options[
                    tenantSelect.selectedIndex
                ];

            return option
                ? option.textContent
                    .replace(/\s+/g, ' ')
                    .trim()
                : '-';
        }

        function escapeHtml(value)
        {
            const div =
                document.createElement(
                    'div'
                );

            div.textContent =
                value ?? '';

            return div.innerHTML;
        }

        function formatRupiah(value)
        {
            return new Intl.NumberFormat(
                'id-ID'
            ).format(
                Number(value ?? 0)
            );
        }

        async function parseResponse(response)
        {
            const contentType =
                response.headers.get(
                    'content-type'
                ) || '';

            if (
                contentType.includes(
                    'application/json'
                )
            ) {
                return await response.json();
            }

            const text =
                await response.text();

            return {
                message:
                    text
                    || 'Server returned an invalid response.'
            };
        }

        function selectedOptionText(select)
        {
            const option =
                select.options[
                    select.selectedIndex
                ];

            if (!option) {
                return '-';
            }

            return option.textContent
                .replace(/\s+/g, ' ')
                .trim();
        }

        function filterOptionsByAccount(
            options,
            accountId
        ) {
            let count = 0;

            options.forEach(
                function (option) {

                    const matches =
                        Boolean(accountId)
                        && Number(
                            option.dataset.accountId
                        ) === Number(accountId);

                    option.hidden =
                        !matches;

                    option.disabled =
                        !matches;

                    if (matches) {
                        count++;
                    }

                }
            );

            return count;
        }

        function filterTenantResources()
        {
            if (!isSuperAdmin) {
                return;
            }

            const accountId =
                selectedAccountId();

            packageSelect.value = '';
            nasSelect.value = '';

            packagePreview.innerHTML = '';
            billingPreview.innerHTML = '';

            const packageCount =
                filterOptionsByAccount(
                    packageOptions,
                    accountId
                );

            const nasCount =
                filterOptionsByAccount(
                    nasOptions,
                    accountId
                );

            packageSelect.disabled =
                !accountId
                || packageCount === 0;

            nasSelect.disabled =
                !accountId
                || nasCount === 0;

            packageAvailabilityText.innerHTML =
                !accountId
                    ? 'Pilih tenant terlebih dahulu.'
                    : packageCount > 0
                        ? `Tersedia ${packageCount} service package untuk tenant ini.`
                        : '<span class="text-danger">Tenant ini belum mempunyai Service Package.</span>';

            nasAvailabilityText.innerHTML =
                !accountId
                    ? 'Pilih tenant terlebih dahulu.'
                    : nasCount > 0
                        ? `Tersedia ${nasCount} Router NAS untuk tenant ini.`
                        : '<span class="text-danger">Tenant ini belum mempunyai Router NAS.</span>';

            if (tenantResourceStatus) {

                if (!accountId) {

                    tenantResourceStatus.innerHTML =
                        '<span class="text-muted">Belum ada tenant yang dipilih.</span>';

                } else if (
                    packageCount === 0
                    || nasCount === 0
                ) {

                    tenantResourceStatus.innerHTML =
                        '<span class="text-danger"><i class="bi bi-exclamation-circle me-1"></i>Data tenant belum lengkap untuk provisioning.</span>';

                } else {

                    tenantResourceStatus.innerHTML =
                        `<span class="text-success"><i class="bi bi-check-circle-fill me-1"></i>${packageCount} package dan ${nasCount} Router NAS tersedia.</span>`;

                }
            }

            nextButton.disabled =
                !accountId
                || packageCount === 0
                || nasCount === 0;

            usernameAvailable = false;
            usernameStatus.innerHTML = '';
        }

        function updateStepButtons()
        {
            document
                .querySelectorAll(
                    '.step-btn-modern'
                )
                .forEach(
                    function (button) {

                        const buttonStep =
                            Number(
                                button.dataset.step
                            );

                        button.classList.remove(
                            'active-step',
                            'completed-step'
                        );

                        if (
                            buttonStep
                            < currentStep
                        ) {
                            button.classList.add(
                                'completed-step'
                            );
                        }

                        if (
                            buttonStep
                            === currentStep
                        ) {
                            button.classList.add(
                                'active-step'
                            );
                        }

                    }
                );
        }

        function showStep(step)
        {
            currentStep = step;

            document
                .querySelectorAll(
                    '.step'
                )
                .forEach(
                    function (element) {

                        element.classList.add(
                            'd-none'
                        );

                    }
                );

            const currentElement =
                document.getElementById(
                    `step-${step}`
                );

            if (currentElement) {

                currentElement.classList.remove(
                    'd-none'
                );
            }

            updateStepButtons();

            prevButton.style.visibility =
                step === 1
                    ? 'hidden'
                    : 'visible';

            if (step === totalSteps) {

                nextButton.innerHTML = `

                    <i class="bi bi-check-circle me-1"></i>

                    Create Customer

                `;

                nextButton.classList.add(
                    'create-btn'
                );

                renderReview();

            } else {

                nextButton.innerHTML = `

                    Next

                    <i class="bi bi-arrow-right ms-1"></i>

                `;

                nextButton.classList.remove(
                    'create-btn'
                );
            }
        }

        function validateStep(step)
        {
            if (step === 1) {

                if (
                    isSuperAdmin
                    && !selectedAccountId()
                ) {
                    showToast(
                        'warning',
                        'Pilih tenant terlebih dahulu.'
                    );

                    tenantSelect.focus();

                    return false;
                }

                if (
                    username.value
                        .trim()
                        .length < 3
                ) {
                    showToast(
                        'warning',
                        'Username minimal 3 karakter.'
                    );

                    username.focus();

                    return false;
                }

                if (!usernameAvailable) {

                    showToast(
                        'warning',
                        'Username belum tersedia atau belum selesai diperiksa.'
                    );

                    username.focus();

                    return false;
                }

                if (!password.value.trim()) {

                    showToast(
                        'warning',
                        'Password PPPoE wajib diisi.'
                    );

                    password.focus();

                    return false;
                }

                if (!packageSelect.value) {

                    showToast(
                        'warning',
                        'Pilih Service Package.'
                    );

                    packageSelect.focus();

                    return false;
                }

                if (!nasSelect.value) {

                    showToast(
                        'warning',
                        'Pilih Router NAS.'
                    );

                    nasSelect.focus();

                    return false;
                }
            }

            if (step === 2) {

                if (!fullName.value.trim()) {

                    showToast(
                        'warning',
                        'Nama customer wajib diisi.'
                    );

                    fullName.focus();

                    return false;
                }

                if (!phone.value.trim()) {

                    showToast(
                        'warning',
                        'Nomor WhatsApp wajib diisi.'
                    );

                    phone.focus();

                    return false;
                }

                if (!address.value.trim()) {

                    showToast(
                        'warning',
                        'Alamat customer wajib diisi.'
                    );

                    address.focus();

                    return false;
                }
            }

            if (
                step === 3
                && !activationDate.value
            ) {
                showToast(
                    'warning',
                    'Activation Date wajib dipilih.'
                );

                activationDate.focus();

                return false;
            }

            return true;
        }

        function renderReview()
        {
            const tenantReview =
                isSuperAdmin
                    ? `

                        <div class="review-row">

                            <span>Tenant</span>

                            <strong>
                                ${escapeHtml(
                                    selectedTenantName()
                                )}
                            </strong>

                        </div>

                    `
                    : '';

            reviewBox.innerHTML = `

                <div class="review-grid">

                    <div class="review-card">

                        <h6 class="review-title">

                            <i class="bi bi-router me-2"></i>

                            PPP Account

                        </h6>

                        ${tenantReview}

                        <div class="review-row">

                            <span>Username</span>

                            <strong>
                                ${escapeHtml(
                                    username.value
                                )}
                            </strong>

                        </div>

                        <div class="review-row">

                            <span>Package</span>

                            <strong>
                                ${escapeHtml(
                                    selectedOptionText(
                                        packageSelect
                                    )
                                )}
                            </strong>

                        </div>

                        <div class="review-row">

                            <span>Router NAS</span>

                            <strong>
                                ${escapeHtml(
                                    selectedOptionText(
                                        nasSelect
                                    )
                                )}
                            </strong>

                        </div>

                    </div>

                    <div class="review-card">

                        <h6 class="review-title">

                            <i class="bi bi-person me-2"></i>

                            Customer

                        </h6>

                        <div class="review-row">

                            <span>Full Name</span>

                            <strong>
                                ${escapeHtml(
                                    fullName.value
                                )}
                            </strong>

                        </div>

                        <div class="review-row">

                            <span>WhatsApp</span>

                            <strong>
                                ${escapeHtml(
                                    phone.value
                                )}
                            </strong>

                        </div>

                        <div class="review-row">

                            <span>Address</span>

                            <strong>
                                ${escapeHtml(
                                    address.value
                                )}
                            </strong>

                        </div>

                    </div>

                    <div class="review-card">

                        <h6 class="review-title">

                            <i class="bi bi-credit-card me-2"></i>

                            Billing

                        </h6>

                        <div class="review-row">

                            <span>Payment Type</span>

                            <strong>
                                ${escapeHtml(
                                    paymentType.value
                                )}
                            </strong>

                        </div>

                        <div class="review-row">

                            <span>Billing Period</span>

                            <strong>
                                ${escapeHtml(
                                    billingPeriod.value
                                )}
                            </strong>

                        </div>

                        <div class="review-row">

                            <span>Activation Date</span>

                            <strong>
                                ${escapeHtml(
                                    activationDate.value
                                )}
                            </strong>

                        </div>

                    </div>

                </div>

            `;
        }

        username.addEventListener(
            'input',
            function () {

                clearTimeout(
                    usernameTimer
                );

                usernameAvailable = false;

                const value =
                    username.value.trim();

                if (value.length < 3) {

                    usernameStatus.innerHTML =
                        '<span class="text-muted">Minimal 3 karakter</span>';

                    return;
                }

                if (
                    isSuperAdmin
                    && !selectedAccountId()
                ) {

                    usernameStatus.innerHTML =
                        '<span class="text-danger">Pilih tenant terlebih dahulu.</span>';

                    return;
                }

                usernameStatus.innerHTML =
                    '<span class="text-muted">Checking username...</span>';

                usernameTimer = setTimeout(
                    async function () {

                        try {

                            const response =
                                await fetch(
                                    '/provisioning/validate-username',
                                    {
                                        method:
                                            'POST',

                                        headers: {
                                            'Content-Type':
                                                'application/json',

                                            'Accept':
                                                'application/json',

                                            'X-CSRF-TOKEN':
                                                csrfToken
                                        },

                                        body:
                                            JSON.stringify({
                                                username:
                                                    value,

                                                account_id:
                                                    selectedAccountId()
                                            })
                                    }
                                );

                            const result =
                                await parseResponse(
                                    response
                                );

                            usernameAvailable =
                                response.ok
                                && Boolean(
                                    result.available
                                );

                            if (!response.ok) {
                                usernameStatus.innerHTML =
                                    `<span class="text-danger"><i class="bi bi-x-circle-fill me-1"></i>${escapeHtml(
                                        result.message
                                        || 'Gagal memeriksa username'
                                    )}</span>`;
                            } else {
                                usernameStatus.innerHTML =
                                    usernameAvailable
                                        ? '<span class="text-success"><i class="bi bi-check-circle-fill me-1"></i>Username Available</span>'
                                        : '<span class="text-danger"><i class="bi bi-x-circle-fill me-1"></i>Username Already Used pada tenant ini</span>';
                            }

                        } catch (error) {

                            usernameAvailable = false;

                            usernameStatus.innerHTML =
                                '<span class="text-danger">Failed to check username</span>';
                        }

                    },
                    500
                );
            }
        );

        async function loadPackagePreview()
        {
            packagePreview.innerHTML = '';

            if (!packageSelect.value) {
                return;
            }

            try {

                const accountId =
                    selectedAccountId();

                const query =
                    accountId
                        ? `?account_id=${encodeURIComponent(accountId)}`
                        : '';

                const response =
                    await fetch(
                        `/api/provisioning/package-preview/${packageSelect.value}${query}`,
                        {
                            headers: {
                                'Accept':
                                    'application/json'
                            }
                        }
                    );

                const result =
                    await parseResponse(
                        response
                    );

                if (!response.ok) {

                    throw new Error(
                        result.message
                        || 'Failed to load package'
                    );
                }

                packagePreview.innerHTML = `

                    <div class="preview-card">

                        <h6 class="fw-bold mb-3">

                            ${escapeHtml(
                                result.name
                            )}

                        </h6>

                        <div class="preview-row">

                            <span>Price</span>

                            <strong>
                                Rp ${formatRupiah(
                                    result.price
                                )}
                            </strong>

                        </div>

                        <div class="preview-row">

                            <span>Upload</span>

                            <strong>
                                ${escapeHtml(
                                    result.upload_rate
                                )}
                                Kbps
                            </strong>

                        </div>

                        <div class="preview-row">

                            <span>Download</span>

                            <strong>
                                ${escapeHtml(
                                    result.download_rate
                                )}
                                Kbps
                            </strong>

                        </div>

                        <div class="preview-row">

                            <span>MikroTik Profile</span>

                            <strong>
                                ${escapeHtml(
                                    result.mikrotik_profile
                                )}
                            </strong>

                        </div>

                    </div>

                `;

                await simulateBilling();

            } catch (error) {

                packagePreview.innerHTML = `

                    <div class="alert alert-danger mb-0">

                        ${escapeHtml(
                            error.message
                        )}

                    </div>

                `;
            }
        }

        async function simulateBilling()
        {
            if (
                !packageSelect.value
                || !activationDate.value
            ) {
                billingPreview.innerHTML = '';

                return;
            }

            try {

                const response =
                    await fetch(
                        '/api/provisioning/billing-simulation',
                        {
                            method:
                                'POST',

                            headers: {
                                'Content-Type':
                                    'application/json',

                                'Accept':
                                    'application/json',

                                'X-CSRF-TOKEN':
                                    csrfToken
                            },

                            body:
                                JSON.stringify({
                                    account_id:
                                        selectedAccountId(),

                                    service_package_id:
                                        packageSelect.value,

                                    billing_period:
                                        billingPeriod.value,

                                    activation_date:
                                        activationDate.value,

                                    vat_percent:
                                        vatPercent.value || 0,

                                    discount_amount:
                                        discountAmount.value || 0
                                })
                        }
                    );

                const result =
                    await parseResponse(
                        response
                    );

                if (!response.ok) {

                    throw new Error(
                        result.message
                        || 'Billing simulation failed'
                    );
                }

                billingPreview.innerHTML = `

                    <div class="preview-card">

                        <h6 class="fw-bold mb-3">

                            Billing Simulation

                        </h6>

                        <div class="preview-row">

                            <span>Package</span>

                            <strong>
                                Rp ${formatRupiah(
                                    result.package_price
                                )}
                            </strong>

                        </div>

                        <div class="preview-row">

                            <span>Prorata</span>

                            <strong>
                                Rp ${formatRupiah(
                                    result.prorata_amount
                                )}
                            </strong>

                        </div>

                        <div class="preview-row">

                            <span>VAT</span>

                            <strong>
                                Rp ${formatRupiah(
                                    result.vat_amount
                                )}
                            </strong>

                        </div>

                        <div class="preview-row">

                            <span>Discount</span>

                            <strong>
                                Rp ${formatRupiah(
                                    result.discount_amount
                                )}
                            </strong>

                        </div>

                        <div class="preview-total">

                            <span>Grand Total</span>

                            <strong>
                                Rp ${formatRupiah(
                                    result.grand_total
                                )}
                            </strong>

                        </div>

                    </div>

                `;

            } catch (error) {

                billingPreview.innerHTML = `

                    <div class="alert alert-danger mb-0">

                        ${escapeHtml(
                            error.message
                        )}

                    </div>

                `;
            }
        }

        async function submitCustomer()
        {
            if (submitting) {
                return;
            }

            submitting = true;

            nextButton.disabled = true;

            const originalButton =
                nextButton.innerHTML;

            nextButton.innerHTML = `

                <span
                    class="spinner-border spinner-border-sm me-2"
                ></span>

                Creating...

            `;

            const payload = {
                account: {
                    account_id:
                        selectedAccountId(),

                    service_type:
                        'PPPOE',

                    username:
                        username.value.trim(),

                    password:
                        password.value,

                    nas_id:
                        Number(
                            nasSelect.value
                        ),

                    nas_mode:
                        'SPECIFIC',

                    service_package_id:
                        Number(
                            packageSelect.value
                        )
                },

                customer: {
                    full_name:
                        fullName.value.trim(),

                    phone:
                        phone.value.trim(),

                    address:
                        address.value.trim()
                },

                billing: {
                    payment_type:
                        paymentType.value,

                    billing_period:
                        billingPeriod.value,

                    billing_type:
                        paymentType.value,

                    billing_mode:
                        billingPeriod.value,

                    activation_date:
                        activationDate.value,

                    vat_percent:
                        Number(
                            vatPercent.value || 0
                        ),

                    discount_amount:
                        Number(
                            discountAmount.value || 0
                        ),

                    generate_invoice:
                        true,

                    invoice_status:
                        'UNPAID'
                }
            };

            try {

                const response =
                    await fetch(
                        '/customers/provision',
                        {
                            method:
                                'POST',

                            headers: {
                                'Content-Type':
                                    'application/json',

                                'Accept':
                                    'application/json',

                                'X-CSRF-TOKEN':
                                    csrfToken
                            },

                            body:
                                JSON.stringify(
                                    payload
                                )
                        }
                    );

                const result =
                    await parseResponse(
                        response
                    );

                if (!response.ok) {

                    let errorMessage =
                        result.message
                        || 'Provisioning failed';

                    if (result.errors) {

                        errorMessage =
                            Object
                                .values(
                                    result.errors
                                )
                                .flat()
                                .join(' ');
                    }

                    throw new Error(
                        errorMessage
                    );
                }

                showToast(
                    'success',
                    result.message
                    || 'Customer created successfully'
                );

                setTimeout(
                    function () {
                        window.location.reload();
                    },
                    1200
                );

            } catch (error) {

                showToast(
                    'danger',
                    error.message
                );

                submitting = false;

                nextButton.disabled = false;

                nextButton.innerHTML =
                    originalButton;
            }
        }

        nextButton.addEventListener(
            'click',
            async function () {

                if (
                    !validateStep(
                        currentStep
                    )
                ) {
                    return;
                }

                if (
                    currentStep
                    < totalSteps
                ) {
                    showStep(
                        currentStep + 1
                    );

                    return;
                }

                await submitCustomer();
            }
        );

        prevButton.addEventListener(
            'click',
            function () {

                if (currentStep > 1) {

                    showStep(
                        currentStep - 1
                    );
                }
            }
        );

        document
            .querySelectorAll(
                '.step-btn-modern'
            )
            .forEach(
                function (button) {

                    button.addEventListener(
                        'click',
                        function () {

                            const targetStep =
                                Number(
                                    button.dataset.step
                                );

                            if (
                                targetStep
                                <= currentStep
                            ) {
                                showStep(
                                    targetStep
                                );

                                return;
                            }

                            if (
                                validateStep(
                                    currentStep
                                )
                            ) {
                                showStep(
                                    targetStep
                                );
                            }
                        }
                    );
                }
            );

        togglePassword.addEventListener(
            'click',
            function () {

                const showPassword =
                    password.type
                    === 'password';

                password.type =
                    showPassword
                        ? 'text'
                        : 'password';

                passwordIcon.className =
                    showPassword
                        ? 'bi bi-eye-slash'
                        : 'bi bi-eye';
            }
        );

        if (tenantSelect) {

            tenantSelect.addEventListener(
                'change',
                function () {
                    filterTenantResources();

                    if (
                        username.value
                            .trim()
                            .length >= 3
                    ) {
                        username.dispatchEvent(
                            new Event('input')
                        );
                    }
                }
            );

            filterTenantResources();
        }

        packageSelect.addEventListener(
            'change',
            loadPackagePreview
        );

        billingPeriod.addEventListener(
            'change',
            simulateBilling
        );

        activationDate.addEventListener(
            'change',
            simulateBilling
        );

        vatPercent.addEventListener(
            'input',
            simulateBilling
        );

        discountAmount.addEventListener(
            'input',
            simulateBilling
        );

        showStep(1);
    }
);

function showToast(
    type,
    message
) {
    const container =
        document.getElementById(
            'toastContainer'
        );

    const toast =
        document.createElement(
            'div'
        );

    toast.className =
        `modern-toast ${type}`;

    toast.innerHTML = `

        <div class="toast-icon">

            ${
                type === 'success'
                    ? '<i class="bi bi-check-circle-fill"></i>'
                    : '<i class="bi bi-exclamation-triangle-fill"></i>'
            }

        </div>

        <div class="toast-content"></div>

    `;

    toast
        .querySelector(
            '.toast-content'
        )
        .textContent =
            message ?? '';

    container.appendChild(
        toast
    );

    setTimeout(
        function () {

            toast.classList.add(
                'show-toast'
            );
        },
        100
    );

    setTimeout(
        function () {

            toast.classList.remove(
                'show-toast'
            );

            setTimeout(
                function () {
                    toast.remove();
                },
                400
            );
        },
        3500
    );
}

</script>

<style>

    #toastContainer {
        position: fixed;
        top: 25px;
        right: 25px;
        z-index: 99999;
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .modern-toast {
        min-width: 340px;
        max-width: 420px;
        padding: 18px 20px;
        border-radius: 22px;
        display: flex;
        align-items: center;
        gap: 15px;
        opacity: 0;
        transform: translateX(120%);
        transition: all 0.45s ease;
        box-shadow:
            0 10px 40px rgba(
                0,
                0,
                0,
                0.12
            );
    }

    .show-toast {
        opacity: 1;
        transform: translateX(0);
    }

    .modern-toast.success {
        background:
            linear-gradient(
                135deg,
                rgba(22, 163, 74, 0.95),
                rgba(21, 128, 61, 0.92)
            );
        color: #ffffff;
    }

    .modern-toast.danger,
    .modern-toast.warning {
        background:
            linear-gradient(
                135deg,
                rgba(220, 38, 38, 0.95),
                rgba(185, 28, 28, 0.92)
            );
        color: #ffffff;
    }

    .toast-icon {
        font-size: 28px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .toast-content {
        font-size: 14px;
        font-weight: 600;
        line-height: 1.6;
    }

    .section-card {
        padding: 30px;
        background: #ffffff;
        border: 1px solid #edf2f7;
        border-radius: 24px;
        box-shadow:
            0 5px 25px rgba(
                0,
                0,
                0,
                0.05
            );
    }

    .section-title {
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 10px;
        color: #0f172a;
        font-size: 18px;
        font-weight: 700;
    }

    .step-btn-modern {
        padding: 12px 22px;
        border: none;
        border-radius: 16px;
        background: #e2e8f0;
        color: #334155;
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 600;
    }

    .step-number {
        width: 25px;
        height: 25px;
        border-radius: 50%;
        background:
            rgba(
                255,
                255,
                255,
                0.45
            );
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
    }

    .completed-step {
        background:
            #16a34a !important;
        color:
            #ffffff !important;
    }

    .active-step {
        background:
            linear-gradient(
                135deg,
                #2563eb,
                #1d4ed8
            ) !important;
        color:
            #ffffff !important;
    }

    #provisioningForm .form-control,
    #provisioningForm .form-select {
        min-height: 52px;
        border: 1px solid #dbe3ee;
        border-radius: 14px;
    }

    #provisioningForm .form-control:focus,
    #provisioningForm .form-select:focus {
        border-color: #2563eb;
        box-shadow:
            0 0 0 0.2rem
            rgba(
                37,
                99,
                235,
                0.10
            );
    }

    #provisioningForm textarea {
        min-height: 110px;
        border-radius: 14px;
    }

    #provisioningForm label {
        margin-bottom: 8px;
        color: #334155;
        font-weight: 600;
    }

    .password-button {
        border-radius:
            0 14px 14px 0;
    }

    .back-btn {
        border: none;
        background: #fee2e2;
        color: #dc2626;
        font-weight: 600;
    }

    .back-btn:hover {
        background: #fecaca;
        color: #b91c1c;
    }

    .next-btn {
        border: none;
        background:
            linear-gradient(
                135deg,
                #2563eb,
                #1d4ed8
            );
        color: #ffffff;
        font-weight: 600;
    }

    .next-btn:hover {
        color: #ffffff;
        opacity: 0.95;
    }

    .next-btn:disabled {
        cursor: not-allowed;
        opacity: 0.55;
    }

    .create-btn {
        background:
            #16a34a !important;
        color:
            #ffffff !important;
    }

    .preview-card {
        padding: 18px;
        border: 1px solid #dbeafe;
        border-radius: 17px;
        background: #f8fbff;
    }

    .preview-row,
    .review-row {
        padding: 8px 0;
        border-bottom:
            1px solid #e7edf5;
        display: flex;
        justify-content:
            space-between;
        gap: 15px;
    }

    .preview-row:last-child,
    .review-row:last-child {
        border-bottom: none;
    }

    .preview-total {
        margin-top: 8px;
        padding-top: 14px;
        border-top:
            2px solid #dbeafe;
        display: flex;
        justify-content:
            space-between;
        color: #2563eb;
        font-size: 17px;
    }

    .review-grid {
        display: grid;
        grid-template-columns:
            repeat(
                3,
                minmax(0, 1fr)
            );
        gap: 18px;
    }

    .review-card {
        padding: 20px;
        border:
            1px solid #e6edf5;
        border-radius: 18px;
        background: #f8fafc;
    }

    .review-title {
        margin-bottom: 14px;
        color: #0f172a;
    }

    .review-row {
        flex-direction: column;
        gap: 3px;
    }

    .review-row span {
        color: #64748b;
        font-size: 12px;
    }

    .review-row strong {
        overflow-wrap: anywhere;
        color: #0f172a;
        font-size: 13px;
    }

    @media (max-width: 991px) {

        .review-grid {
            grid-template-columns:
                1fr;
        }
    }

    @media (max-width: 575px) {

        .step-btn-modern {
            padding: 10px 13px;
            font-size: 12px;
        }

        .step-number {
            display: none;
        }

        .section-card {
            padding: 22px;
        }

        .modern-toast {
            min-width: auto;
            width:
                calc(
                    100vw - 30px
                );
        }

        #toastContainer {
            right: 15px;
            left: 15px;
        }
    }

</style>