@extends('layouts.app')

@section('title', 'Ticket Detail')

@section('content')

@php
    $statusConfig = [
        'OPEN' => [
            'label' => 'OPEN',
            'icon' => 'bi-folder2-open',
            'class' => 'admin-ticket-status-open',
        ],
        'ASSIGNED' => [
            'label' => 'ASSIGNED',
            'icon' => 'bi-person-check',
            'class' => 'admin-ticket-status-assigned',
        ],
        'IN_PROGRESS' => [
            'label' => 'IN PROGRESS',
            'icon' => 'bi-tools',
            'class' => 'admin-ticket-status-progress',
        ],
        'RESOLVED' => [
            'label' => 'RESOLVED',
            'icon' => 'bi-check-circle-fill',
            'class' => 'admin-ticket-status-resolved',
        ],
        'CLOSED' => [
            'label' => 'CLOSED',
            'icon' => 'bi-lock-fill',
            'class' => 'admin-ticket-status-closed',
        ],
    ];

    $currentStatus = $statusConfig[$ticket->status]
        ?? [
            'label' => $ticket->status,
            'icon' => 'bi-question-circle',
            'class' => 'admin-ticket-status-neutral',
        ];

    $priorityClass = match ($ticket->priority) {
        'HIGH' => 'admin-ticket-priority-high',
        'MEDIUM' => 'admin-ticket-priority-medium',
        default => 'admin-ticket-priority-low',
    };
@endphp

