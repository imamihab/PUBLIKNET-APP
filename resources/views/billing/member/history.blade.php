@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between mb-4">

        <div>

            <h3 class="fw-bold">

                Payment History

            </h3>

            <small class="text-muted">

                {{ $service->customer->full_name }}

            </small>

        </div>

        <a
            href="{{ url()->previous() }}"
            class="btn btn-light border"
        >

            Back

        </a>

    </div>

    <div class="card border-0 shadow-sm">

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table align-middle mb-0">

                    <thead class="table-light">

                        <tr>

                            <th>Invoice</th>

                            <th>Period</th>

                            <th>Amount</th>

                            <th>Due Date</th>

                            <th>Status</th>

                            <th>Paid At</th>

                            <th>Action</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($invoices as $invoice)

                        <tr>

                            <td>

                                {{ $invoice->invoice_number }}

                            </td>

                            <td>

                                {{ $invoice->period }}

                            </td>

                            <td>

                                Rp {{ number_format(
                                    $invoice->amount,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </td>

                            <td>

                                {{
                                    \Carbon\Carbon::parse(
                                        $invoice->due_date
                                    )->format('d M Y')
                                }}

                            </td>

                            <td>

                                @if($invoice->status == 'PAID')

                                    <span class="badge bg-success">

                                        PAID

                                    </span>

                                @else

                                    <span class="badge bg-warning text-dark">

                                        {{ $invoice->status }}

                                    </span>

                                @endif

                            </td>

                            <td>

                                {{ $invoice->paid_at ?? '-' }}

                            </td>

                            <td>

                                <a
                                    href="{{ route(
                                        'billing.invoice.show',
                                        $invoice->id
                                    ) }}"
                                    class="btn btn-sm btn-primary"
                                >

                                    Detail

                                </a>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td
                                colspan="7"
                                class="text-center py-4"
                            >

                                No invoice history

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection