@extends('layouts.app')

@section('content')

<div class="mb-4">

    <h3 class="fw-bold">

        Ticket Detail

    </h3>

    <p class="text-muted">

        {{ $ticket->ticket_number }}

    </p>

</div>

<div class="row">

    <div class="col-lg-4">

        <div class="content-card">

            <div class="content-card-header">

                Customer Information

            </div>

            <div class="content-card-body">

                <p>

                    <strong>Name:</strong><br>

                    {{ $ticket->customer?->full_name }}

                </p>

                <p>

                    <strong>Subject:</strong><br>

                    {{ $ticket->subject }}

                </p>

                <p>

                    <strong>Status:</strong><br>

                    {{ $ticket->status }}

                </p>

                <p>

                    <strong>Priority:</strong><br>

                    {{ $ticket->priority }}

                </p>

            </div>

        </div>

    </div>

    <div class="col-lg-8">

        <div class="content-card">

            <div class="content-card-header">

                Conversation

            </div>

            <div class="content-card mt-4">

    <div class="content-card-header">

        Technician Response

    </div>

    <div class="content-card-body">

        <form
            method="POST"
            enctype="multipart/form-data"
            action="{{
                route(
                    'technician.tickets.reply',
                    $ticket
                )
            }}"
        >

            @csrf

            <div class="mb-3">

                <label>

                    Message

                </label>

                <textarea
                    name="message"
                    rows="4"
                    class="form-control"
                    required
                ></textarea>

            </div>

            <div class="mb-3">

                <label>

                    Attachment

                </label>

                <input
                    type="file"
                    name="attachment"
                    class="form-control"
                >

            </div>

            <button
                class="btn-primary-custom"
            >

                Send Reply

            </button>

        </form>

    </div>

</div>

            <div class="content-card-body">

                @foreach($ticket->replies as $reply)

                    <div
                        class="border rounded p-3 mb-3"
                    >

                        <strong>

                            {{ $reply->sender_name }}

                        </strong>

                        <small
                            class="text-muted"
                        >

                            {{ $reply->created_at }}

                        </small>

                        <hr>

                        {{ $reply->message }}

                        @if($reply->attachment)

                            <div class="mt-2">

                                <a
                                    href="{{
                                            route(
                                                'customer-care.tickets.attachment',
                                                $reply
                                            )
                                        }}"
                                    class="btn btn-sm btn-outline-primary"
                                >

                                    View Attachment

                                </a>

                            </div>

                        @endif

                    </div>

                @endforeach

            </div>

        </div>

    </div>

</div>

@endsection