@extends('layouts.app')


@push('styles')
<style>
    .invoice-page {
        padding: 4px 0 26px;
    }

    .invoice-hero {
        position: relative;
        overflow: hidden;
        margin-bottom: 22px;
        padding: 28px;
        border-radius: 22px;
        background:
            linear-gradient(
                135deg,
                #172554 0%,
                #1e3a8a 50%,
                #2563eb 100%
            );
        color: #ffffff;
        box-shadow:
            0 18px 40px rgba(37, 99, 235, .22);
    }

    .invoice-hero::before,
    .invoice-hero::after {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, .08);
        content: "";
    }

    .invoice-hero::before {
        top: -100px;
        right: 160px;
        width: 240px;
        height: 240px;
    }

    .invoice-hero::after {
        right: -55px;
        bottom: -130px;
        width: 300px;
        height: 300px;
    }

    .invoice-hero-content {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .invoice-hero-copy {
        min-width: 0;
    }

    .invoice-hero-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 11px;
        padding: 6px 10px;
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 999px;
        background: rgba(255, 255, 255, .10);
        color: rgba(255, 255, 255, .92);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .05em;
        text-transform: uppercase;
    }

    .invoice-page-title {
        margin: 0 0 7px;
        color: #ffffff;
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .invoice-page-subtitle {
        max-width: 720px;
        margin: 0;
        color: rgba(255, 255, 255, .76);
        font-size: 13px;
        line-height: 1.7;
    }

    .invoice-hero-summary {
        min-width: 280px;
        padding: 18px 20px;
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 17px;
        background: rgba(255, 255, 255, .12);
        backdrop-filter: blur(10px);
    }

    .invoice-hero-summary-label {
        margin-bottom: 5px;
        color: rgba(255, 255, 255, .68);
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .05em;
        text-transform: uppercase;
    }

    .invoice-hero-summary-value {
        margin-bottom: 6px;
        color: #ffffff;
        font-size: 24px;
        font-weight: 800;
    }

    .invoice-hero-summary-note {
        color: rgba(255, 255, 255, .70);
        font-size: 9px;
    }

    .invoice-toolbar {
        position: relative;
        z-index: 2;
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        margin-top: 20px;
        padding-top: 18px;
        border-top: 1px solid rgba(255, 255, 255, .13);
    }

    .invoice-toolbar .btn {
        min-height: 40px;
        border-radius: 11px;
        font-size: 11px;
        font-weight: 800;
    }

    .invoice-toolbar .btn-warning {
        border-color: #fbbf24;
        background: #fbbf24;
        color: #78350f;
    }

    .invoice-toolbar .btn-primary {
        border-color: rgba(255,255,255,.18);
        background: rgba(255,255,255,.14);
        color: #ffffff;
    }

    .invoice-toolbar .btn-primary:hover {
        border-color: #ffffff;
        background: #ffffff;
        color: #1d4ed8;
    }

    .invoice-card {
        overflow: hidden;
        border: 1px solid #e8edf3;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.05);
    }

    .invoice-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 18px 20px;
        border-bottom: 1px solid #eef2f7;
        background:
            linear-gradient(
                135deg,
                rgba(248, 250, 252, .98),
                rgba(255, 255, 255, .98)
            );
    }

    .invoice-card-heading {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .invoice-card-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        min-width: 42px;
        height: 42px;
        border-radius: 13px;
        background: #dbeafe;
        color: #2563eb;
        font-size: 19px;
    }

    .invoice-card-title {
        margin: 0;
        color: #0f172a;
        font-size: 16px;
        font-weight: 800;
    }

    .invoice-card-description {
        margin: 2px 0 0;
        color: #94a3b8;
        font-size: 12px;
    }

    .invoice-table {
        margin: 0;
    }

    .invoice-table thead th {
        padding: 13px 14px;
        border-bottom: 1px solid #e5e7eb;
        background: #f8fafc;
        color: #64748b;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .05em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .invoice-table tbody td {
        padding: 15px 14px;
        border-color: #f1f5f9;
        color: #334155;
        font-size: 13px;
        vertical-align: middle;
    }

    .invoice-table tbody tr:hover {
        background: #f8fbff;
    }

    .invoice-number {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #0f172a;
        font-weight: 800;
        white-space: nowrap;
    }

    .invoice-number-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        border-radius: 9px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 14px;
    }

    .invoice-customer {
        color: #0f172a;
        font-weight: 700;
    }

    .invoice-package {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 9px;
        border-radius: 9px;
        background: #f5f3ff;
        color: #6d28d9;
        font-size: 12px;
        font-weight: 700;
    }

    .invoice-period,
    .invoice-date,
    .invoice-payment {
        color: #64748b;
        white-space: nowrap;
    }

    .invoice-amount {
        color: #15803d;
        font-weight: 800;
        white-space: nowrap;
    }

    .invoice-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .invoice-status::before {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
        content: "";
    }

    .invoice-status-paid {
        background: #dcfce7;
        color: #15803d;
    }

    .invoice-status-overdue {
        background: #fee2e2;
        color: #b91c1c;
    }

    .invoice-status-unpaid {
        background: #fef3c7;
        color: #b45309;
    }

    .invoice-action-group {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
        min-width: 230px;
    }

    .invoice-action-group .btn {
        border-radius: 9px;
        white-space: nowrap;
    }

    .invoice-empty-state {
        padding: 54px 20px;
        text-align: center;
    }

    .invoice-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 64px;
        height: 64px;
        margin: 0 auto 14px;
        border-radius: 18px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 28px;
    }

    .invoice-empty-title {
        margin-bottom: 5px;
        color: #0f172a;
        font-size: 16px;
        font-weight: 800;
    }

    .invoice-empty-description {
        margin: 0;
        color: #94a3b8;
        font-size: 13px;
    }

    .invoice-toast-wrap {
        z-index: 9999;
    }

    .invoice-modal-content {
        overflow: hidden;
        border-radius: 22px;
    }

    .invoice-modal-header {
        padding: 20px 24px;
        border-bottom: 1px solid #eef2f7;
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #fff;
    }

    .invoice-modal-body {
        padding: 24px;
        background: #f8fafc;
    }

    .invoice-customer-list {
        max-height: 500px;
        overflow: auto;
        padding-right: 6px;
    }

    .invoice-customer-item {
        cursor: pointer;
        border: 1px solid #e8edf3 !important;
        border-radius: 14px;
        transition:
            border-color .18s ease,
            background-color .18s ease,
            transform .18s ease;
    }

    .invoice-customer-item:hover {
        transform: translateY(-1px);
        border-color: #bfdbfe !important;
        background: #f8fbff;
    }

    .invoice-preview-card {
        overflow: hidden;
        border: 1px solid #e8edf3;
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 8px 24px rgba(15, 23, 42, .05);
    }

    .invoice-preview-header {
        padding: 16px 18px;
        border-bottom: 1px solid #eef2f7;
        background: #f8fafc;
        color: #0f172a;
        font-weight: 800;
    }

    .invoice-preview-body {
        padding: 20px;
    }

    .invoice-preview-body .form-control,
    .invoice-preview-body .form-select {
        min-height: 46px;
        border-radius: 12px;
        border-color: #dbe3ee;
    }

    .invoice-cancel-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 50px;
        min-width: 50px;
        height: 50px;
        border-radius: 15px;
        background: #fee2e2;
        color: #dc2626;
        font-size: 22px;
    }


    .invoice-dashboard {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 16px;
    }

    .invoice-stat-card {
        position: relative;
        overflow: hidden;
        min-height: 112px;
        padding: 18px;
        border: 1px solid #e8edf3;
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 8px 24px rgba(15, 23, 42, .05);
    }

    .invoice-stat-card::after {
        position: absolute;
        right: -24px;
        bottom: -34px;
        width: 104px;
        height: 104px;
        border-radius: 50%;
        content: "";
    }

    .invoice-stat-unpaid::after { background: rgba(245, 158, 11, .15); }
    .invoice-stat-overdue::after { background: rgba(220, 38, 38, .12); }
    .invoice-stat-paid::after { background: rgba(22, 163, 74, .12); }
    .invoice-stat-total::after { background: rgba(37, 99, 235, .12); }

    .invoice-stat-label,
    .invoice-stat-value,
    .invoice-stat-amount {
        position: relative;
        z-index: 1;
    }

    .invoice-stat-label {
        margin-bottom: 7px;
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
    }

    .invoice-stat-value {
        margin-bottom: 5px;
        color: #0f172a;
        font-size: 26px;
        font-weight: 800;
        line-height: 1;
    }

    .invoice-stat-amount {
        color: #475569;
        font-size: 12px;
        font-weight: 700;
    }

    .invoice-control-panel {
        overflow: hidden;
        margin-bottom: 18px;
        border: 1px solid #e8edf3;
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 8px 24px rgba(15, 23, 42, .04);
    }

    .invoice-control-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        padding: 16px;
        border-bottom: 1px solid #eef2f7;
    }

    .invoice-control-actions .btn {
        min-width: 135px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 700;
    }

    .invoice-filter-row {
        display: grid;
        grid-template-columns:
            minmax(150px, .8fr)
            minmax(150px, .8fr)
            minmax(150px, .8fr)
            minmax(240px, 1.5fr);
        gap: 10px;
        padding: 14px 16px;
        background: #f8fafc;
    }

    .invoice-filter-control {
        min-height: 42px;
        border-color: #dbe3ee;
        border-radius: 10px;
        color: #334155;
        font-size: 13px;
    }

    .invoice-search-wrap { position: relative; }

    .invoice-search-wrap .bi-search {
        position: absolute;
        top: 50%;
        left: 13px;
        z-index: 2;
        color: #94a3b8;
        transform: translateY(-50%);
    }

    .invoice-search-wrap input {
        padding-left: 38px;
        padding-right: 40px;
    }

    .invoice-clear-filter {
        position: absolute;
        top: 50%;
        right: 8px;
        z-index: 2;
        width: 28px;
        height: 28px;
        padding: 0;
        border: 0;
        border-radius: 8px;
        background: transparent;
        color: #94a3b8;
        transform: translateY(-50%);
    }

    .invoice-clear-filter:hover {
        background: #e2e8f0;
        color: #334155;
    }


    .invoice-modal-content {
        overflow: hidden;
        border: 0 !important;
        border-radius: 24px !important;
        background: #ffffff;
        box-shadow: 0 28px 80px rgba(15, 23, 42, .24);
    }

    .invoice-modal-header {
        position: relative;
        overflow: hidden;
        padding: 22px 26px;
        border-bottom: 0;
        background:
            linear-gradient(
                135deg,
                #172554 0%,
                #1e3a8a 52%,
                #2563eb 100%
            );
        color: #ffffff;
    }

    .invoice-modal-header::after {
        position: absolute;
        top: -60px;
        right: -30px;
        width: 170px;
        height: 170px;
        border-radius: 50%;
        background: rgba(255,255,255,.08);
        content: "";
    }

    .invoice-modal-title-wrap {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .invoice-modal-title-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        min-width: 44px;
        height: 44px;
        border-radius: 13px;
        background: rgba(255,255,255,.14);
        font-size: 19px;
        backdrop-filter: blur(8px);
    }

    .invoice-modal-title-wrap h5 {
        margin: 0 0 3px;
        font-size: 18px;
        font-weight: 800;
    }

    .invoice-modal-title-wrap p {
        margin: 0;
        color: rgba(255,255,255,.72);
        font-size: 11px;
    }

    .invoice-modal-body {
        padding: 0;
        background: #f4f7fb;
    }

    .invoice-modal-layout {
        display: grid;
        grid-template-columns: 330px minmax(0, 1fr);
        min-height: 610px;
    }

    .invoice-customer-panel {
        padding: 22px;
        border-right: 1px solid #e6ebf2;
        background: #f8fafc;
    }

    .invoice-customer-panel-title {
        margin-bottom: 14px;
    }

    .invoice-customer-panel-title h6 {
        margin: 0 0 4px;
        color: #0f172a;
        font-size: 13px;
        font-weight: 800;
    }

    .invoice-customer-panel-title p {
        margin: 0;
        color: #94a3b8;
        font-size: 10px;
    }

    .invoice-customer-search {
        position: relative;
        margin-bottom: 15px;
    }

    .invoice-customer-search i {
        position: absolute;
        top: 50%;
        left: 13px;
        color: #94a3b8;
        transform: translateY(-50%);
    }

    .invoice-customer-search .form-control {
        min-height: 44px;
        padding-left: 38px;
        border: 1px solid #dbe3ee;
        border-radius: 12px;
        background: #ffffff;
        font-size: 12px;
    }

    .invoice-customer-list {
        max-height: 505px;
        overflow-y: auto;
        padding-right: 4px;
    }

    .invoice-customer-item {
        margin-bottom: 10px;
        border: 1px solid #e6ebf2 !important;
        border-radius: 14px !important;
        background: #ffffff;
        box-shadow: 0 5px 14px rgba(15,23,42,.04);
        transition:
            transform .18s ease,
            border-color .18s ease,
            box-shadow .18s ease;
    }

    .invoice-customer-item:hover {
        border-color: #93c5fd !important;
        transform: translateY(-1px);
        box-shadow: 0 10px 22px rgba(37,99,235,.10);
    }

    .invoice-customer-item .card-body {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 12px !important;
    }

    .invoice-customer-avatar-mini {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        min-width: 38px;
        height: 38px;
        border-radius: 11px;
        background: linear-gradient(135deg, #2563eb, #7c3aed);
        color: #ffffff;
        font-size: 13px;
        font-weight: 800;
    }

    .invoice-customer-meta {
        min-width: 0;
    }

    .invoice-customer-name {
        overflow: hidden;
        color: #0f172a;
        font-size: 12px;
        font-weight: 800;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .invoice-customer-username {
        color: #94a3b8;
        font-size: 10px;
    }

    .invoice-preview-panel {
        padding: 22px;
    }

    .invoice-preview-card {
        overflow: hidden;
        border: 1px solid #e6ebf2;
        border-radius: 18px;
        background: #ffffff;
        box-shadow: 0 10px 26px rgba(15,23,42,.05);
    }

    .invoice-preview-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 18px 20px;
        border-bottom: 1px solid #eef2f7;
        background: #ffffff;
    }

    .invoice-preview-header h6 {
        margin: 0 0 3px;
        color: #0f172a;
        font-size: 14px;
        font-weight: 800;
    }

    .invoice-preview-header p {
        margin: 0;
        color: #94a3b8;
        font-size: 10px;
    }

    .invoice-preview-header-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 17px;
    }

    .invoice-preview-body {
        padding: 20px;
    }

    .invoice-preview-body .form-label {
        margin-bottom: 7px;
        color: #475569;
        font-size: 10px;
        font-weight: 800;
    }

    .invoice-preview-body .form-control,
    .invoice-preview-body .form-select {
        min-height: 44px;
        border: 1px solid #dbe3ee;
        border-radius: 11px;
        background: #f8fafc;
        color: #334155;
        font-size: 11px;
    }

    .invoice-preview-body .form-control:focus,
    .invoice-preview-body .form-select:focus {
        border-color: #93c5fd;
        background: #ffffff;
        box-shadow: 0 0 0 .2rem rgba(37,99,235,.10);
    }

    .invoice-preview-summary {
        overflow: hidden;
        margin-top: 18px;
        border: 1px solid #e6ebf2;
        border-radius: 14px;
    }

    .invoice-preview-summary table {
        margin: 0;
    }

    .invoice-preview-summary thead th {
        padding: 11px 13px;
        background: #f8fafc;
        color: #64748b;
        font-size: 8px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .invoice-preview-summary tbody td,
    .invoice-preview-summary tfoot th {
        padding: 13px;
        border-color: #eef2f7;
        font-size: 10px;
    }

    .invoice-preview-total {
        color: #1d4ed8;
        font-size: 15px !important;
        font-weight: 800;
    }

    .invoice-create-action {
        display: flex;
        justify-content: flex-end;
        margin-top: 18px;
    }

    .invoice-create-action .btn {
        min-height: 44px;
        padding: 0 18px;
        border-radius: 11px;
        font-size: 11px;
        font-weight: 800;
        box-shadow: 0 10px 22px rgba(22,163,74,.18);
    }

    @media (max-width: 991.98px) {
        .invoice-hero-content {
            align-items: stretch;
            flex-direction: column;
        }

        .invoice-hero-summary {
            width: 100%;
            min-width: 0;
        }

        .invoice-dashboard,
        .invoice-filter-row {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 767.98px) {
        .invoice-hero {
            padding: 22px;
        }

        .invoice-page-title {
            font-size: 24px;
        }

        .invoice-toolbar .btn {
            flex: 1 1 100%;
        }

        .invoice-dashboard,
        .invoice-filter-row {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 991.98px) {
        .invoice-modal-layout {
            grid-template-columns: 1fr;
        }

        .invoice-customer-panel {
            border-right: 0;
            border-bottom: 1px solid #e6ebf2;
        }

        .invoice-customer-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            max-height: 260px;
            gap: 8px;
        }

        .invoice-customer-item {
            margin-bottom: 0;
        }
    }

    @media (max-width: 575.98px) {
        .invoice-modal-header {
            padding: 18px;
        }

        .invoice-customer-panel,
        .invoice-preview-panel {
            padding: 16px;
        }

        .invoice-customer-list {
            grid-template-columns: 1fr;
        }
    }

</style>
@endpush

@section('content')

<div class="container-fluid invoice-page">
    @if(session('success'))

    <div class="position-fixed top-0 end-0 p-3 invoice-toast-wrap">

        <div
            id="successToast"
            class="toast align-items-center text-bg-success border-0 show"
            role="alert"
        >

            <div class="d-flex">

                <div class="toast-body">

                    {{ session('success') }}

                </div>

                <button
                    type="button"
                    class="btn-close btn-close-white me-2 m-auto"
                    data-bs-dismiss="toast"
                ></button>

            </div>

        </div>

    </div>

@endif

    <form
    id="bulkReminderForm"
    method="POST"
    action="/billing/invoice/bulk-reminder"
>

    @csrf

</form>


    

    @php
        $invoiceCollection = collect($invoices);

        $totalUnpaidCount = $invoiceCollection->where('status', 'UNPAID')->count();
        $totalUnpaidAmount = $invoiceCollection->where('status', 'UNPAID')->sum('amount');

        $totalOverdueCount = $invoiceCollection->where('status', 'OVERDUE')->count();
        $totalOverdueAmount = $invoiceCollection->where('status', 'OVERDUE')->sum('amount');

        $totalPaidCount = $invoiceCollection->where('status', 'PAID')->count();
        $totalPaidAmount = $invoiceCollection->where('status', 'PAID')->sum('amount');

        $totalInvoiceCount = $invoiceCollection->count();
        $totalInvoiceAmount = $invoiceCollection->sum('amount');

        $invoiceTypes = $invoiceCollection
            ->map(fn ($invoice) => $invoice->service->billing_type ?? '-')
            ->filter(fn ($value) => filled($value))
            ->unique()
            ->sort()
            ->values();

        $paymentMethods = $invoiceCollection
            ->pluck('payment_method')
            ->filter(fn ($value) => filled($value))
            ->unique()
            ->sort()
            ->values();
    @endphp

    <section class="invoice-hero">

        <div class="invoice-hero-content">

            <div class="invoice-hero-copy">

                <div class="invoice-hero-eyebrow">
                    <i class="bi bi-receipt-cutoff"></i>
                    Billing Management
                </div>

                <h1 class="invoice-page-title">
                    Invoice Management
                </h1>

                <p class="invoice-page-subtitle">
                    Kelola seluruh invoice pelanggan, pembayaran, reminder,
                    status tagihan, dan pembuatan invoice manual.
                </p>

            </div>

            <div class="invoice-hero-summary">

                <div class="invoice-hero-summary-label">
                    Total Invoice Value
                </div>

                <div class="invoice-hero-summary-value">
                    Rp {{
                        number_format(
                            (float) $totalInvoiceAmount,
                            0,
                            ',',
                            '.'
                        )
                    }}
                </div>

                <div class="invoice-hero-summary-note">
                    {{ number_format($totalInvoiceCount) }}
                    invoice tercatat
                </div>

            </div>

        </div>

        <div class="invoice-toolbar">

            <button
                class="btn btn-warning"
                type="submit"
                form="bulkReminderForm"
            >
                <i class="bi bi-whatsapp me-1"></i>
                WA Reminder
            </button>

            <button
                type="button"
                class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#generateInvoiceModal"
            >
                <i class="bi bi-plus-circle me-1"></i>
                Generate Invoice
            </button>

        </div>

    </section>

    <div class="invoice-dashboard">
        <div class="invoice-stat-card invoice-stat-unpaid">
            <div class="invoice-stat-label">Total Unpaid</div>
            <div class="invoice-stat-value">{{ number_format($totalUnpaidCount) }}</div>
            <div class="invoice-stat-amount">
                Rp {{ number_format($totalUnpaidAmount, 0, ',', '.') }}
            </div>
        </div>

        <div class="invoice-stat-card invoice-stat-overdue">
            <div class="invoice-stat-label">Total Overdue</div>
            <div class="invoice-stat-value">{{ number_format($totalOverdueCount) }}</div>
            <div class="invoice-stat-amount">
                Rp {{ number_format($totalOverdueAmount, 0, ',', '.') }}
            </div>
        </div>

        <div class="invoice-stat-card invoice-stat-paid">
            <div class="invoice-stat-label">Total Paid</div>
            <div class="invoice-stat-value">{{ number_format($totalPaidCount) }}</div>
            <div class="invoice-stat-amount">
                Rp {{ number_format($totalPaidAmount, 0, ',', '.') }}
            </div>
        </div>

        <div class="invoice-stat-card invoice-stat-total">
            <div class="invoice-stat-label">Total Invoice</div>
            <div class="invoice-stat-value">{{ number_format($totalInvoiceCount) }}</div>
            <div class="invoice-stat-amount">
                Rp {{ number_format($totalInvoiceAmount, 0, ',', '.') }}
            </div>
        </div>
    </div>

    <div class="invoice-control-panel">
        <div class="invoice-filter-row">
            <select
                id="invoiceStatusFilter"
                class="form-select invoice-filter-control"
            >
                <option value="">Semua Status</option>
                <option value="PAID">PAID</option>
                <option value="UNPAID">UNPAID</option>
                <option value="OVERDUE">OVERDUE</option>
            </select>

            <select
                id="invoiceTypeFilter"
                class="form-select invoice-filter-control"
            >
                <option value="">Semua Billing Type</option>

                @foreach($invoiceTypes as $invoiceType)
                    <option value="{{ strtoupper($invoiceType) }}">
                        {{ $invoiceType }}
                    </option>
                @endforeach
            </select>

            <select
                id="invoiceMethodFilter"
                class="form-select invoice-filter-control"
            >
                <option value="">Semua Payment Method</option>

                @foreach($paymentMethods as $paymentMethod)
                    <option value="{{ strtoupper($paymentMethod) }}">
                        {{ $paymentMethod }}
                    </option>
                @endforeach
            </select>

            <div class="invoice-search-wrap">
                <i class="bi bi-search"></i>

                <input
                    type="text"
                    id="invoiceSearchInput"
                    class="form-control invoice-filter-control"
                    placeholder="Cari invoice, customer, paket..."
                >

                <button
                    type="button"
                    class="invoice-clear-filter"
                    id="clearInvoiceFilters"
                    title="Reset filter"
                >
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        </div>
    </div>

    <div class="invoice-card">

        <div class="invoice-card-header">
            <div class="invoice-card-heading">
                <div class="invoice-card-icon">
                    <i class="bi bi-receipt"></i>
                </div>

                <div>
                    <h5 class="invoice-card-title">
                        Daftar Invoice
                    </h5>

                    <p class="invoice-card-description">
                        Kelola tagihan, pembayaran, reminder, dan pembatalan invoice.
                    </p>
                </div>
            </div>
        </div>

        <div class="table-responsive">

                <table class="table invoice-table align-middle">

                   <thead>

                            <tr>

                                <th width="40">

                                    <input
                                        type="checkbox"
                                        id="select-all"
                                    >

                                </th>

                                <th>Invoice No</th>
                                <th>Customer</th>
                                <th>Paket</th>
                                <th>Period</th>
                                <th>Amount</th>
                                <th>Due Date</th>
                                <th>Status</th>
                                <th>Payment</th>
                                <th>Action</th>

                            </tr>

                        </thead>

                    <tbody>

                        @forelse($invoices as $invoice)

                            <tr
                                class="invoice-data-row"
                                data-status="{{ strtoupper($invoice->status ?? '') }}"
                                data-type="{{ strtoupper($invoice->service->billing_type ?? '') }}"
                                data-method="{{ strtoupper($invoice->payment_method ?? '') }}"
                                data-search="{{
                                    strtolower(
                                        implode(
                                            ' ',
                                            [
                                                $invoice->invoice_number,
                                                $invoice->customer->full_name ?? '',
                                                $invoice->service->package_name ?? '',
                                                $invoice->period ?? '',
                                                $invoice->payment_method ?? '',
                                            ]
                                        )
                                    )
                                }}"
                            >
                                <td>

                                    <input
                                        type="checkbox"
                                        name="invoice_ids[]"
                                        value="{{ $invoice->id }}"
                                        class="invoice-checkbox"
                                        form="bulkReminderForm"
                                    >

                                    

                                </td>



                                <td>

                                    <span class="invoice-number">
                                        <span class="invoice-number-icon">
                                            <i class="bi bi-receipt-cutoff"></i>
                                        </span>

                                        {{ $invoice->invoice_number }}
                                    </span>

                                </td>

                                <td>

                                    <span class="invoice-customer">{{ $invoice->customer->full_name ?? '-' }}</span>

                                </td>

                                <td>

                                    <span class="invoice-package"><i class="bi bi-box-seam"></i>{{ $invoice->service->package_name ?? '-' }}</span>

                                </td>

                                <td>

                                    <span class="invoice-period">{{ $invoice->period }}</span>

                                </td>

                                <td>

                                    <span class="invoice-amount">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</span>

                                </td>

                                <td>

                                    <span class="invoice-date">{{ $invoice->due_date }}</span>

                                </td>

                                <td>

                                    @if($invoice->status == 'PAID')

                                        <span class="invoice-status invoice-status-paid">

                                            PAID

                                        </span>

                                    @elseif($invoice->status == 'OVERDUE')

                                        <span class="invoice-status invoice-status-overdue">

                                            OVERDUE

                                        </span>

                                    @else

                                        <span class="invoice-status invoice-status-unpaid">

                                            UNPAID

                                        </span>

                                    @endif

                                </td>

                                <td>

                                    <span class="invoice-payment">{{ $invoice->payment_method ?? '-' }}</span>

                                </td>

                                 <td>

                                    <div class="invoice-action-group">

                                        <a
                                            href="/billing/invoice/{{ $invoice->id }}"
                                            class="btn btn-primary btn-sm"
                                        >

                                            Detail

                                        </a>

                                        @if($invoice->status != 'PAID')

                                            <a
                                                href="{{ route(
                                                    'public.payment.show',
                                                    $invoice->invoice_number
                                                ) }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="btn btn-outline-primary btn-sm"
                                                title="Buka halaman pembayaran customer"
                                            >
                                                <i class="bi bi-link-45deg"></i>
                                                Payment Link
                                            </a>

                                            <form
                                                method="POST"
                                                action="{{ route(
                                                    'billing.invoice.pay',
                                                    $invoice->id
                                                ) }}"
                                            >

                                                @csrf

                                                <button
                                                    class="btn btn-success btn-sm"
                                                >

                                                    Pay Invoice

                                                </button>

                                            </form>

                                            <form
                                                action="/billing/invoice/{{ $invoice->id }}/send-reminder"
                                                method="POST"
                                                class="d-inline"
                                            >

                                                @csrf

                                                <button
                                                    class="btn btn-warning btn-sm rounded-3"
                                                >

                                                    <i class="bi bi-whatsapp"></i>

                                                    Reminder

                                                </button>

                                            </form>

                                        @endif

                                        <form
                                                method="POST"
                                                action="/billing/invoice/cancel/{{ $invoice->id }}"
                                            >

                                                @csrf

                                                @method('DELETE')

                                                <button
                                                    type="button"
                                                    class="btn btn-danger btn-sm"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#cancelInvoiceModal{{ $invoice->id }}"
                                                >

                                                    Cancel

                                                </button>

                                            </form>
                                            <div
                                                class="modal fade"
                                                id="cancelInvoiceModal{{ $invoice->id }}"
                                                tabindex="-1"
                                            >

                                                <div class="modal-dialog modal-dialog-centered">

                                                    <div class="modal-content border-0 shadow-lg invoice-modal-content">

                                                        <div class="modal-header border-0 pb-0">
                                                            <div class="d-flex align-items-center gap-3">
                                                                <div class="invoice-cancel-icon">
                                                                    <i class="bi bi-x-octagon-fill"></i>
                                                                </div>

                                                                <div>
                                                                    <h5 class="modal-title fw-bold mb-1">

                                                                Cancel Invoice

                                                                    </h5>

                                                                    <div class="small text-muted">
                                                                        Pembatalan invoice
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <button
                                                                type="button"
                                                                class="btn-close"
                                                                data-bs-dismiss="modal"
                                                            ></button>

                                                        </div>

                                                        <div class="modal-body">

                                                            <p class="mb-1">

                                                                Are you sure want to cancel
                                                                this invoice?

                                                            </p>

                                                            <small class="text-muted">

                                                                This action cannot be undone.

                                                            </small>

                                                        </div>

                                                        <div class="modal-footer border-0">

                                                            <button
                                                                type="button"
                                                                class="btn btn-light"
                                                                data-bs-dismiss="modal"
                                                            >

                                                                Close

                                                            </button>

                                                            <form
                                                                method="POST"
                                                                action="/billing/invoice/cancel/{{ $invoice->id }}"
                                                            >

                                                                @csrf

                                                                @method('DELETE')

                                                                <button
                                                                    type="submit"
                                                                    class="btn btn-danger"
                                                                >

                                                                    Yes, Cancel Invoice

                                                                </button>

                                                            </form>

                                                        </div>

                                                    </div>

                                                </div>

                                            </div>

                                    </div>
                                </td>
                                

                            </tr>

                        <tr
                            id="invoiceFilterEmptyRow"
                            style="display:none;"
                        >
                            <td colspan="10">
                                <div class="invoice-empty-state">
                                    <div class="invoice-empty-icon">
                                        <i class="bi bi-search"></i>
                                    </div>

                                    <div class="invoice-empty-title">
                                        Data tidak ditemukan
                                    </div>

                                    <p class="invoice-empty-description">
                                        Tidak ada invoice yang sesuai dengan filter.
                                    </p>
                                </div>
                            </td>
                        </tr>

                        @empty

                            <tr>

                                <td colspan="10">
                                    <div class="invoice-empty-state">
                                        <div class="invoice-empty-icon">
                                            <i class="bi bi-receipt"></i>
                                        </div>

                                        <div class="invoice-empty-title">
                                            Belum ada invoice
                                        </div>

                                        <p class="invoice-empty-description">
                                            Data invoice akan tampil di halaman ini.
                                        </p>
                                    </div>
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<div
    class="modal fade"
    id="generateInvoiceModal"
    tabindex="-1"
