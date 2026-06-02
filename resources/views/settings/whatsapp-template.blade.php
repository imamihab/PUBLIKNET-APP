@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

        <div class="card-header bg-dark text-white py-3">

            <div class="d-flex justify-content-between align-items-center">

                <h4 class="mb-0 fw-bold">

                    Templates Message

                </h4>

                <a
                    href="/settings/whatsapp"
                    class="btn btn-danger rounded-circle"
                >
                    <i class="bi bi-x-lg"></i>
                </a>

            </div>

        </div>

        <div class="card-body bg-dark text-white">

            <form
                method="POST"
                action="/settings/whatsapp/templates/save"
            >

                @csrf

                <div class="row g-4">

                    <!-- LEFT -->

                    <div class="col-lg-7">

                        <div class="border border-secondary rounded-4 p-4 h-100">

                            <div class="mb-3">

                                <label class="form-label text-secondary">

                                    Type

                                </label>

                                <select
                                    class="form-select bg-dark text-white border-secondary"
                                    id="template-selector"
                                    name="template_id"
                                >

                                    @foreach($templates as $template)

                                        <option
                                            value="{{ $template->id }}"
                                            data-message="{{ $template->message }}"
                                        >

                                            {{ $template->name }}

                                        </option>

                                    @endforeach

                                </select>

                            </div>

                            <div class="mb-3">

                                <label class="form-label text-secondary">

                                    Text

                                </label>

                                <textarea
                                    class="form-control bg-dark text-white border-secondary"
                                    rows="18"
                                    id="message-box"
                                    name="message"
                                >{{ $templates->first()?->message }}</textarea>

                            </div>

                            <div class="d-flex gap-2">

                                <button
                                    type="button"
                                    class="btn btn-success rounded-3"
                                >

                                    Reset Default

                                </button>

                                <button
                                    class="btn btn-primary rounded-3"
                                >

                                    Save

                                </button>

                            </div>

                        </div>

                    </div>

                    <!-- RIGHT -->

                    <div class="col-lg-5">

                        <div class="border border-secondary rounded-4 p-4 h-100">

                            <h5 class="fw-bold mb-4">

                                Code Variable Invoice Terbit

                            </h5>

                            <div class="variable-list">

                                @php

                                    $variables = [

                                        '[full_name]' => 'Full Name',
                                        '[uid]' => 'Customer ID',
                                        '[phone]' => 'Phone Number',
                                        '[address]' => 'Address',
                                        '[pppoe_user]' => 'PPPoE Username',
                                        '[pppoe_pass]' => 'PPPoE Password',
                                        '[pppoe_profile]' => 'PPPoE Profile',
                                        '[nas_name]' => 'NAS Router',
                                        '[no_invoice]' => 'Invoice Number',
                                        '[invoice_date]' => 'Invoice Date',
                                        '[period]' => 'Invoice Period',
                                        '[due_date]' => 'Due Date',
                                        '[amount]' => 'Amount',
                                        '[discount]' => 'Discount',
                                        '[ppn]' => 'VAT',
                                        '[total]' => 'Total Payment',
                                        '[payment_gateway]' => 'Payment Gateway Link',
                                        '[payment_mutasi]' => 'Bank Transfer Method',
                                        '[payment_status]' => 'Payment Status',
                                        '[company_name]' => 'Company Name',
                                        '[footer]' => 'Footer Signature'

                                    ];

                                @endphp

                                @foreach($variables as $code => $label)

                                    <div class="d-flex align-items-center mb-2 variable-item">

                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-light me-2 insert-variable"
                                            data-variable="{{ $code }}"
                                        >

                                            +

                                        </button>

                                        <span class="text-danger fw-bold me-2">

                                            {{ $code }}

                                        </span>

                                        <small class="text-secondary">

                                            {{ $label }}

                                        </small>

                                    </div>

                                @endforeach

                            </div>

                            <hr class="border-secondary my-4">

                            <div class="small text-secondary">

                                Use *example* for bold text<br>
                                Use _example_ for italic text

                            </div>

                        </div>

                    </div>

                </div>

            </form>

        </div>

    </div>

</div>

<script>

document.getElementById(
    'template-selector'
).addEventListener(
    'change',
    function () {

        const message =
            this.options[
                this.selectedIndex
            ].dataset.message

        document.getElementById(
            'message-box'
        ).value = message
    }
)

const variableButtons =
    document.querySelectorAll(
        '.insert-variable'
    )

variableButtons.forEach(button => {

    button.addEventListener(
        'click',
        function () {

            const variable =
                this.dataset.variable

            const textarea =
                document.getElementById(
                    'message-box'
                )

            const start =
                textarea.selectionStart

            const end =
                textarea.selectionEnd

            const text =
                textarea.value

            textarea.value =
                text.substring(0, start)
                + variable
                + text.substring(end)

            textarea.focus()

            textarea.selectionEnd =
                start + variable.length
        }
    )
})

</script>

@endsection