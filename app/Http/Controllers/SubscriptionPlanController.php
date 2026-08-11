<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionPlan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SubscriptionPlanController extends Controller
{
    public function index(Request $request): View
    {
        $this->ensureSuperAdmin();

        $query = SubscriptionPlan::query()
            ->withCount('subscriptions');

        if ($request->filled('search')) {
            $search = trim(
                $request
                    ->string('search')
                    ->toString()
            );

            $query->where(
                function (
                    Builder $builder
                ) use ($search) {
                    $builder
                        ->where(
                            'name',
                            'ILIKE',
                            '%' . $search . '%'
                        )
                        ->orWhere(
                            'code',
                            'ILIKE',
                            '%' . $search . '%'
                        )
                        ->orWhere(
                            'description',
                            'ILIKE',
                            '%' . $search . '%'
                        );
                }
            );
        }

        if ($request->filled('status')) {
            $query->where(
                'status',
                $request
                    ->string('status')
                    ->toString()
            );
        }

        if (
            $request->filled(
                'billing_cycle'
            )
        ) {
            $query->where(
                'billing_cycle',
                $request
                    ->string(
                        'billing_cycle'
                    )
                    ->toString()
            );
        }

        $plans = $query
            ->orderBy('sort_order')
            ->orderBy('price')
            ->paginate(15)
            ->withQueryString();

        $totalPlans =
            SubscriptionPlan::count();

        $activePlans =
            SubscriptionPlan::where(
                'status',
                'ACTIVE'
            )->count();

        $inactivePlans =
            SubscriptionPlan::where(
                'status',
                'INACTIVE'
            )->count();

        return view(
            'platform.subscription-plans.index',
            compact(
                'plans',
                'totalPlans',
                'activePlans',
                'inactivePlans'
            )
        );
    }

    public function create(): View
    {
        $this->ensureSuperAdmin();

        $featureOptions =
            $this->featureOptions();

        return view(
            'platform.subscription-plans.create',
            compact('featureOptions')
        );
    }

    public function store(
        Request $request
    ): RedirectResponse {
        $this->ensureSuperAdmin();

        $this->normalizeRequest(
            $request
        );

        $validated =
            $request->validate(
                $this->validationRules()
            );

        SubscriptionPlan::create(
            $this->prepareData(
                $validated,
                $request
            )
        );

        return redirect()
            ->route(
                'platform.subscription-plans.index'
            )
            ->with(
                'success',
                'Subscription plan berhasil dibuat.'
            );
    }

    public function edit(
        SubscriptionPlan $subscriptionPlan
    ): View {
        $this->ensureSuperAdmin();

        $featureOptions =
            $this->featureOptions();

        return view(
            'platform.subscription-plans.edit',
            compact(
                'subscriptionPlan',
                'featureOptions'
            )
        );
    }

    public function update(
        Request $request,
        SubscriptionPlan $subscriptionPlan
    ): RedirectResponse {
        $this->ensureSuperAdmin();

        $this->normalizeRequest(
            $request
        );

        $validated =
            $request->validate(
                $this->validationRules(
                    $subscriptionPlan
                )
            );

        $subscriptionPlan->update(
            $this->prepareData(
                $validated,
                $request
            )
        );

        return redirect()
            ->route(
                'platform.subscription-plans.index'
            )
            ->with(
                'success',
                'Subscription plan berhasil diperbarui.'
            );
    }

    public function toggleStatus(
        SubscriptionPlan $subscriptionPlan
    ): RedirectResponse {
        $this->ensureSuperAdmin();

        $newStatus =
            $subscriptionPlan->status
            ===
            'ACTIVE'
                ? 'INACTIVE'
                : 'ACTIVE';

        $subscriptionPlan->update([
            'status' => $newStatus,
        ]);

        return back()->with(
            'success',
            'Status paket berhasil diubah menjadi '
            . $newStatus
            . '.'
        );
    }

    public function destroy(
        SubscriptionPlan $subscriptionPlan
    ): RedirectResponse {
        $this->ensureSuperAdmin();

        if (
            $subscriptionPlan
                ->subscriptions()
                ->exists()
        ) {
            return back()->with(
                'error',
                'Paket tidak dapat dihapus karena sudah digunakan tenant.'
            );
        }

        $subscriptionPlan->delete();

        return back()->with(
            'success',
            'Subscription plan berhasil dihapus.'
        );
    }

    private function validationRules(
        ?SubscriptionPlan $subscriptionPlan = null
    ): array {
        return [
            'name' => [
                'required',
                'string',
                'max:100',
            ],

            'code' => [
                'required',
                'string',
                'max:50',
                'regex:/^[A-Z0-9_-]+$/',

                Rule::unique(
                    'subscription_plans',
                    'code'
                )->ignore(
                    $subscriptionPlan?->id
                ),
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'price' => [
                'required',
                'numeric',
                'min:0',
            ],

            'billing_cycle' => [
                'required',

                Rule::in([
                    'MONTHLY',
                    'QUARTERLY',
                    'SEMIANNUAL',
                    'YEARLY',
                ]),
            ],

            'duration_months' => [
                'required',
                'integer',
                'min:1',
                'max:120',
            ],

            'max_customers' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'max_users' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'features' => [
                'nullable',
                'array',
            ],

            'features.*' => [
                'string',

                Rule::in(
                    $this->featureOptions()
                ),
            ],

            'status' => [
                'required',

                Rule::in([
                    'ACTIVE',
                    'INACTIVE',
                ]),
            ],

            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
            ],
        ];
    }

    private function normalizeRequest(
        Request $request
    ): void {
        $request->merge([
            'code' => strtoupper(
                trim(
                    (string) $request->input(
                        'code'
                    )
                )
            ),

            'billing_cycle' =>
                strtoupper(
                    trim(
                        (string) $request->input(
                            'billing_cycle'
                        )
                    )
                ),

            'status' => strtoupper(
                trim(
                    (string) $request->input(
                        'status'
                    )
                )
            ),
        ]);
    }

    private function prepareData(
        array $validated,
        Request $request
    ): array {
        $features = collect(
            $validated['features']
            ?? []
        )
            ->map(
                fn ($feature) =>
                    trim(
                        (string) $feature
                    )
            )
            ->filter()
            ->unique()
            ->values()
            ->all();

        return [
            'name' =>
                $validated['name'],

            'code' =>
                $validated['code'],

            'description' =>
                $validated['description']
                ?? null,

            'price' =>
                $validated['price'],

            'billing_cycle' =>
                $validated[
                    'billing_cycle'
                ],

            'duration_months' =>
                $validated[
                    'duration_months'
                ],

            'max_customers' =>
                $validated[
                    'max_customers'
                ]
                ?? null,

            'max_users' =>
                $validated[
                    'max_users'
                ]
                ?? null,

            'features' =>
                $features ?: null,

            'status' =>
                $validated['status'],

            'is_featured' =>
                $request->boolean(
                    'is_featured'
                ),

            'sort_order' =>
                $validated[
                    'sort_order'
                ]
                ?? 0,
        ];
    }

    private function featureOptions(): array
    {
        return [
            'Customer management',
            'PPP-DHCP management',
            'Billing pelanggan',
            'Invoice pelanggan',
            'Payment management',
            'WhatsApp gateway',
            'Ticketing',
            'Technician management',
            'Online users monitoring',
            'Router NAS management',
            'Basic report',
            'Advanced report',
            'Company settings',
            'API provisioning',
        ];
    }

    private function ensureSuperAdmin(): void
    {
        $user = auth()->user();

        if (
            !$user
            ||
            $user->role
            !==
            'SUPER_ADMIN'
        ) {
            abort(403);
        }
    }
}