>
    <div class="modal-dialog modal-xl modal-dialog-centered">

        <div class="modal-content invoice-modal-content">

            <div class="modal-header invoice-modal-header">

                <div class="invoice-modal-title-wrap">

                    <div class="invoice-modal-title-icon">
                        <i class="bi bi-receipt-cutoff"></i>
                    </div>

                    <div>
                        <h5>Generate Manual Invoice</h5>
                        <p>Pilih customer dan buat invoice layanan secara manual.</p>
                    </div>

                </div>

                <button
                    type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="modal"
                ></button>

            </div>

            <div class="modal-body invoice-modal-body">

                <div class="invoice-modal-layout">

                    <aside class="invoice-customer-panel">

                        <div class="invoice-customer-panel-title">
                            <h6>Pilih Customer</h6>
                            <p>Cari berdasarkan nama atau PPP username.</p>
                        </div>

                        <div class="invoice-customer-search">
                            <i class="bi bi-search"></i>

                            <input
                                type="text"
                                class="form-control"
                                id="customerSearch"
                                placeholder="Search customer..."
                            >
                        </div>

                        <div
                            id="customerList"
                            class="invoice-customer-list"
                        >

                            @foreach($services as $service)

                                <div
                                    class="card customer-item invoice-customer-item"
                                    onclick="selectCustomer(
                                        '{{ $service->id }}',
                                        '{{ $service->customer->full_name }}',
                                        '{{ $service->username }}',
                                        '{{ $service->billing_type }}',
                                        '{{ $service->package_name }}',
                                        '{{ $service->price }}',
                                        '{{ $service->customer_id }}'
                                    )"
                                >
                                    <div class="card-body">

                                        <div class="invoice-customer-avatar-mini">
                                            {{
                                                strtoupper(
                                                    mb_substr(
                                                        trim(
                                                            $service->customer->full_name
                                                        ),
                                                        0,
                                                        1
                                                    )
                                                )
                                            }}
                                        </div>

                                        <div class="invoice-customer-meta">

                                            <div class="invoice-customer-name">
                                                {{ $service->customer->full_name }}
                                            </div>

                                            <div class="invoice-customer-username">
                                                {{ $service->username }}
                                            </div>

                                        </div>

                                    </div>
                                </div>

                            @endforeach

                        </div>

                    </aside>

                    <section class="invoice-preview-panel">

                        <form
                            method="POST"
                            action="/billing/invoice/manual-generate"
                        >
                            @csrf

                            <input
                                type="hidden"
                                name="service_id"
                                id="service_id"
                            >

                            <input
                                type="hidden"
                                id="base_amount"
                            >

                            <div class="invoice-preview-card">

                                <div class="invoice-preview-header">

                                    <div>
                                        <h6>Invoice Preview</h6>
                                        <p>Lengkapi informasi sebelum membuat invoice.</p>
                                    </div>

                                    <div class="invoice-preview-header-icon">
                                        <i class="bi bi-file-earmark-text"></i>
                                    </div>

                                </div>

                                <div class="invoice-preview-body">

                                    <div class="row g-3">

                                        <div class="col-md-6">
                                            <label class="form-label">
                                                Customer ID
                                            </label>

                                            <input
                                                type="text"
                                                id="customer_id"
                                                class="form-control"
                                                placeholder="Pilih customer"
                                                readonly
                                            >
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">
                                                Customer Name
                                            </label>

                                            <input
                                                type="text"
                                                id="customer_name"
                                                class="form-control"
                                                placeholder="Pilih customer"
                                                readonly
                                            >
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">
                                                PPP Username
                                            </label>

                                            <input
                                                type="text"
                                                id="ppp_username"
                                                class="form-control"
                                                placeholder="Pilih customer"
                                                readonly
                                            >
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">
                                                Billing Type
                                            </label>

                                            <input
                                                type="text"
                                                id="billing_type"
                                                class="form-control"
                                                placeholder="Pilih customer"
                                                readonly
                                            >
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">
                                                Subscribe Duration
                                            </label>

                                            <select
                                                class="form-select"
                                                name="duration"
                                                id="duration"
                                                onchange="updateAmount()"
                                            >
                                                <option value="1">1 Month</option>
                                                <option value="2">2 Month</option>
                                                <option value="3">3 Month</option>
                                                <option value="6">6 Month</option>
                                                <option value="12">12 Month</option>
                                            </select>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">
                                                Due Date
                                            </label>

                                            <input
                                                type="text"
                                                class="form-control"
                                                value="Auto Generate"
                                                readonly
                                            >
                                        </div>

                                    </div>

                                    <div class="invoice-preview-summary">

                                        <div class="table-responsive">

                                            <table class="table align-middle">

                                                <thead>
                                                    <tr>
                                                        <th>Item</th>
                                                        <th class="text-end">Amount</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    <tr>
                                                        <td id="package_name">-</td>
                                                        <td class="text-end">
                                                            Rp <span id="amount">0</span>
                                                        </td>
                                                    </tr>
                                                </tbody>

                                                <tfoot>
                                                    <tr>
                                                        <th>Total</th>
                                                        <th class="text-end invoice-preview-total">
                                                            Rp <span id="total_amount">0</span>
                                                        </th>
                                                    </tr>
                                                </tfoot>

                                            </table>

                                        </div>

                                    </div>

                                    <div class="invoice-create-action">

                                        <button class="btn btn-success">

                                            <i class="bi bi-receipt me-1"></i>
                                            Create Invoice

                                        </button>

                                    </div>

                                </div>

                            </div>

                        </form>

                    </section>

                </div>

            </div>

        </div>

    </div>
