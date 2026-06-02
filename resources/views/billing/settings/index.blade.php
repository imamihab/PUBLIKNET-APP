@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-header bg-white">

            <h4 class="fw-bold mb-0">

                Billing Settings

            </h4>

        </div>

        <div class="card-body">

            <form method="POST">

                @csrf

                <div class="row g-4">

                    <div class="col-md-6">

                        <label class="form-label">

                            Recycle Due Date

                        </label>

                        <input
                            type="number"
                            name="due_date"
                            class="form-control"
                            value="{{ $setting->due_date }}"
                        >

                        <small class="text-muted">

                            Used only for customer with RECYCLE billing period

                        </small>

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">

                            Minimum Generate Day

                        </label>

                        <input
                            type="number"
                            name="minimum_generate_day"
                            class="form-control"
                            value="{{ $setting->minimum_generate_day }}"
                        >

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">

                            Suspend Deadline

                        </label>

                        <input
                            type="number"
                            name="suspend_deadline"
                            class="form-control"
                            value="{{ $setting->suspend_deadline }}"
                        >

                        <small class="text-muted">

                            0 = Disable Suspend

                        </small>

                    </div>

                    <div class="col-md-6">

                        <label class="form-label">

                            Reminder Invoice Day

                        </label>

                        <input
                            type="number"
                            name="reminder_invoice_day"
                            class="form-control"
                            value="{{ $setting->reminder_invoice_day }}"
                        >

                    </div>

                   

                    <div class="col-md-6">

                        <div class="form-check mt-4">

                            <input
                                class="form-check-input"
                                type="checkbox"
                                name="auto_suspend"
                                {{ $setting->auto_suspend ? 'checked' : '' }}
                            >

                            <label class="form-check-label">

                                Auto Suspend

                            </label>

                        </div>

                        <div class="form-check">

                            <input
                                class="form-check-input"
                                type="checkbox"
                                name="auto_unsuspend"
                                {{ $setting->auto_unsuspend ? 'checked' : '' }}
                            >

                            <label class="form-check-label">

                                Auto Unsuspend

                            </label>

                        </div>

                        <div class="form-check">

                            <input
                                class="form-check-input"
                                type="checkbox"
                                name="wa_notification"
                                {{ $setting->wa_notification ? 'checked' : '' }}
                            >

                            <label class="form-check-label">

                                WhatsApp Notification

                            </label>

                        </div>

                    </div>

                </div>

                <hr class="my-4">

                <button class="btn btn-primary rounded-3">

                    Save Settings

                </button>

            </form>

        </div>

    </div>

</div>

@endsection