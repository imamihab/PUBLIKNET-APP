@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    <!-- PAGE HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div class="d-flex align-items-center">

            <div
                class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                style="
                    width:70px;
                    height:70px;
                    font-size:30px;
                "
            >

                <i class="bi bi-person-fill"></i>

            </div>

            <div>

                <h2 class="fw-bold mb-1">

                    {{ $service->customer->name }}

                </h2>

                <div class="d-flex align-items-center gap-3">

                    <span class="text-muted">

                        ID Pelanggan :

                        <strong>

                            CUST-{{ str_pad($service->customer_id, 4, '0', STR_PAD_LEFT) }}

                        </strong>

                    </span>

                    <span class="text-muted">

                        Username :

                        <strong>

                            {{ $service->username }}

                        </strong>

                    </span>

                   @if($service->customer == 'ACTIVE')

                        <span class="badge bg-success">

                            ACTIVE

                        </span>

                    @elseif($service->status == 'INACTIVE')

                        <span class="badge bg-danger">

                            SUSPEND

                        </span>

                    @else

                        <span class="badge bg-secondary">

                            {{ $service->status }}

                        </span>

                    @endif
                    @if($session)

                        <span class="badge bg-primary">

                            PPP ONLINE

                        </span>

                    @else

                        <span class="badge bg-dark">

                            PPP OFFLINE

                        </span>

                    @endif
                </div>

            </div>

        </div>

        <div>

            <a
                href="/billing/member"
                class="btn btn-outline-secondary rounded-3"
            >

                <i class="bi bi-arrow-left"></i>

                Back

            </a>

        </div>

    </div>

    <!-- SUMMARY CARD -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body">

            <div class="row g-4">

                <div class="col-lg-2">

                    <div class="d-flex align-items-center">

                        <div
                            class="bg-primary bg-opacity-10 rounded-circle p-3 me-3"
                        >

                            <i
                                class="bi bi-wifi text-primary"
                                style="font-size:25px;"
                            ></i>

                        </div>

                        <div>

                            <small class="text-muted">
                                Paket
                            </small>

                            <h6 class="fw-bold mb-0">

                                {{ $service->package_name }}

                            </h6>

                        </div>

                    </div>

                </div>

                <div class="col-lg-2">

                    <div class="d-flex align-items-center">

                        <div
                            class="bg-success bg-opacity-10 rounded-circle p-3 me-3"
                        >

                            <i
                                class="bi bi-credit-card text-success"
                                style="font-size:25px;"
                            ></i>

                        </div>

                        <div>

                            <small class="text-muted">
                                Billing Type
                            </small>

                            <h6 class="fw-bold mb-0">

                                {{ $service->billing_type }}

                            </h6>

                        </div>

                    </div>

                </div>

                <div class="col-lg-2">

                    <div class="d-flex align-items-center">

                        <div
                            class="bg-warning bg-opacity-10 rounded-circle p-3 me-3"
                        >

                            <i
                                class="bi bi-calendar-event text-warning"
                                style="font-size:25px;"
                            ></i>

                        </div>

                        <div>

                            <small class="text-muted">
                                Due Date
                            </small>

                            <h6 class="fw-bold mb-0">

                                 @if($currentInvoice)

                                {{
                                    \Carbon\Carbon::parse(
                                        $currentInvoice->due_date
                                    )->format('d F Y')
                                }}

                            @else

                                -

                            @endif

                            </h6>

                        </div>

                    </div>

                </div>

                <div class="col-lg-3">

                    <div class="d-flex align-items-center">

                        <div
                            class="bg-danger bg-opacity-10 rounded-circle p-3 me-3"
                        >

                            <i
                                class="bi bi-cash-stack text-danger"
                                style="font-size:25px;"
                            ></i>

                        </div>

                        <div>

                            <small class="text-muted">
                                Outstanding
                            </small>

                            <h5 class="fw-bold text-danger mb-0">

                                Rp {{ number_format(

                                    $currentInvoice?->amount ?? 0,

                                    0,

                                    ',',

                                    '.'

                                ) }}

                            </h5>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- DETAIL CARDS -->
