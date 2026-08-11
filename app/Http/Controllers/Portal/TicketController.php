<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\TicketReply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class TicketController extends Controller
{
   public function index()
{
    $customer = auth('customer')->user();

    if (!$customer) {

        return redirect()
            ->route('portal.login');

    }

    $tickets = Ticket::where(
        'customer_id',
        $customer->id
    )
    ->latest()
    ->paginate(10);

    return view(
        'portal.tickets.index',
        compact('tickets')
    );
    }

    public function create()
    {
    return view(
        'portal.tickets.create'
    );
    }

    public function store(Request $request)
{
    $request->validate([

        'subject'     => 'required',
        'category'    => 'required',
        'priority'    => 'required',
        'description' => 'required',

        'attachment'  =>
            'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',

    ]);

    $customer =
        auth('customer')->user();

    $service =
        $customer
            ->services()
            ->latest()
            ->first();

    $lastTicket =
        Ticket::latest()
            ->first();

    $nextNumber =
        $lastTicket
            ? $lastTicket->id + 1
            : 1;

    $ticketNumber =
        'TKT-'
        . now()->format('Ym')
        . '-'
        . str_pad(
            $nextNumber,
            4,
            '0',
            STR_PAD_LEFT
        );

    $ticket =
        Ticket::create([

            'ticket_number' =>
                $ticketNumber,

            'customer_id' =>
                $customer->id,

            'service_id' =>
                $service?->id,

            'subject' =>
                $request->subject,

            'description' =>
                $request->description,

            'category' =>
                $request->category,

            'priority' =>
                $request->priority,

            'status' =>
                'OPEN'

        ]);

    $attachmentPath = null;

    if ($request->hasFile('attachment')) {

        $file =
            $request->file('attachment');

        $filename =
            time()
            . '_'
            . preg_replace(
                '/[^A-Za-z0-9\.\-_]/',
                '_',
                $file->getClientOriginalName()
            );

        $attachmentPath =
            Storage::disk('s3')
            ->putFileAs(

                'tickets/'
                . now()->format('Y')
                . '/'
                . now()->format('m')
                . '/'
                . $ticket->ticket_number,

                $file,

                $filename

            );
    }

    TicketReply::create([

        'ticket_id' =>
            $ticket->id,

        'user_type' =>
            'CUSTOMER',

        'user_id' =>
            $customer->id,

        'message' =>
            $request->description,

        'attachment' =>
            $attachmentPath

    ]);

    return redirect()
        ->route('tickets.index')
        ->with(
            'success',
            'Ticket submitted successfully'
        );
    }

   public function show(
    Ticket $ticket
)
{
    $customer =
        auth('customer')->user();

    if (!$customer) {

        return redirect()
            ->route('portal.login');

    }

    if (
        $ticket->customer_id
        != $customer->id
    ) {

        abort(403);

    }

    $ticket->load('replies');

    return view(
        'portal.tickets.show',
        compact('ticket')
    );
    }

   public function reply(
    Request $request,
    Ticket $ticket
)
{
    $request->validate([

        'message' =>
            'required|min:3',

        'attachment' =>
            'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120'

    ]);

    $customer =
        auth('customer')->user();

    if (!$customer) {

        return redirect()
            ->route('portal.login');

    }

    if (
        $ticket->customer_id
        != $customer->id
    ) {

        abort(403);

    }

    $attachmentPath = null;

    if ($request->hasFile('attachment')) {

        $file =
            $request->file('attachment');

        $filename =
            time()
            . '_'
            . preg_replace(
                '/[^A-Za-z0-9\.\-_]/',
                '_',
                $file->getClientOriginalName()
            );

        $attachmentPath =
            Storage::disk('s3')
            ->putFileAs(

                'tickets/'
                . now()->format('Y')
                . '/'
                . now()->format('m')
                . '/'
                . $ticket->ticket_number,

                $file,

                $filename

            );
    }

    TicketReply::create([

        'ticket_id' =>
            $ticket->id,

        'user_type' =>
            'CUSTOMER',

        'user_id' =>
            $customer->id,

        'message' =>
            $request->message,

        'attachment' =>
            $attachmentPath

    ]);

    if (
        $ticket->status == 'RESOLVED'
    ) {

        $ticket->update([

            'status' =>
                'OPEN'

        ]);

    }

    return back()
        ->with(
            'success',
            'Reply submitted successfully'
        );
    }

    public function attachment(
    TicketReply $reply
)
{
    $customer =
        auth('customer')->user();

    if (!$customer) {

        return redirect()
            ->route('portal.login');

    }

    if (!$reply->ticket) {

        abort(404);

    }

    if (!$reply->attachment) {

        abort(404);

    }

    if (
        $reply->ticket->customer_id
        != $customer->id
    ) {

        abort(403);

    }

    return redirect(
        Storage::disk('s3')
            ->temporaryUrl(
                $reply->attachment,
                now()->addMinutes(10)
            )
    );
    }

}