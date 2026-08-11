@if($errors->any())

    <div class="alert alert-danger alert-dismissible fade show" role="alert">

        <div class="d-flex align-items-start gap-2">

            <i class="bi bi-exclamation-triangle-fill mt-1"></i>

            <div>

                <div class="fw-semibold mb-1">
                    Data belum dapat disimpan
                </div>

                <ul class="mb-0 ps-3">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        </div>

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert"
            aria-label="Close"
        ></button>

    </div>

@endif

@php
    $selectedFeatures = old(
        'features',
        isset($subscriptionPlan)
            ? ($subscriptionPlan->features ?? [])
            : []
    );

    $currentBillingCycle = old(
        'billing_cycle',
        $subscriptionPlan->billing_cycle
            ?? 'MONTHLY'
    );

    $currentDurationMonths = old(
        'duration_months',
        $subscriptionPlan->duration_months
            ?? 1
    );

    $currentPrice = old(
        'price',
        $subscriptionPlan->price
            ?? 0
    );
@endphp

@push('styles')

<style>

    .plan-form-section {
        padding: 22px;
        border: 1px solid #e7edf5;
        border-radius: 18px;
        background: #ffffff;
    }

    .plan-form-section + .plan-form-section {
        margin-top: 20px;
    }

    .plan-section-heading {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 18px;
    }

    .plan-section-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        border-radius: 12px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 17px;
    }

    .plan-section-title {
        margin: 0;
        color: #0f172a;
        font-size: 16px;
        font-weight: 700;
    }

    .plan-section-subtitle {
        margin: 2px 0 0;
        color: #64748b;
        font-size: 12px;
    }

    .plan-field-label {
        margin-bottom: 7px;
        color: #334155;
        font-size: 13px;
        font-weight: 600;
    }

    .plan-field-hint {
        display: block;
        margin-top: 6px;
        color: #64748b;
        font-size: 12px;
    }

    .plan-feature-card {
        position: relative;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        height: 100%;
        padding: 14px;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #ffffff;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .plan-feature-card:hover {
        border-color: #93c5fd;
        background: #f8fbff;
        transform: translateY(-1px);
    }

    .plan-feature-card:has(.form-check-input:checked) {
        border-color: #60a5fa;
        background: #eff6ff;
        box-shadow: 0 4px 14px rgba(37, 99, 235, 0.08);
    }

    .plan-feature-card .form-check-input {
        flex: 0 0 auto;
        margin-top: 2px;
    }

    .plan-feature-card .form-check-label {
        color: #334155;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .plan-feature-card .feature-caption {
        display: block;
        margin-top: 3px;
        color: #64748b;
        font-size: 11px;
        font-weight: 400;
    }

    .plan-summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 18px;
    }

    .plan-summary-card {
        padding: 14px;
        border: 1px solid #e7edf5;
        border-radius: 14px;
        background: #f8fafc;
    }

    .plan-summary-label {
        margin-bottom: 4px;
        color: #64748b;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .04em;
    }

    .plan-summary-value {
        color: #0f172a;
        font-size: 16px;
        font-weight: 700;
    }

    .featured-plan-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 15px 16px;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #f8fafc;
    }

    .featured-plan-card .form-check {
        margin: 0;
    }

    @media (max-width: 991.98px) {
        .plan-summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 575.98px) {
        .plan-summary-grid {
            grid-template-columns: 1fr;
        }
    }

</style>

@endpush

<div class="plan-form-section">

    <div class="plan-section-heading">

        <div class="plan-section-icon">
            <i class="bi bi-box-seam"></i>
        </div>

        <div>

            <h5 class="plan-section-title">
                Plan Information
            </h5>

            <p class="plan-section-subtitle">
                Tentukan identitas, harga, siklus, dan batas penggunaan paket.
            </p>

        </div>

    </div>

    <div class="row g-3">

        <div class="col-md-6">

            <label class="plan-field-label">
                Plan Name
            </label>

            <input
                type="text"
                name="name"
                class="form-control @error('name') is-invalid @enderror"
                value="{{
                    old(
                        'name',
                        $subscriptionPlan->name ?? ''
                    )
                }}"
                placeholder="Contoh: Professional"
                required
            >

            @error('name')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

        </div>

        <div class="col-md-3">

            <label class="plan-field-label">
                Plan Code
            </label>

            <input
                type="text"
                name="code"
                class="form-control text-uppercase @error('code') is-invalid @enderror"
                value="{{
                    old(
                        'code',
                        $subscriptionPlan->code ?? ''
                    )
                }}"
                placeholder="PRO"
                required
            >

            @error('code')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

            <small class="plan-field-hint">
                Gunakan kode singkat dan unik.
            </small>

        </div>

        <div class="col-md-3">

            <label class="plan-field-label">
                Status
            </label>

            <select
                name="status"
                class="form-select @error('status') is-invalid @enderror"
                required
            >

                <option
                    value="ACTIVE"
                    @selected(
                        old(
                            'status',
                            $subscriptionPlan->status
                                ?? 'ACTIVE'
                        )
                        ===
                        'ACTIVE'
                    )
                >
                    ACTIVE
                </option>

                <option
                    value="INACTIVE"
                    @selected(
                        old(
                            'status',
                            $subscriptionPlan->status
                                ?? 'ACTIVE'
                        )
                        ===
                        'INACTIVE'
                    )
                >
                    INACTIVE
                </option>

            </select>

            @error('status')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

        </div>

        <div class="col-12">

            <label class="plan-field-label">
                Description
            </label>

            <textarea
                name="description"
                class="form-control @error('description') is-invalid @enderror"
                rows="3"
                placeholder="Jelaskan target pengguna dan manfaat utama paket ini."
            >{{ old(
                'description',
                $subscriptionPlan->description ?? ''
            ) }}</textarea>

            @error('description')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

        </div>

    </div>

