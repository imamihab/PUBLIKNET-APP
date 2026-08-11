<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Database\Eloquent\Builder;

class BillingTransactionController extends Controller
{
    /**
     * Menampilkan transaksi sesuai tenant user login.
     */
    public function index()
    {
        $query = Transaction::with([
            'invoice',
            'customer',
        ]);

        $this->applyTenantFilter($query);

        $transactions = $query
            ->orderByDesc('id')
            ->get();

        return view(
            'billing.transaction.index',
            compact('transactions')
        );
    }

    /**
     * Filter query berdasarkan account_id.
     *
     * SUPER_ADMIN:
     * melihat seluruh transaksi semua tenant.
     *
     * ADMIN tenant:
     * hanya melihat transaksi tenant sendiri.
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