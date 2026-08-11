@extends('portal.layouts.app')

@section('title', 'Ticket Detail')

@section('content')

@php
    $statusConfig = [
        'OPEN' => [
            'icon' => 'bi-folder2-open',
            'class' => 'ticket-status-open',
            'label' => 'OPEN',
        ],
        'ASSIGNED' => [
            'icon' => 'bi-person-check',
            'class' => 'ticket-status-assigned',
            'label' => 'ASSIGNED',
        ],
        'IN_PROGRESS' => [
            'icon' => 'bi-tools',
            'class' => 'ticket-status-progress',
            'label' => 'IN PROGRESS',
        ],
        'RESOLVED' => [
            'icon' => 'bi-check-circle-fill',
            'class' => 'ticket-status-resolved',
            'label' => 'RESOLVED',
        ],
        'CLOSED' => [
            'icon' => 'bi-lock-fill',
            'class' => 'ticket-status-closed',
            'label' => 'CLOSED',
        ],
    ];

    $currentStatus = $statusConfig[$ticket->status]
        ?? [
            'icon' => 'bi-question-circle',
            'class' => 'ticket-status-neutral',
            'label' => $ticket->status,
        ];

    $priorityClass = match ($ticket->priority) {
        'HIGH' => 'ticket-priority-high',
        'MEDIUM' => 'ticket-priority-medium',
        default => 'ticket-priority-low',
    };

    $priorityIcon = match ($ticket->priority) {
        'HIGH' => 'bi-exclamation-octagon-fill',
        'MEDIUM' => 'bi-exclamation-triangle-fill',
        default => 'bi-check-circle-fill',
    };
@endphp

<div class="ticket-detail-page">

    <div class="ticket-detail-toolbar">

        <a
            href="{{ route('tickets.index') }}"
            class="ticket-back-btn"
        >
            <i class="bi bi-arrow-left"></i>
            Back to Ticket List
        </a>

    </div>

    {{-- HEADER --}}

    <section class="ticket-detail-hero">

        <div>

            <span class="ticket-detail-label">
                Ticket Number
            </span>

            <div class="ticket-detail-number">
                {{ $ticket->ticket_number }}
            </div>

            <h1 class="ticket-detail-title">
                {{ $ticket->subject }}
            </h1>

        </div>

        <span class="ticket-status-badge {{ $currentStatus['class'] }}">

            <i class="bi {{ $currentStatus['icon'] }}"></i>

            {{ $currentStatus['label'] }}

        </span>

    </section>

    {{-- INFO CARDS --}}

    <div class="ticket-info-grid">

        <div class="ticket-info-card">

            <div class="ticket-info-icon ticket-info-blue">
                <i class="bi bi-tags"></i>
            </div>

            <div>

                <span class="ticket-info-label">
                    Category
                </span>

                <strong class="ticket-info-value">
                    {{ $ticket->category }}
                </strong>

            </div>

        </div>

        <div class="ticket-info-card">

            <div class="ticket-info-icon {{ $priorityClass }}">
                <i class="bi {{ $priorityIcon }}"></i>
            </div>

            <div>

                <span class="ticket-info-label">
                    Priority
                </span>

                <strong class="ticket-info-value">
                    {{ $ticket->priority }}
                </strong>

            </div>

        </div>

        <div class="ticket-info-card">

            <div class="ticket-info-icon ticket-info-purple">
                <i class="bi bi-calendar3"></i>
            </div>

            <div>

                <span class="ticket-info-label">
                    Created
                </span>

                <strong class="ticket-info-value">
                    {{ $ticket->created_at->format('d M Y H:i') }}
                </strong>

            </div>

        </div>

    </div>

    {{-- CUSTOMER MESSAGE --}}

    <section class="ticket-panel">

        <div class="ticket-panel-header">

            <div class="ticket-panel-icon">
                <i class="bi bi-chat-left-text"></i>
            </div>

            <div>

                <h2 class="ticket-panel-title">
                    Customer Message
                </h2>

                <p class="ticket-panel-subtitle">
                    Initial issue reported by the customer.
                </p>

            </div>

        </div>

        <div class="ticket-message-box">
            {!! nl2br(e($ticket->description)) !!}
        </div>

    </section>

    {{-- SUCCESS ALERT --}}

    @if(session('success'))

        <div class="ticket-success-alert">

            <i class="bi bi-check-circle-fill"></i>

            <div>
                {{ session('success') }}
            </div>

        </div>

    @endif

    {{-- TIMELINE --}}

    <section class="ticket-panel">

        <div class="ticket-panel-header">

            <div class="ticket-panel-icon">
                <i class="bi bi-clock-history"></i>
            </div>

            <div>

                <h2 class="ticket-panel-title">
                    Timeline
                </h2>

                <p class="ticket-panel-subtitle">
                    Conversation and activity history for this ticket.
                </p>

            </div>

        </div>

        <div class="ticket-timeline">

            @forelse($ticket->replies as $reply)

                <article class="ticket-timeline-item">

                    <div class="ticket-timeline-marker">

                        <div class="ticket-timeline-dot"></div>

                        @unless($loop->last)
                            <div class="ticket-timeline-line"></div>
                        @endunless

                    </div>

                    <div class="ticket-reply-card">

                        <div class="ticket-reply-header">

                            <span
                                class="ticket-user-badge {{
                                    strtolower($reply->user_type) === 'customer'
                                        ? 'ticket-user-customer'
                                        : 'ticket-user-support'
                                }}"
                            >
                                <i class="bi bi-person-circle"></i>
                                {{ $reply->user_type }}
                            </span>

                            <time class="ticket-reply-time">
                                <i class="bi bi-clock"></i>
                                {{ $reply->created_at->format('d M Y H:i') }}
                            </time>

                        </div>

                        <div class="ticket-reply-message">
                            {!! nl2br(e($reply->message)) !!}
                        </div>

                        @if($reply->attachment)

                            <div class="ticket-reply-attachment">

                                <a
                                    href="{{ route(
                                        'tickets.attachment',
                                        $reply->id
                                    ) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="ticket-attachment-btn"
                                >
                                    <i class="bi bi-paperclip"></i>
                                    View Attachment
                                </a>

                            </div>

                        @endif

                    </div>

                </article>

            @empty

                <div class="ticket-empty-timeline">

                    <div class="ticket-empty-timeline-icon">
                        <i class="bi bi-chat-square-dots"></i>
                    </div>

                    <h3>
                        No timeline available
                    </h3>

                    <p>
                        There are no replies or updates for this ticket yet.
                    </p>

                </div>

            @endforelse

        </div>

    </section>

    {{-- REPLY FORM --}}

    <section class="ticket-panel">

        <div class="ticket-panel-header">

            <div class="ticket-panel-icon">
                <i class="bi bi-reply"></i>
            </div>

            <div>

                <h2 class="ticket-panel-title">
                    Reply Ticket
                </h2>

                <p class="ticket-panel-subtitle">
                    Send additional information to the support team.
                </p>

            </div>

        </div>

        @if ($errors->any())

            <div class="ticket-error-alert">

                <i class="bi bi-exclamation-triangle-fill"></i>

                <div>

                    <strong>
                        Please check your reply
                    </strong>

                    <ul class="mb-0 mt-2">

                        @foreach ($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            </div>

        @endif

        <form
            method="POST"
            enctype="multipart/form-data"
            action="{{ route(
                'tickets.reply',
                $ticket->id
            ) }}"
            class="ticket-reply-form"
        >

            @csrf

            <div class="mb-4">

                <label
                    for="message"
                    class="ticket-form-label"
                >
                    Message
                    <span>*</span>
                </label>

                <textarea
                    name="message"
                    id="message"
                    rows="6"
                    class="form-control ticket-form-control ticket-reply-textarea"
                    placeholder="Write your reply..."
                    required
                >{{ old('message') }}</textarea>

            </div>

            <div class="mb-4">

                <label
                    for="attachment"
                    class="ticket-form-label"
                >
                    Attachment
                    <small>
                        Optional
                    </small>
                </label>

                <div class="ticket-upload-box">

                    <div class="ticket-upload-icon">
                        <i class="bi bi-cloud-arrow-up"></i>
                    </div>

                    <div class="ticket-upload-content">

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
                        class="form-control ticket-file-input"
                        accept=".jpg,.jpeg,.png,.pdf"
                    >

                </div>

            </div>

            <div class="ticket-reply-actions">

                <button
                    type="submit"
                    class="ticket-send-btn"
                >
                    <i class="bi bi-send-fill"></i>
                    Send Reply
                </button>

            </div>

        </form>

    </section>

</div>

