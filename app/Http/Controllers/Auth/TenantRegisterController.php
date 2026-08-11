<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\SubscriptionInvoice;
use App\Models\SubscriptionPlan;
use App\Models\TenantSubscription;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class TenantRegisterController extends Controller
{
    /**
     * Menampilkan halaman registrasi tenant.
     */
    public function create(): View
    {
        $plans = SubscriptionPlan::query()
            ->publiclyAvailable()
            ->get();

        return view(
            'auth.register',
            compact('plans')
        );
    }

    /**
     * Memproses registrasi tenant baru.
     */
    public function store(
        Request $request
    ): RedirectResponse {
        $validated = $request->validate(
            [
                'company_name' => [
                    'required',
                    'string',
                    'max:255',
                ],

                'address' => [
                    'required',
                    'string',
                    'max:1000',
                ],

                'city' => [
                    'required',
                    'string',
                    'max:100',
                ],

                'province' => [
                    'required',
                    'string',
                    'max:100',
                ],

                'postal_code' => [
                    'required',
                    'string',
                    'regex:/^[0-9]{5}$/',
                ],

                'admin_name' => [
                    'required',
                    'string',
                    'max:255',
                ],

                'email' => [
                    'required',
                    'email',
                    'max:255',
                    Rule::unique('users', 'email'),
                    Rule::unique('accounts', 'email'),
                ],

                'phone' => [
                    'required',
                    'string',
                    'regex:/^62[0-9]{8,13}$/',
                    Rule::unique('accounts', 'phone'),
                ],

                'password' => [
                    'required',
                    'string',
                    'min:8',
                    'confirmed',
                ],

                'subscription_plan_id' => [
                    'required',
                    'integer',
                    Rule::exists(
                        'subscription_plans',
                        'id'
                    )->where(
                        fn ($query) =>
                            $query
                                ->where(
                                    'status',
                                    'ACTIVE'
                                )
                                ->where(
                                    'is_public',
                                    true
                                )
                    ),
                ],

                'terms' => [
                    'accepted',
                ],
            ],
            [
                'company_name.required' =>
                    'Nama perusahaan wajib diisi.',

                'address.required' =>
                    'Alamat perusahaan wajib diisi.',

                'city.required' =>
                    'Kota wajib diisi.',

                'province.required' =>
                    'Provinsi wajib diisi.',

                'postal_code.required' =>
                    'Kode pos wajib diisi.',

                'postal_code.regex' =>
                    'Kode pos harus terdiri dari 5 angka.',

                'admin_name.required' =>
                    'Nama admin wajib diisi.',

                'email.required' =>
                    'Email admin wajib diisi.',

                'email.email' =>
                    'Format email tidak valid.',

                'email.unique' =>
                    'Email sudah terdaftar.',

                'phone.required' =>
                    'Nomor WhatsApp wajib diisi.',

                'phone.regex' =>
                    'Nomor WhatsApp wajib diawali 62, tanpa tanda + dan tanpa angka 0 di depan.',

                'phone.unique' =>
                    'Nomor WhatsApp sudah terdaftar.',

                'password.required' =>
                    'Password wajib diisi.',

                'password.min' =>
                    'Password minimal 8 karakter.',

                'password.confirmed' =>
                    'Konfirmasi password tidak sama.',

                'subscription_plan_id.required' =>
                    'Paket subscription wajib dipilih.',

                'terms.accepted' =>
                    'Anda wajib menyetujui syarat dan ketentuan.',
            ]
        );

        $plan = SubscriptionPlan::query()
            ->publiclyAvailable()
            ->whereKey(
                $validated['subscription_plan_id']
            )
            ->firstOrFail();

        try {
            $result = DB::transaction(
                function () use (
                    $validated,
                    $plan
                ): array {
                    $accountCode =
                        $this->generateAccountCode();

                    $account = Account::create([
                        'name' =>
                            trim(
                                $validated['company_name']
                            ),

                        'code' =>
                            $accountCode,

                        'status' =>
                            'ACTIVE',

                        'email' =>
                            strtolower(
                                trim(
                                    $validated['email']
                                )
                            ),

                        'phone' =>
                            trim(
                                $validated['phone']
                            ),

                        'address' =>
                            trim(
                                $validated['address']
                            ),

                        'city' =>
                            trim(
                                $validated['city']
                            ),

                        'province' =>
                            trim(
                                $validated['province']
                            ),

                        'postal_code' =>
                            trim(
                                $validated['postal_code']
                            ),
                    ]);

                    $user = User::create([
                        'name' =>
                            trim(
                                $validated['admin_name']
                            ),

                        'email' =>
                            strtolower(
                                trim(
                                    $validated['email']
                                )
                            ),

                        'password' =>
                            Hash::make(
                                $validated['password']
                            ),

                        'role' =>
                            'ADMIN',

                        'account_id' =>
                            $account->id,

                        'created_by' =>
                            null,
                    ]);

                    /*
                    |--------------------------------------------------------------------------
                    | Role Spatie
                    |--------------------------------------------------------------------------
                    */

                    $user->assignRole('Admin');

                    $subscription =
                        TenantSubscription::create([
                            'account_id' =>
                                $account->id,

                            'subscription_plan_id' =>
                                $plan->id,

                            'status' =>
                                'PENDING_PAYMENT',

                            'started_at' =>
                                null,

                            'expires_at' =>
                                null,

                            'trial_ends_at' =>
                                null,

                            'cancelled_at' =>
                                null,

                            'auto_renew' =>
                                true,

                            'price' =>
                                $plan->price,

                            'max_customers' =>
                                $plan->max_customers,

                            'max_users' =>
                                $plan->max_users,

                            'notes' =>
                                'Registrasi mandiri tenant baru.',
                        ]);

                    $estimatedStart =
                        now()->startOfDay();

                    $estimatedEnd =
                        $estimatedStart
                            ->copy()
                            ->addMonths(
                                max(
                                    1,
                                    (int) $plan->duration_months
                                )
                            );

                    $invoice =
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
                                $estimatedStart
                                    ->toDateString(),

                            'period_end' =>
                                $estimatedEnd
                                    ->toDateString(),

                            'subtotal' =>
                                $plan->price,

                            'discount' =>
                                0,

                            'tax' =>
                                0,

                            'amount' =>
                                $plan->price,

                            'due_date' =>
                                now()
                                    ->addDay()
                                    ->toDateString(),

                            'status' =>
                                'UNPAID',

                            'notes' =>
                                'Invoice aktivasi awal dari registrasi tenant. Aplikasi aktif setelah invoice dibayar.',
                        ]);

                    return [
                        'account' =>
                            $account,

                        'user' =>
                            $user,

                        'subscription' =>
                            $subscription,

                        'invoice' =>
                            $invoice,
                    ];
                }
            );
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput(
                    $request->except([
                        'password',
                        'password_confirmation',
                    ])
                )
                ->with(
                    'error',
                    'Registrasi tenant gagal diproses. Silakan coba kembali.'
                );
        }

        /** @var SubscriptionInvoice $invoice */
        $invoice = $result['invoice'];

        return redirect()
            ->route(
                'public.subscription-payment.create',
                $invoice->payment_token
            )
            ->with(
                'success',
                'Registrasi berhasil. Silakan selesaikan pembayaran untuk mengaktifkan akun tenant.'
            );
    }

    /**
     * Membuat kode tenant otomatis.
     *
     * Contoh:
     * TNT-202607-0001
     */
    private function generateAccountCode(): string
    {
        $prefix =
            'TNT-' . now()->format('Ym');

        $lastAccount = Account::query()
            ->where(
                'code',
                'LIKE',
                $prefix . '-%'
            )
            ->lockForUpdate()
            ->orderByDesc('id')
            ->first();

        $nextNumber = 1;

        if ($lastAccount) {
            $lastNumber = (int) Str::afterLast(
                $lastAccount->code,
                '-'
            );

            $nextNumber =
                $lastNumber + 1;
        }

        do {
            $code =
                $prefix
                . '-'
                . str_pad(
                    (string) $nextNumber,
                    4,
                    '0',
                    STR_PAD_LEFT
                );

            $exists = Account::query()
                ->where('code', $code)
                ->exists();

            $nextNumber++;
        } while ($exists);

        return $code;
    }

    /**
     * Membuat nomor invoice subscription.
     *
     * Contoh:
     * SUB-TNT-202607-0001-202607-0001
     */
    private function generateInvoiceNumber(
        Account $account,
        Carbon $invoiceDate
    ): string {
        $period =
            $invoiceDate->format('Ym');

        $prefix =
            'SUB-'
            . strtoupper($account->code)
            . '-'
            . $period;

        $lastInvoice =
            SubscriptionInvoice::query()
                ->where(
                    'invoice_number',
                    'LIKE',
                    $prefix . '-%'
                )
                ->lockForUpdate()
                ->orderByDesc('id')
                ->first();

        $nextNumber = 1;

        if ($lastInvoice) {
            $lastNumber = (int) Str::afterLast(
                $lastInvoice->invoice_number,
                '-'
            );

            $nextNumber =
                $lastNumber + 1;
        }

        do {
            $invoiceNumber =
                $prefix
                . '-'
                . str_pad(
                    (string) $nextNumber,
                    4,
                    '0',
                    STR_PAD_LEFT
                );

            $exists =
                SubscriptionInvoice::query()
                    ->where(
                        'invoice_number',
                        $invoiceNumber
                    )
                    ->exists();

            $nextNumber++;
        } while ($exists);

        return $invoiceNumber;
    }
}