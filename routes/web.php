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
    );

    Route::post(
        '/settings/nas',
        [NasController::class, 'store']
    );

    Route::delete(
        '/settings/nas/{id}',
        [NasController::class, 'destroy']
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