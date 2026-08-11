<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Nas;
use App\Models\ServicePackage;

class CustomerWizardController extends Controller
{
    public function create()
    {
        $loginUser = auth()->user();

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

        /*
        |--------------------------------------------------------------------------
        | SUPER ADMIN
        |--------------------------------------------------------------------------
        */

        if ($loginUser->role === 'SUPER_ADMIN') {
            $accounts = Account::query()
                ->whereRaw(
                    'UPPER(status) = ?',
                    ['ACTIVE']
                )
                ->orderBy('name')
                ->get();

                 dd([
        'role' => $loginUser->role,
        'account_id' => $loginUser->account_id,
        'accounts_count' => $accounts->count(),
        'accounts' => $accounts->toArray(),
    ]);

            $accountIds =
                $accounts
                    ->pluck('id')
                    ->filter()
                    ->values();

            $packages =
                $accountIds->isEmpty()
                    ? collect()
                    : ServicePackage::query()
                        ->whereIn(
                            'account_id',
                            $accountIds
                        )
                        ->orderBy('account_id')
                        ->orderBy('name')
                        ->get();

            $nas =
                $accountIds->isEmpty()
                    ? collect()
                    : Nas::query()
                        ->whereIn(
                            'account_id',
                            $accountIds
                        )
                        ->orderBy('account_id')
                        ->orderBy('name')
                        ->get();

            return view(
                'customers.create',
                compact(
                    'accounts',
                    'packages',
                    'nas'
                )
            );
        }

        /*
        |--------------------------------------------------------------------------
        | TENANT USER
        |--------------------------------------------------------------------------
        */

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

        return view(
            'customers.create',
            compact(
                'accounts',
                'packages',
                'nas'
            )
        );
    }
}