</div>

<script>

function selectCustomer(
    id,
    name,
    username,
    billing,
    packageName,
    amount,
    customerId
) {

    document.getElementById('service_id').value = id;

    document.getElementById('customer_id').value =
        'CUST-' + customerId.toString().padStart(4, '0');

    document.getElementById('customer_name').value = name;

    document.getElementById('ppp_username').value = username;

    document.getElementById('billing_type').value = billing;

    document.getElementById('package_name').innerHTML = packageName;

    document.getElementById('base_amount').value = amount;

    updateAmount();
}

function updateAmount()
{
    let baseAmount =
        parseInt(
            document.getElementById(
                'base_amount'
            ).value || 0
        );

    let duration =
        parseInt(
            document.getElementById(
                'duration'
            ).value
        );

    let total =
        baseAmount * duration;

    document.getElementById('amount').innerHTML =
        total.toLocaleString('id-ID');

    document.getElementById('total_amount').innerHTML =
        total.toLocaleString('id-ID');
}

document.getElementById('customerSearch')
.addEventListener('keyup', function () {

    let keyword =
        this.value.toLowerCase();

    let items =
        document.querySelectorAll(
            '.customer-item'
        );

    items.forEach(function(item) {

        let text =
            item.innerText.toLowerCase();

        if (text.includes(keyword)) {

            item.style.display = '';

        } else {

            item.style.display = 'none';
        }
    });
});

