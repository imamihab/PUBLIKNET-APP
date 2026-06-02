@extends('layouts.app')

@section('content')


<!-- STATISTIC -->

<div class="row g-4 mb-4">

    <div class="col-md-3">

        <div class="stat-card d-flex justify-content-between align-items-center">

            <div>

                <div class="card-title-small">
                    Total PPP Users
                </div>

                <div class="card-value">
                    {{ $totalUsers }}
                </div>

                <div class="text-muted small">
                    Registered Customers
                </div>

            </div>

            <div class="stat-icon">

                <i class="bi bi-people"></i>

            </div>

        </div>

    </div>

    

    <div class="col-md-3">

        <div class="stat-card d-flex justify-content-between align-items-center">

            <div>

                <div class="card-title-small">
                    Active Users
                </div>

                <div class="card-value">
                    {{ $activeUsers }}
                </div>

                <div class="text-success small">
                    Active Session
                </div>

            </div>

            <div class="stat-icon">

                <i class="bi bi-wifi"></i>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="stat-card d-flex justify-content-between align-items-center">

            <div>

                <div class="card-title-small">
                    Suspended
                </div>

                <div class="card-value">
                    {{ $suspendedUsers }}
                </div>

                <div class="text-danger small">
                    Need Follow Up
                </div>

            </div>

            <div class="stat-icon">

                <i class="bi bi-person-x"></i>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="stat-card d-flex justify-content-between align-items-center">

            <div>

                <div class="card-title-small">
                    Monthly Revenue
                </div>

                <div class="card-value">
                    Rp 7.225.000
                </div>

                <div class="text-primary small">
                    Current Month
                </div>

            </div>

            <div class="stat-icon">

                <i class="bi bi-cash-stack"></i>

            </div>

        </div>

    </div>

</div>
 <div>

        <button
            class="btn-primary-custom border-0"
            data-bs-toggle="modal"
            data-bs-target="#createCustomerModal"
        >

            <i class="bi bi-plus-lg"></i>

            Add User

        </button>

    </div>

<!-- USER TABLE -->

<div class="content-card">

    <div class="content-card-header d-flex justify-content-between align-items-center">

        <div class="fw-semibold">

            PPP-DHCP Users

        </div>

        <div class="d-flex gap-2">

            <input
                type="text"
                class="form-control"
                placeholder="Search user"
                style="width: 250px;"
            >

            <button class="btn btn-outline-primary">

                <i class="bi bi-search"></i>

            </button>

        </div>

    </div>

    <div class="content-card-body p-0">

        <div class="table-responsive">

            <table class="table align-middle mb-0">

                <thead>

                    <tr>

                        <th class="ps-4">
                            #
                        </th>

                        <th>
                            Customer
                        </th>

                        <th>
                            Username
                        </th>

                        <th>
                            Package
                        </th>

                        <th>
                            NAS IP
                        </th>

                        <th>
                            Session IP
                        </th>

                        <th>
                            Uptime
                        </th>

                        <th>
                            Billing
                        </th>

                        <th>
                            Status
                        </th>

                        <th class="text-end pe-4">
                            Action
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($services as $service)

                    <tr>

                        <td class="ps-4">

                            {{ $loop->iteration }}

                        </td>

                        <td>

                            <div class="fw-semibold">

                                {{ $service->customer->full_name ?? '-' }}

                            </div>

                            <div class="small text-muted">

                                {{ $service->customer->phone ?? '-' }}

                            </div>

                        </td>

                        <td>

                            {{ $service->username }}

                        </td>

                        <td>

                            {{ $service->package_name }}

                        </td>

                        <td>

                            {{ $service->session->nasipaddress ?? '-' }}

                        </td>

                        <td>

                            {{ $service->session->framedipaddress ?? '-' }}

                        </td>

                        <td>

                            @if($service->status === 'INACTIVE')

                                <span class="badge bg-warning text-dark">

                                    Suspend

                                </span>

                            @elseif(
                                $service->session
                                &&
                                !$service->session->acctstoptime
                            )

                                <span class="badge-online">

                                    Online

                                </span>

                            @elseif($service->status === 'TERMINATED')

                                <span class="badge bg-danger">

                                    Terminated

                                </span>

                            @else

                                <span class="badge bg-secondary">

                                    Offline

                                </span>

                            @endif
                        </td>

                        <td>

                            <div class="small">

                                {{ $service->billing_type }}

                            </div>

                            <div class="small text-muted">

                                {{ $service->billing_mode }}

                            </div>

                        </td>

                        <td>

                            @if(
                                $service->session
                                &&
                                !$service->session->acctstoptime
                            )

                                <span class="badge-online">

                                    Online

                                </span>

                            @elseif($service->status === 'INACTIVE')

                                <span class="badge bg-warning text-dark">

                                    Suspend

                                </span>

                            @elseif($service->status === 'TERMINATED')

                                <span class="badge bg-danger">

                                    Terminated

                                </span>

                            @else

                                <span class="badge bg-secondary">

                                    Offline

                                </span>

                            @endif

                        </td>

                        <td class="text-end pe-4">

                            <div class="d-flex justify-content-end gap-2">

                                <!-- DETAIL -->

                                <a
                                    href="/customers/{{ $service->id }}"
                                    class="btn btn-sm btn-outline-primary"
                                    title="Detail"
                                >

                                    <i class="bi bi-eye"></i>

                                </a>

                                <!-- EDIT -->

                                <button
                                    class="btn btn-sm btn-outline-warning"
                                    title="Edit"
                                >

                                    <i class="bi bi-pencil"></i>

                                </button>

                                <!-- DELETE -->

                               <form
                                    method="POST"
                                    action="/customers/{{ $service->id }}"
                                    onsubmit="return confirm('Delete customer?')"
                                >

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm">

                                        Delete

                                    </button>

                                

                                </form>

                                <!-- SUSPEND -->

                                @if($service->status === 'ACTIVE')

                                <form
                                    method="POST"
                                    action="/customers/{{ $service->id }}/suspend"
                                >

                                    @csrf

                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-outline-danger"
                                        title="Suspend"
                                    >

                                        <i class="bi bi-pause-circle"></i>

                                    </button>

                                </form>

                                @else

                                <!-- UNSUSPEND -->

                                <form
                                    method="POST"
                                    action="/customers/{{ $service->id }}/unsuspend"
                                >

                                    @csrf

                                   <button
                                        type="submit"
                                        class="btn btn-sm btn-outline-success"
                                        title="Activate"

                                    >

                                        <i class="bi bi-play-circle"></i>

                                    </button>

                                </form>

                                @endif

                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="10" class="text-center py-5">

                            <div class="text-muted">

                                No customer found

                            </div>

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

<!-- CREATE CUSTOMER MODAL -->

<div
    class="modal fade"
    id="createCustomerModal"
    tabindex="-1"
>

    <div class="modal-dialog modal-xl modal-dialog-scrollable">

      <div
            class="modal-content border-0 shadow-lg add-user-modal"
            style="
                border-radius:28px;
                overflow:hidden;
            "
        >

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

        <div>

            <h4
                class="modal-title fw-bold d-flex align-items-center gap-2"
            >

                <i class="bi bi-person-plus-fill"></i>

                Add PPP-DHCP User

            </h4>

            <small class="opacity-75">

                Provision new internet customer

            </small>

        </div>

        <button
            type="button"
            class="btn-close btn-close-white"
            data-bs-dismiss="modal"
        ></button>

    </div>

          <div class="modal-body p-4 bg-light">

                @include(
                    'customers.partials.create-form'
                )

            </div>

        </div>

    </div>

</div>
<style>

.add-user-modal {

    border-radius: 28px;

    overflow: hidden;

}
.add-user-modal .form-control,
.add-user-modal .form-select {

    min-height: 52px;

    border-radius: 14px;

    border: 1px solid #dbe3ee;

}

.add-user-modal textarea {

    border-radius: 14px;

}

.add-user-modal label {

    font-weight: 600;

    margin-bottom: 8px;

}

.add-user-modal .card,
.add-user-modal .section-card {

    border-radius: 20px;

    border: none;

    box-shadow:
        0 5px 20px rgba(0,0,0,.04);

}

</style>
@endsection