@extends('layouts.app')

@section('title', 'Ticket Management')

@section('content')

<div class="ticket-admin-page">

    {{-- HEADER --}}

    <section class="ticket-admin-hero">

        <div class="ticket-admin-hero-content">

            <div>

                <div class="ticket-admin-badge">
                    <i class="bi bi-headset"></i>
                    Customer Care
                </div>

                <h1 class="ticket-admin-title">
                    Ticket Management
                </h1>

                <p class="ticket-admin-subtitle">
                    Monitor, assign, and resolve customer support tickets
                    from one centralized workspace.
                </p>

            </div>

            <div class="ticket-admin-hero-summary">

                <span>Total Ticket</span>

                <strong>
                    {{ $tickets->total() }}
                </strong>

                <small>
                    Seluruh tiket customer
                </small>

            </div>

        </div>

    </section>

    {{-- SUMMARY --}}

    <div class="ticket-admin-summary-grid">

        <div class="ticket-admin-summary-card">

            <div class="ticket-admin-summary-icon ticket-admin-blue">
                <i class="bi bi-folder2-open"></i>
            </div>

            <div>

                <span class="ticket-admin-summary-label">
                    Open Ticket
                </span>

                <strong class="ticket-admin-summary-value">
                    {{ $openCount }}
                </strong>

            </div>

        </div>

        <div class="ticket-admin-summary-card">

            <div class="ticket-admin-summary-icon ticket-admin-cyan">
                <i class="bi bi-person-check"></i>
            </div>

            <div>

                <span class="ticket-admin-summary-label">
                    Assigned
                </span>

                <strong class="ticket-admin-summary-value">
                    {{ $assignedCount }}
                </strong>

            </div>

        </div>

        <div class="ticket-admin-summary-card">

            <div class="ticket-admin-summary-icon ticket-admin-orange">
                <i class="bi bi-arrow-repeat"></i>
            </div>

            <div>

                <span class="ticket-admin-summary-label">
                    In Progress
                </span>

                <strong class="ticket-admin-summary-value">
                    {{ $progressCount }}
                </strong>

            </div>

        </div>

        <div class="ticket-admin-summary-card">

            <div class="ticket-admin-summary-icon ticket-admin-green">
                <i class="bi bi-check2-circle"></i>
            </div>

            <div>

                <span class="ticket-admin-summary-label">
                    Resolved
                </span>

                <strong class="ticket-admin-summary-value">
                    {{ $resolvedCount }}
                </strong>

            </div>

        </div>

    </div>

    {{-- CONTENT CARD --}}

    <div class="ticket-admin-card">

        <div class="ticket-admin-card-header">

            <div>

                <h2>
                    Support Tickets
                </h2>

                <p>
                    Search, filter, and open customer ticket details.
                </p>

            </div>

            <div class="ticket-admin-total">
                <i class="bi bi-ticket-perforated"></i>
                {{ $tickets->total() }} Tickets
            </div>

        </div>

        {{-- FILTER --}}

        <div class="ticket-admin-filter">

            <form method="GET">

                <div class="row g-2 align-items-center">

                    <div class="col-lg-6">

                        <div class="ticket-admin-search-wrap">

                            <i class="bi bi-search"></i>

                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                class="form-control ticket-admin-control"
                                placeholder="Search ticket number, customer, or subject..."
                            >

                        </div>

                    </div>

                    <div class="col-lg-3">

                        <select
                            name="status"
                            class="form-select ticket-admin-control"
                        >

                            <option value="">
                                All Status
                            </option>

                            <option
                                value="OPEN"
                                @selected(request('status') === 'OPEN')
                            >
                                OPEN
                            </option>

                            <option
                                value="ASSIGNED"
                                @selected(request('status') === 'ASSIGNED')
                            >
                                ASSIGNED
                            </option>

                            <option
                                value="IN_PROGRESS"
                                @selected(request('status') === 'IN_PROGRESS')
                            >
                                IN PROGRESS
                            </option>

                            <option
                                value="RESOLVED"
                                @selected(request('status') === 'RESOLVED')
                            >
                                RESOLVED
                            </option>

                            <option
                                value="CLOSED"
                                @selected(request('status') === 'CLOSED')
                            >
                                CLOSED
                            </option>

                        </select>

                    </div>

                    <div class="col-lg-3">

                        <div class="d-flex gap-2">

                            <button
                                type="submit"
                                class="ticket-admin-search-btn"
                            >
                                <i class="bi bi-search"></i>
                                Search
                            </button>

                            <a
                                href="{{ url()->current() }}"
                                class="ticket-admin-reset-btn"
                            >
                                <i class="bi bi-arrow-counterclockwise"></i>
                            </a>

                        </div>

                    </div>

                </div>

            </form>

        </div>

        {{-- TABLE --}}

        <div class="table-responsive">

            <table class="table ticket-admin-table align-middle mb-0">

                <thead>

                    <tr>
                        <th>Ticket No</th>
                        <th>Customer</th>
                        <th>Subject</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>PIC</th>
                        <th class="text-end">Action</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($tickets as $ticket)

                        <tr>

                            <td>

                                <div class="ticket-admin-number">
                                    {{ $ticket->ticket_number }}
                                </div>

                            </td>

                            <td>

                                <div class="ticket-admin-customer">

                                    <div class="ticket-admin-avatar">
                                        {{
                                            strtoupper(
                                                mb_substr(
                                                    $ticket->customer?->full_name ?? 'C',
                                                    0,
                                                    1
                                                )
                                            )
                                        }}
                                    </div>

                                    <div>

                                        <strong>
                                            {{ $ticket->customer?->full_name ?? '-' }}
                                        </strong>

                                        <small>
                                            CUST-{{
                                                str_pad(
                                                    $ticket->customer_id ?? 0,
                                                    4,
                                                    '0',
                                                    STR_PAD_LEFT
                                                )
                                            }}
                                        </small>

                                    </div>

                                </div>

                            </td>

                            <td>

                                <div class="ticket-admin-subject">
                                    {{ $ticket->subject }}
                                </div>

                            </td>

                            <td>

                                @if($ticket->priority === 'HIGH')

                                    <span class="ticket-admin-pill ticket-admin-priority-high">
                                        HIGH
                                    </span>

                                @elseif($ticket->priority === 'MEDIUM')

                                    <span class="ticket-admin-pill ticket-admin-priority-medium">
                                        MEDIUM
                                    </span>

                                @else

                                    <span class="ticket-admin-pill ticket-admin-priority-low">
                                        LOW
                                    </span>

                                @endif

                            </td>

                            <td>

                                @if($ticket->status === 'OPEN')

                                    <span class="ticket-admin-pill ticket-admin-status-open">
                                        <span></span>
                                        OPEN
                                    </span>

                                @elseif($ticket->status === 'ASSIGNED')

                                    <span class="ticket-admin-pill ticket-admin-status-assigned">
                                        <span></span>
                                        ASSIGNED
                                    </span>

                                @elseif($ticket->status === 'IN_PROGRESS')

                                    <span class="ticket-admin-pill ticket-admin-status-progress">
                                        <span></span>
                                        IN PROGRESS
                                    </span>

                                @elseif($ticket->status === 'RESOLVED')

                                    <span class="ticket-admin-pill ticket-admin-status-resolved">
                                        <span></span>
                                        RESOLVED
                                    </span>

                                @else

                                    <span class="ticket-admin-pill ticket-admin-status-neutral">
                                        <span></span>
                                        {{ $ticket->status }}
                                    </span>

                                @endif

                            </td>

                            <td>

                                <div class="ticket-admin-date">
                                    {{ $ticket->created_at->format('d M Y') }}
                                </div>

                                <small class="ticket-admin-time">
                                    {{ $ticket->created_at->format('H:i') }}
                                </small>

                            </td>

                            <td>

                                @if($ticket->assignedUser)

                                    <span class="ticket-admin-pic ticket-admin-pic-assigned">
                                        <i class="bi bi-person-check"></i>
                                        {{ $ticket->assignedUser->name }}
                                    </span>

                                @else

                                    <span class="ticket-admin-pic ticket-admin-pic-unassigned">
                                        <i class="bi bi-person-x"></i>
                                        Unassigned
                                    </span>

                                @endif

                            </td>

                            <td class="text-end">

                                <a
                                    href="{{ route(
                                        'customer-care.tickets.show',
                                        $ticket->id
                                    ) }}"
                                    class="ticket-admin-view-btn"
                                >
                                    <i class="bi bi-eye"></i>
                                    View
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="8"
                                class="ticket-admin-empty"
                            >

                                <div class="ticket-admin-empty-icon">
                                    <i class="bi bi-inbox"></i>
                                </div>

                                <h3>
                                    No Ticket Found
                                </h3>

                                <p>
                                    No support tickets match the current filter.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="ticket-admin-pagination">
            {{ $tickets->withQueryString()->links() }}
        </div>

    </div>