<div class="admin-ticket-page">

    {{-- HEADER --}}

    <div class="admin-ticket-page-header">

        <div>

            <div class="admin-ticket-page-badge">
                <i class="bi bi-headset"></i>
                Customer Care
            </div>

            <h1 class="admin-ticket-page-title">
                Ticket Detail
            </h1>

            <p class="admin-ticket-page-subtitle">
                {{ $ticket->ticket_number }}
            </p>

        </div>

        <div class="admin-ticket-header-actions">

            <a
                href="{{ route('customer-care.tickets') }}"
                class="admin-ticket-back-btn"
            >
                <i class="bi bi-arrow-left"></i>
                Back
            </a>

            <button
                type="button"
                class="admin-ticket-assign-btn"
                data-bs-toggle="modal"
                data-bs-target="#assignTicketModal"
            >
                <i class="bi bi-person-check"></i>
                Assign PIC
            </button>

        </div>

    </div>

    @if(session('success'))

        <div class="admin-ticket-alert-success">

            <i class="bi bi-check-circle-fill"></i>

            <div>
                {{ session('success') }}
            </div>

        </div>

    @endif

    @if($errors->any())

        <div class="admin-ticket-alert-error">

            <i class="bi bi-exclamation-triangle-fill"></i>

            <div>

                <strong>
                    Please check your input
                </strong>

                <ul class="mb-0 mt-2">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        </div>

    @endif

    {{-- HERO --}}

    <section class="admin-ticket-hero">

        <div>

            <span class="admin-ticket-hero-label">
                Ticket Subject
            </span>

            <h2 class="admin-ticket-hero-title">
                {{ $ticket->subject }}
            </h2>

            <div class="admin-ticket-hero-customer">

                <i class="bi bi-person"></i>

                Customer:
                <strong>
                    {{ $ticket->customer?->full_name ?? '-' }}
                </strong>

            </div>

        </div>

        <span class="admin-ticket-status {{ $currentStatus['class'] }}">

            <i class="bi {{ $currentStatus['icon'] }}"></i>

            {{ $currentStatus['label'] }}

        </span>

    </section>

    <div class="row g-4">

        {{-- LEFT COLUMN --}}

        <div class="col-xl-4">

            <div class="admin-ticket-side-stack">

                {{-- CUSTOMER INFO --}}

                <section class="admin-ticket-card">

                    <div class="admin-ticket-card-header">

                        <div class="admin-ticket-card-icon">
                            <i class="bi bi-person-vcard"></i>
                        </div>

                        <div>

                            <h3>
                                Customer Information
                            </h3>

                            <p>
                                Registered customer data
                            </p>

                        </div>

                    </div>

                    <div class="admin-ticket-info-list">

                        <div class="admin-ticket-info-row">

                            <span>
                                Customer ID
                            </span>

                            <strong>
                                CUST-{{
                                    str_pad(
                                        $ticket->customer_id ?? 0,
                                        4,
                                        '0',
                                        STR_PAD_LEFT
                                    )
                                }}
                            </strong>

                        </div>

                        <div class="admin-ticket-info-row">

                            <span>
                                Full Name
                            </span>

                            <strong>
                                {{ $ticket->customer?->full_name ?? '-' }}
                            </strong>

                        </div>

                        <div class="admin-ticket-info-row">

                            <span>
                                Phone
                            </span>

                            <strong>
                                {{ $ticket->customer?->phone ?? '-' }}
                            </strong>

                        </div>

                        <div class="admin-ticket-info-row">

                            <span>
                                Email
                            </span>

                            <strong>
                                {{ $ticket->customer?->email ?? '-' }}
                            </strong>

                        </div>

                    </div>

                </section>

                {{-- SERVICE INFO --}}

                <section class="admin-ticket-card">

                    <div class="admin-ticket-card-header">

                        <div class="admin-ticket-card-icon">
                            <i class="bi bi-router"></i>
                        </div>

                        <div>

                            <h3>
                                Service Information
                            </h3>

                            <p>
                                Customer service details
                            </p>

                        </div>

                    </div>

                    <div class="admin-ticket-info-list">

                        <div class="admin-ticket-info-row">

                            <span>
                                Package
                            </span>

                            <strong>
                                {{ $ticket->service?->package_name ?? '-' }}
                            </strong>

                        </div>

                        <div class="admin-ticket-info-row">

                            <span>
                                PPP Username
                            </span>

                            <strong>
                                {{ $ticket->service?->username ?? '-' }}
                            </strong>

                        </div>

                        <div class="admin-ticket-info-row">

                            <span>
                                Service Status
                            </span>

                            <strong>

                                @if(($ticket->service?->status ?? '') === 'ACTIVE')

                                    <span class="admin-ticket-mini-status admin-ticket-mini-active">
                                        ACTIVE
                                    </span>

                                @else

                                    <span class="admin-ticket-mini-status admin-ticket-mini-inactive">
                                        {{ $ticket->service?->status ?? '-' }}
                                    </span>

                                @endif

                            </strong>

                        </div>

                    </div>

                </section>

                {{-- TICKET INFO --}}

                <section class="admin-ticket-card">

                    <div class="admin-ticket-card-header">

                        <div class="admin-ticket-card-icon">
                            <i class="bi bi-ticket-perforated"></i>
                        </div>

                        <div>

                            <h3>
                                Ticket Information
                            </h3>

                            <p>
                                Ticket metadata and assignment
                            </p>

                        </div>

                    </div>

                    <div class="admin-ticket-info-list">

                        <div class="admin-ticket-info-row">

                            <span>
                                Priority
                            </span>

                            <strong>
                                <span class="admin-ticket-priority {{ $priorityClass }}">
                                    {{ $ticket->priority }}
                                </span>
                            </strong>

                        </div>

                        <div class="admin-ticket-info-row">

                            <span>
                                Category
                            </span>

                            <strong>
                                {{ $ticket->category }}
                            </strong>

                        </div>

                        <div class="admin-ticket-info-row">

                            <span>
                                Created
                            </span>

                            <strong>
                                {{ $ticket->created_at->format('d M Y H:i') }}
                            </strong>

                        </div>

                        <div class="admin-ticket-info-row">

                            <span>
                                PIC
                            </span>

                            <strong>

                                @if($ticket->assignedUser)

                                    <span class="admin-ticket-pic admin-ticket-pic-assigned">
                                        <i class="bi bi-person-check"></i>
                                        {{ $ticket->assignedUser->name }}
                                    </span>

                                @else

                                    <span class="admin-ticket-pic admin-ticket-pic-unassigned">
                                        <i class="bi bi-person-x"></i>
                                        Unassigned
                                    </span>

                                @endif

                            </strong>

                        </div>

                    </div>

                </section>

                {{-- UPDATE STATUS --}}

                <section class="admin-ticket-card">

                    <div class="admin-ticket-card-header">

                        <div class="admin-ticket-card-icon">
                            <i class="bi bi-arrow-repeat"></i>
                        </div>

                        <div>

                            <h3>
                                Update Status
                            </h3>

                            <p>
                                Change current ticket status
                            </p>

                        </div>

                    </div>

                    <form
                        method="POST"
                        action="{{ route(
                            'customer-care.tickets.status',
                            $ticket->id
                        ) }}"
                    >
                        @csrf

                        <select
                            name="status"
                            class="form-select admin-ticket-control mb-3"
                            required
                        >
                            <option
                                value="OPEN"
                                @selected($ticket->status === 'OPEN')
                            >
                                OPEN
                            </option>

                            <option
                                value="ASSIGNED"
                                @selected($ticket->status === 'ASSIGNED')
                            >
                                ASSIGNED
                            </option>

                            <option
                                value="IN_PROGRESS"
                                @selected($ticket->status === 'IN_PROGRESS')
                            >
                                IN PROGRESS
                            </option>

                            <option
                                value="RESOLVED"
                                @selected($ticket->status === 'RESOLVED')
                            >
                                RESOLVED
                            </option>

                            <option
                                value="CLOSED"
                                @selected($ticket->status === 'CLOSED')
                            >
                                CLOSED
                            </option>
                        </select>

                        <button
                            type="submit"
                            class="admin-ticket-update-btn"
                        >
                            <i class="bi bi-check2-circle"></i>
                            Update Status
                        </button>

                    </form>

                </section>

            </div>

        </div>

        {{-- RIGHT COLUMN --}}

        <div class="col-xl-8">

            {{-- CUSTOMER MESSAGE --}}

            <section class="admin-ticket-card mb-4">

                <div class="admin-ticket-card-header">

                    <div class="admin-ticket-card-icon">
                        <i class="bi bi-chat-left-text"></i>
                    </div>

                    <div>

                        <h3>
                            Customer Message
                        </h3>

                        <p>
                            Initial issue reported by the customer
                        </p>

                    </div>

                </div>

                <div class="admin-ticket-message">
                    {!! nl2br(e($ticket->description)) !!}
                </div>

            </section>

            {{-- TIMELINE --}}

            <section class="admin-ticket-card mb-4">

                <div class="admin-ticket-card-header">

                    <div class="admin-ticket-card-icon">
                        <i class="bi bi-clock-history"></i>
                    </div>

                    <div>

                        <h3>
                            Timeline
                        </h3>

                        <p>
                            Conversation history and updates
                        </p>

                    </div>

                </div>

                <div class="admin-ticket-timeline">

                    @forelse($ticket->replies as $reply)

                        <article class="admin-ticket-timeline-item">

                            <div class="admin-ticket-timeline-marker">

                                <div class="admin-ticket-timeline-dot"></div>

                                @unless($loop->last)

                                    <div class="admin-ticket-timeline-line"></div>

                                @endunless

                            </div>

                            <div class="admin-ticket-reply-card">

                                <div class="admin-ticket-reply-header">

                                    <span
                                        class="admin-ticket-user-badge {{
                                            strtolower($reply->user_type) === 'customer'
                                                ? 'admin-ticket-user-customer'
                                                : 'admin-ticket-user-support'
                                        }}"
                                    >
                                        <i class="bi bi-person-circle"></i>
                                        {{ $reply->user_type }}
                                    </span>

                                    <time class="admin-ticket-reply-time">
                                        <i class="bi bi-clock"></i>
                                        {{ $reply->created_at->format('d M Y H:i') }}
                                    </time>

                                </div>

                                <div class="admin-ticket-reply-message">
                                    {!! nl2br(e($reply->message)) !!}
                                </div>

                                @if($reply->attachment)

                                    <div class="admin-ticket-reply-attachment">

                                        <a
                                            href="{{ route(
                                                'customer-care.tickets.attachment',
                                                $reply->id
                                            ) }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="admin-ticket-attachment-btn"
                                        >
                                            <i class="bi bi-paperclip"></i>
                                            View Attachment
                                        </a>

                                    </div>

                                @endif

                            </div>

                        </article>

                    @empty

                        <div class="admin-ticket-empty-timeline">

                            <div class="admin-ticket-empty-icon">
                                <i class="bi bi-chat-square-dots"></i>
                            </div>

                            <h4>
                                No Reply Yet
                            </h4>

                            <p>
                                No timeline activity is available for this ticket.
                            </p>

                        </div>

                    @endforelse

                </div>

            </section>

            {{-- REPLY FORM --}}

            <section class="admin-ticket-card">

                <div class="admin-ticket-card-header">

                    <div class="admin-ticket-card-icon">
                        <i class="bi bi-reply"></i>
                    </div>

                    <div>

                        <h3>
                            Reply Ticket
                        </h3>

                        <p>
                            Send an update or response to the customer
                        </p>

                    </div>

                </div>

                <form
                    method="POST"
                    enctype="multipart/form-data"
                    action="{{ route(
                        'customer-care.tickets.reply',
                        $ticket->id
                    ) }}"
                >
                    @csrf

                    <div class="mb-4">

                        <label
                            for="message"
                            class="admin-ticket-form-label"
                        >
                            Message
                            <span>*</span>
                        </label>

                        <textarea
                            name="message"
                            id="message"
                            rows="6"
                            class="form-control admin-ticket-control admin-ticket-textarea"
                            placeholder="Write a reply..."
                            required
                        >{{ old('message') }}</textarea>

                    </div>

                    <div class="mb-4">

                        <label
                            for="attachment"
                            class="admin-ticket-form-label"
                        >
                            Attachment
                            <small>
                                Optional
                            </small>
                        </label>

                        <div class="admin-ticket-upload-box">

                            <div class="admin-ticket-upload-icon">
                                <i class="bi bi-cloud-arrow-up"></i>
                            </div>

                            <div class="admin-ticket-upload-content">

                                <strong>
                                    Upload supporting file
                                </strong>

                                <span>
                                    JPG, PNG, or PDF with maximum size 5 MB.
                                </span>

                            </div>

                            <input
                                type="file"
                                name="attachment"
                                id="attachment"
                                class="form-control admin-ticket-file-input"
                                accept=".jpg,.jpeg,.png,.pdf"
                            >

                        </div>

                    </div>

                    <div class="admin-ticket-reply-actions">

                        <button
                            type="submit"
                            class="admin-ticket-send-btn"
                        >
                            <i class="bi bi-send"></i>
                            Send Reply
                        </button>

                    </div>

                </form>

            </section>

        </div>

    </div>

