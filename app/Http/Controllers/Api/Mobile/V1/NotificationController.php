<?php

namespace App\Http\Controllers\Api\Mobile\V1;

use App\Http\Controllers\Controller;
use App\Models\CustomerNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $customer = $request->user();

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
            ], 401);
        }

        $limit = (int) $request->integer('limit', 30);
        $limit = max(1, min($limit, 100));

        $notifications = CustomerNotification::query()
            ->where('customer_id', $customer->id)
            ->latest('id')
            ->limit($limit)
            ->get()
            ->map(
                fn (CustomerNotification $notification) =>
                    $this->notificationData($notification)
            )
            ->values();

        $unreadCount = CustomerNotification::query()
            ->where('customer_id', $customer->id)
            ->whereNull('read_at')
            ->count();

        return response()->json([
            'success' => true,
            'message' => 'Notifikasi berhasil dimuat.',
            'data' => [
                'unread_count' => $unreadCount,
                'notifications' => $notifications,
            ],
        ]);
    }

    public function unreadCount(
        Request $request
    ): JsonResponse {
        $customer = $request->user();

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
            ], 401);
        }

        $count = CustomerNotification::query()
            ->where('customer_id', $customer->id)
            ->whereNull('read_at')
            ->count();

        return response()->json([
            'success' => true,
            'message' => 'Jumlah notifikasi berhasil dimuat.',
            'data' => [
                'unread_count' => $count,
            ],
        ]);
    }

    public function read(
        Request $request,
        CustomerNotification $notification
    ): JsonResponse {
        $customer = $request->user();

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
            ], 401);
        }

        if (
            (int) $notification->customer_id !==
            (int) $customer->id
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Notifikasi tidak ditemukan.',
            ], 404);
        }

        if ($notification->read_at === null) {
            $notification->forceFill([
                'read_at' => now(),
            ])->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Notifikasi sudah dibaca.',
            'data' => [
                'notification' =>
                    $this->notificationData(
                        $notification->fresh()
                    ),
            ],
        ]);
    }

    public function readAll(
        Request $request
    ): JsonResponse {
        $customer = $request->user();

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
            ], 401);
        }

        CustomerNotification::query()
            ->where('customer_id', $customer->id)
            ->whereNull('read_at')
            ->update([
                'read_at' => now(),
                'updated_at' => now(),
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Semua notifikasi sudah dibaca.',
            'data' => [
                'unread_count' => 0,
            ],
        ]);
    }

    private function notificationData(
        CustomerNotification $notification
    ): array {
        return [
            'id' => $notification->id,
            'type' => $notification->type,
            'title' => $notification->title,
            'message' => $notification->message,

            'reference_type' =>
                $notification->reference_type,

            'reference_id' =>
                $notification->reference_id,

            'action_url' =>
                $notification->action_url,

            'data' =>
                $notification->data ?? [],

            'is_read' =>
                $notification->read_at !== null,

            'read_at' =>
                $notification->read_at
                    ?->toISOString(),

            'created_at' =>
                $notification->created_at
                    ?->toISOString(),

            'updated_at' =>
                $notification->updated_at
                    ?->toISOString(),
        ];
    }
}