</div>

<style>
    .ticket-admin-page {
        padding-bottom: 28px;
    }

    .ticket-admin-hero {
        position: relative;
        overflow: hidden;
        margin-bottom: 20px;
        padding: 28px;
        border-radius: 22px;
        background:
            linear-gradient(
                135deg,
                #172554 0%,
                #1e3a8a 52%,
                #2563eb 100%
            );
        color: #ffffff;
        box-shadow:
            0 18px 40px rgba(37, 99, 235, .22);
    }

    .ticket-admin-hero::before,
    .ticket-admin-hero::after {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, .08);
        content: "";
    }

    .ticket-admin-hero::before {
        top: -100px;
        right: 150px;
        width: 240px;
        height: 240px;
    }

    .ticket-admin-hero::after {
        right: -60px;
        bottom: -140px;
        width: 310px;
        height: 310px;
    }

    .ticket-admin-hero-content {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .ticket-admin-badge {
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

    .ticket-admin-title {
        margin: 0 0 7px;
        color: #ffffff;
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .ticket-admin-subtitle {
        max-width: 700px;
        margin: 0;
        color: rgba(255, 255, 255, .76);
        font-size: 13px;
        line-height: 1.7;
    }

    .ticket-admin-hero-summary {
        min-width: 240px;
        padding: 18px 20px;
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 17px;
        background: rgba(255, 255, 255, .12);
        backdrop-filter: blur(10px);
    }

    .ticket-admin-hero-summary span,
    .ticket-admin-hero-summary small {
        display: block;
        color: rgba(255, 255, 255, .70);
        font-size: 9px;
    }

    .ticket-admin-hero-summary strong {
        display: block;
        margin: 5px 0;
        color: #ffffff;
        font-size: 26px;
        font-weight: 800;
    }

    .ticket-admin-summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 18px;
    }

    .ticket-admin-summary-card {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        gap: 12px;
        min-height: 100px;
        padding: 17px;
        border: 1px solid #e6ebf2;
        border-radius: 17px;
        background: #ffffff;
        box-shadow: 0 8px 24px rgba(15, 23, 42, .05);
    }

    .ticket-admin-summary-card::after {
        position: absolute;
        right: -26px;
        bottom: -36px;
        width: 108px;
        height: 108px;
        border-radius: 50%;
        background: rgba(37, 99, 235, .06);
        content: "";
    }

    .ticket-admin-summary-card > * {
        position: relative;
        z-index: 2;
    }

    .ticket-admin-summary-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 43px;
        min-width: 43px;
        height: 43px;
        border-radius: 13px;
        font-size: 17px;
    }

    .ticket-admin-blue {
        background: #dbeafe;
        color: #2563eb;
    }

    .ticket-admin-cyan {
        background: #cffafe;
        color: #0e7490;
    }

    .ticket-admin-orange {
        background: #ffedd5;
        color: #c2410c;
    }

    .ticket-admin-green {
        background: #dcfce7;
        color: #15803d;
    }

    .ticket-admin-summary-label,
    .ticket-admin-summary-value {
        display: block;
    }

    .ticket-admin-summary-label {
        margin-bottom: 2px;
        color: #64748b;
        font-size: 10px;
        font-weight: 700;
    }

    .ticket-admin-summary-value {
        color: #0f172a;
        font-size: 22px;
        font-weight: 800;
    }

    .ticket-admin-card {
        overflow: hidden;
        border: 1px solid #e6ebf2;
        border-radius: 18px;
        background: #ffffff;
        box-shadow: 0 8px 24px rgba(15, 23, 42, .05);
    }

    .ticket-admin-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 18px 20px;
        border-bottom: 1px solid #eef2f7;
    }

    .ticket-admin-card-header h2 {
        margin: 0 0 3px;
        color: #0f172a;
        font-size: 16px;
        font-weight: 800;
    }

    .ticket-admin-card-header p {
        margin: 0;
        color: #64748b;
        font-size: 10px;
    }

    .ticket-admin-total {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 10px;
        border-radius: 10px;
        background: #f1f5f9;
        color: #475569;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .ticket-admin-filter {
        padding: 14px 20px;
        border-bottom: 1px solid #eef2f7;
        background: #fbfdff;
    }

    .ticket-admin-search-wrap {
        position: relative;
    }

    .ticket-admin-search-wrap > i {
        position: absolute;
        top: 50%;
        left: 13px;
        z-index: 2;
        color: #94a3b8;
        transform: translateY(-50%);
    }

    .ticket-admin-control {
        min-height: 40px;
        border: 1px solid #dbe3ee;
        border-radius: 10px;
        background: #ffffff;
        color: #0f172a;
        font-size: 11px;
    }

    .ticket-admin-search-wrap .ticket-admin-control {
        padding-left: 37px;
    }

    .ticket-admin-control:focus {
        border-color: #93c5fd;
        box-shadow: 0 0 0 .2rem rgba(37, 99, 235, .10);
    }

    .ticket-admin-search-btn,
    .ticket-admin-reset-btn,
    .ticket-admin-view-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 40px;
        border-radius: 10px;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
    }

    .ticket-admin-search-btn {
        flex: 1 1 auto;
        border: 0;
        padding: 0 14px;
        background: #2563eb;
        color: #ffffff;
    }

    .ticket-admin-reset-btn {
        width: 40px;
        min-width: 40px;
        border: 1px solid #dbe3ee;
        background: #ffffff;
        color: #64748b;
    }

    .ticket-admin-table {
        font-size: 11px;
    }

    .ticket-admin-table thead th {
        padding: 12px 15px;
        border-bottom: 1px solid #e6ebf2;
        background: #f8fafc;
        color: #64748b;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .05em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .ticket-admin-table tbody td {
        padding: 13px 15px;
        border-color: #eef2f7;
        color: #334155;
        vertical-align: middle;
    }

    .ticket-admin-table tbody tr:hover {
        background: #fbfdff;
    }

    .ticket-admin-number {
        color: #2563eb;
        font-weight: 800;
        white-space: nowrap;
    }

    .ticket-admin-customer {
        display: flex;
        align-items: center;
        gap: 9px;
        min-width: 180px;
    }

    .ticket-admin-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        min-width: 32px;
        height: 32px;
        border-radius: 10px;
        background: #dbeafe;
        color: #2563eb;
        font-size: 11px;
        font-weight: 800;
    }

    .ticket-admin-customer strong,
    .ticket-admin-customer small {
        display: block;
    }

    .ticket-admin-customer strong {
        color: #0f172a;
        font-size: 11px;
    }

    .ticket-admin-customer small {
        margin-top: 2px;
        color: #94a3b8;
        font-size: 9px;
    }

    .ticket-admin-subject {
        max-width: 260px;
        overflow: hidden;
        color: #0f172a;
        font-weight: 700;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .ticket-admin-pill,
    .ticket-admin-pic {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 8px;
        border-radius: 999px;
        font-size: 8px;
        font-weight: 800;
        letter-spacing: .03em;
        white-space: nowrap;
    }

    .ticket-admin-pill > span {
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: currentColor;
    }

    .ticket-admin-priority-high {
        background: #fee2e2;
        color: #b91c1c;
    }

    .ticket-admin-priority-medium {
        background: #fef3c7;
        color: #b45309;
    }

    .ticket-admin-priority-low {
        background: #dcfce7;
        color: #15803d;
    }

    .ticket-admin-status-open {
        background: #dbeafe;
        color: #2563eb;
    }

    .ticket-admin-status-assigned {
        background: #cffafe;
        color: #0e7490;
    }

    .ticket-admin-status-progress {
        background: #fef3c7;
        color: #b45309;
    }

    .ticket-admin-status-resolved {
        background: #dcfce7;
        color: #15803d;
    }

    .ticket-admin-status-neutral {
        background: #e2e8f0;
        color: #475569;
    }

    .ticket-admin-date {
        color: #0f172a;
        font-weight: 700;
        white-space: nowrap;
    }

    .ticket-admin-time {
        color: #94a3b8;
        font-size: 9px;
    }

    .ticket-admin-pic-assigned {
        background: #dcfce7;
        color: #15803d;
    }

    .ticket-admin-pic-unassigned {
        background: #fee2e2;
        color: #b91c1c;
    }

    .ticket-admin-view-btn {
        min-height: 34px;
        padding: 0 10px;
        border: 1px solid #bfdbfe;
        background: #eff6ff;
        color: #2563eb;
    }

    .ticket-admin-view-btn:hover {
        border-color: #2563eb;
        background: #2563eb;
        color: #ffffff;
    }

    .ticket-admin-empty {
        padding: 48px 20px !important;
        text-align: center;
    }

    .ticket-admin-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 56px;
        height: 56px;
        margin: 0 auto 12px;
        border-radius: 16px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 22px;
    }

    .ticket-admin-empty h3 {
        margin: 0 0 5px;
        color: #0f172a;
        font-size: 14px;
        font-weight: 800;
    }

    .ticket-admin-empty p {
        margin: 0;
        color: #64748b;
        font-size: 10px;
    }

    .ticket-admin-pagination {
        padding: 14px 20px;
        border-top: 1px solid #eef2f7;
    }

    @media (max-width: 1199.98px) {
        .ticket-admin-hero-content {
            align-items: stretch;
            flex-direction: column;
        }

        .ticket-admin-hero-summary {
            width: 100%;
            min-width: 0;
        }

        .ticket-admin-summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 767.98px) {
        .ticket-admin-hero {
            padding: 22px;
        }

        .ticket-admin-title {
            font-size: 24px;
        }

        .ticket-admin-summary-grid {
            grid-template-columns: 1fr;
        }

        .ticket-admin-card-header {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

@endsection