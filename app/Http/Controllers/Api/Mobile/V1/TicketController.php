<?php

namespace App\Http\Controllers\Api\Mobile\V1;

use App\Http\Controllers\Controller;
use App\Models\CustomerService;
use App\Models\Ticket;
use App\Models\TicketReply;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Throwable;

class TicketController extends Controller
{
    /**
     * Daftar ticket milik customer yang sedang login.
     */
    public function index(Request $request): JsonResponse
    {
        $customer = $request->user();

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
            ], 401);
        }

        $tickets = Ticket::query()
            ->where('customer_id', $customer->id)
            ->with([
                'service:id,customer_id,service_name,service_type,package_name,username,status',
                'assignedUser:id,name',
            ])
            ->withCount('replies')
            ->latest('id')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar ticket berhasil dimuat.',
            'data' => [
                'tickets' => $tickets
                    ->map(
                        fn (Ticket $ticket) =>
                            $this->ticketSummary($ticket)
                    )
                    ->values(),
            ],
        ]);
    }

    /**
     * Membuat ticket baru.
     */
    public function store(Request $request): JsonResponse
    {
        $customer = $request->user();

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
            ], 401);
        }

        $validated = $request->validate([
            'subject' => [
                'required',
                'string',
                'max:255',
            ],

            'category' => [
                'required',
                Rule::in([
                    'Internet Down',
                    'Slow Connection',
                    'Billing',
                    'Installation',
                    'Relocation',
                    'Other',
                ]),
            ],

            'priority' => [
                'required',
                Rule::in([
                    'LOW',
                    'MEDIUM',
                    'HIGH',
                    'CRITICAL',
                ]),
            ],

            'description' => [
                'required',
                'string',
                'min:3',
                'max:10000',
            ],

            'attachment' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png',
                'max:5120',
            ],
        ]);

        try {
            $ticket = DB::transaction(function () use (
                $request,
                $customer,
                $validated
            ) {
                $service = CustomerService::query()
                    ->where(
                        'customer_id',
                        $customer->id
                    )
                    ->latest('id')
                    ->first();

                $lastTicket = Ticket::query()
                    ->lockForUpdate()
                    ->latest('id')
                    ->first();

                $nextNumber = $lastTicket
                    ? $lastTicket->id + 1
                    : 1;

                $ticketNumber =
                    'TKT-'
                    . now()->format('Ym')
                    . '-'
                    . str_pad(
                        (string) $nextNumber,
                        4,
                        '0',
                        STR_PAD_LEFT
                    );

                $ticketData = [
                    'ticket_number' => $ticketNumber,
                    'customer_id' => $customer->id,
                    'service_id' => $service?->id,
                    'subject' => $validated['subject'],
                    'description' => $validated['description'],
                    'category' => $validated['category'],
                    'priority' => $validated['priority'],
                    'status' => 'OPEN',
                ];

                if (
                    Schema::hasColumn(
                        'tickets',
                        'account_id'
                    )
                ) {
                    $ticketData['account_id'] =
                        $customer->account_id ?? null;
                }

                $ticket = Ticket::create(
                    $ticketData
                );

                $attachmentPath =
                    $this->storeAttachment(
                        $request,
                        $ticket
                    );

                $replyData = [
                    'ticket_id' => $ticket->id,
                    'user_type' => 'CUSTOMER',
                    'user_id' => $customer->id,
                    'message' => $validated['description'],
                    'attachment' => $attachmentPath,
                ];

                if (
                    Schema::hasColumn(
                        'ticket_replies',
                        'account_id'
                    )
                ) {
                    $replyData['account_id'] =
                        $customer->account_id ?? null;
                }

                TicketReply::create(
                    $replyData
                );

                return $ticket;
            });

            $ticket->load([
                'service:id,customer_id,service_name,service_type,package_name,username,status',
                'assignedUser:id,name',
                'replies' => function ($query) {
                    $query->oldest('id');
                },
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Ticket berhasil dibuat.',
                'data' => [
                    'ticket' =>
                        $this->ticketDetail(
                            $ticket
                        ),
                ],
            ], 201);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Ticket gagal dibuat.',
            ], 500);
        }
    }

    /**
     * Detail ticket.
     */
    public function show(
        Request $request,
        Ticket $ticket
    ): JsonResponse {
        $customer = $request->user();

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
            ], 401);
        }

        if (
            (int) $ticket->customer_id !==
            (int) $customer->id
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Ticket tidak ditemukan.',
            ], 404);
        }

        $ticket->load([
            'service:id,customer_id,service_name,service_type,package_name,username,status',
            'assignedUser:id,name',
            'replies' => function ($query) {
                $query->oldest('id');
            },
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Detail ticket berhasil dimuat.',
            'data' => [
                'ticket' =>
                    $this->ticketDetail(
                        $ticket
                    ),
            ],
        ]);
    }

    /**
     * Customer membalas ticket.
     * Bisa teks saja, foto saja, atau teks + foto.
     */
    public function reply(
        Request $request,
        Ticket $ticket
    ): JsonResponse {
        $customer = $request->user();

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
            ], 401);
        }

        if (
            (int) $ticket->customer_id !==
            (int) $customer->id
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Ticket tidak ditemukan.',
            ], 404);
        }

        if ($ticket->status === 'CLOSED') {
            return response()->json([
                'success' => false,
                'message' =>
                    'Ticket sudah ditutup dan tidak dapat dibalas.',
            ], 422);
        }

        $validated = $request->validate([
            'message' => [
                'nullable',
                'string',
                'min:3',
                'max:10000',
                'required_without:attachment',
            ],

            'attachment' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png',
                'max:5120',
                'required_without:message',
            ],
        ]);

        try {
            $reply = DB::transaction(function () use (
                $request,
                $ticket,
                $customer,
                $validated
            ) {
                $attachmentPath =
                    $this->storeAttachment(
                        $request,
                        $ticket
                    );

                $replyData = [
                    'ticket_id' => $ticket->id,
                    'user_type' => 'CUSTOMER',
                    'user_id' => $customer->id,
                    'message' => trim(
                        (string) (
                            $validated['message']
                            ?? ''
                        )
                    ),
                    'attachment' => $attachmentPath,
                ];

                if (
                    Schema::hasColumn(
                        'ticket_replies',
                        'account_id'
                    )
                ) {
                    $replyData['account_id'] =
                        $customer->account_id ?? null;
                }

                $reply = TicketReply::create(
                    $replyData
                );

                if ($ticket->status === 'RESOLVED') {
                    $ticket->update([
                        'status' => 'OPEN',
                        'closed_at' => null,
                    ]);
                }

                return $reply;
            });

            $reply->refresh();

            return response()->json([
                'success' => true,
                'message' =>
                    'Balasan berhasil dikirim.',
                'data' => [
                    'reply' =>
                        $this->replyData(
                            $reply
                        ),
                ],
            ], 201);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' =>
                    'Balasan gagal dikirim.',
            ], 500);
        }
    }

    /**
     * Endpoint protected untuk mengambil signed URL attachment.
     *
     * Route:
     * GET /api/mobile/v1/tickets/attachment/{reply}/url
     */
    public function attachmentUrl(
        Request $request,
        TicketReply $reply
    ): JsonResponse {
        $customer = $request->user();

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
            ], 401);
        }

        $reply->loadMissing('ticket');

        if (
            !$reply->ticket ||
            (int) $reply->ticket->customer_id !==
            (int) $customer->id
        ) {
            return response()->json([
                'success' => false,
                'message' =>
                    'Attachment tidak ditemukan.',
            ], 404);
        }

        if (empty($reply->attachment)) {
            return response()->json([
                'success' => false,
                'message' =>
                    'Attachment tidak ditemukan.',
            ], 404);
        }

        try {
            $url = Storage::disk('s3')
                ->temporaryUrl(
                    $reply->attachment,
                    now()->addMinutes(10)
                );

            return response()->json([
                'success' => true,
                'message' =>
                    'URL attachment berhasil dibuat.',
                'data' => [
                    'url' => $url,
                    'name' =>
                        basename(
                            $reply->attachment
                        ),
                    'type' =>
                        $this->attachmentType(
                            $reply->attachment
                        ),
                ],
            ]);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' =>
                    'Attachment tidak dapat dibuka.',
            ], 500);
        }
    }

    /**
     * Simpan attachment ke S3.
     */
    private function storeAttachment(
        Request $request,
        Ticket $ticket
    ): ?string {
        if (
            !$request->hasFile(
                'attachment'
            )
        ) {
            return null;
        }

        $file = $request->file(
            'attachment'
        );

        if (!$file) {
            return null;
        }

        $originalName =
            $file->getClientOriginalName();

        $safeOriginalName =
            preg_replace(
                '/[^A-Za-z0-9.\-_]/',
                '_',
                $originalName
            );

        $filename =
            now()->format('YmdHis')
            . '_'
            . uniqid()
            . '_'
            . $safeOriginalName;

        return Storage::disk('s3')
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

    /**
     * Data ringkas ticket.
     */
    private function ticketSummary(
        Ticket $ticket
    ): array {
        return [
            'id' =>
                $ticket->id,

            'ticket_number' =>
                $ticket->ticket_number,

            'subject' =>
                $ticket->subject,

            'description' =>
                $ticket->description,

            'category' =>
                $ticket->category,

            'priority' =>
                $ticket->priority,

            'status' =>
                $ticket->status,

            'service' =>
                $ticket->service
                    ? [
                        'id' =>
                            $ticket->service->id,

                        'service_name' =>
                            $ticket->service
                                ->service_name,

                        'service_type' =>
                            $ticket->service
                                ->service_type,

                        'package_name' =>
                            $ticket->service
                                ->package_name,

                        'username' =>
                            $ticket->service
                                ->username,

                        'status' =>
                            $ticket->service
                                ->status,
                    ]
                    : null,

            'assigned_to' =>
                $ticket->assignedUser
                    ? [
                        'id' =>
                            $ticket
                                ->assignedUser
                                ->id,

                        'name' =>
                            $ticket
                                ->assignedUser
                                ->name,
                    ]
                    : null,

            'reply_count' =>
                (int) (
                    $ticket->replies_count
                    ?? 0
                ),

            'closed_at' =>
                $this->toIso(
                    $ticket->closed_at
                ),

            'created_at' =>
                $this->toIso(
                    $ticket->created_at
                ),

            'updated_at' =>
                $this->toIso(
                    $ticket->updated_at
                ),
        ];
    }

    /**
     * Detail ticket termasuk seluruh replies.
     */
    private function ticketDetail(
        Ticket $ticket
    ): array {
        return [
            ...$this->ticketSummary(
                $ticket
            ),

            'replies' =>
                $ticket->replies
                    ->map(
                        fn (
                            TicketReply $reply
                        ) =>
                            $this->replyData(
                                $reply
                            )
                    )
                    ->values(),
        ];
    }

    /**
     * Format reply untuk mobile.
     *
     * PENTING:
     * attachment TIDAK lagi dikembalikan sebagai null.
     * API akan mengirim signed temporary S3 URL.
     */
    private function replyData(
        TicketReply $reply
    ): array {
        $hasAttachment =
            !empty($reply->attachment);

        $attachmentUrl = null;
        $attachmentName = null;
        $attachmentType = null;

        if ($hasAttachment) {
            $attachmentName =
                basename(
                    $reply->attachment
                );

            $attachmentType =
                $this->attachmentType(
                    $reply->attachment
                );

            try {
                $attachmentUrl =
                    Storage::disk('s3')
                        ->temporaryUrl(
                            $reply->attachment,
                            now()->addMinutes(10)
                        );
            } catch (Throwable $e) {
                report($e);

                $attachmentUrl = null;
            }
        }

        return [
            'id' =>
                $reply->id,

            'user_type' =>
                $reply->user_type,

            'sender_name' =>
                $reply->sender_name
                ?: $this->fallbackSenderName(
                    $reply->user_type
                ),

            'message' =>
                $reply->message,

            'has_attachment' =>
                $hasAttachment,

            'attachment_url' =>
                $attachmentUrl,

            'attachment_name' =>
                $attachmentName,

            'attachment_type' =>
                $attachmentType,

            'attachment_url_endpoint' =>
                $hasAttachment
                    ? url(
                        '/api/mobile/v1/tickets/attachment/'
                        . $reply->id
                        . '/url'
                    )
                    : null,

            'created_at' =>
                $this->toIso(
                    $reply->created_at
                ),

            'updated_at' =>
                $this->toIso(
                    $reply->updated_at
                ),
        ];
    }

    /**
     * Deteksi jenis attachment dari extension.
     */
    private function attachmentType(
        ?string $path
    ): string {
        $extension =
            strtolower(
                pathinfo(
                    (string) $path,
                    PATHINFO_EXTENSION
                )
            );

        if (
            in_array(
                $extension,
                [
                    'jpg',
                    'jpeg',
                    'png',
                    'gif',
                    'webp',
                ],
                true
            )
        ) {
            return 'image';
        }

        if ($extension === 'pdf') {
            return 'pdf';
        }

        return 'file';
    }

    /**
     * Convert timestamp ke ISO string dengan aman.
     */
    private function toIso(
        mixed $value
    ): ?string {
        if ($value === null) {
            return null;
        }

        try {
            return Carbon::parse(
                $value
            )->toISOString();
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * Nama fallback pengirim reply.
     */
    private function fallbackSenderName(
        ?string $type
    ): string {
        return match ($type) {
            'CUSTOMER' =>
                'Pelanggan',

            'ADMIN' =>
                'Customer Care',

            'TECHNICIAN' =>
                'Teknisi',

            default =>
                'PublikNet',
        };
    }
}