@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="fw-bold mb-1">

                Transaction

            </h3>

            <small class="text-muted">

                Customer Payment Transaction

            </small>

        </div>

    </div>

    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead class="table-light">

                        <tr>

                            <th>Invoice</th>
                            <th>Customer</th>
                            <th>Method</th>
                            <th>Gateway</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Paid At</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($transactions as $trx)

                            <tr>

                                <td>

                                    {{ $trx->invoice->invoice_number ?? '-' }}

                                </td>

                                <td>

                                    {{ $trx->customer->name ?? '-' }}

                                </td>

                                <td>

                                    {{ $trx->payment_method ?? '-' }}

                                </td>

                                <td>

                                    {{ $trx->gateway_name ?? '-' }}

                                </td>

                                <td>

                                    Rp {{ number_format($trx->amount, 0, ',', '.') }}

                                </td>

                                <td>

                                    @if($trx->status == 'SUCCESS')

                                        <span class="badge bg-success">

                                            SUCCESS

                                        </span>

                                    @elseif($trx->status == 'FAILED')

                                        <span class="badge bg-danger">

                                            FAILED

                                        </span>

                                    @elseif($trx->status == 'REFUND')

                                        <span class="badge bg-secondary">

                                            REFUND

                                        </span>

                                    @else

                                        <span class="badge bg-warning text-dark">

                                            PENDING

                                        </span>

                                    @endif

                                </td>

                                <td>

                                    {{ $trx->paid_at ?? '-' }}

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="7"
                                    class="text-center py-4"
                                >

                                    No transaction data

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