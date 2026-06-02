@extends('portal.layouts.app')

@section('content')

<div class="row g-4">

    <!-- PPP STATUS -->

    <div class="col-md-3">

        <div class="dashboard-card">

            <div class="card-label">

                PPP Status

            </div>

            <div
                class="
                    card-value
                    {{
                        $pppOnline
                        ? 'status-online'
                        : 'text-danger'
                    }}
                "
            >

                {{
                    $pppOnline
                    ? 'ONLINE'
                    : 'OFFLINE'
                }}

            </div>

            <div class="mt-3 text-muted">

                PPP Username:
                <strong>

                    {{ $service?->username ?? '-' }}

                </strong>

            </div>

        </div>

    </div>

    <!-- MEMBER STATUS -->

    <div class="col-md-3">

        <div class="dashboard-card">

            <div class="card-label">

                Member Status

            </div>

           <div class="card-value">

    @if($service?->status == 'ACTIVE')

        <span class="badge bg-success px-4 py-2">

            ACTIVE

        </span>

    @elseif($service?->status == 'INACTIVE')

        <span class="badge bg-danger px-4 py-2">

            SUSPEND

        </span>

    @else

        <span class="badge bg-secondary px-4 py-2">

            {{ $service?->status ?? '-' }}

        </span>

    @endif

</div>

            <div class="mt-3 text-muted">

                Billing Service Status

            </div>

        </div>

    </div>

    <!-- PACKAGE -->

    <div class="col-md-3">

        <div class="dashboard-card">

            <div class="card-label">

                Active Package

            </div>

            <div class="card-value">

                {{
                    $service?->package_name
                    ?? '-'
                }}

            </div>

            <div class="mt-3 text-muted">

                Customer Package

            </div>

        </div>

    </div>

    <!-- INVOICE -->

    <div class="col-md-3">

        <div class="dashboard-card">

            <div class="card-label">

                Unpaid Invoice

            </div>

            <div class="card-value">

                {{ $unpaidInvoice }}

            </div>

            <div class="mt-3 text-muted">

                Pending Payment

            </div>

        </div>

    </div>

</div>

<!-- QUICK ACTION -->

<div class="dashboard-card mt-4">

    <div
        class="
            d-flex
            justify-content-between
            align-items-center
            flex-wrap
            gap-3
        "
    >

        <div>

            <h4 class="mb-2">

                Quick Action

            </h4>

            <p class="text-muted mb-0">

                Manage your internet service quickly

            </p>

        </div>

        <div class="d-flex gap-3 flex-wrap">

            <a
                href="#"
                class="quick-btn text-decoration-none"
            >

                <i class="bi bi-receipt"></i>

                Invoice

            </a>

            <a
                href="#"
                class="quick-btn text-decoration-none"
            >

                <i class="bi bi-headset"></i>

                Open Ticket

            </a>

            <a
                href="https://wa.me/628123456789"
                target="_blank"
                class="quick-btn text-decoration-none"
            >

                <i class="bi bi-whatsapp"></i>

                Support

            </a>

        </div>

    </div>

</div>

<!-- CUSTOMER INFO -->

<div class="dashboard-card mt-4">

    <h4 class="mb-4">

        Customer Information

    </h4>

    <div class="row g-4">

        <div class="col-md-6">

            <div class="text-muted mb-2">

                Customer Name

            </div>

            <div class="fw-bold">

                {{ $customer->full_name }}

            </div>

        </div>

        <div class="col-md-6">

            <div class="text-muted mb-2">

                Customer ID

            </div>

            <div class="fw-bold">

                {{ $customer->customer_code }}

            </div>

        </div>

        <div class="col-md-6">

            <div class="text-muted mb-2">

                Phone Number

            </div>

            <div class="fw-bold">

                {{ $customer->phone }}

            </div>

        </div>

        <div class="col-md-6">

            <div class="text-muted mb-2">

                Address

            </div>

            <div class="fw-bold">

                {{ $customer->address }}

            </div>

        </div>

    </div>

</div>

@endsection