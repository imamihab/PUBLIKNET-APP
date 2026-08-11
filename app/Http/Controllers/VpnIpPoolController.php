<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVpnIpPoolRequest;
use App\Http\Requests\UpdateVpnIpPoolRequest;
use App\Models\VpnIpAddress;
use App\Models\VpnIpPool;
use App\Models\VpnServer;
use App\Services\Vpn\VpnIpPoolGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use InvalidArgumentException;
use Throwable;

class VpnIpPoolController extends Controller
{
    public function __construct(
        private readonly VpnIpPoolGenerator $generator
    ) {
    }

    public function index(): View
    {
        $this->ensureSuperAdmin();

        $vpnIpPools = VpnIpPool::query()
            ->with([
                'vpnServer:id,name,code,host,status',
            ])
            ->withCount([
                'ipAddresses',
                'ipAddresses as available_count' => function ($query) {
                    $query->where('status', 'AVAILABLE');
                },
                'ipAddresses as reserved_count' => function ($query) {
                    $query->where('status', 'RESERVED');
                },
                'ipAddresses as assigned_count' => function ($query) {
                    $query->where('status', 'ASSIGNED');
                },
            ])
            ->latest('id')
            ->get();

        $vpnServers = VpnServer::query()
            ->whereIn('status', [
                'ACTIVE',
                'DRAFT',
            ])
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'code',
                'host',
                'status',
            ]);

        return view(
            'settings.vpn-ip-pools.index',
            compact(
                'vpnIpPools',
                'vpnServers'
            )
        );
    }

    public function store(
        StoreVpnIpPoolRequest $request
    ): RedirectResponse {
        $this->ensureSuperAdmin();

        try {
            $generated = $this->generator->generate(
                $request->string('network_cidr')->toString(),
                $request->string('local_ip')->toString(),
                $request->filled('allocation_start')
                    ? $request->string('allocation_start')->toString()
                    : null,
                $request->filled('allocation_end')
                    ? $request->string('allocation_end')->toString()
                    : null
            );

            DB::transaction(function () use (
                $request,
                $generated
            ): void {
                $pool = VpnIpPool::query()->create([
                    'vpn_server_id' =>
                        $request->integer('vpn_server_id'),

                    'name' =>
                        $request->string('name')->toString(),

                    'network_cidr' =>
                        $generated['network_cidr'],

                    'local_ip' =>
                        $generated['local_ip'],

                    'allocation_start' =>
                        $generated['allocation_start'],

                    'allocation_end' =>
                        $generated['allocation_end'],

                    'dns_primary' =>
                        $request->input('dns_primary'),

                    'dns_secondary' =>
                        $request->input('dns_secondary'),

                    'status' =>
                        $request->string('status')->toString(),

                    'total_addresses' =>
                        $generated['total_addresses'],

                    'available_addresses' =>
                        $generated['total_addresses'],

                    'assigned_addresses' => 0,

                    'description' =>
                        $request->input('description'),
                ]);

                $now = now();
                $rows = [];

                foreach ($generated['addresses'] as $ipAddress) {
                    $rows[] = [
                        'vpn_server_id' =>
                            $pool->vpn_server_id,

                        'vpn_ip_pool_id' =>
                            $pool->id,

                        'ip_address' =>
                            $ipAddress,

                        'status' =>
                            'AVAILABLE',

                        'vpn_connection_id' =>
                            null,

                        'reserved_at' =>
                            null,

                        'assigned_at' =>
                            null,

                        'released_at' =>
                            null,

                        'created_at' =>
                            $now,

                        'updated_at' =>
                            $now,
                    ];
                }

                foreach (array_chunk($rows, 500) as $chunk) {
                    VpnIpAddress::query()->insert($chunk);
                }
            });

            return redirect()
                ->route('platform.vpn-ip-pools.index')
                ->with(
                    'success',
                    'IP Pool berhasil dibuat dan daftar IP telah digenerate.'
                );
        } catch (InvalidArgumentException $exception) {
            return back()
                ->withInput()
                ->withErrors([
                    'network_cidr' => $exception->getMessage(),
                ]);
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'IP Pool gagal dibuat. Periksa konfigurasi dan log aplikasi.'
                );
        }
    }

    public function update(
        UpdateVpnIpPoolRequest $request,
        VpnIpPool $vpnIpPool
    ): RedirectResponse {
        $this->ensureSuperAdmin();

        try {
            $generated = $this->generator->generate(
                $request->string('network_cidr')->toString(),
                $request->string('local_ip')->toString(),
                $request->filled('allocation_start')
                    ? $request->string('allocation_start')->toString()
                    : null,
                $request->filled('allocation_end')
                    ? $request->string('allocation_end')->toString()
                    : null
            );

            DB::transaction(function () use (
                $request,
                $vpnIpPool,
                $generated
            ): void {
                $networkChanged =
                    (int) $vpnIpPool->vpn_server_id
                        !== $request->integer('vpn_server_id')
                    || $vpnIpPool->network_cidr
                        !== $generated['network_cidr']
                    || (string) $vpnIpPool->local_ip
                        !== $generated['local_ip']
                    || (string) $vpnIpPool->allocation_start
                        !== $generated['allocation_start']
                    || (string) $vpnIpPool->allocation_end
                        !== $generated['allocation_end'];

                if ($networkChanged) {
                    $vpnIpPool->ipAddresses()->delete();

                    $now = now();
                    $rows = [];

                    foreach ($generated['addresses'] as $ipAddress) {
                        $rows[] = [
                            'vpn_server_id' =>
                                $request->integer('vpn_server_id'),

                            'vpn_ip_pool_id' =>
                                $vpnIpPool->id,

                            'ip_address' =>
                                $ipAddress,

                            'status' =>
                                'AVAILABLE',

                            'vpn_connection_id' =>
                                null,

                            'reserved_at' =>
                                null,

                            'assigned_at' =>
                                null,

                            'released_at' =>
                                null,

                            'created_at' =>
                                $now,

                            'updated_at' =>
                                $now,
                        ];
                    }

                    foreach (array_chunk($rows, 500) as $chunk) {
                        VpnIpAddress::query()->insert($chunk);
                    }
                }

                $availableCount = $networkChanged
                    ? $generated['total_addresses']
                    : $vpnIpPool->ipAddresses()
                        ->where('status', 'AVAILABLE')
                        ->count();

                $assignedCount = $networkChanged
                    ? 0
                    : $vpnIpPool->ipAddresses()
                        ->where('status', 'ASSIGNED')
                        ->count();

                $vpnIpPool->update([
                    'vpn_server_id' =>
                        $request->integer('vpn_server_id'),

                    'name' =>
                        $request->string('name')->toString(),

                    'network_cidr' =>
                        $generated['network_cidr'],

                    'local_ip' =>
                        $generated['local_ip'],

                    'allocation_start' =>
                        $generated['allocation_start'],

                    'allocation_end' =>
                        $generated['allocation_end'],

                    'dns_primary' =>
                        $request->input('dns_primary'),

                    'dns_secondary' =>
                        $request->input('dns_secondary'),

                    'status' =>
                        $request->string('status')->toString(),

                    'total_addresses' =>
                        $generated['total_addresses'],

                    'available_addresses' =>
                        $availableCount,

                    'assigned_addresses' =>
                        $assignedCount,

                    'description' =>
                        $request->input('description'),
                ]);
            });

            return redirect()
                ->route('platform.vpn-ip-pools.index')
                ->with(
                    'success',
                    'IP Pool berhasil diperbarui.'
                );
        } catch (InvalidArgumentException $exception) {
            return back()
                ->withInput()
                ->withErrors([
                    'network_cidr' => $exception->getMessage(),
                ]);
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'IP Pool gagal diperbarui.'
                );
        }
    }

    public function destroy(
        VpnIpPool $vpnIpPool
    ): RedirectResponse {
        $this->ensureSuperAdmin();

        $hasAllocatedAddresses = $vpnIpPool
            ->ipAddresses()
            ->whereIn('status', [
                'RESERVED',
                'ASSIGNED',
            ])
            ->exists();

        if ($hasAllocatedAddresses) {
            return back()->with(
                'error',
                'IP Pool tidak dapat dihapus karena masih memiliki IP yang dialokasikan.'
            );
        }

        DB::transaction(function () use ($vpnIpPool): void {
            $vpnIpPool->ipAddresses()->delete();
            $vpnIpPool->delete();
        });

        return redirect()
            ->route('platform.vpn-ip-pools.index')
            ->with(
                'success',
                'IP Pool berhasil dihapus.'
            );
    }

    private function ensureSuperAdmin(): void
    {
        $loginUser = auth()->user();

        abort_unless(
            $loginUser
            && $loginUser->role === 'SUPER_ADMIN',
            403,
            'Only SUPER_ADMIN can manage VPN IP pools.'
        );
    }
}