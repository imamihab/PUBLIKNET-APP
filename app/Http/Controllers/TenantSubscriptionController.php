<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\SubscriptionInvoice;
use App\Models\SubscriptionPlan;
use App\Models\TenantSubscription;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use App\Services\WhatsAppSenderService;
use Throwable;

class TenantSubscriptionController extends Controller
{
    public function index(Request $request): View
    {
        $this->ensureSuperAdmin();

        $query = TenantSubscription::query()
            ->with(['account', 'plan']);

        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());

            $query->where(function (Builder $builder) use ($search) {
                $builder
                    ->whereHas('account', function (Builder $accountQuery) use ($search) {
                        $accountQuery
                            ->where('name', 'ILIKE', '%' . $search . '%')
                            ->orWhere('code', 'ILIKE', '%' . $search . '%');
                    })
                    ->orWhereHas('plan', function (Builder $planQuery) use ($search) {
                        $planQuery
                            ->where('name', 'ILIKE', '%' . $search . '%')
                            ->orWhere('code', 'ILIKE', '%' . $search . '%');
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('account_id')) {
            $query->where('account_id', $request->integer('account_id'));
        }

        if ($request->filled('subscription_plan_id')) {
            $query->where(
                'subscription_plan_id',
                $request->integer('subscription_plan_id')
            );
        }

        $subscriptions = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $accounts = Account::query()
            ->orderBy('name')
            ->get(['id', 'name', 'code']);

        $plans = SubscriptionPlan::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'code']);

        $totalSubscriptions = TenantSubscription::count();
        $pendingSubscriptions = TenantSubscription::where('status', 'PENDING_PAYMENT')->count();
        $activeSubscriptions = TenantSubscription::where('status', 'ACTIVE')->count();
        $trialSubscriptions = TenantSubscription::where('status', 'TRIAL')->count();
        $expiredSubscriptions = TenantSubscription::where('status', 'EXPIRED')->count();

        return view(
            'platform.tenant-subscriptions.index',
            compact(
                'subscriptions',
                'accounts',
                'plans',
                'totalSubscriptions',
                'pendingSubscriptions',
                'activeSubscriptions',
                'trialSubscriptions',
                'expiredSubscriptions'
            )
        );
    }

    public function create(): View
    {
        $this->ensureSuperAdmin();

        $accounts = Account::query()
            ->where('status', 'ACTIVE')
            ->orderBy('name')
            ->get();

        $plans = SubscriptionPlan::query()
            ->where('status', 'ACTIVE')
            ->orderBy('sort_order')
            ->orderBy('price')
            ->get();

        return view(
            'platform.tenant-subscriptions.create',
            compact('accounts', 'plans')
        );
    }