</div>

<div class="plan-form-section">

    <div class="plan-section-heading">

        <div class="plan-section-icon">
            <i class="bi bi-cash-coin"></i>
        </div>

        <div>

            <h5 class="plan-section-title">
                Billing & Limits
            </h5>

            <p class="plan-section-subtitle">
                Atur harga, periode subscription, dan batas tenant.
            </p>

        </div>

    </div>

    <div class="plan-summary-grid">

        <div class="plan-summary-card">
            <div class="plan-summary-label">
                Price
            </div>
            <div class="plan-summary-value" id="summary-price">
                Rp {{ number_format((float) $currentPrice, 0, ',', '.') }}
            </div>
        </div>

        <div class="plan-summary-card">
            <div class="plan-summary-label">
                Billing Cycle
            </div>
            <div class="plan-summary-value" id="summary-cycle">
                {{ $currentBillingCycle }}
            </div>
        </div>

        <div class="plan-summary-card">
            <div class="plan-summary-label">
                Duration
            </div>
            <div class="plan-summary-value" id="summary-duration">
                {{ $currentDurationMonths }} Bulan
            </div>
        </div>

        <div class="plan-summary-card">
            <div class="plan-summary-label">
                Selected Features
            </div>
            <div class="plan-summary-value" id="summary-features">
                {{ count($selectedFeatures) }}
            </div>
        </div>

    </div>

    <div class="row g-3">

        <div class="col-md-4">

            <label class="plan-field-label">
                Price
            </label>

            <div class="input-group">

                <span class="input-group-text">
                    Rp
                </span>

                <input
                    type="number"
                    name="price"
                    id="plan-price"
                    class="form-control @error('price') is-invalid @enderror"
                    value="{{
                        old(
                            'price',
                            $subscriptionPlan->price ?? 0
                        )
                    }}"
                    min="0"
                    step="1"
                    required
                >

                @error('price')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>

        </div>

        <div class="col-md-4">

            <label class="plan-field-label">
                Billing Cycle
            </label>

            <select
                name="billing_cycle"
                id="billing-cycle"
                class="form-select @error('billing_cycle') is-invalid @enderror"
                required
            >

                @foreach([
                    'MONTHLY' => 1,
                    'QUARTERLY' => 3,
                    'SEMIANNUAL' => 6,
                    'YEARLY' => 12,
                ] as $cycle => $months)

                    <option
                        value="{{ $cycle }}"
                        data-months="{{ $months }}"
                        @selected(
                            old(
                                'billing_cycle',
                                $subscriptionPlan
                                    ->billing_cycle
                                    ?? 'MONTHLY'
                            )
                            ===
                            $cycle
                        )
                    >
                        {{ $cycle }}
                    </option>

                @endforeach

            </select>

            @error('billing_cycle')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

        </div>

        <div class="col-md-4">

            <label class="plan-field-label">
                Duration Months
            </label>

            <input
                type="number"
                name="duration_months"
                id="duration-months"
                class="form-control @error('duration_months') is-invalid @enderror"
                value="{{
                    old(
                        'duration_months',
                        $subscriptionPlan
                            ->duration_months
                            ?? 1
                    )
                }}"
                min="1"
                max="120"
                required
            >

            @error('duration_months')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

        </div>

        <div class="col-md-4">

            <label class="plan-field-label">
                Max Customers
            </label>

            <input
                type="number"
                name="max_customers"
                class="form-control @error('max_customers') is-invalid @enderror"
                value="{{
                    old(
                        'max_customers',
                        $subscriptionPlan
                            ->max_customers
                            ?? ''
                    )
                }}"
                min="1"
                placeholder="Kosong = unlimited"
            >

            @error('max_customers')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

        </div>

        <div class="col-md-4">

            <label class="plan-field-label">
                Max Internal Users
            </label>

            <input
                type="number"
                name="max_users"
                class="form-control @error('max_users') is-invalid @enderror"
                value="{{
                    old(
                        'max_users',
                        $subscriptionPlan
                            ->max_users
                            ?? ''
                    )
                }}"
                min="1"
                placeholder="Kosong = unlimited"
            >

            @error('max_users')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

        </div>

        <div class="col-md-4">

            <label class="plan-field-label">
                Sort Order
            </label>

            <input
                type="number"
                name="sort_order"
                class="form-control @error('sort_order') is-invalid @enderror"
                value="{{
                    old(
                        'sort_order',
                        $subscriptionPlan
                            ->sort_order
                            ?? 0
                    )
                }}"
                min="0"
            >

            @error('sort_order')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror

        </div>

    </div>

</div>

<div class="plan-form-section">

    <div class="plan-section-heading">

        <div class="plan-section-icon">
            <i class="bi bi-grid-1x2"></i>
        </div>

        <div>

            <h5 class="plan-section-title">
                Plan Features
            </h5>

            <p class="plan-section-subtitle">
                Pilih fitur yang dapat digunakan tenant pada paket ini.
            </p>

        </div>

    </div>

    <div class="row g-3">

        @foreach($featureOptions as $feature)

            @php
                $featureId =
                    'feature-'
                    . \Illuminate\Support\Str::slug(
                        $feature
                    );
            @endphp

            <div class="col-md-6 col-lg-4">

                <label
                    class="plan-feature-card"
                    for="{{ $featureId }}"
                >

                    <input
                        type="checkbox"
                        name="features[]"
                        value="{{ $feature }}"
                        class="form-check-input feature-checkbox"
                        id="{{ $featureId }}"
                        @checked(
                            in_array(
                                $feature,
                                $selectedFeatures,
                                true
                            )
                        )
                    >

                    <span>

                        <span class="form-check-label">
                            {{ $feature }}
                        </span>

                        <span class="feature-caption">
                            Aktifkan akses modul ini untuk tenant.
                        </span>

                    </span>

                </label>

            </div>

        @endforeach

    </div>

</div>

<div class="plan-form-section">

    <div class="featured-plan-card">

        <div>

            <div class="fw-semibold text-dark">
                Paket Unggulan
            </div>

            <div class="small text-muted">
                Tandai paket ini agar lebih menonjol pada daftar subscription.
            </div>

        </div>

        <div class="form-check form-switch">

            <input
                type="checkbox"
                name="is_featured"
                value="1"
                class="form-check-input"
                id="is-featured"
                @checked(
                    old(
                        'is_featured',
                        $subscriptionPlan
                            ->is_featured
                            ?? false
                    )
                )
            >

            <label
                class="form-check-label"
                for="is-featured"
            >
                Featured
            </label>

        </div>

    </div>

</div>

@push('scripts')

<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {

        const billingCycle =
            document.getElementById(
                'billing-cycle'
            );

        const durationMonths =
            document.getElementById(
                'duration-months'
            );

        const planPrice =
            document.getElementById(
                'plan-price'
            );

        const summaryPrice =
            document.getElementById(
                'summary-price'
            );

        const summaryCycle =
            document.getElementById(
                'summary-cycle'
            );

        const summaryDuration =
            document.getElementById(
                'summary-duration'
            );

        const summaryFeatures =
            document.getElementById(
                'summary-features'
            );

        const featureCheckboxes =
            document.querySelectorAll(
                '.feature-checkbox'
            );

        const formatRupiah =
            function (value) {
                return new Intl.NumberFormat(
                    'id-ID',
                    {
                        style: 'currency',
                        currency: 'IDR',
                        maximumFractionDigits: 0,
                    }
                ).format(
                    Number(value || 0)
                );
            };

        const updateSummary =
            function () {

                if (summaryPrice) {
                    summaryPrice.textContent =
                        formatRupiah(
                            planPrice?.value
                        );
                }

                if (summaryCycle) {
                    summaryCycle.textContent =
                        billingCycle?.value
                        ?? '-';
                }

                if (summaryDuration) {
                    summaryDuration.textContent =
                        (
                            durationMonths?.value
                            ?? 0
                        )
                        + ' Bulan';
                }

                if (summaryFeatures) {
                    summaryFeatures.textContent =
                        document.querySelectorAll(
                            '.feature-checkbox:checked'
                        ).length;
                }

            };

        billingCycle?.addEventListener(
            'change',
            function () {

                const option =
                    this.options[
                        this.selectedIndex
                    ];

                if (durationMonths) {
                    durationMonths.value =
                        option.dataset.months;
                }

                updateSummary();

            }
        );

        planPrice?.addEventListener(
            'input',
            updateSummary
        );

        durationMonths?.addEventListener(
            'input',
            updateSummary
        );

        featureCheckboxes.forEach(
            function (checkbox) {
                checkbox.addEventListener(
                    'change',
                    updateSummary
                );
            }
        );

        updateSummary();

    }
);

</script>

@endpush