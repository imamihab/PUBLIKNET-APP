@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="fw-bold mb-1">

                Invoice Detail

            </h3>

            <small class="text-muted">

                {{ $invoice->invoice_number }}

            </small>

        </div>

        <div class="d-flex gap-2">

            @if($invoice->status != 'PAID')

                <form
                    method="POST"
                    action="{{ route(
                        'billing.invoice.pay',
                        $invoice->id
                    ) }}"
                >

                    @csrf

                    <button class="btn btn-success rounded-3">

                        Pay Invoice

                    </button>

                </form>

            @endif

            @if($invoice->status != 'PAID')

    <a
        href="{{ route(
            'public.payment.show',
            $invoice->invoice_number
        ) }}"
        target="_blank"
        class="btn btn-primary"
    >

        Payment Link

    </a>

    <button
        type="button"
        class="btn btn-outline-primary"
        onclick="copyPaymentLink()"
    >

        Copy Link

    </button>

@endif


            <form
                action="/billing/invoice/{{ $invoice->id }}/send-reminder"
                method="POST"
                class="d-inline"
            >

                @csrf

                <button
                    class="btn btn-warning rounded-3"
                >

                    <i class="bi bi-whatsapp"></i>

                    Send Reminder

                </button>

            </form>

            <a
                href="{{ route('billing.invoice.print', $invoice->id) }}"
                target="_blank"
                class="btn btn-dark rounded-3"
            >

                <i class="bi bi-printer"></i>

                

            </a>

        </div>

    </div>

    <div class="row g-4">

        <!-- LEFT -->

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm rounded-4 mb-4">

                <div class="card-header bg-white">

                    <h5 class="fw-bold mb-0">

                        Invoice Information

                    </h5>

                </div>

                <div class="card-body">

                    <div class="row g-4">

                        <div class="col-md-6">

                            <small class="text-muted">

                                Invoice Number

                            </small>

                            <div class="fw-bold">

                                {{ $invoice->invoice_number }}

                            </div>

                        </div>

                        <div class="col-md-6">

                            <small class="text-muted">

                                Invoice Status

                            </small>

                            <div>

                                @if($invoice->status == 'PAID')

                                    <span class="badge bg-success">

                                        PAID

                                    </span>

                                @elseif($invoice->status == 'OVERDUE')

                                    <span class="badge bg-danger">

                                        OVERDUE

                                    </span>

                                @else

                                    <span class="badge bg-warning text-dark">

                                        UNPAID

                                    </span>

                                @endif

                            </div>

                        </div>

                        <div class="col-md-6">

                            <small class="text-muted">

                                Coverage Period

                            </small>

                            <div class="fw-bold">

                                {{ $invoice->period }}

                            </div>

                        </div>

                        <div class="col-md-6">

                            <small class="text-muted">

                                Due Date

                            </small>

                            <div class="fw-bold">

                                {{ $invoice->due_date }}

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- ITEM -->

            <div class="card border-0 shadow-sm rounded-4 mb-4">

                <div class="card-header bg-white">

                    <h5 class="fw-bold mb-0">

                        Invoice Item

                    </h5>

                </div>

                <div class="card-body p-0">

                    <table class="table mb-0 align-middle">

                        <thead class="table-light">

                            <tr>

                                <th>Item</th>
                                <th>Coverage</th>
                                <th>Total</th>

                            </tr>

                        </thead>

                        <tbody>

                            <tr>

                                <td>

                                    {{ $invoice->service->package_name ?? '-' }}

                                </td>

                                <td>

                                    {{ $invoice->period }}

                                </td>

                                <td>

                                    Rp {{ number_format($invoice->amount,0,',','.') }}

                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>

            <!-- PAYMENT HISTORY -->

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-header bg-white">

                    <h5 class="fw-bold mb-0">

                        Payment History

                    </h5>

                </div>

                <div class="card-body p-0">

                    <table class="table mb-0 align-middle">

                        <thead class="table-light">

                            <tr>

                                <th>Reference</th>
                                <th>Method</th>
                                <th>Status</th>
                                <th>Amount</th>
                                <th>Paid At</th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($invoice->transactions as $trx)

                                <tr>

                                    <td>

                                        {{ $trx->transaction_reference }}

                                    </td>

                                    <td>

                                        {{ $trx->payment_method }}

                                    </td>

                                    <td>

                                        <span class="badge bg-success">

                                            {{ $trx->status }}

                                        </span>

                                    </td>

                                    <td>

                                        Rp {{ number_format($trx->amount,0,',','.') }}

                                    </td>

                                    <td>

                                        {{ $trx->paid_at }}

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td
                                        colspan="5"
                                        class="text-center py-4"
                                    >

                                        No payment history

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        <!-- RIGHT -->

        <div class="col-lg-4">

            <div class="card border-0 shadow-sm rounded-4 mb-4">

                <div class="card-header bg-white">

                    <h5 class="fw-bold mb-0">

                        Customer Detail

                    </h5>

                </div>

                <div class="card-body">

                    <div class="text-center mb-4">

                        <div
                            class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center"
                            style="
                                width:80px;
                                height:80px;
                                font-size:28px;
                            "
                        >

                            {{ substr($invoice->customer->name,0,1) }}

                        </div>

                    </div>

                    <div class="mb-3">

                        <small class="text-muted">

                            Customer Name

                        </small>

                        <div class="fw-bold">

                            {{ $invoice->customer->full_name }}

                        </div>

                    </div>

                    <div class="mb-3">

                        <small class="text-muted">

                            PPP Username

                        </small>

                        <div class="fw-bold">

                            {{ $invoice->service->username }}

                        </div>

                    </div>

                    <div class="mb-3">

                        <small class="text-muted">

                            Package

                        </small>

                        <div class="fw-bold">

                            {{ $invoice->service->package_name }}

                        </div>

                    </div>

                    <div class="mb-3">

                        <small class="text-muted">

                            Member Status

                        </small>

                        <div>

                            @if($invoice->service->status == 'ACTIVE')

                                <span class="badge bg-success">

                                    ACTIVE

                                </span>

                            @elseif($invoice->service->status == 'INACTIVE')

                                <span class="badge bg-danger">

                                    SUSPEND

                                </span>

                            @else

                                <span class="badge bg-danger">

                                    {{ $invoice->service->status }}

                                </span>

                            @endif

                        </div>

                    </div>

                </div>

            </div>

            <!-- SUMMARY -->

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-header bg-white">

                    <h5 class="fw-bold mb-0">

                        Invoice Summary

                    </h5>

                </div>

                <div class="card-body">

                    <div class="d-flex justify-content-between mb-3">

                        <span>

                            Total Amount

                        </span>

                        <strong>

                            Rp {{ number_format($invoice->amount,0,',','.') }}

                        </strong>

                    </div>

                    <div class="d-flex justify-content-between">

                        <span>

                            Payment Status

                        </span>

                        <strong>

                            {{ $invoice->status }}

                        </strong>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<div
    id="copyToast"
    class="position-fixed top-0 end-0 p-3"
    style="z-index:9999;"
>

    <div
        class="toast align-items-center text-bg-success border-0"
        role="alert"
    >

        <div class="d-flex">

            <div class="toast-body">

                Payment link copied successfully

            </div>

            <button
                type="button"
                class="btn-close btn-close-white me-2 m-auto"
                data-bs-dismiss="toast"
            ></button>

        </div>

    </div>

</div>

<script>

function copyPaymentLink()
{
    const link =
        "{{ route('public.payment.show', $invoice->invoice_number) }}";

    const tempInput =
        document.createElement('input');

    tempInput.value = link;

    document.body.appendChild(tempInput);

    tempInput.select();

    document.execCommand('copy');

    document.body.removeChild(tempInput);

    const toastEl =
        document.querySelector('.toast');

    const toast =
        new bootstrap.Toast(toastEl);

    toast.show();
}

</script>

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>
@endsection