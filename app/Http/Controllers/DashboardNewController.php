<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Customer;
use App\Models\CustomerService;
use App\Models\Invoice;
use App\Models\SubscriptionInvoice;
use App\Models\Ticket;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardNewController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD SUPER ADMIN
        |--------------------------------------------------------------------------
        |
        | SUPER_ADMIN hanya melihat dashboard platform,
        | bukan dashboard operasional tenant.
        |
        */

        if ($user->role === 'SUPER_ADMIN') {
            return $this->platformDashboard();
        }

        if (is_null($user->account_id)) {
            abort(
                403,
                'User is not connected to an account'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD TECHNICIAN
        |--------------------------------------------------------------------------
        */

        if ($user->role === 'TECHNICIAN') {
            $ticketQuery = Ticket::query()
                ->where(
                    'assigned_to',
                    $user->id
                );

            $this->applyTenantFilter(
                $ticketQuery
            );

            $assignedCount = (clone $ticketQuery)
                ->count();

            $progressCount = (clone $ticketQuery)
                ->where(
                    'status',
                    'IN_PROGRESS'
                )
                ->count();

            $resolvedCount = (clone $ticketQuery)
                ->where(
                    'status',
                    'RESOLVED'
                )
                ->count();

            $recentTicketsQuery = Ticket::query()
                ->with('customer')
                ->where(
                    'assigned_to',
                    $user->id
                );

            $this->applyTenantFilter(
                $recentTicketsQuery
            );

            $recentTickets = $recentTicketsQuery
                ->latest()
                ->limit(10)
                ->get();

            return view(
                'technician.dashboard',
                compact(
                    'assignedCount',
                    'progressCount',
                    'resolvedCount',
                    'recentTickets'
                )
            );
        }

        /*
        |--------------------------------------------------------------------------
        | TOTAL CUSTOMER SERVICE
        |--------------------------------------------------------------------------
        */

        $customerServiceQuery =
            CustomerService::query();

        $this->applyTenantFilter(
            $customerServiceQuery
        );

        $totalCustomer =
            $customerServiceQuery->count();

        /*
        |--------------------------------------------------------------------------
        | CUSTOMER BARU BULAN INI
        |--------------------------------------------------------------------------
        */

        $newCustomerThisMonthQuery =
            CustomerService::query()
                ->whereYear(
                    'created_at',
                    now()->year
                )
                ->whereMonth(
                    'created_at',
                    now()->month
                );

        $this->applyTenantFilter(
            $newCustomerThisMonthQuery
        );

        $newCustomerThisMonth =
            $newCustomerThisMonthQuery->count();

        /*
        |--------------------------------------------------------------------------
        | ONLINE PPP
        |--------------------------------------------------------------------------
        */

        $usernameQuery =
            CustomerService::query()
                ->whereNotNull('username')
                ->where(
                    'username',
                    '!=',
                    ''
                );

        $this->applyTenantFilter(
            $usernameQuery
        );

        $usernames = $usernameQuery
            ->pluck('username')
            ->filter()
            ->unique()
            ->values();

        if ($usernames->isEmpty()) {
            $onlinePPP = 0;
        } else {
            $onlinePPP = DB::connection('radius')
                ->table('radacct')
                ->whereNull('acctstoptime')
                ->whereIn(
                    'username',
                    $usernames->all()
                )
                ->distinct('username')
                ->count('username');
        }

        /*
        |--------------------------------------------------------------------------
        | MONTHLY REVENUE
        |--------------------------------------------------------------------------
        */

        $monthlyRevenueQuery =
            Invoice::query()
                ->where(
                    'status',
                    'PAID'
                )
                ->whereYear(
                    'paid_at',
                    now()->year
                )
                ->whereMonth(
                    'paid_at',
                    now()->month
                );

        $this->applyTenantFilter(
            $monthlyRevenueQuery
        );

        $monthlyRevenue =
            $monthlyRevenueQuery->sum('amount');

        /*
        |--------------------------------------------------------------------------
        | UNPAID INVOICE
        |--------------------------------------------------------------------------
        */

        $unpaidInvoiceQuery =
            Invoice::query()
                ->where(
                    'status',
                    'UNPAID'
                );

        $this->applyTenantFilter(
            $unpaidInvoiceQuery
        );

        $unpaidInvoice =
            $unpaidInvoiceQuery->count();

        /*
        |--------------------------------------------------------------------------
        | RECENT TRANSACTIONS
        |--------------------------------------------------------------------------
        */

        $recentTransactionQuery =
            Transaction::query()
                ->with([
                    'invoice',
                    'customer',
                ]);

        $this->applyTenantFilter(
            $recentTransactionQuery
        );

        $recentTransactions =
            $recentTransactionQuery
                ->latest()
                ->limit(5)
                ->get();

        /*
        |--------------------------------------------------------------------------
        | NEW CUSTOMERS
        |--------------------------------------------------------------------------
        */

        $newCustomerQuery =
            CustomerService::query()
                ->with([
                    'customer',
                    'package',
                ]);

        $this->applyTenantFilter(
            $newCustomerQuery
        );

        $newCustomers =
            $newCustomerQuery
                ->latest()
                ->limit(5)
                ->get();

        /*
        |--------------------------------------------------------------------------
        | REVENUE CHART - 6 BULAN
        |--------------------------------------------------------------------------
        */

        $revenueChartQuery =
            Invoice::query()
                ->selectRaw(
                    "TO_CHAR(paid_at, 'YYYY-MM') AS month"
                )
                ->selectRaw(
                    'SUM(amount) AS total'
                )
                ->where(
                    'status',
                    'PAID'
                )
                ->whereNotNull('paid_at')
                ->where(
                    'paid_at',
                    '>=',
                    now()
                        ->startOfMonth()
                        ->subMonths(5)
                )
                ->groupByRaw(
                    "TO_CHAR(paid_at, 'YYYY-MM')"
                )
                ->orderByRaw(
                    "TO_CHAR(paid_at, 'YYYY-MM')"
                );

        $this->applyTenantFilter(
            $revenueChartQuery
        );

        $revenueResult =
            $revenueChartQuery->get();

        $revenueLabels = [];
        $revenueValues = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()
                ->startOfMonth()
                ->subMonths($i);

            $monthKey =
                $date->format('Y-m');

            $revenueLabels[] =
                $date->translatedFormat('M Y');

            $revenueValues[] = (float) (
                $revenueResult
                    ->firstWhere(
                        'month',
                        $monthKey
                    )
                    ?->total
                ??
                0
            );
        }

        return view(
            'dashboard.index',
            compact(
                'totalCustomer',
                'newCustomerThisMonth',
                'onlinePPP',
                'monthlyRevenue',
                'unpaidInvoice',
                'recentTransactions',
                'newCustomers',
                'revenueLabels',
                'revenueValues'
            )
        );
    }

    /**
     * Dashboard khusus platform.
     */
    private function platformDashboard(): View
    {
        /*
        |--------------------------------------------------------------------------
        | TENANT STATISTICS
        |--------------------------------------------------------------------------
        */

        $totalTenants =
            Account::query()
                ->count();

        $activeTenants =
            Account::query()
                ->where(
                    'status',
                    'ACTIVE'
                )
                ->count();

        $inactiveTenants =
            Account::query()
                ->where(
                    'status',
                    'INACTIVE'
                )
                ->count();

        $totalTenantUsers =
            User::query()
                ->where(
                    'role',
                    '!=',
                    'SUPER_ADMIN'
                )
                ->count();

        /*
        |--------------------------------------------------------------------------
        | PLATFORM SUBSCRIPTION INVOICES
        |--------------------------------------------------------------------------
        |
        | Statistik finansial Super Admin hanya mengambil invoice subscription
        | tenant ke platform. Invoice customer milik tenant tidak dihitung.
        |
        */

        $totalPlatformInvoices =
            SubscriptionInvoice::query()
                ->count();

        $paidPlatformInvoices =
            SubscriptionInvoice::query()
                ->where(
                    'status',
                    'PAID'
                )
                ->count();

        $unpaidPlatformInvoices =
            SubscriptionInvoice::query()
                ->whereIn(
                    'status',
                    [
                        'UNPAID',
                        'PENDING',
                        'OVERDUE',
                        'FAILED',
                    ]
                )
                ->count();

        $platformRevenue =
            SubscriptionInvoice::query()
                ->where(
                    'status',
                    'PAID'
                )
                ->sum('amount');

        /*
        |--------------------------------------------------------------------------
        | RECENT TENANTS
        |--------------------------------------------------------------------------
        */

        $recentTenants =
            Account::query()
                ->withCount([
                    'users',
                ])
                ->latest()
                ->limit(8)
                ->get();

        return view(
            'platform.dashboard',
            compact(
                'totalTenants',
                'activeTenants',
                'inactiveTenants',
                'totalTenantUsers',
                'totalPlatformInvoices',
                'paidPlatformInvoices',
                'unpaidPlatformInvoices',
                'platformRevenue',
                'recentTenants'
            )
        );
    }

    /**
     * Filter data berdasarkan tenant login.
     */
    private function applyTenantFilter(
        Builder $query
    ): Builder {
        $user = auth()->user();

        if (is_null($user->account_id)) {
            abort(
                403,
                'User is not connected to an account'
            );
        }

        return $query->where(
            $query
                ->getModel()
                ->qualifyColumn('account_id'),
            $user->account_id
        );
    }
}