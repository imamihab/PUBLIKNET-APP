@extends('portal.layouts.app')

@section('title', 'Open Support Ticket')

@section('content')

<div class="ticket-create-page">

    <div class="ticket-create-container">

        {{-- HEADER --}}

        <div class="ticket-create-header">

            <div class="ticket-create-header-icon">
                <i class="bi bi-headset"></i>
            </div>

            <div>

                <div class="ticket-create-badge">
                    <i class="bi bi-life-preserver"></i>
                    Customer Support
                </div>

                <h1 class="ticket-create-title">
                    Open Support Ticket
                </h1>

                <p class="ticket-create-subtitle">
                    Tell us about your issue and our support team will assist you
                    as soon as possible.
                </p>

            </div>

        </div>

        {{-- VALIDATION ERROR --}}

        @if ($errors->any())

            <div class="ticket-alert">

                <div class="ticket-alert-icon">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>

                <div>

                    <strong>
                        Please check your input
                    </strong>

                    <ul class="mb-0 mt-2">

                        @foreach ($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            </div>

        @endif

        {{-- FORM --}}

        <form
            method="POST"
            action="{{ route('tickets.store') }}"
            enctype="multipart/form-data"
            class="ticket-form"
        >

            @csrf

            <div class="ticket-form-section">

                <div class="ticket-section-heading">

                    <div class="ticket-section-icon">
                        <i class="bi bi-card-text"></i>
                    </div>

                    <div>

                        <h2>
                            Ticket Information
                        </h2>

                        <p>
                            Provide the main information about your support request.
                        </p>

                    </div>

                </div>

                {{-- SUBJECT --}}

                <div class="mb-4">

                    <label
                        for="subject"
                        class="ticket-form-label"
                    >
                        Subject
                        <span>*</span>
                    </label>

                    <div class="ticket-input-wrap">

                        <i class="bi bi-chat-left-text ticket-input-icon"></i>

                        <input
                            type="text"
                            name="subject"
                            id="subject"
                            value="{{ old('subject') }}"
                            class="form-control ticket-form-control"
                            placeholder="Example: Internet frequently disconnected"
                            required
                            autofocus
                        >

                    </div>

                </div>

                {{-- CATEGORY & PRIORITY --}}

                <div class="row g-4">

                    <div class="col-md-6">

                        <label
                            for="category"
                            class="ticket-form-label"
                        >
                            Category
                            <span>*</span>
                        </label>

                        <select
                            name="category"
                            id="category"
                            class="form-select ticket-form-control"
                            required
                        >

                            <option
                                value="Internet Down"
                                @selected(
                                    old('category') === 'Internet Down'
                                )
                            >
                                Internet Down
                            </option>

                            <option
                                value="Slow Connection"
                                @selected(
                                    old('category') === 'Slow Connection'
                                )
                            >
                                Slow Connection
                            </option>

                            <option
                                value="Billing"
                                @selected(
                                    old('category') === 'Billing'
                                )
                            >
                                Billing
                            </option>

                            <option
                                value="Installation"
                                @selected(
                                    old('category') === 'Installation'
                                )
                            >
                                Installation
                            </option>

                            <option
                                value="Relocation"
                                @selected(
                                    old('category') === 'Relocation'
                                )
                            >
                                Relocation
                            </option>

                            <option
                                value="Other"
                                @selected(
                                    old('category') === 'Other'
                                )
                            >
                                Other
                            </option>

                        </select>

                    </div>

                    <div class="col-md-6">

                        <label
                            for="priority"
                            class="ticket-form-label"
                        >
                            Priority
                            <span>*</span>
                        </label>

                        <select
                            name="priority"
                            id="priority"
                            class="form-select ticket-form-control"
                            required
                        >

                            <option
                                value="LOW"
                                @selected(
                                    old('priority') === 'LOW'
                                )
                            >
                                LOW
                            </option>

                            <option
                                value="MEDIUM"
                                @selected(
                                    old('priority', 'MEDIUM') === 'MEDIUM'
                                )
                            >
                                MEDIUM
                            </option>

                            <option
                                value="HIGH"
                                @selected(
                                    old('priority') === 'HIGH'
                                )
                            >
                                HIGH
                            </option>

                        </select>

                    </div>

                </div>

            </div>

            <div class="ticket-form-section">

                <div class="ticket-section-heading">

                    <div class="ticket-section-icon">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>

                    <div>

                        <h2>
                            Issue Details
                        </h2>

                        <p>
                            Describe the issue clearly to help our team investigate faster.
                        </p>

                    </div>

                </div>

                {{-- DESCRIPTION --}}

                <div class="mb-4">

                    <label
                        for="description"
                        class="ticket-form-label"
                    >
                        Description
                        <span>*</span>
                    </label>

                    <textarea
                        rows="8"
                        name="description"
                        id="description"
                        class="form-control ticket-form-control ticket-textarea"
                        placeholder="Describe your issue in detail..."
                        required
                    >{{ old('description') }}</textarea>

                    <div class="ticket-field-help">
                        Include when the issue started, affected service, and any
                        troubleshooting steps already attempted.
                    </div>

                </div>

                {{-- ATTACHMENT --}}

                <div>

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
                                Screenshot or photo related to the issue.
                            </span>

                        </div>

                        <input
                            type="file"
                            name="attachment"
                            id="attachment"
                            class="form-control ticket-file-input"
                            accept=".jpg,.jpeg,.png,.webp,.pdf"
                        >

                    </div>

                    <div class="ticket-field-help">
                        Accepted formats: JPG, PNG, WEBP, or PDF.
                    </div>

                </div>

            </div>

            {{-- ACTIONS --}}

            <div class="ticket-form-actions">

                <a
                    href="{{ route('tickets.index') }}"
                    class="ticket-cancel-btn"
                >
                    <i class="bi bi-arrow-left"></i>
                    Cancel
                </a>

                <button
                    type="submit"
                    class="ticket-submit-btn"
                >
                    <i class="bi bi-send-fill"></i>
                    Submit Ticket
                </button>

            </div>

        </form>

    </div>

</div>

<style>
    .ticket-create-page {
        padding-bottom: 26px;
    }

    .ticket-create-container {
        width: min(100%, 940px);
        margin: 0 auto;
    }

    .ticket-create-header,
    .ticket-form-section {
        border: 1px solid #e6ebf2;
        background: #ffffff;
        box-shadow: 0 8px 24px rgba(15, 23, 42, .05);
    }

    .ticket-create-header {
        display: flex;
        align-items: center;
        gap: 18px;
        margin-bottom: 16px;
        padding: 24px;
        border-radius: 20px;
    }

    .ticket-create-header-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 58px;
        min-width: 58px;
        height: 58px;
        border-radius: 17px;
        background:
            linear-gradient(
                135deg,
                #2563eb,
                #7c3aed
            );
        color: #ffffff;
        font-size: 24px;
        box-shadow: 0 12px 24px rgba(37, 99, 235, .22);
    }

    .ticket-create-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 7px;
        padding: 5px 9px;
        border-radius: 999px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .05em;
        text-transform: uppercase;
    }

    .ticket-create-title {
        margin: 0 0 5px;
        color: #0f172a;
        font-size: 25px;
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .ticket-create-subtitle {
        max-width: 680px;
        margin: 0;
        color: #64748b;
        font-size: 12px;
        line-height: 1.7;
    }

    .ticket-alert {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 16px;
        padding: 14px 16px;
        border: 1px solid #fecaca;
        border-radius: 14px;
        background: #fff7f7;
        color: #b91c1c;
        font-size: 12px;
        line-height: 1.6;
    }

    .ticket-alert-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        min-width: 34px;
        height: 34px;
        border-radius: 10px;
        background: #fee2e2;
        color: #b91c1c;
    }

    .ticket-form {
        display: grid;
        gap: 16px;
    }

    .ticket-form-section {
        padding: 22px;
        border-radius: 18px;
    }

    .ticket-section-heading {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 1px solid #eef2f7;
    }

    .ticket-section-icon {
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

    .ticket-section-heading h2 {
        margin: 0 0 3px;
        color: #0f172a;
        font-size: 16px;
        font-weight: 800;
        letter-spacing: -.02em;
    }

    .ticket-section-heading p {
        margin: 0;
        color: #64748b;
        font-size: 11px;
        line-height: 1.6;
    }

    .ticket-form-label {
        margin-bottom: 8px;
        color: #334155;
        font-size: 12px;
        font-weight: 800;
    }

    .ticket-form-label > span {
        color: #dc2626;
    }

    .ticket-form-label small {
        margin-left: 4px;
        color: #94a3b8;
        font-size: 9px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .ticket-input-wrap {
        position: relative;
    }

    .ticket-input-icon {
        position: absolute;
        top: 50%;
        left: 14px;
        z-index: 2;
        color: #94a3b8;
        transform: translateY(-50%);
    }

    .ticket-form-control {
        min-height: 48px;
        border: 1px solid #dbe3ee;
        border-radius: 12px;
        background: #f8fafc;
        color: #0f172a;
        font-size: 13px;
    }

    .ticket-input-wrap .ticket-form-control {
        padding-left: 42px;
    }

    .ticket-form-control:focus {
        border-color: #93c5fd;
        background: #ffffff;
        box-shadow: 0 0 0 .2rem rgba(37, 99, 235, .10);
    }

    .ticket-form-control::placeholder {
        color: #94a3b8;
    }

    .ticket-textarea {
        min-height: 180px;
        padding: 14px;
        resize: vertical;
        line-height: 1.7;
    }

    .ticket-field-help {
        margin-top: 7px;
        color: #94a3b8;
        font-size: 10px;
        line-height: 1.6;
    }

    .ticket-upload-box {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px;
        border: 1px dashed #bfdbfe;
        border-radius: 14px;
        background: #f8fbff;
    }

    .ticket-upload-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        min-width: 40px;
        height: 40px;
        border-radius: 12px;
        background: #dbeafe;
        color: #2563eb;
        font-size: 17px;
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
        margin-bottom: 3px;
        color: #0f172a;
        font-size: 12px;
    }

    .ticket-upload-content span {
        color: #64748b;
        font-size: 10px;
    }

    .ticket-file-input {
        width: min(100%, 260px);
        min-height: 40px;
        border: 1px solid #dbe3ee;
        border-radius: 10px;
        background: #ffffff;
        font-size: 11px;
    }

    .ticket-form-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        padding-top: 2px;
    }

    .ticket-submit-btn,
    .ticket-cancel-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 0 16px;
        border-radius: 11px;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none;
        transition:
            transform .18s ease,
            border-color .18s ease,
            background-color .18s ease,
            box-shadow .18s ease;
    }

    .ticket-submit-btn {
        border: 0;
        background:
            linear-gradient(
                135deg,
                #2563eb,
                #1d4ed8
            );
        color: #ffffff;
        box-shadow: 0 10px 22px rgba(37, 99, 235, .22);
    }

    .ticket-submit-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 14px 26px rgba(37, 99, 235, .28);
    }

    .ticket-cancel-btn {
        border: 1px solid #dbe3ee;
        background: #ffffff;
        color: #475569;
    }

    .ticket-cancel-btn:hover {
        border-color: #cbd5e1;
        background: #f8fafc;
        color: #0f172a;
    }

    @media (max-width: 767.98px) {
        .ticket-create-header {
            align-items: flex-start;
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
        .ticket-create-header {
            padding: 19px;
        }

        .ticket-create-header-icon {
            width: 48px;
            min-width: 48px;
            height: 48px;
            border-radius: 14px;
            font-size: 20px;
        }

        .ticket-create-title {
            font-size: 21px;
        }

        .ticket-form-section {
            padding: 18px;
        }

        .ticket-form-actions {
            align-items: stretch;
            flex-direction: column-reverse;
        }

        .ticket-submit-btn,
        .ticket-cancel-btn {
            width: 100%;
        }
    }
</style>

@endsection