<div class="row g-4">

    <!-- CONTACT DETAIL -->
    <div class="col-lg-4">

        <div class="card border-0 shadow-sm rounded-4 h-100">

            <div
                class="card-header bg-primary text-white rounded-top-4"
            >

                <div class="d-flex justify-content-between align-items-center">

                    <div class="d-flex align-items-center">

                        <i class="bi bi-person-lines-fill me-2"></i>

                        <strong>

                            Contact Detail

                        </strong>

                    </div>

                    <button
                        class="btn btn-light btn-sm rounded-3"
                        data-bs-toggle="modal"
                        data-bs-target="#editContactModal"
                    >

                        <i class="bi bi-pencil-square"></i>

                        Edit

                    </button>

                </div>

            </div>

            <div class="card-body">

                <table class="table table-borderless align-middle mb-0">

                    <tr>

                        <td width="40%">

                            Nama

                        </td>

                        <td>

                            {{ $service->customer->full_name }}

                        </td>

                    </tr>

                    <tr>

                        <td>

                            Telepon

                        </td>

                        <td>

                            {{ $service->customer->phone ?? '-' }}

                        </td>

                    </tr>

                    <tr>

                        <td>

                            WhatsApp

                        </td>

                        <td>

                            {{ $service->customer->phone ?? '-' }}

                        </td>

                    </tr>

                    <tr>

                        <td>

                            Email

                        </td>

                        <td>

                            {{ $service->customer->email ?? '-' }}

                        </td>

                    </tr>

                    <tr>

                        <td>

                            Address

                        </td>

                        <td>

                            {{ $service->customer->address ?? '-' }}

                        </td>

                    </tr>

                </table>

            </div>

        </div>

    </div>

        <!-- PAYMENT DETAIL -->
        <div class="col-lg-4">

            <div class="card border-0 shadow-sm rounded-4 h-100">

                <div
                    class="card-header bg-success text-white rounded-top-4"
                >

                    <div class="d-flex align-items-center">

                        <i class="bi bi-credit-card-2-front me-2"></i>

                        <strong>

                            Payment Detail

                        </strong>

                    </div>

                </div>

                <div class="card-body">

                    <table class="table table-borderless align-middle">

                        <tr>
                            <td width="45%">Profile</td>
                            <td>{{ $service->package_name }}</td>
                        </tr>

                        <tr>
                            <td>Billing Type</td>
                            <td>{{ $service->billing_type }}</td>
                        </tr>

                        <tr>

                            <td>

                                Next Invoice

                            </td>

                            <td>

                                {{ $nextBillingPeriod ?? '-' }}

                            </td>

                        </tr>

                        <tr>
                            <td>Due Date</td>
                            <td>

                                @if($currentInvoice)

                                    {{
                                        \Carbon\Carbon::parse(
                                            $currentInvoice->due_date
                                        )->format('d F Y')
                                    }}

                                @else

                                    -

                                @endif

                            </td>
                        </tr>

                        <tr>
                            <td>Amount</td>

                            <td>

                                Rp {{ number_format(

                                    $currentInvoice?->amount ?? 0,

                                    0,

                                    ',',

                                    '.'

                                ) }}

                            </td>

                        </tr>

                        <tr>

                            <td>Status</td>

                            <td>

                                @if($currentInvoice)

                                    <span class="badge bg-warning text-dark">

                                        {{ $currentInvoice->status }}

                                    </span>

                                @else

                                    -

                                @endif

                            </td>

                        </tr>

                        <tr>
                            <td>Total Outstanding</td>

                            <td class="fw-bold text-danger">

                                Rp {{ number_format(

                                    \App\Models\Invoice::where(
                                        'service_id',
                                        $service->id
                                    )
                                    ->where(
                                        'status',
                                        'UNPAID'
                                    )
                                    ->sum('amount'),

                                    0,

                                    ',',

                                    '.'

                                ) }}

                            </td>

                        </tr>

                    </table>

                </div>

            </div>

        </div>

        <!-- INTERNET DETAIL -->
        <div class="col-lg-4">

            <div class="card border-0 shadow-sm rounded-4 h-100">

                <div
                    class="card-header bg-dark text-white rounded-top-4"
                >

                    <div class="d-flex align-items-center">

                        <i class="bi bi-router-fill me-2"></i>

                        <strong>

                            Internet Detail

                        </strong>

                    </div>

                </div>

                <div class="card-body">

                    <table class="table table-borderless align-middle">

                        <tr>
                            <td width="45%">PPPoE Username</td>
                            <td>{{ $service->username }}</td>
                        </tr>

                        <tr>
                            <td>PPPoE Password</td>
                            <td>{{ $service->password }}</td>
                        </tr>

                        <tr>
                            <td>NAS Router</td>
                            <td>{{ $session->nasipaddress ?? '-' }}</td>
                        </tr>

                        <tr>
                            <td>IP Address</td>
                            <td>{{ $session->framedipaddress ?? '-' }}</td>
                        </tr>

                        <tr>

                            <td>Status</td>

                            <td>

                                @if($session)

                                    <span class="badge bg-success">

                                        ONLINE

                                    </span>

                                @else

                                    <span class="badge bg-secondary">

                                        OFFLINE

                                    </span>

                                @endif

                            </td>

                        </tr>

                        <tr>

                            <td>Session Time</td>

                            <td>

                                @if($session)

                                    {{ gmdate('H:i:s', $session->acctsessiontime) }}

                                @else

                                    -

                                @endif

                            </td>

                        </tr>

                        <tr>

                            <td>Upload Usage</td>

                            <td>

                                @if($session)

                                    {{
                                        number_format(
                                            $session->acctinputoctets
                                            / 1024 / 1024 / 1024,
                                            2
                                        )
                                    }} GB

                                @else

                                    -

                                @endif

                            </td>

                        </tr>

                        <tr>

                            <td>Download Usage</td>

                            <td>

                                @if($session)

                                    {{
                                        number_format(
                                            $session->acctoutputoctets
                                            / 1024 / 1024 / 1024,
                                            2
                                        )
                                    }} GB

                                @else

                                    -

                                @endif

                            </td>

                        </tr>

                        <tr>

                            <td>Last Seen</td>

                            <td>

                                @if($session)

                                    {{
                                        \Carbon\Carbon::createFromTimestamp(
                                            $session->acctupdatetime
                                        )->diffForHumans()
                                    }}

                                @else

                                    Offline

                                @endif

                            </td>

                        </tr>

                    </table>

                </div>

            </div>

        </div>

    </div>

    <!-- ACTION -->
    <div class="card border-0 shadow-sm rounded-4 mt-4">

        <div class="card-header bg-light">

            <strong>

                <i class="bi bi-lightning-charge"></i>

                Action

            </strong>

        </div>

        <div class="card-body">

            <div class="d-flex flex-wrap gap-3">

                @if($currentInvoice)

                    <a
                        href="{{ route(
                            'billing.invoice.show',
                            $currentInvoice->id
                        ) }}"
                        class="btn btn-primary"
                    >

                        <i class="bi bi-receipt"></i>

                        Invoice Detail

                    </a>

                    @else

                    <button
                        class="btn btn-primary"
                        disabled
                    >

                        <i class="bi bi-receipt"></i>

                        No Invoice

                    </button>

                    @endif

                <button class="btn btn-info text-white rounded-3">

                    <a
                        href="{{ route(

                            'billing.member.history',

                            $service->id

                        ) }}"
                        class="btn btn-info text-white"
                    >

                        <i class="bi bi-clock-history"></i>

                        Historical Pembayaran

                    </a>

                </button>

                <button class="btn btn-success rounded-3">

                    <i class="bi bi-cash-coin"></i>

                    Make Payment

                </button>

                <button
                    class="btn btn-primary rounded-3"
                    data-bs-toggle="modal"
                    data-bs-target="#editMemberModal"
                >

                    <i class="bi bi-pencil-square"></i>

                    Edit Member

                </button>

               

                

                   

                    

               

            </div>

            <div class="alert alert-primary mt-4 mb-0">

                <i class="bi bi-info-circle"></i>

                Klik tombol di atas untuk melihat detail invoice,
                histori pembayaran, atau melakukan pembayaran.

            </div>

        </div>

    </div>

