<?php

namespace App\Http\Controllers;

use App\Models\CustomerService;
use App\Models\Invoice;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

class DashboardNewController extends Controller
{
    public function index()
    {
        /*
        |------------------------------------------------------------------
        | TOTAL CUSTOMER
        |------------------------------------------------------------------
        */

        $totalCustomer =
            CustomerService::count();

        /*
        |------------------------------------------------------------------
        | ONLINE PPP
        |------------------------------------------------------------------
        */

        $onlinePPP =
            DB::connection('radius')
            ->table('radacct')
            ->whereNull('acctstoptime')
            ->count();

        /*
        |------------------------------------------------------------------
        | MONTHLY REVENUE
        |------------------------------------------------------------------
        */

        $monthlyRevenue =
            Invoice::where('status', 'PAID')
            ->whereMonth(
                'paid_at',
                now()->month
            )
            ->sum('amount');

        /*
        |------------------------------------------------------------------
        | UNPAID INVOICE
        |------------------------------------------------------------------
        */

        $unpaidInvoice =
            Invoice::where(
                'status',
                'UNPAID'
            )->count();

        /*
        |------------------------------------------------------------------
        | RECENT TRANSACTION
        |------------------------------------------------------------------
        */

        $recentTransactions =
            Transaction::with([
                'invoice',
                'customer'
            ])
            ->latest()
            ->limit(5)
            ->get();

        /*
        |------------------------------------------------------------------
        | NEW CUSTOMER
        |------------------------------------------------------------------
        */

        $newCustomers =
            CustomerService::with('customer')
            ->latest()
            ->limit(5)
            ->get();

        return view(
            'dashboard.index',
            compact(
                'totalCustomer',
                'onlinePPP',
                'monthlyRevenue',
                'unpaidInvoice',
                'recentTransactions',
                'newCustomers'
            )
        );
    }
}