</script>

<script>

document.getElementById(
    'select-all'
).addEventListener(
    'change',
    function () {

        const checkboxes =
            document.querySelectorAll(
                '.invoice-checkbox'
            )

        checkboxes.forEach(
            checkbox => {

                checkbox.checked =
                    this.checked
            }
        )
    }
)

</script>

<script>

setTimeout(() => {

    const toast =
        document.getElementById(
            'successToast'
        );

    if (toast) {

        toast.classList.remove('show');
    }

}, 3000);

</script>

<script>
document.addEventListener(
    'DOMContentLoaded',
    function () {
        const statusFilter =
            document.getElementById('invoiceStatusFilter');

        const typeFilter =
            document.getElementById('invoiceTypeFilter');

        const methodFilter =
            document.getElementById('invoiceMethodFilter');

        const searchInput =
            document.getElementById('invoiceSearchInput');

        const clearButton =
            document.getElementById('clearInvoiceFilters');

        const rows = Array.from(
            document.querySelectorAll('.invoice-data-row')
        );

        const emptyRow =
            document.getElementById('invoiceFilterEmptyRow');

        function applyInvoiceFilters()
        {
            const status = statusFilter?.value || '';
            const type = typeFilter?.value || '';
            const method = methodFilter?.value || '';
            const keyword = (
                searchInput?.value || ''
            ).trim().toLowerCase();

            let visibleCount = 0;

            rows.forEach(function (row) {
                const visible =
                    (!status || row.dataset.status === status)
                    && (!type || row.dataset.type === type)
                    && (!method || row.dataset.method === method)
                    && (
                        !keyword
                        || (row.dataset.search || '').includes(keyword)
                    );

                row.style.display = visible ? '' : 'none';

                if (visible) {
                    visibleCount++;
                }
            });

            if (emptyRow) {
                emptyRow.style.display =
                    rows.length > 0 && visibleCount === 0
                        ? ''
                        : 'none';
            }
        }

        statusFilter?.addEventListener(
            'change',
            applyInvoiceFilters
        );

        typeFilter?.addEventListener(
            'change',
            applyInvoiceFilters
        );

        methodFilter?.addEventListener(
            'change',
            applyInvoiceFilters
        );

        searchInput?.addEventListener(
            'input',
            applyInvoiceFilters
        );

        clearButton?.addEventListener(
            'click',
            function () {
                if (statusFilter) {
                    statusFilter.value = '';
                }

                if (typeFilter) {
                    typeFilter.value = '';
                }

                if (methodFilter) {
                    methodFilter.value = '';
                }

                if (searchInput) {
                    searchInput.value = '';
                }

                applyInvoiceFilters();
            }
        );
    }
);
</script>

@endsection