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
use App\Http\Controllers\Platform\PaymentGatewayController;
use App\Http\Controllers\Platform\PaymentSandboxController;
use App\Http\Controllers\Tenant\SubscriptionInvoicePaymentController;
use App\Http\Controllers\PaymentCallbackController;
use App\Http\Controllers\PublicSubscriptionPaymentController;
use App\Http\Controllers\Platform\PlatformWhatsAppController;
use App\Http\Controllers\Auth\TenantRegisterController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\Tenant\TenantPaymentGatewayController;
use App\Http\Controllers\TenantCustomerPaymentCallbackController;
use App\Http\Controllers\VpnServerController;
use App\Http\Controllers\VpnConnectionController;
use App\Http\Controllers\VpnIpPoolController;
use App\Http\Controllers\Portal\InvoiceController;
use App\Http\Controllers\PublicPageController;



Route::get(
    '/',
    [LandingPageController::class, 'index']
)->name('landing');

Route::get(
    '/customers/create',
    [CustomerWizardController::class, 'create']
);

//PUBLIC PAGE ROUTE
Route::controller(PublicPageController::class)
    ->group(function (): void {
        Route::get('/privacy-policy', 'privacy')
            ->name('public.privacy');

        Route::get('/terms-of-service', 'terms')
            ->name('public.terms');

        Route::get('/about-us', 'about')
            ->name('public.about');

        Route::get('/support', 'support')
            ->name('public.support');

        Route::post('/support', 'submitSupport')
            ->middleware('throttle:5,1')
            ->name('public.support.submit');
    });
//END PUBLIC PAGE ROUTE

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


//CALLBACK PAYMENT GATEWAY TENANT CUSTOMER

Route::post(
    '/payment/callback/tripay/customer',
    [
        TenantCustomerPaymentCallbackController::class,
        'tripay',
    ]
)->name('tenant-customer-payment.callback.tripay');

//END CALLBACK PAYMENT GATEWAY TENANT CUSTOMER
//REGIST TENANT
Route::get(
    '/register',
    [TenantRegisterController::class, 'create']
)->name('tenant.register.create');

Route::post(
    '/register',
    [TenantRegisterController::class, 'store']
)->name('tenant.register.store');

//END REGIST TENANT
//ROUTE PUBLIC PAYMENT SUBSCRIBETION
Route::get(
    '/subscription/pay/{paymentToken}',
    [
        PublicSubscriptionPaymentController::class,
        'create',
    ]
)->name(
    'public.subscription-payment.create'
);

Route::post(
    '/subscription/pay/{paymentToken}',
    [
        PublicSubscriptionPaymentController::class,
        'store',
    ]
)->name(
    'public.subscription-payment.store'
);

//END ROUTE PUBLIC PAYMENT

//=========ROUTE CALLBACK PAYMENT GATEWAY=========

Route::post(
    '/payments/callback/tripay',
    [
        PaymentCallbackController::class,
        'tripay',
    ]
)->name('payments.callback.tripay');

//end route callback payment gateway

Route::middleware([
    'auth',
    'tenant.subscription.access',
])->group(function () {


//ROUTE VALIDASI USERNAME
Route::post(
    '/provisioning/validate-username',
    [ProvisioningController::class, 'validateUsername']
)->name('provisioning.validate-username');
//END ROUTE VALIDASI USERNAME

     // VPN SUPERADMIN ROUTE
Route::prefix('platform')
    ->name('platform.')
    ->group(function (): void {

        /*
        |--------------------------------------------------------------------------
        | VPN SERVER
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/vpn-servers',
            [
                VpnServerController::class,
                'index',
            ]
        )->name('vpn-servers.index');

        Route::post(
            '/vpn-servers',
            [
                VpnServerController::class,
                'store',
            ]
        )->name('vpn-servers.store');

        Route::put(
            '/vpn-servers/{vpnServer}',
            [
                VpnServerController::class,
                'update',
            ]
        )->name('vpn-servers.update');

        Route::delete(
            '/vpn-servers/{vpnServer}',
            [
                VpnServerController::class,
                'destroy',
            ]
        )->name('vpn-servers.destroy');

        /*
        |--------------------------------------------------------------------------
        | VPN CONNECTION
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/vpn-connections',
            [
                VpnConnectionController::class,
                'index',
            ]
        )->name('vpn-connections.index');

        Route::post(
            '/vpn-connections',
            [
                VpnConnectionController::class,
                'store',
            ]
        )->name('vpn-connections.store');

        Route::put(
            '/vpn-connections/{vpnConnection}',
            [
                VpnConnectionController::class,
                'update',
            ]
        )->name('vpn-connections.update');

        Route::delete(
            '/vpn-connections/{vpnConnection}',
            [
                VpnConnectionController::class,
                'destroy',
            ]
        )->name('vpn-connections.destroy');

        /*
|--------------------------------------------------------------------------
| VPN IP POOL / IPAM
|--------------------------------------------------------------------------
*/

        Route::get(
            '/vpn-ip-pools',
            [VpnIpPoolController::class, 'index']
        )->name('vpn-ip-pools.index');

        Route::post(
            '/vpn-ip-pools',
            [VpnIpPoolController::class, 'store']
        )->name('vpn-ip-pools.store');

        Route::put(
            '/vpn-ip-pools/{vpnIpPool}',
            [VpnIpPoolController::class, 'update']
        )->name('vpn-ip-pools.update');

        Route::delete(
            '/vpn-ip-pools/{vpnIpPool}',
            [VpnIpPoolController::class, 'destroy']
        )->name('vpn-ip-pools.destroy');
    });

// END VPN SUPERADMIN ROUTE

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

    Route::get(
                '/subscription/invoices/{subscriptionInvoice}/payment',
                [
                    SubscriptionInvoicePaymentController::class,
                    'create',
                ]
            )->name('tenant.subscription.invoices.payment.create');

    Route::post(
                '/subscription/invoices/{subscriptionInvoice}/payment',
                [
                    SubscriptionInvoicePaymentController::class,
                    'store',
                ]
            )->name('tenant.subscription.invoices.payment.store');


       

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

            Route::get(
                '/payment-gateways',
                [
                    PaymentGatewayController::class,
                    'index',
                ]
            )->name('payment-gateways.index');

            Route::get(
                '/payment-gateways/create',
                [
                    PaymentGatewayController::class,
                    'create',
                ]
            )->name('payment-gateways.create');

            Route::post(
                '/payment-gateways',
                [
                    PaymentGatewayController::class,
                    'store',
                ]
            )->name('payment-gateways.store');

            Route::get(
                '/payment-gateways/{paymentGateway}/edit',
                [
                    PaymentGatewayController::class,
                    'edit',
                ]
            )->name('payment-gateways.edit');

            Route::put(
                '/payment-gateways/{paymentGateway}',
                [
                    PaymentGatewayController::class,
                    'update',
                ]
            )->name('payment-gateways.update');

            Route::post(
                '/payment-gateways/{paymentGateway}/test-connection',
                [
                    PaymentGatewayController::class,
                    'testConnection',
                ]
            )->name('payment-gateways.test-connection');

            Route::delete(
                '/payment-gateways/{paymentGateway}',
                [
                    PaymentGatewayController::class,
                    'destroy',
                ]
            )->name('payment-gateways.destroy');

            Route::get(
                '/payment-sandbox',
                [
                    PaymentSandboxController::class,
                    'create',
                ]
            )->name('payment-sandbox.create');

            Route::post(
                '/payment-sandbox',
                [
                    PaymentSandboxController::class,
                    'store',
                ]
            )->name('payment-sandbox.store');

            Route::get(
                '/whatsapp',
                [
                    PlatformWhatsAppController::class,
                    'index',
                ]
            )->name('whatsapp.index');

            Route::get(
                '/whatsapp/status',
                [
                    PlatformWhatsAppController::class,
                    'status',
                ]
            )->name('whatsapp.status');

            Route::get(
                '/whatsapp/qr',
                [
                    PlatformWhatsAppController::class,
                    'qr',
                ]
            )->name('whatsapp.qr');

            Route::post(
                '/whatsapp/disconnect',
                [
                    PlatformWhatsAppController::class,
                    'disconnect',
                ]
            )->name('whatsapp.disconnect');

            Route::post(
                '/whatsapp/logs/{whatsAppLog}/resend',
                [
                    PlatformWhatsAppController::class,
                    'resend',
                ]
            )->name('whatsapp.resend');

            Route::delete(
                '/whatsapp/logs/{whatsAppLog}',
                [
                    PlatformWhatsAppController::class,
                    'destroy',
                ]
            )->name('whatsapp.destroy');

                        




        
            });


    //==================END SUPERADMIN SUBSCRIPTION PLAN ROUTE============



    
//==MIDLEWARE TENANT FOR PAYMENT GATEWAY TENANT TO CUSTOMER==

Route::prefix('tenant')
    ->name('tenant.')
    ->group(function (): void {
        Route::get(
            '/payment-gateways',
            [
                TenantPaymentGatewayController::class,
                'index',
            ]
        )->name('payment-gateways.index');

        Route::get(
            '/payment-gateways/create',
            [
                TenantPaymentGatewayController::class,
                'create',
            ]
        )->name('payment-gateways.create');

        Route::post(
            '/payment-gateways',
            [
                TenantPaymentGatewayController::class,
                'store',
            ]
        )->name('payment-gateways.store');

        Route::get(
            '/payment-gateways/{tenantPaymentGateway}/edit',
            [
                TenantPaymentGatewayController::class,
                'edit',
            ]
        )->name('payment-gateways.edit');

        Route::put(
            '/payment-gateways/{tenantPaymentGateway}',
            [
                TenantPaymentGatewayController::class,
                'update',
            ]
        )->name('payment-gateways.update');

        Route::post(
            '/payment-gateways/{tenantPaymentGateway}/test',
            [
                TenantPaymentGatewayController::class,
                'testConnection',
            ]
        )->name('payment-gateways.test-connection');

        Route::delete(
            '/payment-gateways/{tenantPaymentGateway}',
            [
                TenantPaymentGatewayController::class,
                'destroy',
            ]
        )->name('payment-gateways.destroy');
    });


//==END MIDLEWARE TENANT FOR PAYMENT GATEWAY TENANT TO CUSTOMER==

            


    

                        
    });


   

 

//MIDLEWARE AUTH PENUTUP

});
//END MIDLEWARE AUTH 

///SEGMEN CUSTOMER PORTAL

 Route::prefix('portal')->group(function () {


    //INV CUSTOMER PORTA
    Route::middleware('auth:customer')->group(function () {
    Route::get(
        '/invoices',
        [InvoiceController::class, 'index']
    )->name('portal.invoices.index');

    Route::get(
        '/invoices/{invoice}',
        [InvoiceController::class, 'show']
    )->name('portal.invoices.show');
    });
    //END INV CUSTOMER PORTAL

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