@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold mb-0">
                Billing Member
            </h3>

            <small class="text-muted">
                Subscriber Billing Management
            </small>
        </div>

        <div>
            <span class="badge bg-primary fs-6">
                {{ $members->count() }} Member
            </span>
        </div>

    </div>

    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead class="table-light">

                        <tr>
                            <th>ID Pelanggan</th>
                            <th>Nama</th>
                            <th>Nomor Telepon</th>
                            <th>Username</th>
                            <th>Paket</th>
                            <th>Harga</th>
                            <th>Active Date</th>
                            <th>Next Invoice</th>
                            <th>Member Status</th>
                            <th>PPP Status</th>
                            
                        </tr>

                    </thead>

                    <tbody>

                        @foreach($members as $service)

                            @php
                               $session = $radiusSessions[$service->username] ?? null;

                               $isOnline = $session ? true : false;
                            @endphp

                            <tr>

                                <td>
                                    <a
                                        href="/billing/member/{{ $service->id }}"
                                        class="fw-bold text-decoration-none"
                                    >

                                        CUST-{{ str_pad($service->customer_id, 4, '0', STR_PAD_LEFT) }}

                                    </a>
                                </td>

                                <td>
                                    {{ $service->customer->full_name ?? '-' }}
                                </td>

                                <td>
                                    {{ $service->customer->phone ?? '-' }}
                                </td>

                                <td>
                                    {{ $service->username }}
                                </td>

                                <td>
                                    {{ $service->package_name }}
                                </td>

                                <td>
                                    Rp {{ number_format($service->price, 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ $service->activation_date }}
                                </td>

                                <td>
                                    {{ $nextBillingPeriod ?? '-' }}
                                </td>

                               <td>

                                        @if($service->status == 'ACTIVE')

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

                                    </td>

                                    <td>

                                        @if($isOnline)

                                            <span class="badge bg-primary">

                                                ONLINE

                                            </span>

                                        @else

                                            <span class="badge bg-dark">

                                                OFFLINE

                                            </span>

                                        @endif

                                    </td>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection