<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerService;
use App\Models\Invoice;
use App\Models\ServicePackage;
use App\Services\SuspendService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BillingMemberController extends Controller
{
    /**
     * Daftar seluruh layanan/member sesuai tenant.
     */
    public function index()
    {
        $membersQuery = CustomerService::with('customer');

        $this->applyTenantScope(
            $membersQuery
        );

        $members = $membersQuery
            ->orderByDesc('id')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | RADIUS SESSION
        |--------------------------------------------------------------------------
        |
        | Username dapat sama pada tenant yang berbeda. Karena itu session
        | harus dibedakan menggunakan kombinasi username dan NAS IP.
        |
        */

        $radiusSessions = DB::connection('radius')
            ->table('radacct')
            ->whereNull('acctstoptime')
            ->where(
                'acctupdatetime',
                '>=',
                time() - 120
            )
            ->whereNotNull('username')
            ->whereNotNull('nasipaddress')
            ->select(
                'username',
                'framedipaddress',
                'nasipaddress',
                'acctsessiontime',
                'acctinputoctets',
                'acctoutputoctets',
                'acctupdatetime'
            )
            ->get()
            ->keyBy(
                function ($session) {
                    return self::makeSessionKey(
                        $session->username,
                        $session->nasipaddress
                    );
                }
            );

        return view(
            'billing.member.index',
            compact(
                'members',
                'radiusSessions'
            )
        );
    }

    /**
     * Detail member/service.
     */
    public function show($id)
    {
        $service = $this->findServiceForCurrentUser(
            $id
        );

        $session = DB::connection('radius')
            ->table('radacct')
            ->where(
                'username',
                $service->username
            )
            ->where(
                'nasipaddress',
                $service->nas_ip
            )
            ->whereNull('acctstoptime')
            ->where(
                'acctupdatetime',
                '>=',
                time() - 120
            )
            ->first();

        /*
        |--------------------------------------------------------------------------
        | CURRENT INVOICE
        |--------------------------------------------------------------------------
        */

        $currentInvoiceQuery = Invoice::where(
            'service_id',
            $service->id
        )
            ->where(
                'status',
                'UNPAID'
            );

        $this->applyTenantScope(
            $currentInvoiceQuery
        );

        $currentInvoice = $currentInvoiceQuery
            ->orderBy('due_date')
            ->first();

        /*
        |--------------------------------------------------------------------------
        | LAST INVOICE
        |--------------------------------------------------------------------------
        */

        $lastInvoiceQuery = Invoice::where(
            'service_id',
            $service->id
        );

        $this->applyTenantScope(
            $lastInvoiceQuery
        );

        $lastInvoice = $lastInvoiceQuery
            ->orderByDesc('coverage_end')
            ->first();

        $nextBillingPeriod = null;

        if ($lastInvoice) {
            $nextBillingPeriod = \Carbon\Carbon::parse(
                $lastInvoice->coverage_end
            )
                ->addDay()
                ->format('F Y');
        }

        /*
        |--------------------------------------------------------------------------
        | NEXT INVOICE
        |--------------------------------------------------------------------------
        |
        | Kode lama Anda sebenarnya mengambil invoice terakhir.
        | Saya pertahankan supaya Blade tidak rusak.
        |
        */

        $nextInvoiceQuery = Invoice::where(
            'service_id',
            $service->id
        );

        $this->applyTenantScope(
            $nextInvoiceQuery
        );

        $nextInvoice = $nextInvoiceQuery
            ->orderByDesc('coverage_end')
            ->first();

        /*
        |--------------------------------------------------------------------------
        | SERVICE PACKAGE
        |--------------------------------------------------------------------------
        */

        $packagesQuery = ServicePackage::query();

        $this->applyTenantScope(
            $packagesQuery
        );

        $packages = $packagesQuery
            ->orderBy('id')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | NAS OPTIONS
        |--------------------------------------------------------------------------
        |
        | NAS berasal dari database Radius. Daftar dibatasi berdasarkan
        | account_id service agar tenant tidak dapat memilih NAS tenant lain.
        |
        */

        $nasOptions = DB::connection('radius')
            ->table('nas')
            ->where(
                'account_id',
                $service->account_id
            )
            ->orderBy('shortname')
            ->orderBy('nasname')
            ->get();

        return view(
            'billing.member.show',
            compact(
                'service',
                'session',
                'currentInvoice',
                'nextInvoice',
                'nextBillingPeriod',
                'packages',
                'nasOptions'
            )
        );
    }

    /**
     * Update data kontak customer.
     */
    public function updateContact(
        Request $request,
        $id
    ) {
        $member = $this->findCustomerForCurrentUser(
            $id
        );

        $validated = $request->validate([
            'full_name' => [
                'nullable',
                'string',
                'max:255',
            ],

            /*
             * Dipertahankan untuk kompatibilitas
             * apabila Blade lama masih memakai name="name".
             */
            'name' => [
                'nullable',
                'string',
                'max:255',
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'phone' => [
                'nullable',
                'string',
                'max:50',
            ],

            'address' => [
                'nullable',
                'string',
            ],
        ]);

        $fullName = $validated['full_name']
            ?? $validated['name']
            ?? $member->full_name;

        $member->update([
            'full_name' => $fullName,
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
        ]);

        return back()->with(
            'success',
            'Contact detail updated'
        );
    }

    /**
     * Riwayat invoice member.
     */
    public function history($id)
    {
        $service = $this->findServiceForCurrentUser(
            $id
        );

        $invoicesQuery = Invoice::where(
            'service_id',
            $service->id
        );

        $this->applyTenantScope(
            $invoicesQuery
        );

        $invoices = $invoicesQuery
            ->orderByDesc('id')
            ->get();

        return view(
            'billing.member.history',
            compact(
                'service',
                'invoices'
            )
        );
    }

    /**
     * Suspend layanan member.
     */
    public function suspend($id)
    {
        $service = $this->findServiceForCurrentUser(
            $id
        );

        SuspendService::suspend(
            $service
        );

        return back()->with(
            'success',
            'Customer suspended successfully'
        );
    }

    /**
     * Update data customer, service, package, NAS, dan Radius.
     */
    public function update(
        Request $request,
        $id
    ) {
        \Log::info('BILLING MEMBER UPDATE HIT', [
            'service_id' => $id,
            'payload' => $request->except([
                '_token',
                'password',
            ]),
        ]);

        $service = $this->findServiceForCurrentUser(
            $id
        );

        $validated = $request->validate([
            'full_name' => [
                'required',
                'string',
                'max:255',
            ],

            'phone' => [
                'nullable',
                'string',
                'max:50',
            ],

            'address' => [
                'nullable',
                'string',
            ],

            'username' => [
                'required',
                'string',
                'max:255',
            ],

            'package_id' => [
                'required',
                'integer',
            ],

            'password' => [
                'required',
                'string',
                'max:255',
            ],

            'nas_id' => [
                'required',
                'integer',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | VALIDASI USERNAME PER TENANT
        |--------------------------------------------------------------------------
        */

        $newUsername = trim(
            $validated['username']
        );

        $usernameExists = CustomerService::query()
            ->where(
                'account_id',
                $service->account_id
            )
            ->where(
                'username',
                $newUsername
            )
            ->whereKeyNot(
                $service->id
            )
            ->exists();

        if ($usernameExists) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'username' => [
                    'Username sudah digunakan pada tenant ini.',
                ],
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | RESOLVE PACKAGE MILIK TENANT
        |--------------------------------------------------------------------------
        */

        $selectedPackage = ServicePackage::query()
            ->where(
                'account_id',
                $service->account_id
            )
            ->whereKey(
                $validated['package_id']
            )
            ->first();

        if (!$selectedPackage) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'package_id' => [
                    'Package tidak ditemukan atau bukan milik tenant ini.',
                ],
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | RESOLVE NAS BARU MILIK TENANT
        |--------------------------------------------------------------------------
        */

        $selectedRadiusNas = DB::connection('radius')
            ->table('nas')
            ->where(
                'id',
                $validated['nas_id']
            )
            ->where(
                'account_id',
                $service->account_id
            )
            ->first();

        if (!$selectedRadiusNas) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'nas_id' => [
                    'NAS Radius tujuan tidak ditemukan atau bukan milik tenant ini.',
                ],
            ]);
        }

        /*
         * customer_services.nas_id memiliki foreign key ke tabel nas
         * pada database utama, BUKAN ke radius.nas.
         *
         * Karena ID kedua tabel dapat berbeda, mapping dilakukan
         * berdasarkan tenant + IP address:
         *
         * radius.nas.nasname  <->  nas.ip_address
         */
        $selectedMainNas = DB::table('nas')
            ->where(
                'account_id',
                $service->account_id
            )
            ->where(
                'ip_address',
                $selectedRadiusNas->nasname
            )
            ->first();

        if (!$selectedMainNas) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'nas_id' => [
                    'NAS ditemukan di database Radius tetapi pasangan NAS di database utama tidak ditemukan untuk IP '
                    . $selectedRadiusNas->nasname
                    . '.',
                ],
            ]);
        }

        $oldUsername = (string) $service->username;
        $oldNasIp = (string) $service->nas_ip;

        /*
         * service->nas_id adalah ID NAS database utama.
         * Untuk operasi ke tabel Radius, cari ID radius.nas dari nas_ip.
         */
        $oldRadiusNasId = $this->resolveRadiusNasId(
            $service
        );

        $newRadiusNasId = (int) $selectedRadiusNas->id;
        $newMainNasId = (int) $selectedMainNas->id;
        $newNasIp = (string) $selectedRadiusNas->nasname;

        /*
        |--------------------------------------------------------------------------
        | PROFILE RADIUS PACKAGE
        |--------------------------------------------------------------------------
        */

        $radiusPackageName = trim(
            (string) (
                $selectedPackage->group_name
                ?: $selectedPackage->mikrotik_profile
                ?: $selectedPackage->name
            )
        );

        /*
        |--------------------------------------------------------------------------
        | UPDATE CUSTOMER
        |--------------------------------------------------------------------------
        */

        $service->customer->update([
            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
        ]);

        /*
        |--------------------------------------------------------------------------
        | UPDATE CUSTOMER SERVICE
        |--------------------------------------------------------------------------
        */

        $service->update([
            'username' => $newUsername,
            'service_package_id' => $selectedPackage->id,
            'package_name' => $selectedPackage->name,
            'price' => $selectedPackage->price,
            'password' => $validated['password'],
            'nas_id' => $newMainNasId,
            'nas_ip' => $newNasIp,
        ]);

        /*
        |--------------------------------------------------------------------------
        | RENAME USERNAME / PINDAH NAS DI RADIUS
        |--------------------------------------------------------------------------
        |
        | Jika NAS lama masih ada, filter juga dengan nas_id lama.
        | Jika NAS lama sudah dihapus, account_id + username menjadi fallback.
        |
        */

        $radreplyQuery = DB::connection('radius')
            ->table('radreply')
            ->where(
                'account_id',
                $service->account_id
            )
            ->where(
                'username',
                $oldUsername
            );

        if (!is_null($oldRadiusNasId)) {
            $radreplyQuery->where(
                'nas_id',
                $oldRadiusNasId
            );
        }

        $radreplyQuery->update([
            'username' => $newUsername,
            'nas_id' => $newRadiusNasId,
        ]);

        $radcheckQuery = DB::connection('radius')
            ->table('radcheck')
            ->where(
                'account_id',
                $service->account_id
            )
            ->where(
                'username',
                $oldUsername
            );

        if (!is_null($oldRadiusNasId)) {
            $radcheckQuery->where(
                'nas_id',
                $oldRadiusNasId
            );
        }

        $radcheckQuery->update([
            'username' => $newUsername,
            'nas_id' => $newRadiusNasId,
        ]);

        $radusergroupQuery = DB::connection('radius')
            ->table('radusergroup')
            ->where(
                'account_id',
                $service->account_id
            )
            ->where(
                'username',
                $oldUsername
            );

        if (!is_null($oldRadiusNasId)) {
            $radusergroupQuery->where(
                'nas_id',
                $oldRadiusNasId
            );
        }

        $radusergroupQuery->update([
            'username' => $newUsername,
            'nas_id' => $newRadiusNasId,
        ]);

        /*
         * radacct tidak memakai account_id pada struktur yang sedang dipakai.
         * Gunakan username + NAS IP lama.
         */
        if ($oldUsername !== '' && $oldNasIp !== '') {
            DB::connection('radius')
                ->table('radacct')
                ->where(
                    'username',
                    $oldUsername
                )
                ->where(
                    'nasipaddress',
                    $oldNasIp
                )
                ->update([
                    'username' => $newUsername,
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | SYNC RADIUS PACKAGE
        |--------------------------------------------------------------------------
        */

        DB::connection('radius')
            ->table('radreply')
            ->where(
                'account_id',
                $service->account_id
            )
            ->where(
                'nas_id',
                $newRadiusNasId
            )
            ->where(
                'username',
                $newUsername
            )
            ->where(
                'attribute',
                'Mikrotik-Group'
            )
            ->update([
                'value' => $radiusPackageName,
            ]);

        DB::connection('radius')
            ->table('radusergroup')
            ->where(
                'account_id',
                $service->account_id
            )
            ->where(
                'nas_id',
                $newRadiusNasId
            )
            ->where(
                'username',
                $newUsername
            )
            ->update([
                'groupname' => $radiusPackageName,
            ]);

        /*
        |--------------------------------------------------------------------------
        | SYNC RADIUS PASSWORD
        |--------------------------------------------------------------------------
        */

        DB::connection('radius')
            ->table('radcheck')
            ->where(
                'account_id',
                $service->account_id
            )
            ->where(
                'nas_id',
                $newRadiusNasId
            )
            ->where(
                'username',
                $newUsername
            )
            ->where(
                'attribute',
                'Cleartext-Password'
            )
            ->update([
                'value' => $validated['password'],
            ]);

        $service->refresh();

        \Log::info('BILLING MEMBER UPDATE SUCCESS', [
            'service_id' => $service->id,
            'username' => $service->username,
            'package_name' => $service->package_name,
            'service_package_id' => $service->service_package_id,
            'main_nas_id' => $service->nas_id,
            'radius_nas_id' => $newRadiusNasId,
            'nas_ip' => $service->nas_ip,
        ]);

        return redirect()
            ->route(
                'billing.member.show',
                $service->id
            )
            ->with(
                'success',
                'Member berhasil diperbarui. Package aktif: '
                . $service->package_name
            );
    }

    private static function makeSessionKey(
        ?string $username,
        ?string $nasIp
    ): string {
        return strtolower(
            trim((string) $username)
        )
        . '|'
        . trim((string) $nasIp);
    }

    private function resolveRadiusNasId(
        CustomerService $service
    ): ?int {
        /*
         * Penting:
         * CustomerService::nas_id mengarah ke tabel nas database utama.
         * Jangan gunakan nilai itu untuk mencari radius.nas berdasarkan id.
         *
         * Mapping ke Radius dilakukan berdasarkan tenant + IP:
         * customer_services.nas_ip <-> radius.nas.nasname
         */
        if (empty($service->nas_ip)) {
            return null;
        }

        $radiusNas = DB::connection('radius')
            ->table('nas')
            ->where(
                'account_id',
                $service->account_id
            )
            ->where(
                'nasname',
                $service->nas_ip
            )
            ->first();

        return $radiusNas
            ? (int) $radiusNas->id
            : null;
    }

    /**
     * Mencari service sesuai tenant user login.
     */
    private function findServiceForCurrentUser(
        $id
    ): CustomerService {
        $query = CustomerService::with(
            'customer'
        )
            ->whereHas(
                'customer'
            );

        $this->applyTenantScope(
            $query
        );

        $service = $query->findOrFail(
            $id
        );

        /*
         * Proteksi tambahan jika account_id customer
         * dan customer_service tidak konsisten.
         */
        $this->ensureCustomerBelongsToCurrentTenant(
            $service->customer
        );

        return $service;
    }

    /**
     * Mencari customer sesuai tenant user login.
     */
    private function findCustomerForCurrentUser(
        $id
    ): Customer {
        $query = Customer::query();

        $this->applyTenantScope(
            $query
        );

        return $query->findOrFail(
            $id
        );
    }

    /**
     * Menambahkan filter account_id pada query.
     *
     * SUPER_ADMIN:
     * tidak difilter dan dapat melihat semua tenant.
     *
     * User tenant:
     * hanya dapat melihat account_id miliknya.
     */
    private function applyTenantScope(
        Builder $query
    ): Builder {
        $loginUser = auth()->user();

        if ($loginUser->role === 'SUPER_ADMIN') {
            return $query;
        }

        if (is_null($loginUser->account_id)) {
            abort(
                403,
                'User is not connected to an account'
            );
        }

        return $query->where(
            $query->getModel()->getTable()
                . '.account_id',
            $loginUser->account_id
        );
    }

    /**
     * Memastikan customer berada pada tenant yang benar.
     */
    private function ensureCustomerBelongsToCurrentTenant(
        Customer $customer
    ): void {
        $loginUser = auth()->user();

        if ($loginUser->role === 'SUPER_ADMIN') {
            return;
        }

        if (
            (int) $customer->account_id
            !==
            (int) $loginUser->account_id
        ) {
            abort(404);
        }
    }
}