<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Support\Facades\Storage;
use App\Models\TicketReply;
use Illuminate\Http\Request;

class TechnicianController extends Controller
{
    public function index()
    {
        $tickets = Ticket::with([
            'customer'
        ])
        ->where(
            'assigned_to',
            auth()->id()
        )
        ->latest()
        ->paginate(15);

        return view(
            'technician.tickets.index',
            compact('tickets')
        );
    }


    public function show(
    Ticket $ticket
)
{
    if (
        $ticket->assigned_to
        != auth()->id()
    ) {

        abort(403);

    }

    $ticket->load([

        'customer',
        'service',
        'replies'

    ]);

    return view(
        'technician.tickets.show',
        compact(
            'ticket'
        )
    );
    }


    public function reply(
    Request $request,
    Ticket $ticket
)
{
    if (
        $ticket->assigned_to != auth()->id()
    ) {

        abort(403);

    }

    $request->validate([

        'message' =>
            'required|min:3',

        'attachment' =>
            'nullable|file|max:10240'

    ]);

    $attachment = null;

    if (
        $request->hasFile(
            'attachment'
        )
    ) {

        $file =
            $request->file(
                'attachment'
            );

        $attachment =
            Storage::disk('s3')
            ->putFile(

                'tickets/'
                . now()->format('Y/m')
                . '/'
                . $ticket->ticket_number,

                $file,

                'public'
            );

    }

    TicketReply::create([

        'ticket_id' =>
            $ticket->id,

        'user_type' =>
            'TECHNICIAN',

        'user_id' =>
            auth()->id(),

        'message' =>
            $request->message,

        'attachment' =>
            $attachment

    ]);

    if (
        $ticket->status == 'ASSIGNED'
    ) {

        $ticket->update([

            'status' =>
                'IN_PROGRESS'

        ]);

    }

    return back()
        ->with(
            'success',
            'Reply submitted successfully'
        );
    }
}