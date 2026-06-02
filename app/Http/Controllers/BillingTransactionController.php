<?php

namespace App\Http\Controllers;

use App\Models\Transaction;

class BillingTransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(
            'invoice',
            'customer'
        )
        ->orderByDesc('id')
        ->get();

        return view(
            'billing.transaction.index',
            compact(
                'transactions'
            )
        );
    }
}