<style>
    .ticket-detail-page {
        padding-bottom: 28px;
    }

    .ticket-detail-toolbar {
        margin-bottom: 14px;
    }

    .ticket-back-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        min-height: 38px;
        padding: 0 12px;
        border: 1px solid #dbe3ee;
        border-radius: 10px;
        background: #ffffff;
        color: #475569;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
        transition:
            border-color .18s ease,
            background-color .18s ease,
            color .18s ease;
    }

    .ticket-back-btn:hover {
        border-color: #bfdbfe;
        background: #eff6ff;
        color: #2563eb;
    }

    .ticket-detail-hero,
    .ticket-panel,
    .ticket-info-card {
        border: 1px solid #e6ebf2;
        background: #ffffff;
        box-shadow: 0 8px 24px rgba(15, 23, 42, .05);
    }

    .ticket-detail-hero {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 16px;
        padding: 24px;
        border-radius: 20px;
    }

    .ticket-detail-label {
        display: block;
        margin-bottom: 4px;
        color: #94a3b8;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .07em;
        text-transform: uppercase;
    }

    .ticket-detail-number {
        margin-bottom: 10px;
        color: #2563eb;
        font-size: 14px;
        font-weight: 800;
        letter-spacing: .04em;
    }

    .ticket-detail-title {
        margin: 0;
        color: #0f172a;
        font-size: 25px;
        font-weight: 800;
        letter-spacing: -.03em;
        line-height: 1.35;
    }

    .ticket-status-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 12px;
        border-radius: 999px;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .04em;
        white-space: nowrap;
    }

    .ticket-status-open {
        background: #dbeafe;
        color: #2563eb;
    }

    .ticket-status-assigned {
        background: #cffafe;
        color: #0e7490;
    }

    .ticket-status-progress {
        background: #fef3c7;
        color: #b45309;
    }

    .ticket-status-resolved {
        background: #dcfce7;
        color: #15803d;
    }

    .ticket-status-closed,
    .ticket-status-neutral {
        background: #e2e8f0;
        color: #475569;
    }

    .ticket-info-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 16px;
    }

    .ticket-info-card {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
        padding: 15px;
        border-radius: 16px;
    }

    .ticket-info-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        min-width: 42px;
        height: 42px;
        border-radius: 13px;
        font-size: 16px;
    }

    .ticket-info-blue {
        background: #dbeafe;
        color: #2563eb;
    }

    .ticket-info-purple {
        background: #ede9fe;
        color: #6d28d9;
    }

    .ticket-priority-high {
        background: #fee2e2;
        color: #b91c1c;
    }

    .ticket-priority-medium {
        background: #fef3c7;
        color: #b45309;
    }

    .ticket-priority-low {
        background: #dcfce7;
        color: #15803d;
    }

    .ticket-info-label,
    .ticket-info-value {
        display: block;
    }

    .ticket-info-label {
        margin-bottom: 3px;
        color: #94a3b8;
        font-size: 9px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .ticket-info-value {
        overflow: hidden;
        color: #0f172a;
        font-size: 12px;
        font-weight: 800;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .ticket-panel {
        margin-bottom: 16px;
        padding: 22px;
        border-radius: 18px;
    }

    .ticket-panel-header {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 18px;
        padding-bottom: 15px;
        border-bottom: 1px solid #eef2f7;
    }

    .ticket-panel-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        min-width: 38px;
        height: 38px;
        border-radius: 11px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 15px;
    }

    .ticket-panel-title {
        margin: 0 0 3px;
        color: #0f172a;
        font-size: 16px;
        font-weight: 800;
        letter-spacing: -.02em;
    }

    .ticket-panel-subtitle {
        margin: 0;
        color: #64748b;
        font-size: 10px;
        line-height: 1.6;
    }

    .ticket-message-box {
        padding: 16px;
        border: 1px solid #e8edf3;
        border-radius: 14px;
        background: #f8fafc;
        color: #334155;
        font-size: 12px;
        line-height: 1.8;
        overflow-wrap: anywhere;
    }

    .ticket-success-alert,
    .ticket-error-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 16px;
        padding: 13px 15px;
        border-radius: 13px;
        font-size: 11px;
        line-height: 1.6;
    }

    .ticket-success-alert {
        border: 1px solid #bbf7d0;
        background: #f0fdf4;
        color: #15803d;
    }

    .ticket-error-alert {
        border: 1px solid #fecaca;
        background: #fff7f7;
        color: #b91c1c;
    }

    .ticket-timeline {
        display: grid;
        gap: 0;
    }

    .ticket-timeline-item {
        position: relative;
        display: grid;
        grid-template-columns: 24px minmax(0, 1fr);
        gap: 12px;
    }

    .ticket-timeline-marker {
        position: relative;
        display: flex;
        justify-content: center;
    }

    .ticket-timeline-dot {
        position: relative;
        z-index: 2;
        width: 11px;
        height: 11px;
        margin-top: 17px;
        border: 3px solid #ffffff;
        border-radius: 50%;
        background: #2563eb;
        box-shadow: 0 0 0 3px #dbeafe;
    }

    .ticket-timeline-line {
        position: absolute;
        top: 30px;
        bottom: 0;
        width: 2px;
        background: #dbe3ee;
    }

    .ticket-reply-card {
        margin-bottom: 14px;
        padding: 15px;
        border: 1px solid #e8edf3;
        border-radius: 14px;
        background: #fbfdff;
    }

    .ticket-reply-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 11px;
    }

    .ticket-user-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 8px;
        border-radius: 999px;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .04em;
        text-transform: uppercase;
    }

    .ticket-user-customer {
        background: #dbeafe;
        color: #2563eb;
    }

    .ticket-user-support {
        background: #ede9fe;
        color: #6d28d9;
    }

    .ticket-reply-time {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: #94a3b8;
        font-size: 9px;
        font-weight: 700;
    }

    .ticket-reply-message {
        color: #334155;
        font-size: 12px;
        line-height: 1.8;
        overflow-wrap: anywhere;
    }

    .ticket-reply-attachment {
        margin-top: 12px;
    }

    .ticket-attachment-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        min-height: 34px;
        padding: 0 10px;
        border: 1px solid #bfdbfe;
        border-radius: 9px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 10px;
        font-weight: 800;
        text-decoration: none;
    }

    .ticket-attachment-btn:hover {
        border-color: #2563eb;
        background: #2563eb;
        color: #ffffff;
    }

    .ticket-empty-timeline {
        padding: 36px 20px;
        border: 1px dashed #cbd5e1;
        border-radius: 14px;
        background: #f8fafc;
        text-align: center;
    }

    .ticket-empty-timeline-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 54px;
        height: 54px;
        margin: 0 auto 12px;
        border-radius: 16px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 21px;
    }

    .ticket-empty-timeline h3 {
        margin: 0 0 5px;
        color: #0f172a;
        font-size: 14px;
        font-weight: 800;
    }

    .ticket-empty-timeline p {
        margin: 0;
        color: #64748b;
        font-size: 10px;
    }

    .ticket-form-label {
        margin-bottom: 8px;
        color: #334155;
        font-size: 11px;
        font-weight: 800;
    }

    .ticket-form-label > span {
        color: #dc2626;
    }

    .ticket-form-label small {
        margin-left: 4px;
        color: #94a3b8;
        font-size: 8px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .ticket-form-control {
        border: 1px solid #dbe3ee;
        border-radius: 12px;
        background: #f8fafc;
        color: #0f172a;
        font-size: 12px;
    }

    .ticket-form-control:focus {
        border-color: #93c5fd;
        background: #ffffff;
        box-shadow: 0 0 0 .2rem rgba(37, 99, 235, .10);
    }

    .ticket-reply-textarea {
        min-height: 150px;
        padding: 13px;
        line-height: 1.7;
        resize: vertical;
    }

    .ticket-upload-box {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 13px;
        border: 1px dashed #bfdbfe;
        border-radius: 13px;
        background: #f8fbff;
    }

    .ticket-upload-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        min-width: 38px;
        height: 38px;
        border-radius: 11px;
        background: #dbeafe;
        color: #2563eb;
        font-size: 16px;
    }

    .ticket-upload-content {
        min-width: 0;
        flex: 1 1 auto;
    }

    .ticket-upload-content strong,
    .ticket-upload-content span {
        display: block;
    }

    .ticket-upload-content strong {
        margin-bottom: 2px;
        color: #0f172a;
        font-size: 11px;
    }

    .ticket-upload-content span {
        color: #64748b;
        font-size: 9px;
    }

    .ticket-file-input {
        width: min(100%, 260px);
        min-height: 38px;
        border: 1px solid #dbe3ee;
        border-radius: 9px;
        background: #ffffff;
        font-size: 10px;
    }

    .ticket-reply-actions {
        display: flex;
        justify-content: flex-end;
    }

    .ticket-send-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 40px;
        padding: 0 14px;
        border: 0;
        border-radius: 10px;
        background:
            linear-gradient(
                135deg,
                #2563eb,
                #1d4ed8
            );
        color: #ffffff;
        font-size: 11px;
        font-weight: 800;
        box-shadow: 0 10px 22px rgba(37, 99, 235, .22);
    }

    .ticket-send-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 14px 26px rgba(37, 99, 235, .28);
    }

    @media (max-width: 767.98px) {
        .ticket-detail-hero {
            flex-direction: column;
        }

        .ticket-info-grid {
            grid-template-columns: 1fr;
        }

        .ticket-upload-box {
            align-items: flex-start;
            flex-direction: column;
        }

        .ticket-file-input {
            width: 100%;
        }
    }

    @media (max-width: 575.98px) {
        .ticket-detail-hero,
        .ticket-panel {
            padding: 18px;
        }

        .ticket-detail-title {
            font-size: 21px;
        }

        .ticket-reply-actions {
            align-items: stretch;
        }

        .ticket-send-btn {
            width: 100%;
        }
    }
</style>

@endsection