@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h3 class="fw-bold mb-1">

            Customer Detail

        </h3>

        <div class="text-muted">

            PPP-DHCP Service Information

        </div>

    </div>

    <div>

        <a
            href="/dashboard"
            class="btn btn-outline-primary"
        >

            Back

        </a>

    </div>

</div>

<div class="row g-4">

    <!-- CUSTOMER -->

    <div class="col-md-4">

        <div class="content-card">

            <div class="content-card-header">

                Customer Profile

            </div>

            <div class="content-card-body">

                <div class="mb-3">

                    <div class="text-muted small">
                        Customer Name
                    </div>

                    <div class="fw-semibold">

                        {{ $service->customer->full_name }}

                    </div>

                </div>

                <div class="mb-3">

                    <div class="text-muted small">
                        Phone
                    </div>

                    <div>

                        {{ $service->customer->phone }}

                    </div>

                </div>

                <div class="mb-3">

                    <div class="text-muted small">
                        Address
                    </div>

                    <div>

                        {{ $service->customer->address }}

                    </div>

                </div>

                <div class="mb-3">

                    <div class="text-muted small">
                        Coordinate
                    </div>

                    <div>

                        {{ $service->customer->latitude }},
                        {{ $service->customer->longitude }}

                    </div>

                </div>

                <div>

                    <div class="text-muted small">
                        Status
                    </div>

                    @if($service->status === 'ACTIVE')

                        <span class="badge-online">

                            Active

                        </span>

                    @else

                        <span class="badge bg-danger">

                            {{ $service->status }}

                        </span>

                    @endif

                </div>

            </div>

        </div>

    </div>

    <!-- SERVICE -->

    <div class="col-md-4">

        <div class="content-card">

            <div class="content-card-header">

                PPP Service

            </div>

            <div class="content-card-body">

                <div class="mb-3">

                    <div class="text-muted small">
                        Username
                    </div>

                    <div class="fw-semibold">

                        {{ $service->username }}

                    </div>

                </div>

                <div class="mb-3">

                    <div class="text-muted small">
                        Package
                    </div>

                    <div>

                        {{ $service->package_name }}

                    </div>

                </div>

                <div class="mb-3">

                    <div class="text-muted small">
                        Billing Type
                    </div>

                    <div>

                        {{ $service->billing_type }}

                    </div>

                </div>

                <div class="mb-3">

                    <div class="text-muted small">
                        Billing Period
                    </div>

                    <div>

                        {{ $service->billing_period }}

                    </div>

                </div>

                <div class="mb-3">

                    <div class="text-muted small">
                        Activation Date
                    </div>

                    <div>

                        {{ $service->activation_date }}

                    </div>

                </div>

                <div>

                    <div class="text-muted small">
                        NAS Mode
                    </div>

                    <div>

                        {{ $service->nas_mode }}

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- BILLING -->

    <div class="col-md-4">

        <div class="content-card">

            <div class="content-card-header">

                Billing Information

            </div>

            <div class="content-card-body">

                <div class="mb-3">

                    <div class="text-muted small">
                        Package Price
                    </div>

                    <div class="fw-semibold">

                        Rp {{ number_format($service->price,0,',','.') }}

                    </div>

                </div>

                <div class="mb-3">

                    <div class="text-muted small">
                        VAT
                    </div>

                    <div>

                        {{ $service->vat_percent }}%

                    </div>

                </div>

                <div class="mb-3">

                    <div class="text-muted small">
                        Discount
                    </div>

                    <div>

                        Rp {{ number_format($service->discount_amount,0,',','.') }}

                    </div>

                </div>

                <div class="mb-3">

                    <div class="text-muted small">
                        Invoice Status
                    </div>

                    <div>

                        {{ $service->invoice_status }}

                    </div>

                </div>

                <div>

                    <div class="text-muted small">
                        Generate Invoice
                    </div>

                    <div>

                        {{ $service->generate_invoice ? 'YES' : 'NO' }}

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection