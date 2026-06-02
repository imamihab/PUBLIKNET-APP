@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">
    @if(session('success'))

    <div
        class="position-fixed top-0 end-0 p-3"
        style="z-index:9999"
    >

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

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="fw-bold mb-1">

                Invoice

            </h3>

            <small class="text-muted">

                Billing Invoice Management

            </small>

        </div>

    </div>

    <form
    id="bulkReminderForm"
    method="POST"
    action="/billing/invoice/bulk-reminder"
>

    @csrf

</form>


    
    <div class="d-flex gap-2">

    <button
        class="btn btn-warning rounded-3"
        type="submit"
        form="bulkReminderForm"
    >

        <i class="bi bi-whatsapp"></i>

        WA Reminder

    </button>

    <button
        type="button"
        class="btn btn-primary rounded-3"
        data-bs-toggle="modal"
        data-bs-target="#generateInvoiceModal"
    >

        <i class="bi bi-plus-circle"></i>

        Generate Invoice

    </button>

    </div>


    

    

    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table align-middle">

                   <thead class="table-light">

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

                            <tr>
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

                                    <strong>

                                        {{ $invoice->invoice_number }}

                                    </strong>

                                </td>

                                <td>

                                    {{ $invoice->customer->full_name ?? '-' }}

                                </td>

                                <td>

                                    {{ $invoice->service->package_name ?? '-' }}

                                </td>

                                <td>

                                    {{ $invoice->period }}

                                </td>

                                <td>

                                    Rp {{ number_format($invoice->amount, 0, ',', '.') }}

                                </td>

                                <td>

                                    {{ $invoice->due_date }}

                                </td>

                                <td>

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

                                </td>

                                <td>

                                    {{ $invoice->payment_method ?? '-' }}

                                </td>

                                 <td>

                                    <div class="d-flex gap-2">

                                        <a
                                            href="/billing/invoice/{{ $invoice->id }}"
                                            class="btn btn-primary btn-sm"
                                        >

                                            Detail

                                        </a>

                                        @if($invoice->status != 'PAID')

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

                                                    <div
                                                        class="modal-content border-0 shadow-lg"
                                                        style="border-radius:20px;"
                                                    >

                                                        <div class="modal-header border-0">

                                                            <h5 class="modal-title fw-bold">

                                                                Cancel Invoice

                                                            </h5>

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

                        @empty

                            <tr>

                                <td colspan="10" class="text-center py-4">

                                    No invoice data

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

        <div class="modal-content border-0 rounded-4 shadow-lg">

            <div class="modal-header bg-primary text-white rounded-top-4">

                <h5 class="modal-title">

                    Generate Manual Invoice

                </h5>

                <button
                    type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="modal"
                ></button>

            </div>

            <div class="modal-body p-4">

                <div class="row">

                    <!-- CUSTOMER LIST -->
                    <div class="col-lg-4 border-end">

                        <div class="mb-3">

                            <input
                                type="text"
                                class="form-control"
                                id="customerSearch"
                                placeholder="Search customer..."
                            >

                        </div>

                        <div
                            id="customerList"
                            style="max-height:500px;overflow:auto;"
                        >

                            @foreach($services as $service)

                                <div
                                    class="card border-0 shadow-sm mb-2 customer-item"
                                    style="cursor:pointer"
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

                                    <div class="card-body py-2 px-3">

                                        <div class="fw-bold">

                                            {{ $service->customer->full_name }}

                                        </div>

                                        <small class="text-muted">

                                            {{ $service->username }}

                                        </small>

                                    </div>

                                </div>

                            @endforeach

                        </div>

                    </div>

                    <!-- PREVIEW -->
                    <div class="col-lg-8">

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

                            <div class="card border-0 shadow-sm rounded-4">

                                <div class="card-header bg-light">

                                    <strong>

                                        Invoice Preview

                                    </strong>

                                </div>

                                <div class="card-body">

                                    <div class="row g-3">

                                        <div class="col-md-6">

                                            <label class="form-label">
                                                Customer ID
                                            </label>

                                            <input
                                                type="text"
                                                id="customer_id"
                                                class="form-control"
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

                                                <option value="1">

                                                    1 Month

                                                </option>

                                                <option value="2">

                                                    2 Month

                                                </option>

                                                <option value="3">

                                                    3 Month

                                                </option>

                                                <option value="6">

                                                    6 Month

                                                </option>

                                                <option value="12">

                                                    12 Month

                                                </option>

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

                                    <hr class="my-4">

                                    <div class="table-responsive">

                                        <table class="table align-middle">

                                            <thead class="table-light">

                                                <tr>

                                                    <th>Item</th>
                                                    <th>Amount</th>

                                                </tr>

                                            </thead>

                                            <tbody>

                                                <tr>

                                                    <td id="package_name">

                                                        -

                                                    </td>

                                                    <td>

                                                        Rp <span id="amount"></span>

                                                    </td>

                                                </tr>

                                            </tbody>

                                            <tfoot>

                                                <tr>

                                                    <th>Total</th>

                                                    <th>

                                                        Rp <span id="total_amount"></span>

                                                    </th>

                                                </tr>

                                            </tfoot>

                                        </table>

                                    </div>

                                    <div class="d-flex justify-content-end mt-4">

                                        <button class="btn btn-success rounded-3">

                                            <i class="bi bi-receipt"></i>

                                            Create Invoice

                                        </button>

                                    </div>

                                </div>

                            </div>

                        </form>

                    </div>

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
@endsection