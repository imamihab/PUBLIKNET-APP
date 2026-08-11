<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerWizardController;
use App\Http\Controllers\Auth\WebLoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\API\ProvisioningController;
use App\Http\Controllers\NasController;
use App\Http\Controllers\OnlineUserController;
use App\Http\Controllers\BillingMemberController;
use App\Http\Controllers\BillingInvoiceController;
use App\Http\Controllers\BillingSettingController;
use App\Http\Controllers\BillingTransactionController;
use App\Http\Controllers\WhatsAppController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PublicPaymentController;
use App\Http\Controllers\DashboardNewController;
use App\Http\Controllers\CompanySettingController;
use App\Http\Controllers\Portal\AuthController;
use App\Http\Controllers\Portal\TicketController;
use App\Http\Controllers\CustomerCareTicketController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\MyAccountController;
use App\Http\Controllers\TechnicianController;
use App\Http\Controllers\AccountManagementController;
use App\Http\Controllers\SubscriptionPlanController;
use App\Http\Controllers\TenantSubscriptionController;
use App\Http\Controllers\SubscriptionInvoiceController;
use App\Http\Controllers\TenantBillingController;

Route::get('/', function () {
    return view('welcome');
});

Route::get(
    '/customers/create',
    [CustomerWizardController::class, 'create']
);

Route::get(
    '/login',
    [WebLoginController::class, 'loginPage']
)->name('login');

Route::post(
    '/login',
    [WebLoginController::class, 'login']
);

Route::post(
    '/logout',
    [WebLoginController::class, 'logout']
);



