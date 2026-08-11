<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class AccountManagementController extends Controller
{
    /**
     * Daftar seluruh tenant.
     */
    public function index(Request $request): View
    {
        $this->ensureSuperAdmin();

        $query = Account::query()
            ->withCount('users');

        if ($request->filled('search')) {
            $search = trim(
                $request->string('search')->toString()
            );

            $query->where(
                function (Builder $builder) use ($search) {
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
                            'email',
                            'ILIKE',
                            '%' . $search . '%'
                        )
                        ->orWhere(
                            'phone',
                            'ILIKE',
                            '%' . $search . '%'
                        );
                }
            );
        }

        if ($request->filled('status')) {
            $query->where(
                'status',
                $request->string('status')->toString()
            );
        }

        $accounts = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $totalTenants = Account::count();

        $activeTenants = Account::where(
            'status',
            'ACTIVE'
        )->count();

        $inactiveTenants = Account::where(
            'status',
            'INACTIVE'
        )->count();

        return view(
            'platform.tenants.index',
            compact(
                'accounts',
                'totalTenants',
                'activeTenants',
                'inactiveTenants'
            )
        );
    }


    /**
     * Detail tenant.
     */
    public function show(Account $account): View
    {
        $this->ensureSuperAdmin();

        $account->load([
            'users' => function ($query) {
                $query
                    ->with('creator')
                    ->latest();
            },
        ]);

        $masterAdmin = $account->users
            ->first(
                fn (User $user) =>
                    $user->role === 'ADMIN'
                    &&
                    is_null($user->created_by)
            );

        $totalUsers = $account->users->count();

        $totalAdmins = $account->users
            ->where('role', 'ADMIN')
            ->count();

        $totalCustomerCare = $account->users
            ->where('role', 'CUSTOMER_CARE')
            ->count();

        $totalTechnicians = $account->users
            ->where('role', 'TECHNICIAN')
            ->count();

        $totalCustomers = Customer::query()
            ->where(
                'account_id',
                $account->id
            )
            ->count();

        $activeCustomers = Customer::query()
            ->where(
                'account_id',
                $account->id
            )
            ->where(
                'status',
                'ACTIVE'
            )
            ->count();

        $totalInvoices = Invoice::query()
            ->where(
                'account_id',
                $account->id
            )
            ->count();

        $paidInvoices = Invoice::query()
            ->where(
                'account_id',
                $account->id
            )
            ->where(
                'status',
                'PAID'
            )
            ->count();

        $unpaidInvoices = Invoice::query()
            ->where(
                'account_id',
                $account->id
            )
            ->whereIn(
                'status',
                [
                    'UNPAID',
                    'OVERDUE',
                    'PENDING',
                ]
            )
            ->count();

        $totalRevenue = Invoice::query()
            ->where(
                'account_id',
                $account->id
            )
            ->where(
                'status',
                'PAID'
            )
            ->sum('amount');

        $whatsAppStatus =
            $this->getWhatsAppStatus(
                $account->id
            );

        return view(
            'platform.tenants.show',
            compact(
                'account',
                'masterAdmin',
                'totalUsers',
                'totalAdmins',
                'totalCustomerCare',
                'totalTechnicians',
                'totalCustomers',
                'activeCustomers',
                'totalInvoices',
                'paidInvoices',
                'unpaidInvoices',
                'totalRevenue',
                'whatsAppStatus'
            )
        );
    }

    /**
     * Form tambah tenant.
     */
    public function create(): View
    {
        $this->ensureSuperAdmin();

       return view(
            'platform.tenants.create'
        );
    }

    /**
     * Simpan tenant sekaligus master admin.
     *
     * Tenant code dibuat otomatis oleh sistem dan tidak
     * menerima input code dari form.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->ensureSuperAdmin();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'status' => [
                'required',
                Rule::in([
                    'ACTIVE',
                    'INACTIVE',
                ]),
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'phone' => [
                'nullable',
                'string',
                'max:30',
            ],

            'admin_name' => [
                'required',
                'string',
                'max:255',
            ],

            'admin_email' => [
                'required',
                'email',
                'max:255',
                Rule::unique(
                    'users',
                    'email'
                ),
            ],

            'admin_password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        DB::transaction(
            function () use ($validated) {
                $account = Account::create([
                    'name' => $validated['name'],

                    'code' =>
                        $this->generateUniqueAccountCode(),

                    'status' => $validated['status'],

                    'email' => $validated['email']
                        ?? null,

                    'phone' => $validated['phone']
                        ?? null,
                ]);

                User::create([
                    'name' => $validated['admin_name'],

                    'email' => $validated['admin_email'],

                    'password' => Hash::make(
                        $validated['admin_password']
                    ),

                    'role' => 'ADMIN',

                    'account_id' => $account->id,

                    /*
                     * NULL menandakan master admin tenant.
                     */
                    'created_by' => null,
                ]);
            }
        );

        return redirect()
            ->route(
                'platform.tenants.index'
            )
            ->with(
                'success',
                'Tenant dan master admin berhasil dibuat.'
            );
    }

    /**
     * Form edit tenant.
     */
    public function edit(Account $account): View
    {
        $this->ensureSuperAdmin();

        $account->load([
            'users' => function ($query) {
                $query
                    ->where(
                        'role',
                        'ADMIN'
                    )
                    ->orderBy('id');
            },
        ]);

        $masterAdmin = $account->users
            ->first(
                fn (User $user) =>
                    is_null($user->created_by)
            );

        return view(
            'platform.tenants.edit',
            compact(
                'account',
                'masterAdmin'
            )
        );
    }

    /**
     * Update tenant dan master admin.
     *
     * Tenant code tidak diubah saat proses edit agar identitas
     * tenant tetap konsisten pada seluruh sistem.
     */
    public function update(
        Request $request,
        Account $account
    ): RedirectResponse {
        $this->ensureSuperAdmin();

        $masterAdmin = User::query()
            ->where(
                'account_id',
                $account->id
            )
            ->where(
                'role',
                'ADMIN'
            )
            ->whereNull(
                'created_by'
            )
            ->first();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'status' => [
                'required',
                Rule::in([
                    'ACTIVE',
                    'INACTIVE',
                ]),
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'phone' => [
                'nullable',
                'string',
                'max:30',
            ],

            'admin_name' => [
                'required',
                'string',
                'max:255',
            ],

            'admin_email' => [
                'required',
                'email',
                'max:255',

                Rule::unique(
                    'users',
                    'email'
                )->ignore(
                    $masterAdmin?->id
                ),
            ],

            'admin_password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        DB::transaction(
            function () use (
                $validated,
                $account,
                $masterAdmin
            ) {
                $account->update([
                    'name' => $validated['name'],

                    'status' => $validated['status'],

                    'email' => $validated['email']
                        ?? null,

                    'phone' => $validated['phone']
                        ?? null,
                ]);

                $adminData = [
                    'name' => $validated['admin_name'],

                    'email' => $validated['admin_email'],

                    'role' => 'ADMIN',

                    'account_id' => $account->id,

                    'created_by' => null,
                ];

                if (
                    !empty(
                        $validated['admin_password']
                        ?? null
                    )
                ) {
                    $adminData['password'] = Hash::make(
                        $validated['admin_password']
                    );
                }

                if ($masterAdmin) {
                    $masterAdmin->update(
                        $adminData
                    );
                } else {
                    if (
                        empty(
                            $validated['admin_password']
                            ?? null
                        )
                    ) {
                        abort(
                            422,
                            'Password master admin wajib diisi karena akun master belum tersedia.'
                        );
                    }

                    User::create(
                        $adminData
                    );
                }
            }
        );

        return redirect()
            ->route(
                'platform.tenants.index'
            )
            ->with(
                'success',
                'Tenant berhasil diperbarui.'
            );
    }

    /**
     * Aktifkan/nonaktifkan tenant.
     */
    public function toggleStatus(
        Account $account
    ): RedirectResponse {
        $this->ensureSuperAdmin();

        $newStatus = $account->status === 'ACTIVE'
            ? 'INACTIVE'
            : 'ACTIVE';

        $account->update([
            'status' => $newStatus,
        ]);

        return back()->with(
            'success',
            'Status tenant berhasil diubah menjadi '
            . $newStatus
            . '.'
        );
    }

    /**
     * Hapus tenant jika belum memiliki data user tambahan.
     */
    public function destroy(
        Account $account
    ): RedirectResponse {
        $this->ensureSuperAdmin();

        /*
         * Tenant hanya boleh dihapus jika hanya memiliki
         * master admin atau bahkan belum memiliki user.
         */
        $nonMasterUsers = $account
            ->users()
            ->whereNotNull(
                'created_by'
            )
            ->exists();

        if ($nonMasterUsers) {
            return back()->with(
                'error',
                'Tenant tidak dapat dihapus karena masih memiliki user tambahan.'
            );
        }

        try {
            DB::transaction(
                function () use ($account) {
                    $account
                        ->users()
                        ->delete();

                    $account->delete();
                }
            );
        } catch (Throwable $exception) {
            report($exception);

            return back()->with(
                'error',
                'Tenant tidak dapat dihapus karena masih memiliki data terkait.'
            );
        }

        return back()->with(
            'success',
            'Tenant berhasil dihapus.'
        );
    }


    /**
     * Ambil status WhatsApp tenant.
     */
    private function getWhatsAppStatus(
        int $accountId
    ): array {
        try {
            $baseUrl = rtrim(
                config(
                    'services.whatsapp.base_url',
                    'http://172.4.1.3:3001'
                ),
                '/'
            );

            $response = Http::timeout(5)
                ->acceptJson()
                ->get(
                    $baseUrl
                    . '/status/'
                    . $accountId
                );

            if (!$response->successful()) {
                return [
                    'connected' => false,

                    'device' => [
                        'jid' => null,
                        'name' => null,
                    ],

                    'error' =>
                        'Gateway returned HTTP '
                        . $response->status(),
                ];
            }

            return $response->json() ?? [
                'connected' => false,

                'device' => [
                    'jid' => null,
                    'name' => null,
                ],
            ];
        } catch (Throwable $exception) {
            report($exception);

            return [
                'connected' => false,

                'device' => [
                    'jid' => null,
                    'name' => null,
                ],

                'error' =>
                    'WhatsApp Gateway tidak dapat dihubungi.',
            ];
        }
    }

    /**
     * Buat code tenant acak dan unik.
     *
     * Contoh: TNT-A7K2M9QX4P
     */
    private function generateUniqueAccountCode(): string
    {
        do {
            $code =
                'TNT-'
                . Str::upper(
                    Str::random(10)
                );
        } while (
            Account::query()
                ->where(
                    'code',
                    $code
                )
                ->exists()
        );

        return $code;
    }


    /**
     * Proteksi hanya SUPER_ADMIN.
     */
    private function ensureSuperAdmin(): void
    {
        $loginUser = auth()->user();

        if (
            !$loginUser
            ||
            $loginUser->role !== 'SUPER_ADMIN'
        ) {
            abort(403);
        }
    }
}