</div>

{{-- ASSIGN PIC MODAL --}}

<div
    class="modal fade"
    id="assignTicketModal"
    tabindex="-1"
    aria-labelledby="assignTicketModalLabel"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content admin-ticket-modal">

            <form
                method="POST"
                action="{{ route(
                    'customer-care.tickets.assign',
                    $ticket->id
                ) }}"
            >
                @csrf

                <div class="modal-header admin-ticket-modal-header">

                    <div>

                        <h5
                            class="modal-title"
                            id="assignTicketModalLabel"
                        >
                            Assign PIC
                        </h5>

                        <p>
                            Select a user to handle this ticket.
                        </p>

                    </div>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"
                    ></button>

                </div>

                <div class="modal-body admin-ticket-modal-body">

                    <label
                        for="assigned_to"
                        class="admin-ticket-form-label"
                    >
                        Select User
                        <span>*</span>
                    </label>

                    <select
                        name="assigned_to"
                        id="assigned_to"
                        class="form-select admin-ticket-control"
                        required
                    >
                        <option value="">
                            Select User
                        </option>

                        @foreach($users as $user)

                            <option
                                value="{{ $user->id }}"
                                @selected(
                                    $ticket->assigned_to == $user->id
                                )
                            >
                                {{ $user->name }}
                            </option>

                        @endforeach
                    </select>

                </div>

                <div class="modal-footer admin-ticket-modal-footer">

                    <button
                        type="button"
                        class="admin-ticket-modal-cancel"
                        data-bs-dismiss="modal"
                    >
                        Cancel
                    </button>

                    <button
                        type="submit"
                        class="admin-ticket-modal-submit"
                    >
                        <i class="bi bi-person-check"></i>
                        Assign Ticket
                    </button>

                </div>

            </form>

        </div>

    </div>
