<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionInvoice;
use App\Models\TenantSubscription;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TenantBillingController extends Controller
{
    /**
     * Halaman billing subscription milik tenant login.
     */
    public function index(
        Request $request
    ): View {
        $user = $request->user();

        if (!$user) {
            abort(401);
        }

        if ($user->role === 'SUPER_ADMIN') {
            abort(
                403,
                'Halaman ini khusus tenant.'
            );
        }

        if (is_null($user->account_id)) {
            abort(
                403,
                'User is not connected to an account.'
            );
        }

        $subscription =
            TenantSubscription::query()
                ->with([
                    'account',
                    'plan',
                ])
                ->where(
                    'account_id',
                    $user->account_id
                )
                ->latest('id')
                ->first();

        $invoices =
            SubscriptionInvoice::query()
                ->with([
                    'subscription.plan',
                ])
                ->where(
                    'account_id',
                    $user->account_id
                )
                ->orderByDesc('id')
                ->paginate(10);

        $currentInvoice =
            SubscriptionInvoice::query()
                ->with([
                    'subscription.plan',
                ])
                ->where(
                    'account_id',
                    $user->account_id
                )
                ->whereIn(
                    'status',
                    [
                        'UNPAID',
                        'PENDING',
                        'OVERDUE',
                        'FAILED',
                    ]
                )
                ->orderByDesc('id')
                ->first();

        /*
         * Active At mengikuti waktu pembayaran invoice
         * PAID terakhir.
         */
        $lastPaidInvoice =
            SubscriptionInvoice::query()
                ->where(
                    'account_id',
                    $user->account_id
                )
                ->where(
                    'status',
                    'PAID'
                )
                ->whereNotNull(
                    'paid_at'
                )
                ->orderByDesc(
                    'paid_at'
                )
                ->orderByDesc(
                    'id'
                )
                ->first();

        return view(
            'tenant.subscription.billing',
            compact(
                'subscription',
                'invoices',
                'currentInvoice',
                'lastPaidInvoice'
            )
        );
    }
}