Route::middleware('auth')->group(function () {

    Route::get(
        '/dashboard',
        [DashboardController::class, 'index']
    );

    Route::get(
        '/customers/create',
        [CustomerWizardController::class, 'create']
    );

    Route::get(
    '/customers/{id}',
    [DashboardController::class, 'show']
    );

    Route::post(
    '/customers/provision',
    [ProvisioningController::class, 'store']
    );

    Route::get(
    '/settings/nas',
    [NasController::class, 'index']
    )->name('settings.nas.index'
    );

    Route::post(
        '/settings/nas',
        [NasController::class, 'store']
        )->name('settings.nas.store'
        
    );

    Route::delete(
        '/settings/nas/{id}',
        [NasController::class, 'destroy']
        )->name('settings.nas.destroy'
    );

     Route::get(
        '/online-users',
        [OnlineUserController::class, 'index']
    )->name('online-users.index');

    Route::delete(
    '/customers/{id}',
    [DashboardController::class, 'destroy']
    );

    Route::get(
        '/billing/member',
        [BillingMemberController::class, 'index']
    )->name('billing.member');

    Route::get(
        '/billing/member/{id}',
        [BillingMemberController::class, 'show']
    )->name('billing.member.show');

    Route::get(
        '/billing/invoice',
        [BillingInvoiceController::class, 'index']
    )->name('billing.invoice');

    Route::get(
        '/billing/settings',
        [BillingSettingController::class, 'index']
    );

    Route::post(
        '/billing/settings',
        [BillingSettingController::class, 'store']
    );

    Route::get(
        '/billing/transaction',
        [BillingTransactionController::class, 'index']
    )->name('billing.transaction');
    Route::post(
        '/billing/invoice/manual-generate',
        [BillingInvoiceController::class, 'manualGenerate']
    );

    Route::post(
        '/billing/invoice/pay/{id}',
        [BillingInvoiceController::class, 'pay']
    )->name(
        'billing.invoice.pay'
    );

    Route::delete(
        '/billing/invoice/cancel/{id}',
        [BillingInvoiceController::class, 'cancel']
    );

    Route::get(
        '/billing/invoice/{id}',
        [BillingInvoiceController::class, 'show']
    )->name('billing.invoice.show');

    Route::get(
        '/settings/whatsapp',
        [WhatsAppController::class, 'index']
    );

    Route::post(
        '/settings/whatsapp/broadcast',
        [WhatsAppController::class, 'broadcast']
    );

    Route::post(
        '/settings/whatsapp/resend',
        [WhatsAppController::class, 'resend']
    );

    Route::delete(
        '/settings/whatsapp/delete',
        [WhatsAppController::class, 'delete']
    );

    Route::put(
        '/billing/member/update-contact/{id}',
        [BillingMemberController::class, 'updateContact']
    );

    Route::get(
        '/settings/whatsapp/templates',
        [WhatsAppController::class, 'templates']
    );

    Route::post(
        '/settings/whatsapp/templates/save',
        [WhatsAppController::class, 'saveTemplate']
    );

    Route::post(
        '/billing/invoice/{id}/send-reminder',
        [BillingInvoiceController::class, 'sendReminder']
    );

    Route::post(
        '/billing/invoice/bulk-reminder',
        [BillingInvoiceController::class, 'bulkReminder']
    );

    

    Route::post(

    '/member/{service}/suspend',

    [BillingMemberController::class, 'suspend']

    )->name(
        'member.suspend'
    );

    Route::post(

        '/member/{service}/unsuspend',

        [BillingMemberController::class, 'unsuspend']

    )->name(
        'member.unsuspend'
    );

    

    Route::get(

        '/packages',

        [PackageController::class, 'index']

    );

    Route::post(

        '/packages',

        [PackageController::class, 'store']

    );

    Route::delete(

        '/packages/{id}',

        [PackageController::class, 'destroy']

    )->name('packages.update');

    Route::put(

        '/packages/{id}',

        [PackageController::class, 'update']

    );

    Route::get(

        '/billing/invoice/{id}',

        [BillingInvoiceController::class, 'show']

    )->name('billing.invoice.show');

    Route::get(

        '/billing/member/{id}/history',

        [BillingMemberController::class, 'history']

    )->name('billing.member.history');

    Route::post(

        '/billing/member/{id}/suspend',

        [BillingMemberController::class, 'suspend']

    )->name('billing.member.suspend');

   

    Route::post(

        '/billing/member/{id}/unsuspend',

        [BillingMemberController::class, 'unsuspend']

    )->name('billing.member.unsuspend');

    

   

    Route::put(

        '/billing/member/{id}',

        [BillingMemberController::class, 'update']

    )->name('billing.member.update');

    Route::put(

        '/billing/member/{id}',

        [BillingMemberController::class, 'update']

    )->name('billing.member.update');

    Route::get(
        '/users',
        [DashboardController::class, 'users']
    )->name('users.index');

    Route::get(
        '/dashboard',
        [DashboardNewController::class, 'index']
    )->name('dashboard');

    Route::get(

    '/billing/company-setting',

    [CompanySettingController::class, 'index']

    )->name(
        'billing.company-setting'
    );

    Route::post(

        '/billing/company-setting',

        [CompanySettingController::class, 'store']

    );

    Route::get(

    '/billing/invoice/{id}/print',

        [BillingInvoiceController::class, 'print']

    )->name(
        'billing.invoice.print'
    );

    Route::prefix('portal')->group(function () {

    Route::get(
        '/login',
        [AuthController::class, 'login']
    )->name('portal.login');

    Route::post(
        '/login',
        [AuthController::class, 'authenticate']
    );

    Route::get(
        '/dashboard',
        [AuthController::class, 'dashboard']
    )->middleware('auth:customer');

    Route::get(
    '/customer-care/tickets',
    [CustomerCareTicketController::class, 'index']
    )->name('customer-care.tickets');

    Route::get(
        '/customer-care/tickets/{ticket}',
        [CustomerCareTicketController::class, 'show']
    )->name('customer-care.tickets.show');

    Route::post(
    '/customer-care/tickets/{ticket}/reply',
    [CustomerCareTicketController::class, 'reply']
    )->name(
        'customer-care.tickets.reply'
    );

    Route::post(
    '/customer-care/tickets/{ticket}/status',
    [CustomerCareTicketController::class, 'updateStatus']
    )->name(
        'customer-care.tickets.status'
    );
    Route::post(
    '/customer-care/tickets/{ticket}/assign',
    [CustomerCareTicketController::class, 'assign']
    )->name(
        'customer-care.tickets.assign'
    );

    Route::get(
        '/customer-care/tickets/attachment/{reply}',
        [CustomerCareTicketController::class, 'attachment']
    )->name(
        'customer-care.tickets.attachment'
    );

    Route::get(
    '/settings/users',
    [UserManagementController::class, 'index']
    )->name('settings.users.index');

    Route::get(
        '/settings/users/create',
        [UserManagementController::class, 'create']
    )->name('settings.users.create');

    Route::post(
        '/settings/users',
        [UserManagementController::class, 'store']
    )->name('settings.users.store');

    Route::get(
        '/settings/users/{user}/edit',
        [UserManagementController::class, 'edit']
    )->name('settings.users.edit');

    Route::put(
        '/settings/users/{user}',
        [UserManagementController::class, 'update']
    )->name('settings.users.update');

    Route::delete(
        '/settings/users/{user}',
        [UserManagementController::class, 'destroy']
    )->name('settings.users.destroy');

    Route::get(
    '/settings/my-account',
    [MyAccountController::class, 'index']
    )->name('settings.account.index');

    Route::put(
        '/settings/my-account',
        [MyAccountController::class, 'update']
    )->name('settings.account.update');


    Route::get(
    '/technician/tickets',
    [TechnicianController::class, 'index']
    )->name('technician.tickets.index');

    Route::get(
    '/technician/tickets/{ticket}',
    [TechnicianController::class, 'show']
    )->name('technician.tickets.show');

    Route::post(
    '/technician/tickets/{ticket}/reply',
    [TechnicianController::class, 'reply']
    )->name('technician.tickets.reply');


    Route::get(
    '/settings/whatsapp/gateway/status',
    [WhatsAppController::class, 'gatewayStatus']
    )->name('settings.whatsapp.gateway.status');

    Route::get(
        '/settings/whatsapp/gateway/qr',
        [WhatsAppController::class, 'gatewayQr']
    )->name('settings.whatsapp.gateway.qr');

    Route::post(
        '/settings/whatsapp/gateway/disconnect',
        [WhatsAppController::class, 'gatewayDisconnect']
    )->name('settings.whatsapp.gateway.disconnect');

    Route::get(
    '/subscription/billing',
    [
        TenantBillingController::class,
        'index',
    ]
    )->name('tenant.subscription.billing');

    //START SUPERADMIN TENANT ROUTE

    Route::prefix('platform')
    ->name('platform.')
    ->group(function () {

        Route::get(
            '/tenants',
            [AccountManagementController::class, 'index']
        )->name('tenants.index');

        Route::get(
            '/tenants/create',
            [AccountManagementController::class, 'create']
        )->name('tenants.create');

        Route::post(
            '/tenants',
            [AccountManagementController::class, 'store']
        )->name('tenants.store');

        Route::get(
            '/tenants/{account}',
            [AccountManagementController::class, 'show']
        )->name('tenants.show');

        Route::get(
            '/tenants/{account}/edit',
            [AccountManagementController::class, 'edit']
        )->name('tenants.edit');

        Route::put(
            '/tenants/{account}',
            [AccountManagementController::class, 'update']
        )->name('tenants.update');

        Route::patch(
            '/tenants/{account}/toggle-status',
            [
                AccountManagementController::class,
                'toggleStatus',
            ]
        )->name('tenants.toggle-status');

        Route::delete(
            '/tenants/{account}',
            [AccountManagementController::class, 'destroy']
        )->name('tenants.destroy');
    });

    //==================END SUPERADMIN TENANT ROUTE============

    //START SUPERADMIN SUBSCRIPTION PLAN ROUTE

    Route::prefix('platform')
    ->name('platform.')
    ->group(function () {

        Route::get(
            '/subscription-plans',
            [SubscriptionPlanController::class, 'index']
        )->name('subscription-plans.index');

        Route::get(
            '/subscription-plans/create',
            [SubscriptionPlanController::class, 'create']
        )->name('subscription-plans.create');

        Route::post(
            '/subscription-plans',
            [SubscriptionPlanController::class, 'store']
        )->name('subscription-plans.store');

        Route::get(
            '/subscription-plans/{subscriptionPlan}/edit',
            [SubscriptionPlanController::class, 'edit']
        )->name('subscription-plans.edit');

        Route::put(
            '/subscription-plans/{subscriptionPlan}',
            [SubscriptionPlanController::class, 'update']
        )->name('subscription-plans.update');

        Route::patch(
            '/subscription-plans/{subscriptionPlan}/toggle-status',
            [
                SubscriptionPlanController::class,
                'toggleStatus',
            ]
        )->name('subscription-plans.toggle-status');

        Route::delete(
            '/subscription-plans/{subscriptionPlan}',
            [SubscriptionPlanController::class, 'destroy']
        )->name('subscription-plans.destroy');

        Route::get(
            '/tenant-subscriptions',
            [
                TenantSubscriptionController::class,
                'index',
            ]
        )->name('tenant-subscriptions.index');

        Route::get(
            '/tenant-subscriptions/create',
            [
                TenantSubscriptionController::class,
                'create',
            ]
        )->name('tenant-subscriptions.create');

        Route::post(
            '/tenant-subscriptions',
            [
                TenantSubscriptionController::class,
                'store',
            ]
        )->name('tenant-subscriptions.store');

        Route::get(
            '/tenant-subscriptions/{tenantSubscription}',
            [
                TenantSubscriptionController::class,
                'show',
            ]
        )->name('tenant-subscriptions.show');

        Route::get(
            '/tenant-subscriptions/{tenantSubscription}/edit',
            [
                TenantSubscriptionController::class,
                'edit',
            ]
        )->name('tenant-subscriptions.edit');

        Route::put(
            '/tenant-subscriptions/{tenantSubscription}',
            [
                TenantSubscriptionController::class,
                'update',
            ]
        )->name('tenant-subscriptions.update');

        Route::delete(
            '/tenant-subscriptions/{tenantSubscription}',
            [
                TenantSubscriptionController::class,
                'destroy',
            ]
                    )->name('tenant-subscriptions.destroy');

                    Route::patch(
                '/subscription-invoices/{subscriptionInvoice}/mark-paid',
                [
                    SubscriptionInvoiceController::class,
                    'markAsPaid',
                ]
            )->name('subscription-invoices.mark-paid');

            Route::patch(
                '/subscription-invoices/{subscriptionInvoice}/cancel',
                [
                    SubscriptionInvoiceController::class,
                    'cancel',
                ]
            )->name('subscription-invoices.cancel');
            Route::delete(
                '/subscription-invoices/{subscriptionInvoice}',
                [
                    SubscriptionInvoiceController::class,
                    'destroy',
                ]
            )->name('subscription-invoices.destroy');




        
            });


    //==================END SUPERADMIN SUBSCRIPTION PLAN ROUTE============



    


    


    

                        
    });



});
///SEGMEN CUSTOMER PORTAL

 Route::prefix('portal')->group(function () {

    Route::get(
        '/login',
        [AuthController::class, 'login']
    )->name('portal.login');

    Route::post(
        '/login',
        [AuthController::class, 'authenticate']
    );

    Route::get(
        '/dashboard',
        [AuthController::class, 'dashboard']
    )->middleware('auth:customer');

    Route::post(
    '/logout',
    [AuthController::class, 'logout']
    )->name('portal.logout');

    Route::get(
    '/tickets',
    [\App\Http\Controllers\Portal\TicketController::class, 'index']
    )->name('tickets.index');

    Route::get(
    '/tickets/create',
    [TicketController::class, 'create']
    )->name('tickets.create');

    Route::post(
        '/tickets',
        [TicketController::class, 'store']
    )->name('tickets.store');

    Route::get(
    '/tickets/{ticket}',
    [TicketController::class, 'show']
    )->name('tickets.show');

    Route::post(
    '/tickets/{ticket}/reply',
    [TicketController::class, 'reply']
    )->name('tickets.reply');

    Route::get(
        '/tickets/attachment/{reply}',
        [TicketController::class, 'attachment']
    )->name(
        'tickets.attachment'
    );

                        
    });


////END SEGMEN
Route::post(
    '/customers/{id}/suspend',
    [DashboardController::class, 'suspend']
);

Route::post(
    '/customers/{id}/unsuspend',
    [DashboardController::class, 'unsuspend']
);

Route::get(
    '/pay/{invoice}',
    [PublicPaymentController::class, 'show']
)->name('payment.public');

 Route::get(

        '/pay/{invoice}',

        [PublicPaymentController::class, 'show']

    )->name('public.payment.show');

    Route::post(

    '/pay/{invoice}/process',

    [\App\Http\Controllers\PublicPaymentController::class, 'process']

    )->name('public.payment.process');

    Route::get(

        '/pay-success/{invoice}',

        [\App\Http\Controllers\PublicPaymentController::class, 'success']

    )->name('public.payment.success');