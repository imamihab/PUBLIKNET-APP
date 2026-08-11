@extends('layouts.app')

@section('content')

<div class="mb-4">

    <h3 class="fw-bold">

        My Assigned Tickets

    </h3>

    <p class="text-muted">

        Tickets assigned to you

    </p>

</div>

<div class="content-card">

    <div class="content-card-header">

        Assigned Tickets

    </div>

    <div class="content-card-body">

        <div class="table-responsive">

            <table class="table">

                <thead>

                    <tr>

                        <th>Ticket</th>
                        <th>Customer</th>
                        <th>Subject</th>
                        <th>Status</th>
                        <th>Priority</th>
                        <th width="120">

                            Action

                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($tickets as $ticket)

                        <tr>

                            <td>
                                {{ $ticket->ticket_number }}
                            </td>

                            <td>
                                {{ $ticket->customer?->full_name }}
                            </td>

                            <td>
                                {{ $ticket->subject }}
                            </td>

                            <td>
                                {{ $ticket->status }}
                            </td>

                            <td>
                                {{ $ticket->priority }}
                            </td>

                            <td>

                                <a
                                    href="{{
                                        route(
                                            'technician.tickets.show',
                                            $ticket->id
                                        )
                                    }}"
                                    class="btn btn-sm btn-primary"
                                >

                                    View

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5">

                                No assigned tickets

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{ $tickets->links() }}

    </div>

</div>

@endsection