    public function store(
        Request $request,
        WhatsAppSenderService $whatsAppSender
    ): RedirectResponse
    {
        $this->ensureSuperAdmin();

        $validated = $request->validate([
            'account_id' => [
                'required',
                'integer',
                Rule::exists('accounts', 'id'),
            ],
            'subscription_plan_id' => [
                'required',
                'integer',
                Rule::exists('subscription_plans', 'id'),
            ],
            'auto_renew' => [
                'nullable',
                'boolean',
            ],
            'notes' => [
                'nullable',
                'string',
            ],
        ]);

        $plan = SubscriptionPlan::query()
            ->where('status', 'ACTIVE')
            ->findOrFail($validated['subscription_plan_id']);

        $account = Account::query()
            ->where('status', 'ACTIVE')
            ->findOrFail($validated['account_id']);

        $existingSubscription = TenantSubscription::query()
            ->where('account_id', $account->id)
            ->whereIn('status', [
                'PENDING_PAYMENT',
                'TRIAL',
                'ACTIVE',
                'OVERDUE',
                'SUSPENDED',
            ])
            ->exists();

        if ($existingSubscription) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Tenant masih memiliki subscription aktif atau invoice awal yang belum dibayar.'
                );
        }

        $result = DB::transaction(function () use (
    $validated,
    $plan,
    $account
): array {
    $subscription = TenantSubscription::create([
        'account_id' => $account->id,
        'subscription_plan_id' => $plan->id,
        'status' => 'PENDING_PAYMENT',
        'started_at' => null,
        'expires_at' => null,
        'trial_ends_at' => null,
        'cancelled_at' => null,
        'auto_renew' =>
            (bool) ($validated['auto_renew'] ?? false),
        'price' => $plan->price,
        'max_customers' => $plan->max_customers,
        'max_users' => $plan->max_users,
        'notes' => $validated['notes'] ?? null,
    ]);

    $estimatedStart =
        now()->startOfDay();

    $estimatedEnd =
        $estimatedStart
            ->copy()
            ->addMonths(
                $plan->duration_months
            );

    $subscriptionInvoice =
        SubscriptionInvoice::create([
            'account_id' =>
                $account->id,

            'tenant_subscription_id' =>
                $subscription->id,

            'invoice_number' =>
                $this->generateInvoiceNumber(
                    $account,
                    $estimatedStart
                ),

            'period_start' =>
                $estimatedStart->toDateString(),

            'period_end' =>
                $estimatedEnd->toDateString(),

            'subtotal' =>
                $subscription->price,

            'discount' => 0,
            'tax' => 0,

            'amount' =>
                $subscription->price,

            'due_date' =>
                now()
                    ->addDay()
                    ->toDateString(),

            'status' =>
                'UNPAID',

            'notes' =>
                'Invoice aktivasi awal. Aplikasi aktif setelah invoice dibayar.',
        ]);

    return [
        'subscription' =>
            $subscription,

        'invoice' =>
            $subscriptionInvoice,
    ];
});

$tenantSubscription =
    $result['subscription'];

