<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVpnConnectionRequest;
use App\Http\Requests\UpdateVpnConnectionRequest;
use App\Models\Account;
use App\Models\VpnConnection;
use App\Models\VpnIpAddress;
use App\Models\VpnIpPool;
use App\Models\VpnServer;
use App\Services\Vpn\MikrotikSshProvisioner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class VpnConnectionController extends Controller
{
    /**
     * Menampilkan daftar koneksi VPN.
     */
    public function index(): View
    {
        $user = auth()->user();

        $isSuperAdmin =
            $user->hasRole('SUPER_ADMIN')
            || $user->role === 'SUPER_ADMIN';

        /*
        |--------------------------------------------------------------------------
        | Query dasar koneksi VPN
        |--------------------------------------------------------------------------
        */
        $baseQuery = VpnConnection::query();

        if (!$isSuperAdmin) {
            $baseQuery->where(
                'account_id',
                $user->account_id
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Statistik
        |--------------------------------------------------------------------------
        */
        $totalConnections = (clone $baseQuery)
            ->count();

        $draftConnections = (clone $baseQuery)
            ->where('provisioning_status', 'PENDING')
            ->count();

        $provisionedConnections = (clone $baseQuery)
            ->whereIn(
                'provisioning_status',
                [
                    'PROVISIONED',
                    'SUCCESS',
                ]
            )
            ->count();

        $connectedConnections = (clone $baseQuery)
            ->where('connection_status', 'CONNECTED')
            ->count();

        /*
        |--------------------------------------------------------------------------
        | Daftar koneksi
        |--------------------------------------------------------------------------
        */
        $vpnConnections = (clone $baseQuery)
            ->with([
                'vpnServer',
                'account',
                'nas',
            ])
            ->latest('id')
            ->paginate(20);

        /*
        |--------------------------------------------------------------------------
        | Daftar tenant khusus SUPER_ADMIN
        |--------------------------------------------------------------------------
        */
        $accounts = collect();

        if ($isSuperAdmin) {
            $accounts = Account::query()
                ->orderBy('name')
                ->get([
                    'id',
                    'name',
                ]);
        }

        return view(
            'settings.vpn-connections.index',
            compact(
                'vpnConnections',
                'accounts',
                'totalConnections',
                'draftConnections',
                'provisionedConnections',
                'connectedConnections'
            )
        );
    }

    /**
     * Membuat koneksi VPN, mengalokasikan IP,
     * lalu provisioning otomatis ke MikroTik.
     */
    public function store(
        StoreVpnConnectionRequest $request,
        MikrotikSshProvisioner $provisioner
    ): RedirectResponse {
        $user = $request->user();

        $isSuperAdmin =
            $user->hasRole('SUPER_ADMIN')
            || $user->role === 'SUPER_ADMIN';

        $accountId = $isSuperAdmin
            ? (int) $request->input('account_id')
            : (int) $user->account_id;

        if (!$accountId) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Tenant/account tidak ditemukan.'
                );
        }

        $vpnConnection = null;

        try {
            DB::transaction(function () use (
                $request,
                $accountId,
                &$vpnConnection
            ): void {
                /*
                |--------------------------------------------------------------------------
                | Ambil VPN server aktif
                |--------------------------------------------------------------------------
                */
                $vpnServer = VpnServer::query()
                    ->where('status', 'ACTIVE')
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->first();

                if (!$vpnServer) {
                    throw new RuntimeException(
                        'VPN Server ACTIVE belum tersedia.'
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | Ambil IP pool aktif
                |--------------------------------------------------------------------------
                */
                $vpnIpPool = VpnIpPool::query()
                    ->where(
                        'vpn_server_id',
                        $vpnServer->id
                    )
                    ->where('status', 'ACTIVE')
                    ->where(
                        'available_addresses',
                        '>',
                        0
                    )
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->first();

                if (!$vpnIpPool) {
                    throw new RuntimeException(
                        'IP Pool ACTIVE tidak tersedia atau sudah habis.'
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | Ambil satu IP AVAILABLE
                |--------------------------------------------------------------------------
                */
                $vpnIpAddress = VpnIpAddress::query()
                    ->where(
                        'vpn_ip_pool_id',
                        $vpnIpPool->id
                    )
                    ->where('status', 'AVAILABLE')
                    ->orderByRaw(
                        'ip_address::inet ASC'
                    )
                    ->lockForUpdate()
                    ->first();

                if (!$vpnIpAddress) {
                    throw new RuntimeException(
                        'Tidak ada alamat IP VPN yang tersedia.'
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | Buat koneksi VPN
                |--------------------------------------------------------------------------
                */
                $vpnConnection =
                    VpnConnection::query()->create([
                        'account_id' => $accountId,
                        'nas_id' => null,

                        'vpn_server_id' =>
                            $vpnServer->id,

                        'connection_name' =>
                            $request
                                ->string('connection_name')
                                ->toString(),

                        'username' =>
                            $request
                                ->string('username')
                                ->toString(),

                        'password' =>
                            $request
                                ->string('password')
                                ->toString(),

                        'vpn_type' =>
                            $vpnServer->default_protocol,

                        'server_address' =>
                            $vpnServer->host,

                        'local_ip' =>
                            $vpnIpPool->local_ip,

                        'remote_ip' =>
                            (string) $vpnIpAddress
                                ->ip_address,

                        'profile_name' =>
                            $vpnServer->profile_name,

                        'provisioning_status' =>
                            'PENDING',

                        'connection_status' =>
                            'UNKNOWN',

                        'chr_reference' => null,
                        'provision_error' => null,
                    ]);

                /*
                |--------------------------------------------------------------------------
                | Tandai IP sebagai ASSIGNED
                |--------------------------------------------------------------------------
                */
                $vpnIpAddress->update([
                    'status' => 'ASSIGNED',

                    'vpn_connection_id' =>
                        $vpnConnection->id,

                    'reserved_at' => now(),
                    'assigned_at' => now(),
                    'released_at' => null,
                ]);

                /*
                |--------------------------------------------------------------------------
                | Update counter IP pool
                |--------------------------------------------------------------------------
                */
                $vpnIpPool->update([
                    'available_addresses' => max(
                        0,
                        $vpnIpPool
                            ->available_addresses - 1
                    ),

                    'assigned_addresses' =>
                        $vpnIpPool
                            ->assigned_addresses + 1,
                ]);
            });

            if (!$vpnConnection) {
                throw new RuntimeException(
                    'Data koneksi VPN gagal dibuat.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | Provisioning ke MikroTik melalui SSH
            |--------------------------------------------------------------------------
            */
            try {
                $vpnConnection->load('vpnServer');

                if (!$vpnConnection->vpnServer) {
                    throw new RuntimeException(
                        'VPN Server koneksi tidak ditemukan.'
                    );
                }

                $provisioner->provision(
                    $vpnConnection->vpnServer,
                    $vpnConnection
                );

                $vpnConnection->update([
                    'provisioning_status' =>
                        'PROVISIONED',

                    'connection_status' =>
                        'DISCONNECTED',

                    'provision_error' => null,
                ]);
            } catch (Throwable $provisionException) {
                $vpnConnection->update([
                    'provisioning_status' =>
                        'FAILED',

                    'connection_status' =>
                        'UNKNOWN',

                    'provision_error' =>
                        mb_substr(
                            $provisionException
                                ->getMessage(),
                            0,
                            2000
                        ),
                ]);

                report($provisionException);

                return redirect()
                    ->route(
                        'platform.vpn-connections.index'
                    )
                    ->with(
                        'warning',
                        'VPN dan alokasi IP berhasil dibuat, '
                        . 'tetapi provisioning MikroTik gagal: '
                        . $provisionException->getMessage()
                    );
            }

            return redirect()
                ->route(
                    'platform.vpn-connections.index'
                )
                ->with(
                    'success',
                    'VPN berhasil dibuat, IP dialokasikan, '
                    . 'dan akun berhasil diprovision ke MikroTik.'
                );
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with(
                    'error',
                    $exception->getMessage()
                );
        }
    }

    /**
     * Memperbarui nama koneksi, username,
     * dan password VPN.
     */
    public function update(
        UpdateVpnConnectionRequest $request,
        VpnConnection $vpnConnection,
        MikrotikSshProvisioner $provisioner
    ): RedirectResponse {
        $this->authorizeConnectionOwner(
            $vpnConnection
        );

        if (
            $vpnConnection->connection_status
            === 'CONNECTED'
        ) {
            return back()->with(
                'error',
                'VPN yang masih CONNECTED tidak dapat diperbarui.'
            );
        }

        $data = $request->validated();

        $oldUsername = $vpnConnection->username;
        $oldPassword = $vpnConnection->password;

        try {
            $vpnConnection->load('vpnServer');

            if (!$vpnConnection->vpnServer) {
                throw new RuntimeException(
                    'VPN Server tidak ditemukan.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | Hapus secret lama dari MikroTik
            |--------------------------------------------------------------------------
            */
            if (
                in_array(
                    $vpnConnection
                        ->provisioning_status,
                    [
                        'PROVISIONED',
                        'SUCCESS',
                    ],
                    true
                )
            ) {
                $provisioner->remove(
                    $vpnConnection->vpnServer,
                    $vpnConnection
                );
            }

            /*
            |--------------------------------------------------------------------------
            | Update database
            |--------------------------------------------------------------------------
            */
            $vpnConnection->connection_name =
                $data['connection_name'];

            $vpnConnection->username =
                $data['username'];

            if (!empty($data['password'])) {
                $vpnConnection->password =
                    $data['password'];
            }

            $vpnConnection->provisioning_status =
                'PENDING';

            $vpnConnection->provision_error = null;

            $vpnConnection->save();

            /*
            |--------------------------------------------------------------------------
            | Provision ulang secret baru
            |--------------------------------------------------------------------------
            */
            $provisioner->provision(
                $vpnConnection->vpnServer,
                $vpnConnection
            );

            $vpnConnection->update([
                'provisioning_status' =>
                    'PROVISIONED',

                'connection_status' =>
                    'DISCONNECTED',

                'provision_error' => null,
            ]);

            return redirect()
                ->route(
                    'platform.vpn-connections.index'
                )
                ->with(
                    'success',
                    'Koneksi VPN berhasil diperbarui '
                    . 'dan diprovision ulang ke MikroTik.'
                );
        } catch (Throwable $exception) {
            /*
            |--------------------------------------------------------------------------
            | Tandai gagal agar mudah ditindaklanjuti
            |--------------------------------------------------------------------------
            */
            $vpnConnection->update([
                'provisioning_status' => 'FAILED',

                'provision_error' =>
                    mb_substr(
                        $exception->getMessage(),
                        0,
                        2000
                    ),
            ]);

            report($exception);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Gagal memperbarui VPN: '
                    . $exception->getMessage()
                    . ' Username sebelumnya: '
                    . $oldUsername
                    . '.'
                );
        }
    }

    /**
     * Menghapus koneksi VPN, PPP Secret,
     * dan melepaskan alamat IP.
     */
    public function destroy(
        VpnConnection $vpnConnection,
        MikrotikSshProvisioner $provisioner
    ): RedirectResponse {
        $this->authorizeConnectionOwner(
            $vpnConnection
        );

        if (
            $vpnConnection->connection_status
            === 'CONNECTED'
        ) {
            return back()->with(
                'error',
                'Koneksi VPN yang masih CONNECTED '
                . 'tidak dapat dihapus.'
            );
        }

        try {
            $vpnConnection->load('vpnServer');

            /*
            |--------------------------------------------------------------------------
            | Hapus PPP Secret MikroTik
            |--------------------------------------------------------------------------
            */
            if (
                $vpnConnection->vpnServer
                && in_array(
                    $vpnConnection
                        ->provisioning_status,
                    [
                        'PROVISIONED',
                        'SUCCESS',
                    ],
                    true
                )
            ) {
                $provisioner->remove(
                    $vpnConnection->vpnServer,
                    $vpnConnection
                );
            }

            /*
            |--------------------------------------------------------------------------
            | Release IP dan hapus koneksi
            |--------------------------------------------------------------------------
            */
            DB::transaction(function () use (
                $vpnConnection
            ): void {
                $vpnIpAddress =
                    VpnIpAddress::query()
                        ->where(
                            'vpn_connection_id',
                            $vpnConnection->id
                        )
                        ->lockForUpdate()
                        ->first();

                if ($vpnIpAddress) {
                    $vpnIpPool =
                        VpnIpPool::query()
                            ->where(
                                'id',
                                $vpnIpAddress
                                    ->vpn_ip_pool_id
                            )
                            ->lockForUpdate()
                            ->first();

                    $vpnIpAddress->update([
                        'status' => 'AVAILABLE',
                        'vpn_connection_id' => null,
                        'reserved_at' => null,
                        'assigned_at' => null,
                        'released_at' => now(),
                    ]);

                    if ($vpnIpPool) {
                        $vpnIpPool->update([
                            'available_addresses' =>
                                min(
                                    $vpnIpPool
                                        ->total_addresses,
                                    $vpnIpPool
                                        ->available_addresses
                                        + 1
                                ),

                            'assigned_addresses' =>
                                max(
                                    0,
                                    $vpnIpPool
                                        ->assigned_addresses
                                        - 1
                                ),
                        ]);
                    }
                }

                $vpnConnection->delete();
            });

            return redirect()
                ->route(
                    'platform.vpn-connections.index'
                )
                ->with(
                    'success',
                    'Koneksi VPN berhasil dihapus '
                    . 'dan alamat IP telah dilepaskan.'
                );
        } catch (Throwable $exception) {
            report($exception);

            return back()->with(
                'error',
                'Gagal menghapus koneksi VPN: '
                . $exception->getMessage()
            );
        }
    }

    /**
     * Memastikan SUPER_ADMIN atau tenant pemilik
     * yang dapat mengelola koneksi.
     */
    private function authorizeConnectionOwner(
        VpnConnection $vpnConnection
    ): void {
        $user = auth()->user();

        $isSuperAdmin =
            $user
            && (
                $user->hasRole('SUPER_ADMIN')
                || $user->role === 'SUPER_ADMIN'
            );

        $isTenantAdmin =
            $user
            && (
                $user->hasRole('ADMIN')
                || $user->role === 'ADMIN'
            );

        $isOwner =
            $user
            && $user->account_id
            && (int) $user->account_id
                === (int) $vpnConnection->account_id;

        abort_unless(
            $isSuperAdmin
            || ($isTenantAdmin && $isOwner),
            403,
            'Anda tidak memiliki izin untuk mengelola koneksi VPN ini.'
        );
    }
}