<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketReply;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class CustomerCareTicketController extends Controller
{
    /**
     * Daftar tiket sesuai tenant user login.
     *
     * Ticket lama dengan account_id null tetap ditampilkan
     * apabila customer ticket berasal dari tenant yang sama.
     */
    public function index(Request $request): View
    {
        $query = Ticket::query()
            ->with([
                'customer',
                'assignedUser',
            ]);

        $this->applyTenantFilter($query);

        if ($request->filled('status')) {
            $request->validate([
                'status' => [
                    Rule::in([
                        'OPEN',
                        'ASSIGNED',
                        'IN_PROGRESS',
                        'RESOLVED',
                        'CLOSED',
                    ]),
                ],
            ]);

            $query->where(
                'status',
                $request->string('status')->toString()
            );
        }

        if ($request->filled('search')) {
            $search = trim(
                $request->string('search')->toString()
            );

            $query->where(function (Builder $ticketQuery) use ($search) {
                $ticketQuery
                    ->where(
                        'ticket_number',
                        'ILIKE',
                        "%{$search}%"
                    )
                    ->orWhere(
                        'subject',
                        'ILIKE',
                        "%{$search}%"
                    )
                    ->orWhere(
                        'category',
                        'ILIKE',
                        "%{$search}%"
                    )
                    ->orWhereHas(
                        'customer',
                        function (Builder $customerQuery) use ($search) {
                            $customerQuery
                                ->where(
                                    'full_name',
                                    'ILIKE',
                                    "%{$search}%"
                                )
                                ->orWhere(
                                    'phone',
                                    'ILIKE',
                                    "%{$search}%"
                                )
                                ->orWhere(
                                    'customer_code',
                                    'ILIKE',
                                    "%{$search}%"
                                );
                        }
                    );
            });
        }

        $tickets = $query
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view(
            'customer-care.tickets.index',
            [
                'tickets' => $tickets,
                'openCount' => $this->countTicketByStatus('OPEN'),
                'assignedCount' => $this->countTicketByStatus('ASSIGNED'),
                'progressCount' => $this->countTicketByStatus('IN_PROGRESS'),
                'resolvedCount' => $this->countTicketByStatus('RESOLVED'),
            ]
        );
    }

    /**
     * Detail tiket sesuai tenant.
     */
    public function show(int|string $ticket): View
    {
        $ticket = $this->findTicketForCurrentUser($ticket);

        $ticket->load([
            'customer',
            'service',
            'replies' => function ($query) {
                $query->oldest('id');
            },
            'assignedUser',
        ]);

        $usersQuery = User::query()
            ->where('role', 'TECHNICIAN')
            ->orderBy('name');

        $loginUser = auth()->user();

        if ($loginUser->role !== 'SUPER_ADMIN') {
            $usersQuery->where(
                'account_id',
                $loginUser->account_id
            );
        } elseif ($ticket->account_id) {
            /*
             * Super Admin tetap hanya dapat memilih teknisi
             * dari tenant pemilik tiket.
             */
            $usersQuery->where(
                'account_id',
                $ticket->account_id
            );
        }

        $users = $usersQuery->get();

        return view(
            'customer-care.tickets.show',
            compact(
                'ticket',
                'users'
            )
        );
    }

    /**
     * Admin atau customer care membalas tiket.
     */
    public function reply(
        Request $request,
        int|string $ticket
    ): RedirectResponse {
        $validated = $request->validate([
            'message' => [
                'required',
                'string',
                'min:3',
                'max:5000',
            ],
            'attachment' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:5120',
            ],
        ]);

        $ticket = $this->findTicketForCurrentUser($ticket);

        $attachmentPath = null;

        try {
            DB::beginTransaction();

            if ($request->hasFile('attachment')) {
                $file = $request->file('attachment');

                $filename =
                    now()->format('YmdHis')
                    . '_'
                    . preg_replace(
                        '/[^A-Za-z0-9.\-_]/',
                        '_',
                        $file->getClientOriginalName()
                    );

                $attachmentPath = Storage::disk('s3')
                    ->putFileAs(
                        'accounts/'
                        . $ticket->account_id
                        . '/tickets/'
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
                'ticket_id' => $ticket->id,
                'user_type' => 'ADMIN',
                'user_id' => auth()->id(),
                'message' => $validated['message'],
                'attachment' => $attachmentPath,
            ]);

            if (in_array(
                $ticket->status,
                ['OPEN', 'ASSIGNED'],
                true
            )) {
                $ticket->update([
                    'status' => 'IN_PROGRESS',
                ]);
            }

            DB::commit();
        } catch (Throwable $exception) {
            DB::rollBack();

            if ($attachmentPath) {
                Storage::disk('s3')->delete(
                    $attachmentPath
                );
            }

            report($exception);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Reply could not be sent.'
                );
        }

        return back()->with(
            'success',
            'Reply sent successfully.'
        );
    }

    /**
     * Mengubah status tiket.
     */
    public function updateStatus(
        Request $request,
        int|string $ticket
    ): RedirectResponse {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'OPEN',
                    'ASSIGNED',
                    'IN_PROGRESS',
                    'RESOLVED',
                    'CLOSED',
                ]),
            ],
        ]);

        $ticket = $this->findTicketForCurrentUser($ticket);

        $oldStatus = $ticket->status;
        $newStatus = $validated['status'];

        if ($oldStatus === $newStatus) {
            return back()->with(
                'success',
                'Ticket status is already ' . $newStatus . '.'
            );
        }

        DB::transaction(function () use (
            $ticket,
            $oldStatus,
            $newStatus
        ) {
            $ticket->update([
                'status' => $newStatus,
            ]);

            TicketReply::create([
                'ticket_id' => $ticket->id,
                'user_type' => 'ADMIN',
                'user_id' => auth()->id(),
                'message' =>
                    'Ticket status changed from '
                    . $oldStatus
                    . ' to '
                    . $newStatus,
            ]);
        });

        return back()->with(
            'success',
            'Ticket status updated.'
        );
    }

    /**
     * Menugaskan tiket kepada teknisi tenant yang sama.
     */
    public function assign(
        Request $request,
        int|string $ticket
    ): RedirectResponse {
        $ticket = $this->findTicketForCurrentUser($ticket);

        $request->validate([
            'assigned_to' => [
                'required',
                Rule::exists(
                    'users',
                    'id'
                )->where(function ($query) use ($ticket) {
                    $query
                        ->where('role', 'TECHNICIAN')
                        ->where(
                            'account_id',
                            $ticket->account_id
                        );
                }),
            ],
        ]);

        $user = User::query()
            ->where('role', 'TECHNICIAN')
            ->where(
                'account_id',
                $ticket->account_id
            )
            ->findOrFail(
                $request->integer('assigned_to')
            );

        DB::transaction(function () use (
            $ticket,
            $user
        ) {
            $ticket->update([
                'assigned_to' => $user->id,
                'status' => 'ASSIGNED',
            ]);

            TicketReply::create([
                'ticket_id' => $ticket->id,
                'user_type' => 'ADMIN',
                'user_id' => auth()->id(),
                'message' =>
                    'Ticket assigned to '
                    . $user->name,
            ]);
        });

        return back()->with(
            'success',
            'Ticket assigned successfully.'
        );
    }

    /**
     * Membuka attachment tiket private dari S3.
     */
    public function attachment(
        int|string $reply
    ): RedirectResponse {
        $reply = TicketReply::query()
            ->whereHas(
                'ticket',
                function (Builder $ticketQuery) {
                    $this->applyTenantFilter(
                        $ticketQuery
                    );
                }
            )
            ->findOrFail($reply);

        if (
            !$reply->attachment
            || !Storage::disk('s3')->exists(
                $reply->attachment
            )
        ) {
            abort(404);
        }

        return redirect(
            Storage::disk('s3')->temporaryUrl(
                $reply->attachment,
                now()->addMinutes(10)
            )
        );
    }

    /**
     * Filter query tiket berdasarkan tenant.
     *
     * Ticket normal:
     * tickets.account_id = account tenant login.
     *
     * Ticket lama/legacy:
     * tickets.account_id null tetapi customer.account_id
     * sama dengan account tenant login.
     */
    private function applyTenantFilter(
        Builder $query
    ): Builder {
        $loginUser = auth()->user();

        if (!$loginUser) {
            abort(401);
        }

        if ($loginUser->role === 'SUPER_ADMIN') {
            return $query;
        }

        if (is_null($loginUser->account_id)) {
            abort(
                403,
                'User is not connected to an account.'
            );
        }

        $accountId = (int) $loginUser->account_id;
        $accountColumn = $query
            ->getModel()
            ->qualifyColumn('account_id');

        return $query->where(
            function (Builder $tenantQuery) use (
                $accountId,
                $accountColumn
            ) {
                $tenantQuery
                    ->where(
                        $accountColumn,
                        $accountId
                    )
                    ->orWhere(function (
                        Builder $legacyQuery
                    ) use (
                        $accountId,
                        $accountColumn
                    ) {
                        $legacyQuery
                            ->whereNull($accountColumn)
                            ->whereHas(
                                'customer',
                                function (
                                    Builder $customerQuery
                                ) use ($accountId) {
                                    $customerQuery->where(
                                        'account_id',
                                        $accountId
                                    );
                                }
                            );
                    });
            }
        );
    }

    /**
     * Mengambil tiket yang boleh diakses user login.
     *
     * Ticket legacy yang account_id-nya null akan
     * otomatis diperbaiki berdasarkan account customer.
     */
    private function findTicketForCurrentUser(
        int|string $ticketId
    ): Ticket {
        $query = Ticket::query()
            ->with('customer');

        $this->applyTenantFilter($query);

        $ticket = $query->findOrFail($ticketId);

        if (
            is_null($ticket->account_id)
            && $ticket->customer?->account_id
        ) {
            $ticket->forceFill([
                'account_id' =>
                    $ticket->customer->account_id,
            ])->save();

            $ticket->refresh();
        }

        return $ticket;
    }

    /**
     * Menghitung tiket per status sesuai tenant.
     */
    private function countTicketByStatus(
        string $status
    ): int {
        $query = Ticket::query()
            ->where(
                'status',
                $status
            );

        $this->applyTenantFilter($query);

        return $query->count();
    }
}