<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Customer;
use App\Models\CustomerService;
use App\Models\Nas;
use App\Models\ServicePackage;
use App\Services\SuspendService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function index()
    {
        $loginUser = auth()->user();

        $this->ensureUserHasTenant($loginUser);

        $serviceQuery = CustomerService::query()
            ->with([
                'customer',
                'session',
            ]);

        $this->applyTenantFilter($serviceQuery);

        $services = $serviceQuery
            ->latest()
            ->limit(20)
            ->get();

        $totalUsersQuery = CustomerService::query();

        $this->applyTenantFilter($totalUsersQuery);

        $totalUsers = $totalUsersQuery->count();

        $activeUsersQuery = CustomerService::query()
            ->where('status', 'ACTIVE');

        $this->applyTenantFilter($activeUsersQuery);

        $activeUsers = $activeUsersQuery->count();

        $suspendedUsersQuery = CustomerService::query()
            ->where('status', 'INACTIVE');

        $this->applyTenantFilter($suspendedUsersQuery);

        $suspendedUsers = $suspendedUsersQuery->count();

        [
            'accounts' => $accounts,
            'packages' => $packages,
            'nas' => $nas,
        ] = $this->getProvisioningFormData();

        return view(
            'dashboard.index',
            compact(
                'services',
                'totalUsers',
                'activeUsers',
                'suspendedUsers',
                'accounts',
                'packages',
                'nas'
            )
        );
    }

    public function users()
    {
        $loginUser = auth()->user();

        $this->ensureUserHasTenant($loginUser);

        $serviceQuery = CustomerService::query()
            ->with([
                'customer',
                'nas',
            ]);

        $this->applyTenantFilter($serviceQuery);

        $services = $serviceQuery
            ->latest()
            ->get();

        $radiusSessions = DB::connection('radius')
            ->table('radacct')
            ->whereNull('acctstoptime')
            ->whereNotNull('username')
            ->whereNotNull('nasipaddress')
            ->select([
                'radacctid',
                'username',
                'nasipaddress',
                'framedipaddress',
                'acctsessiontime',
                'acctinputoctets',
                'acctoutputoctets',
                'acctstarttime',
                'acctupdatetime',
                'acctstoptime',
            ])
            ->orderByDesc('radacctid')
            ->get()
            ->unique(function ($session) {
                return $this->makeRadiusSessionKey(
                    $session->username,
                    $session->nasipaddress
                );
            })
            ->keyBy(function ($session) {
                return $this->makeRadiusSessionKey(
                    $session->username,
                    $session->nasipaddress
                );
            });

        $totalUsers = $services->count();

        $suspendedUsers = $services
            ->filter(function ($service) {
                return in_array(
                    strtoupper((string) $service->status),
                    [
                        'INACTIVE',
                        'SUSPENDED',
                    ],
                    true
                );
            })
            ->count();

        $onlineUsers = $services
            ->filter(function ($service) use ($radiusSessions) {
                if (
                    in_array(
                        strtoupper((string) $service->status),
                        [
                            'INACTIVE',
                            'SUSPENDED',
                            'TERMINATED',
                        ],
                        true
                    )
                ) {
                    return false;
                }

                $sessionKey = $this->makeRadiusSessionKey(
                    $service->username,
                    $service->nas_ip
                );

                return $radiusSessions->has($sessionKey);
            })
            ->count();

        $offlineUsers = max(
            0,
            $totalUsers
            - $onlineUsers
            - $suspendedUsers
        );

        $profileOptions = $services
            ->pluck('package_name')
            ->filter()
            ->map(function ($profile) {
                return trim((string) $profile);
            })
            ->filter()
            ->unique()
            ->sort()
            ->values();

        [
            'accounts' => $accounts,
            'packages' => $packages,
            'nas' => $nas,
        ] = $this->getProvisioningFormData();

        return view(
            'users.index',
            compact(
                'services',
                'totalUsers',
                'onlineUsers',
                'offlineUsers',
                'suspendedUsers',
                'profileOptions',
                'accounts',
                'packages',
                'nas',
                'radiusSessions'
            )
        );
    }

    public function show($id)
    {
        $service = $this->findServiceForCurrentUser(
            $id,
            [
                'customer',
            ]
        );

        return view(
            'customers.show',
            compact('service')
        );
    }

    public function suspend($id)
    {
        $service = $this->findServiceForCurrentUser(
            $id,
            [
                'nas',
                'customer',
            ]
        );

        $service->update([
            'status' => 'INACTIVE',
        ]);

        $this->radiusUserQuery(
            'radreply',
            $service
        )
            ->where(
                'attribute',
                'Mikrotik-Group'
            )
            ->update([
                'value' => 'SUSPEND',
            ]);

        try {
            if (
                $service->nas
                && $service->nas_ip
                && $service->nas->radius_secret
            ) {
                $nasAddress = escapeshellarg(
                    $service->nas_ip . ':3799'
                );

                $radiusSecret = escapeshellarg(
                    $service->nas->radius_secret
                );

                $escapedUsername = addcslashes(
                    $service->username,
                    "\\\""
                );

                $command =
                    "echo \"User-Name = {$escapedUsername}\" "
                    . '| /usr/bin/radclient -x '
                    . "{$nasAddress} "
                    . 'disconnect '
                    . "{$radiusSecret} 2>&1";

                Log::info(
                    'Radius disconnect command executed',
                    [
                        'service_id' => $service->id,
                        'username' => $service->username,
                        'nas_ip' => $service->nas_ip,
                    ]
                );

                $output = shell_exec($command);

                Log::info(
                    'Radius disconnect output',
                    [
                        'service_id' => $service->id,
                        'output' => $output,
                    ]
                );
            }
        } catch (\Throwable $exception) {
            Log::error(
                'Disconnect Error: '
                . $exception->getMessage()
            );
        }

        SuspendService::suspend($service);

        return back()->with(
            'success',
            'Customer suspended successfully'
        );
    }

    public function unsuspend($id)
    {
        $service = $this->findServiceForCurrentUser(
            $id,
            [
                'nas',
                'customer',
            ]
        );

        $service->update([
            'status' => 'ACTIVE',
        ]);

        $this->radiusUserQuery(
            'radreply',
            $service
        )
            ->where(
                'attribute',
                'Mikrotik-Group'
            )
            ->update([
                'value' => $service->package_name,
            ]);

        try {
            if (
                $service->nas
                && $service->nas_ip
                && $service->nas->radius_secret
            ) {
                $nasAddress = escapeshellarg(
                    $service->nas_ip . ':3799'
                );

                $radiusSecret = escapeshellarg(
                    $service->nas->radius_secret
                );

                $escapedUsername = addcslashes(
                    $service->username,
                    "\\\""
                );

                $command =
                    "echo \"User-Name = {$escapedUsername}\" "
                    . '| /usr/bin/radclient -x '
                    . "{$nasAddress} "
                    . 'disconnect '
                    . "{$radiusSecret} 2>&1";

                $output = shell_exec($command);

                Log::info(
                    'Radius reconnect output',
                    [
                        'service_id' => $service->id,
                        'output' => $output,
                    ]
                );
            }
        } catch (\Throwable $exception) {
            Log::error(
                'Reconnect Error: '
                . $exception->getMessage()
            );
        }

        SuspendService::unsuspend($service);

        return back()->with(
            'success',
            'Customer activated successfully'
        );
    }

    public function destroy($id)
    {
        $selectedService =
            $this->findServiceForCurrentUser($id);

        $customerQuery = Customer::query();

        $this->applyTenantFilter($customerQuery);

        $customer = $customerQuery->findOrFail(
            $selectedService->customer_id
        );

        $serviceQuery = CustomerService::query()
            ->where(
                'customer_id',
                $customer->id
            );

        $this->applyTenantFilter($serviceQuery);

        $services = $serviceQuery->get();

        DB::transaction(function () use (
            $services,
            $customer
        ) {
            foreach ($services as $service) {
                $this->radiusUserQuery(
                    'radcheck',
                    $service
                )->delete();

                $this->radiusUserQuery(
                    'radreply',
                    $service
                )->delete();

                $this->radiusUserQuery(
                    'radusergroup',
                    $service
                )->delete();

                $service->delete();
            }

            $customer->delete();
        });

        return redirect('/dashboard')
            ->with(
                'success',
                'Customer deleted successfully'
            );
    }


    private function makeRadiusSessionKey(
        ?string $username,
        ?string $nasIp
    ): string {
        return strtolower(
            trim((string) $username)
        )
        . '|'
        . trim((string) $nasIp);
    }

    private function findRadiusNasId(
        CustomerService $service
    ): ?int {
        if (
            !$service->account_id
            || !$service->nas_ip
        ) {
            return null;
        }

        $nasId = DB::connection('radius')
            ->table('nas')
            ->where(
                'account_id',
                $service->account_id
            )
            ->where(
                'nasname',
                $service->nas_ip
            )
            ->value('id');

        return $nasId
            ? (int) $nasId
            : null;
    }

    private function radiusUserQuery(
        string $table,
        CustomerService $service
    ) {
        $query = DB::connection('radius')
            ->table($table)
            ->where(
                'account_id',
                $service->account_id
            )
            ->where(
                'username',
                $service->username
            );

        $radiusNasId = $this->findRadiusNasId($service);

        if ($radiusNasId) {
            $query->where(
                'nas_id',
                $radiusNasId
            );
        } else {
            $query->whereRaw('1 = 0');
        }

        return $query;
    }

    private function getProvisioningFormData(): array
    {
        $loginUser = auth()->user();

        $this->ensureUserHasTenant($loginUser);

        if ($loginUser->role === 'SUPER_ADMIN') {
            $accounts = Account::query()
                ->where('status', 'ACTIVE')
                ->orderBy('name')
                ->get();

            $accountIds = $accounts
                ->pluck('id')
                ->filter()
                ->values();

            if ($accountIds->isEmpty()) {
                return [
                    'accounts' => collect(),
                    'packages' => collect(),
                    'nas' => collect(),
                ];
            }

            $packages = ServicePackage::query()
                ->whereIn(
                    'account_id',
                    $accountIds->all()
                )
                ->orderBy('account_id')
                ->orderBy('name')
                ->get();

            $nas = Nas::query()
                ->whereIn(
                    'account_id',
                    $accountIds->all()
                )
                ->orderBy('account_id')
                ->orderBy('name')
                ->get();

            return compact(
                'accounts',
                'packages',
                'nas'
            );
        }

        $accounts = collect();

        $packages = ServicePackage::query()
            ->where(
                'account_id',
                $loginUser->account_id
            )
            ->orderBy('name')
            ->get();

        $nas = Nas::query()
            ->where(
                'account_id',
                $loginUser->account_id
            )
            ->orderBy('name')
            ->get();

        return compact(
            'accounts',
            'packages',
            'nas'
        );
    }

    private function applyTenantFilter(
        Builder $query
    ): Builder {
        $loginUser = auth()->user();

        $this->ensureUserHasTenant($loginUser);

        if ($loginUser->role === 'SUPER_ADMIN') {
            return $query;
        }

        return $query->where(
            $query
                ->getModel()
                ->qualifyColumn('account_id'),
            $loginUser->account_id
        );
    }

    private function findServiceForCurrentUser(
        $id,
        array $relations = []
    ): CustomerService {
        $query = CustomerService::query();

        if (!empty($relations)) {
            $query->with($relations);
        }

        $this->applyTenantFilter($query);

        return $query->findOrFail($id);
    }

    private function ensureUserHasTenant($loginUser): void
    {
        if (!$loginUser) {
            abort(
                401,
                'Unauthenticated'
            );
        }

        if (
            $loginUser->role !== 'SUPER_ADMIN'
            && is_null($loginUser->account_id)
        ) {
            abort(
                403,
                'User is not connected to an account'
            );
        }
    }
}