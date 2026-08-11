@extends('layouts.app')

@section('content')

<div class="mb-4">

    <h3 class="fw-bold">

        Technician Dashboard

    </h3>

    <p class="text-muted">

        Welcome back {{ auth()->user()->name }}

    </p>

</div>

<div class="row g-3 mb-4">

    <div class="col-md-4">

        <div class="stat-card">

            <div class="card-title-small">

                Assigned Tickets

            </div>

            <div class="card-value">

                {{ $assignedCount }}

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="stat-card">

            <div class="card-title-small">

                In Progress

            </div>

            <div class="card-value">

                {{ $progressCount }}

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="stat-card">

            <div class="card-title-small">

                Resolved

            </div>

            <div class="card-value">

                {{ $resolvedCount }}

            </div>

        </div>

    </div>

</div>

<div class="content-card">

    <div class="content-card-header">

        Recent Assigned Tickets

    </div>

    <div class="content-card-body">

        <div class="table-responsive">

            <table class="table">

                <thead>

                    <tr>

                        <th>Ticket</th>
                        <th>Customer</th>
                        <th>Status</th>
                        <th>Priority</th>
                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($recentTickets as $ticket)

                        <tr>

                            <td>

                                {{ $ticket->ticket_number }}

                            </td>

                            <td>

                                {{ $ticket->customer?->full_name }}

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
                                            $ticket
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

    </div>

</div>

@endsection