</div>
<div
    class="modal fade"
    id="editContactModal"
    tabindex="-1"
>

    <div class="modal-dialog modal-lg">

        <div class="modal-content rounded-4 border-0">

            <form
                method="POST"
                action="/billing/member/update-contact/{{ $service->customer->id }}"
            >

                @csrf

                @method('PUT')

                <div class="modal-header">

                    <h5 class="modal-title">

                        Edit Contact Detail

                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                    ></button>

                </div>

                <div class="modal-body">

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label class="form-label">

                                Full Name

                            </label>

                            <input
                                type="text"
                                class="form-control"
                                name="name"
                                value="{{ $service->customer->full_name }}"
                                required
                            >

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">

                                Email

                            </label>

                            <input
                                type="email"
                                class="form-control"
                                name="email"
                                value="{{ $service->customer->email }}"
                            >

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">

                                Phone Number

                            </label>

                            <input
                                type="text"
                                class="form-control"
                                name="phone"
                                value="{{ $service->customer->phone }}"
                            >

                        </div>

                        <div class="col-md-12">

                            <label class="form-label">

                                Address

                            </label>

                            <textarea
                                class="form-control"
                                rows="4"
                                name="address"
                            >{{ $service->customer->address }}</textarea>

                        </div>

                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        class="btn btn-primary rounded-3"
                    >

                        Save Changes

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<div
    class="modal fade"
    id="editMemberModal"
    tabindex="-1"
>

    <div
        class="modal-dialog modal-xl modal-dialog-centered edit-member-modal"
    >

        <div class="modal-content border-0 shadow-lg">

            <!-- HEADER -->
            <div
                class="modal-header border-0 text-white"
                style="
                    background:
                        linear-gradient(
                            135deg,
                            #2563eb,
                            #1d4ed8
                        );
                    padding:25px 30px;
                "
            >

                <h4
                    class="modal-title fw-bold d-flex align-items-center gap-2"
                >

                    <i class="bi bi-pencil-square"></i>

                    Edit Member

                </h4>

                <button
                    type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="modal"
                ></button>

            </div>

            <!-- FORM -->
            <form
                method="POST"
                action="{{ route(
                    'billing.member.update',
                    $service->id
                ) }}"
            >

                @csrf

                @method('PUT')

                <!-- BODY -->
                <div
                    class="modal-body"
                    style="
                        background:#f8fafc;
                        padding:30px;
                    "
                >

                    <!-- CUSTOMER INFO -->
                    <div
                        class="bg-white rounded-4 p-4 shadow-sm mb-4"
                    >

                        <div
                            class="fw-bold mb-4 d-flex align-items-center gap-2"
                        >

                            <i class="bi bi-person-fill text-primary"></i>

                            Customer Information

                        </div>

                        <div class="row g-3">

                            <div class="col-md-6">

                                <label class="form-label">

                                    Full Name

                                </label>

                                <input
                                    type="text"
                                    name="full_name"
                                    class="form-control"
                                    value="{{ $service->customer->full_name }}"
                                >

                            </div>

                            <div class="col-md-6">

                                <label class="form-label">

                                    Phone

                                </label>

                                <input
                                    type="text"
                                    name="phone"
                                    class="form-control"
                                    value="{{ $service->customer->phone }}"
                                >

                            </div>

                            <div class="col-md-12">

                                <label class="form-label">

                                    Address

                                </label>

                                <textarea
                                    name="address"
                                    class="form-control"
                                    rows="3"
                                >{{ $service->customer->address }}</textarea>

                            </div>

                        </div>

                    </div>

                    <!-- PPP SERVICE -->
                    <div
                        class="bg-white rounded-4 p-4 shadow-sm"
                    >

                        <div
                            class="fw-bold mb-4 d-flex align-items-center gap-2"
                        >

                            <i class="bi bi-router-fill text-success"></i>

                            PPP Service

                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">

                                <label class="form-label">

                                    PPP Username

                                </label>

                                <input
                                    type="text"
                                    name="username"
                                    class="form-control"
                                    value="{{ $service->username }}"
                                >

                            </div>

                            <div class="col-md-6">

                                <label class="form-label">

                                    Package

                                </label>

                                <select
                                    name="package_name"
                                    class="form-select"
                                >

                                    @foreach($packages as $package)

                                        <option
                                            value="{{ $package->name }}"
                                            {{ $service->package_name == $package->name ? 'selected' : '' }}
                                        >

                                            {{ $package->name }}

                                        </option>

                                    @endforeach

                                </select>

                            </div>

                            <div class="col-md-6">

                                <label class="form-label">

                                    PPP Password

                                </label>

                                <input
                                    type="text"
                                    name="password"
                                    class="form-control"
                                    value="{{ $service->password }}"
                                >

                            </div>

                        </div>

                    </div>

                </div>

                <!-- FOOTER -->
                <div
                    class="modal-footer border-0 bg-white"
                    style="padding:20px 30px;"
                >

                    <button
                        type="button"
                        class="btn btn-light rounded-4 px-4"
                        data-bs-dismiss="modal"
                    >

                        Close

                    </button>

                    <button
                        type="submit"
                        class="btn btn-primary rounded-4 px-4"
                    >

                        <i class="bi bi-check-circle"></i>

                        Update Member

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<style>

.edit-member-modal .modal-content {

    border-radius: 28px;

    overflow: hidden;

}

.edit-member-modal .form-control,
.edit-member-modal .form-select {

    min-height: 52px;

    border-radius: 14px;

    border: 1px solid #dbe3ee;

}

.edit-member-modal textarea {

    border-radius: 14px;

}

.edit-member-modal label {

    font-weight: 600;

    margin-bottom: 8px;

}

</style>
@endsection