</div>

<style>
    .admin-ticket-page {
        padding-bottom: 28px;
    }

    .admin-ticket-page-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 20px;
    }

    .admin-ticket-page-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 8px;
        padding: 6px 10px;
        border-radius: 999px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .05em;
        text-transform: uppercase;
    }

    .admin-ticket-page-title {
        margin: 0 0 5px;
        color: #0f172a;
        font-size: 27px;
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .admin-ticket-page-subtitle {
        margin: 0;
        color: #64748b;
        font-size: 13px;
    }

    .admin-ticket-header-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 9px;
    }

    .admin-ticket-back-btn,
    .admin-ticket-assign-btn,
    .admin-ticket-update-btn,
    .admin-ticket-send-btn,
    .admin-ticket-modal-cancel,
    .admin-ticket-modal-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 40px;
        padding: 0 14px;
        border-radius: 10px;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
    }

    .admin-ticket-back-btn {
        border: 1px solid #dbe3ee;
        background: #ffffff;
        color: #475569;
    }

    .admin-ticket-back-btn:hover {
        border-color: #bfdbfe;
        background: #eff6ff;
        color: #2563eb;
    }

    .admin-ticket-assign-btn,
    .admin-ticket-update-btn,
    .admin-ticket-send-btn,
    .admin-ticket-modal-submit {
        border: 0;
        background: #2563eb;
        color: #ffffff;
        box-shadow: 0 8px 20px rgba(37, 99, 235, .20);
    }

    .admin-ticket-alert-success,
    .admin-ticket-alert-error {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 16px;
        padding: 13px 15px;
        border-radius: 13px;
        font-size: 11px;
        line-height: 1.6;
    }

    .admin-ticket-alert-success {
        border: 1px solid #bbf7d0;
        background: #f0fdf4;
        color: #15803d;
    }

    .admin-ticket-alert-error {
        border: 1px solid #fecaca;
        background: #fff7f7;
        color: #b91c1c;
    }

    .admin-ticket-hero,
    .admin-ticket-card {
        border: 1px solid #e6ebf2;
        background: #ffffff;
        box-shadow: 0 8px 24px rgba(15, 23, 42, .05);
    }

    .admin-ticket-hero {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 18px;
        padding: 22px;
        border-radius: 18px;
    }

    .admin-ticket-hero-label {
        display: block;
        margin-bottom: 5px;
        color: #94a3b8;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .06em;
        text-transform: uppercase;
    }

    .admin-ticket-hero-title {
        margin: 0 0 8px;
        color: #0f172a;
        font-size: 23px;
        font-weight: 800;
        letter-spacing: -.03em;
        line-height: 1.35;
    }

    .admin-ticket-hero-customer {
        display: flex;
        align-items: center;
        gap: 6px;
        color: #64748b;
        font-size: 11px;
    }

    .admin-ticket-hero-customer strong {
        color: #334155;
    }

    .admin-ticket-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 11px;
        border-radius: 999px;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .04em;
        white-space: nowrap;
    }

    .admin-ticket-status-open {
        background: #dbeafe;
        color: #2563eb;
    }

    .admin-ticket-status-assigned {
        background: #cffafe;
        color: #0e7490;
    }

    .admin-ticket-status-progress {
        background: #fef3c7;
        color: #b45309;
    }

    .admin-ticket-status-resolved {
        background: #dcfce7;
        color: #15803d;
    }

    .admin-ticket-status-closed,
    .admin-ticket-status-neutral {
        background: #e2e8f0;
        color: #475569;
    }

    .admin-ticket-side-stack {
        display: grid;
        gap: 16px;
    }

    .admin-ticket-card {
        padding: 20px;
        border-radius: 17px;
    }

    .admin-ticket-card-header {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        margin-bottom: 17px;
        padding-bottom: 14px;
        border-bottom: 1px solid #eef2f7;
    }

    .admin-ticket-card-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        min-width: 36px;
        height: 36px;
        border-radius: 10px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 14px;
    }

    .admin-ticket-card-header h3 {
        margin: 0 0 3px;
        color: #0f172a;
        font-size: 15px;
        font-weight: 800;
    }

    .admin-ticket-card-header p {
        margin: 0;
        color: #64748b;
        font-size: 9px;
        line-height: 1.5;
    }

    .admin-ticket-info-list {
        display: grid;
        gap: 0;
    }

    .admin-ticket-info-row {
        display: grid;
        grid-template-columns: 42% minmax(0, 1fr);
        gap: 10px;
        padding: 10px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .admin-ticket-info-row:last-child {
        border-bottom: 0;
    }

    .admin-ticket-info-row > span {
        color: #94a3b8;
        font-size: 9px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .admin-ticket-info-row > strong {
        color: #0f172a;
        font-size: 11px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .admin-ticket-mini-status,
    .admin-ticket-priority,
    .admin-ticket-pic {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 8px;
        border-radius: 999px;
        font-size: 8px;
        font-weight: 800;
        letter-spacing: .03em;
    }

    .admin-ticket-mini-active,
    .admin-ticket-priority-low,
    .admin-ticket-pic-assigned {
        background: #dcfce7;
        color: #15803d;
    }

    .admin-ticket-mini-inactive,
    .admin-ticket-priority-high,
    .admin-ticket-pic-unassigned {
        background: #fee2e2;
        color: #b91c1c;
    }

    .admin-ticket-priority-medium {
        background: #fef3c7;
        color: #b45309;
    }

    .admin-ticket-control {
        min-height: 42px;
        border: 1px solid #dbe3ee;
        border-radius: 10px;
        background: #f8fafc;
        color: #0f172a;
        font-size: 11px;
    }

    .admin-ticket-control:focus {
        border-color: #93c5fd;
        background: #ffffff;
        box-shadow: 0 0 0 .2rem rgba(37, 99, 235, .10);
    }

    .admin-ticket-update-btn {
        width: 100%;
    }

    .admin-ticket-message {
        padding: 15px;
        border: 1px solid #e8edf3;
        border-radius: 13px;
        background: #f8fafc;
        color: #334155;
        font-size: 11px;
        line-height: 1.8;
        overflow-wrap: anywhere;
    }

    .admin-ticket-timeline-item {
        display: grid;
        grid-template-columns: 24px minmax(0, 1fr);
        gap: 11px;
    }

    .admin-ticket-timeline-marker {
        position: relative;
        display: flex;
        justify-content: center;
    }

    .admin-ticket-timeline-dot {
        position: relative;
        z-index: 2;
        width: 11px;
        height: 11px;
        margin-top: 16px;
        border: 3px solid #ffffff;
        border-radius: 50%;
        background: #2563eb;
        box-shadow: 0 0 0 3px #dbeafe;
    }

    .admin-ticket-timeline-line {
        position: absolute;
        top: 29px;
        bottom: 0;
        width: 2px;
        background: #dbe3ee;
    }

    .admin-ticket-reply-card {
        margin-bottom: 13px;
        padding: 14px;
        border: 1px solid #e8edf3;
        border-radius: 13px;
        background: #fbfdff;
    }

    .admin-ticket-reply-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 9px;
        margin-bottom: 10px;
    }

    .admin-ticket-user-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 8px;
        border-radius: 999px;
        font-size: 8px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .admin-ticket-user-customer {
        background: #dbeafe;
        color: #2563eb;
    }

    .admin-ticket-user-support {
        background: #ede9fe;
        color: #6d28d9;
    }

    .admin-ticket-reply-time {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: #94a3b8;
        font-size: 8px;
        font-weight: 700;
    }

    .admin-ticket-reply-message {
        color: #334155;
        font-size: 11px;
        line-height: 1.8;
        overflow-wrap: anywhere;
    }

    .admin-ticket-reply-attachment {
        margin-top: 11px;
    }

    .admin-ticket-attachment-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        min-height: 32px;
        padding: 0 9px;
        border: 1px solid #bfdbfe;
        border-radius: 8px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 9px;
        font-weight: 800;
        text-decoration: none;
    }

    .admin-ticket-attachment-btn:hover {
        border-color: #2563eb;
        background: #2563eb;
        color: #ffffff;
    }

    .admin-ticket-empty-timeline {
        padding: 32px 18px;
        border: 1px dashed #cbd5e1;
        border-radius: 13px;
        background: #f8fafc;
        text-align: center;
    }

    .admin-ticket-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        margin: 0 auto 10px;
        border-radius: 14px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 19px;
    }

    .admin-ticket-empty-timeline h4 {
        margin: 0 0 4px;
        color: #0f172a;
        font-size: 13px;
        font-weight: 800;
    }

    .admin-ticket-empty-timeline p {
        margin: 0;
        color: #64748b;
        font-size: 9px;
    }

    .admin-ticket-form-label {
        margin-bottom: 7px;
        color: #334155;
        font-size: 10px;
        font-weight: 800;
    }

    .admin-ticket-form-label > span {
        color: #dc2626;
    }

    .admin-ticket-form-label small {
        margin-left: 4px;
        color: #94a3b8;
        font-size: 8px;
        text-transform: uppercase;
    }

    .admin-ticket-textarea {
        min-height: 145px;
        padding: 12px;
        line-height: 1.7;
        resize: vertical;
    }

    .admin-ticket-upload-box {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 12px;
        border: 1px dashed #bfdbfe;
        border-radius: 12px;
        background: #f8fbff;
    }

    .admin-ticket-upload-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        min-width: 36px;
        height: 36px;
        border-radius: 10px;
        background: #dbeafe;
        color: #2563eb;
        font-size: 14px;
    }

    .admin-ticket-upload-content {
        min-width: 0;
        flex: 1 1 auto;
    }

    .admin-ticket-upload-content strong,
    .admin-ticket-upload-content span {
        display: block;
    }

    .admin-ticket-upload-content strong {
        margin-bottom: 2px;
        color: #0f172a;
        font-size: 10px;
    }

    .admin-ticket-upload-content span {
        color: #64748b;
        font-size: 8px;
    }

    .admin-ticket-file-input {
        width: min(100%, 250px);
        min-height: 37px;
        border: 1px solid #dbe3ee;
        border-radius: 8px;
        background: #ffffff;
        font-size: 9px;
    }

    .admin-ticket-reply-actions {
        display: flex;
        justify-content: flex-end;
    }

    .admin-ticket-modal {
        overflow: hidden;
        border: 0;
        border-radius: 17px;
        box-shadow: 0 24px 60px rgba(15, 23, 42, .16);
    }

    .admin-ticket-modal-header {
        align-items: flex-start;
        padding: 18px 20px;
        border-bottom: 1px solid #eef2f7;
    }

    .admin-ticket-modal-header h5 {
        margin: 0 0 3px;
        color: #0f172a;
        font-size: 16px;
        font-weight: 800;
    }

    .admin-ticket-modal-header p {
        margin: 0;
        color: #64748b;
        font-size: 9px;
    }

    .admin-ticket-modal-body {
        padding: 20px;
        background: #f8fafc;
    }

    .admin-ticket-modal-footer {
        padding: 14px 20px;
        border-top: 1px solid #eef2f7;
    }

    .admin-ticket-modal-cancel {
        border: 1px solid #dbe3ee;
        background: #ffffff;
        color: #475569;
    }

    @media (max-width: 767.98px) {
        .admin-ticket-hero {
            flex-direction: column;
        }

        .admin-ticket-upload-box {
            align-items: flex-start;
            flex-direction: column;
        }

        .admin-ticket-file-input {
            width: 100%;
        }
    }

    @media (max-width: 575.98px) {
        .admin-ticket-hero,
        .admin-ticket-card {
            padding: 17px;
        }

        .admin-ticket-hero-title {
            font-size: 20px;
        }

        .admin-ticket-header-actions {
            width: 100%;
        }

        .admin-ticket-back-btn,
        .admin-ticket-assign-btn {
            flex: 1 1 auto;
        }

        .admin-ticket-info-row {
            grid-template-columns: 1fr;
            gap: 4px;
        }

        .admin-ticket-reply-actions {
            align-items: stretch;
        }

        .admin-ticket-send-btn {
            width: 100%;
        }
    }
</style>

@endsection