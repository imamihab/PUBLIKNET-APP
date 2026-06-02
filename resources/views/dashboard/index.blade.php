@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h3 class="fw-bold mb-1">

            Dashboard

        </h3>

        <div class="text-muted">

            Welcome back,
            {{ auth()->user()->name }}

        </div>

    </div>

    <div class="d-flex gap-2">

        <button class="btn btn-light rounded-4 px-4">

            <i class="bi bi-download"></i>

            Export Report

        </button>

        <button class="btn-primary-custom border-0">

            <i class="bi bi-plus-lg"></i>

            Quick Action

        </button>

    </div>

</div>

<!-- STATISTIC -->

<div class="row g-4 mb-4">

    <div class="col-md-3">

        <div class="dashboard-card">

            <div class="d-flex justify-content-between">

                <div>

                    <div class="dashboard-label">

                        Total Customer

                    </div>

                    <div class="dashboard-value">

                        {{ $totalCustomer }}

                    </div>

                    <div class="dashboard-growth text-success">

                        +12 this month

                    </div>

                </div>

                <div class="dashboard-icon bg-primary-subtle text-primary">

                    <i class="bi bi-people-fill"></i>

                </div>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="dashboard-card">

            <div class="d-flex justify-content-between">

                <div>

                    <div class="dashboard-label">

                        Online PPP

                    </div>

                    <div class="dashboard-value">

                        {{ $onlinePPP }}

                    </div>

                    <div class="dashboard-growth text-success">

                        Stable Connection

                    </div>

                </div>

                <div class="dashboard-icon bg-success-subtle text-success">

                    <i class="bi bi-wifi"></i>

                </div>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="dashboard-card">

            <div class="d-flex justify-content-between">

                <div>

                    <div class="dashboard-label">

                        Monthly Revenue

                    </div>

                    <div class="dashboard-value">

                        Rp {{ number_format($monthlyRevenue,0,',','.') }}

                    </div>

                    <div class="dashboard-growth text-primary">

                        Current Month

                    </div>

                </div>

                <div class="dashboard-icon bg-info-subtle text-info">

                    <i class="bi bi-cash-stack"></i>

                </div>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="dashboard-card">

            <div class="d-flex justify-content-between">

                <div>

                    <div class="dashboard-label">

                        Unpaid Invoice

                    </div>

                    <div class="dashboard-value">

                        {{ $unpaidInvoice }}

                    </div>

                    <div class="dashboard-growth text-danger">

                        Need Follow Up

                    </div>

                </div>

                <div class="dashboard-icon bg-danger-subtle text-danger">

                    <i class="bi bi-receipt"></i>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- SECOND ROW -->

<div class="row g-4 mb-4">

    <!-- REVENUE -->

    <div class="col-lg-8">

        <div class="content-card h-100">

            <div class="content-card-header d-flex justify-content-between align-items-center">

                <div>

                    Revenue Overview

                </div>

                <select class="form-select w-auto">

                    <option>

                        Last 6 Months

                    </option>

                </select>

            </div>

            <div class="content-card-body">

                <div
                    style="
                        height:300px;
                        background:
                            linear-gradient(
                                135deg,
                                #eff6ff,
                                #dbeafe
                            );
                        border-radius:20px;
                    "
                    class="d-flex align-items-center justify-content-center"
                >

                    <div class="text-center">

                        <i
                            class="bi bi-bar-chart-line"
                            style="
                                font-size:48px;
                                color:#2563eb;
                            "
                        ></i>

                        <div class="mt-3 text-muted">

                            Revenue Chart Placeholder

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- SYSTEM STATUS -->

    <div class="col-lg-4">

        <div class="content-card h-100">

            <div class="content-card-header">

                System Status

            </div>

            <div class="content-card-body">

                <div class="status-item">

                    <div class="status-dot bg-success"></div>

                    Radius Server

                    <span class="ms-auto text-success">

                        Online

                    </span>

                </div>

                <div class="status-item">

                    <div class="status-dot bg-success"></div>

                    WhatsApp Gateway

                    <span class="ms-auto text-success">

                        Connected

                    </span>

                </div>

                <div class="status-item">

                    <div class="status-dot bg-success"></div>

                    MikroTik NAS

                    <span class="ms-auto text-success">

                        Active

                    </span>

                </div>

                <div class="status-item">

                    <div class="status-dot bg-warning"></div>

                    Billing Scheduler

                    <span class="ms-auto text-warning">

                        Checking

                    </span>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- THIRD ROW -->

<div class="row g-4">

    <!-- RECENT PAYMENT -->

    <div class="col-lg-6">

        <div class="content-card">

            <div class="content-card-header">

                Recent Transactions

            </div>

            <<div class="content-card-body">

                @forelse($recentTransactions as $trx)

                <div class="recent-item">

                    <div>

                        <div class="fw-semibold">

                            {{ $trx->invoice->invoice_number ?? '-' }}

                        </div>

                        <small class="text-muted">

                            {{ $trx->customer->full_name ?? '-' }}

                        </small>

                    </div>

                    <div class="text-end">

                        <div class="fw-bold text-success">

                            Rp {{ number_format($trx->amount,0,',','.') }}

                        </div>

                        <small class="text-muted">

                            {{ $trx->status }}

                        </small>

                    </div>

                </div>

                @empty

                <div class="text-muted text-center py-4">

                    No transaction found

                </div>

                @endforelse

            </div>

        </div>

    </div>

    <!-- NEW CUSTOMER -->

<div class="col-lg-6">

    <div class="content-card">

        <div class="content-card-header">

            New Customers

        </div>

        <div class="content-card-body">

            @forelse($newCustomers as $service)

            <div class="recent-item">

                <div>

                    <div class="fw-semibold">

                        {{
                            optional(
                                $service->customer
                            )->full_name ?? '-'
                        }}

                    </div>

                    <small class="text-muted">

                        {{
                            $service->package_name
                            ?? '-'
                        }}

                    </small>

                </div>

                <span class="badge bg-primary">

                    New

                </span>

            </div>

            @empty

            <div class="text-muted text-center py-4">

                No customer found

            </div>

            @endforelse

        </div>

    </div>

</div>
</div>

<style>

.dashboard-card {

    background: white;

    border-radius: 22px;

    padding: 24px;

    box-shadow:
        0 4px 18px rgba(15,23,42,.05);

}

.dashboard-label {

    font-size: 14px;

    color: #64748b;

    margin-bottom: 8px;

}

.dashboard-value {

    font-size: 34px;

    font-weight: 800;

    color: #0f172a;

    line-height: 1;

}

.dashboard-growth {

    margin-top: 10px;

    font-size: 13px;

}

.dashboard-icon {

    width: 58px;

    height: 58px;

    border-radius: 18px;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 26px;

}

.status-item {

    display: flex;

    align-items: center;

    gap: 12px;

    padding: 14px 0;

    border-bottom: 1px solid #eef2f7;

}

.status-item:last-child {

    border-bottom: none;

}

.status-dot {

    width: 12px;

    height: 12px;

    border-radius: 50%;

}

.recent-item {

    display: flex;

    justify-content: space-between;

    align-items: center;

    padding: 16px 0;

    border-bottom: 1px solid #eef2f7;

}

.recent-item:last-child {

    border-bottom: none;

}

</style>

@endsection