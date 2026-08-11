<?php

namespace App\Http\Middleware;

use App\Models\TenantSubscription;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTenantSubscriptionAccess
{
    /**
     * Batasi akses modul operasional tenant berdasarkan
     * status subscription terbaru.
     */
    public function handle(
        Request $request,
        Closure $next
    ): Response|RedirectResponse {
        $user = $request->user();

        if (!$user) {
            abort(401);
        }

        /*
         * SUPER_ADMIN adalah user platform dan tidak
         * mengikuti subscription tenant.
         */
        if ($user->role === 'SUPER_ADMIN') {
            return $next($request);
        }

        if (is_null($user->account_id)) {
            abort(
                403,
                'User is not connected to an account.'
            );
        }

        /*
         * Hindari redirect loop pada halaman subscription,
         * pembayaran, logout, dan profile tenant.
         */
        if (
            $request->routeIs(
                'tenant.subscription.*',
                'logout',
                'profile.*'
            )
        ) {
            return $next($request);
        }

        $subscription = TenantSubscription::query()
            ->where(
                'account_id',
                $user->account_id
            )
            ->latest('id')
            ->first();

        /*
         * Belum pernah memiliki subscription.
         */
        if (!$subscription) {
            return redirect()
                ->route(
                    'tenant.subscription.billing'
                )
                ->with(
                    'warning',
                    'Tenant belum memiliki subscription. Silakan pilih paket dan lakukan pembayaran.'
                );
        }

        /*
         * Status yang masih boleh memakai modul operasional.
         *
         * OVERDUE tetap diizinkan selama grace period.
         * Penentuan akhir grace period akan diproses scheduler.
         */
        if (
            in_array(
                $subscription->status,
                [
                    'ACTIVE',
                    'TRIAL',
                    'OVERDUE',
                ],
                true
            )
        ) {
            return $next($request);
        }

        /*
         * Status berikut tetap boleh login, tetapi hanya
         * dapat membuka halaman subscription dan pembayaran.
         */
        if (
            in_array(
                $subscription->status,
                [
                    'PENDING_PAYMENT',
                    'SUSPENDED',
                    'EXPIRED',
                    'CANCELLED',
                ],
                true
            )
        ) {
            return redirect()
                ->route(
                    'tenant.subscription.billing'
                )
                ->with(
                    'warning',
                    $this->messageForStatus(
                        $subscription->status
                    )
                );
        }

        return redirect()
            ->route(
                'tenant.subscription.billing'
            )
            ->with(
                'warning',
                'Status subscription tenant tidak valid. Hubungi administrator platform.'
            );
    }

    /**
     * Pesan berdasarkan status subscription.
     */
    private function messageForStatus(
        string $status
    ): string {
        return match ($status) {
            'PENDING_PAYMENT' =>
                'Invoice aktivasi belum dibayar. Selesaikan pembayaran agar aplikasi dapat digunakan.',

            'SUSPENDED' =>
                'Subscription tenant telah disuspend. Selesaikan tagihan untuk mengaktifkan kembali aplikasi.',

            'EXPIRED' =>
                'Masa aktif subscription tenant telah berakhir. Silakan lakukan perpanjangan.',

            'CANCELLED' =>
                'Subscription tenant telah dibatalkan. Hubungi administrator platform.',

            default =>
                'Akses aplikasi dibatasi karena status subscription.',
        };
    }
}