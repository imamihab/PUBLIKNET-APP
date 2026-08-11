<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVpnServerRequest;
use App\Http\Requests\UpdateVpnServerRequest;
use App\Models\VpnServer;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class VpnServerController extends Controller
{
    public function index(): View
    {
        $this->ensureSuperAdmin();

        $vpnServers =
            VpnServer::query()
                ->withCount([
                    'connections',
                    'ipAddresses',
                ])
                ->orderBy('name')
                ->get();

        $totalServers =
            $vpnServers->count();

        $activeServers =
            $vpnServers
                ->where('status', 'ACTIVE')
                ->count();

        $draftServers =
            $vpnServers
                ->where('status', 'DRAFT')
                ->count();

        $disabledServers =
            $vpnServers
                ->where('status', 'DISABLED')
                ->count();

        return view(
            'settings.vpn-servers.index',
            compact(
                'vpnServers',
                'totalServers',
                'activeServers',
                'draftServers',
                'disabledServers'
            )
        );
    }

    public function store(
        StoreVpnServerRequest $request
    ): RedirectResponse {
        $this->ensureSuperAdmin();

        $data =
            $request->validated();

        $data['api_ssl'] =
            $request->boolean('api_ssl');

        VpnServer::query()->create(
            $data
        );

        return redirect()
            ->route(
                'platform.vpn-servers.index'
            )
            ->with(
                'success',
                'VPN server berhasil dibuat.'
            );
    }

    public function update(
        UpdateVpnServerRequest $request,
        VpnServer $vpnServer
    ): RedirectResponse {
        $this->ensureSuperAdmin();

        $data =
            $request->validated();

        $data['api_ssl'] =
            $request->boolean('api_ssl');

        if (
            empty(
                $data['api_password']
            )
        ) {
            unset(
                $data['api_password']
            );
        }

        $vpnServer->update(
            $data
        );

        return redirect()
            ->route(
                'platform.vpn-servers.index'
            )
            ->with(
                'success',
                'VPN server berhasil diperbarui.'
            );
    }

    public function destroy(
        VpnServer $vpnServer
    ): RedirectResponse {
        $this->ensureSuperAdmin();

        if (
            $vpnServer
                ->connections()
                ->exists()
        ) {
            return back()->with(
                'error',
                'VPN server tidak dapat dihapus karena masih mempunyai koneksi VPN.'
            );
        }

        $vpnServer->delete();

        return redirect()
            ->route(
                'platform.vpn-servers.index'
            )
            ->with(
                'success',
                'VPN server berhasil dihapus.'
            );
    }

    private function ensureSuperAdmin(): void
    {
        $loginUser =
            auth()->user();

        abort_unless(
            $loginUser
            && $loginUser->role === 'SUPER_ADMIN',
            403,
            'Only SUPER_ADMIN can manage VPN servers.'
        );
    }
}