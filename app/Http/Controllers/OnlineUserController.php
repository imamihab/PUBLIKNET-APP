<?php

namespace App\Http\Controllers;

use App\Models\CustomerService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class OnlineUserController extends Controller
{
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | AMBIL USERNAME SERVICE SESUAI TENANT
        |--------------------------------------------------------------------------
        */

        $serviceQuery = CustomerService::where(
            'status',
            'ACTIVE'
        );

        $this->applyTenantFilter(
            $serviceQuery
        );

        $validUsers = $serviceQuery
            ->pluck('username')
            ->filter()
            ->values();

        /*
        |--------------------------------------------------------------------------
        | AMBIL SESSION RADIUS
        |--------------------------------------------------------------------------
        |
        | Database Radius tidak mempunyai account_id.
        | Karena itu session difilter berdasarkan username
        | yang berasal dari customer_services tenant login.
        |
        */

        $radiusQuery = DB::connection('radius')
            ->table('radacct')
            ->whereNull('acctstoptime')
            ->where(
                'acctupdatetime',
                '>=',
                time() - 120
            );

        /*
         * Tenant tanpa service aktif harus mendapat
         * hasil kosong, bukan seluruh session Radius.
         */
        if ($validUsers->isEmpty()) {
            $sessions = collect();
        } else {
            $sessions = $radiusQuery
                ->whereIn(
                    'username',
                    $validUsers->all()
                )
                ->select(
                    'username',
                    'framedipaddress',
                    'nasipaddress',
                    'acctsessiontime',
                    'acctinputoctets',
                    'acctoutputoctets',
                    'acctstarttime',
                    'acctupdatetime'
                )
                ->orderByDesc('acctupdatetime')
                ->get();
        }

        return view(
            'online-users.index',
            compact('sessions')
        );
    }

    /**
     * SUPER_ADMIN melihat seluruh tenant.
     * User tenant hanya melihat account_id sendiri.
     */
    private function applyTenantFilter(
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
            $query->getModel()->qualifyColumn(
                'account_id'
            ),
            $loginUser->account_id
        );
    }
}