$subscriptionInvoice =
            $result['invoice'];

        try {
            $paymentLink = route(
                'public.subscription-payment.create',
                $subscriptionInvoice->payment_token
            );

            $message =
                "Halo {$account->name},"
                . PHP_EOL
                . PHP_EOL
                . "Invoice subscription baru telah diterbitkan."
                . PHP_EOL
                . PHP_EOL
                . "Invoice: {$subscriptionInvoice->invoice_number}"
                . PHP_EOL
                . "Paket: {$plan->name}"
                . PHP_EOL
                . "Total: Rp "
                . number_format(
                    (float) $subscriptionInvoice->amount,
                    0,
                    ',',
                    '.'
                )
                . PHP_EOL
                . "Jatuh tempo: "
                . (
                    $subscriptionInvoice
                        ->due_date
                        ?->format('d M Y')
                    ?? '-'
                )
                . PHP_EOL
                . PHP_EOL
                . "Silakan lakukan pembayaran melalui link berikut:"
                . PHP_EOL
                . $paymentLink
                . PHP_EOL
                . PHP_EOL
                . "Terima kasih.";

            $whatsAppSender->sendFromPlatformToAccount(
                    $account,
                    $message
                );
        } catch (Throwable $exception) {
            report($exception);
        }

        return redirect()
            ->route(
                'platform.tenant-subscriptions.show',
                $tenantSubscription
            )
            ->with(
                'success',
                'Subscription dibuat. Tenant menunggu pembayaran invoice aktivasi.'
            );
    }

    public function show(TenantSubscription $tenantSubscription): View
    {
        $this->ensureSuperAdmin();

        $tenantSubscription->load([
                'account',
                'plan',

                'invoices' => function ($query) {
                    $query
                        ->with([
                            'paymentTransactions' => function ($transactionQuery) {
                                $transactionQuery
                                    ->with('paymentGateway')
                                    ->latest();
                            },

                            'latestPaymentTransaction.paymentGateway',
                        ])
                        ->latest();
                },
            ]);

        return view(
            'platform.tenant-subscriptions.show',
            compact('tenantSubscription')
        );
    }

    public function edit(TenantSubscription $tenantSubscription): View
    {
        $this->ensureSuperAdmin();

        $tenantSubscription->load(['account', 'plan']);

        $plans = SubscriptionPlan::query()
            ->where('status', 'ACTIVE')
            ->orWhere('id', $tenantSubscription->subscription_plan_id)
            ->orderBy('sort_order')
            ->orderBy('price')
            ->get();

        return view(
            'platform.tenant-subscriptions.edit',
            compact('tenantSubscription', 'plans')
        );
    }

    public function update(
        Request $request,
        TenantSubscription $tenantSubscription
    ): RedirectResponse {
        $this->ensureSuperAdmin();

        $validated = $request->validate([
            'subscription_plan_id' => [
                'required',
                'integer',
                Rule::exists('subscription_plans', 'id'),
            ],
            'status' => [
                'required',
                Rule::in([
                    'PENDING_PAYMENT',
                    'TRIAL',
                    'ACTIVE',
                    'OVERDUE',
                    'EXPIRED',
                    'SUSPENDED',
                    'CANCELLED',
                ]),
            ],
            'started_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after:started_at'],
            'trial_ends_at' => ['nullable', 'date', 'after_or_equal:started_at'],
            'auto_renew' => ['nullable', 'boolean'],
            'sync_plan_values' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string'],
        ]);

        $plan = SubscriptionPlan::query()
            ->findOrFail($validated['subscription_plan_id']);

        $data = [
            'subscription_plan_id' => $plan->id,
            'status' => $validated['status'],
            'started_at' => !empty($validated['started_at'])
                ? Carbon::parse($validated['started_at'])
                : null,
            'expires_at' => !empty($validated['expires_at'])
                ? Carbon::parse($validated['expires_at'])
                : null,
            'trial_ends_at' => !empty($validated['trial_ends_at'])
                ? Carbon::parse($validated['trial_ends_at'])
                : null,
            'auto_renew' => (bool) ($validated['auto_renew'] ?? false),
            'notes' => $validated['notes'] ?? null,
        ];

        if ($validated['status'] === 'CANCELLED') {
            $data['cancelled_at'] = $tenantSubscription->cancelled_at ?? now();
        } else {
            $data['cancelled_at'] = null;
        }

        if ((bool) ($validated['sync_plan_values'] ?? false)) {
            $data['price'] = $plan->price;
            $data['max_customers'] = $plan->max_customers;
            $data['max_users'] = $plan->max_users;
        }

        $tenantSubscription->update($data);

        return redirect()
            ->route(
                'platform.tenant-subscriptions.show',
                $tenantSubscription
            )
            ->with(
                'success',
                'Subscription tenant berhasil diperbarui.'
            );
    }

    public function destroy(
        TenantSubscription $tenantSubscription
    ): RedirectResponse {
        $this->ensureSuperAdmin();

        if ($tenantSubscription->invoices()->exists()) {
            return back()->with(
                'error',
                'Subscription tidak dapat dihapus karena sudah memiliki invoice.'
            );
        }

        try {
            $tenantSubscription->delete();
        } catch (Throwable $exception) {
            report($exception);

            return back()->with(
                'error',
                'Subscription tidak dapat dihapus karena masih memiliki data terkait.'
            );
        }

        return redirect()
            ->route('platform.tenant-subscriptions.index')
            ->with(
                'success',
                'Subscription tenant berhasil dihapus.'
            );
    }

    private function generateInvoiceNumber(
        Account $account,
        Carbon $periodStart
    ): string {
        $prefix = 'SUB-'
            . $account->code
            . '-'
            . $periodStart->format('Ym');

        $lastInvoice = SubscriptionInvoice::query()
            ->where(
                'invoice_number',
                'LIKE',
                $prefix . '-%'
            )
            ->lockForUpdate()
            ->orderByDesc('id')
            ->first();

        $nextSequence = 1;

        if ($lastInvoice) {
            $lastSequence = (int) substr(
                $lastInvoice->invoice_number,
                -4
            );

            $nextSequence = $lastSequence + 1;
        }

        return sprintf(
            '%s-%04d',
            $prefix,
            $nextSequence
        );
    }

    private function ensureSuperAdmin(): void
    {
        $user = auth()->user();

        if (
            !$user
            ||
            $user->role !== 'SUPER_ADMIN'
        ) {
            abort(403);
        }
    }
}