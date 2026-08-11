<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\ProvisioningController;

use App\Http\Controllers\Api\Mobile\V1\AuthController as MobileAuthController;
use App\Http\Controllers\Api\Mobile\V1\ProfileController;
use App\Http\Controllers\Api\Mobile\V1\DashboardController;
use App\Http\Controllers\Api\Mobile\V1\InvoiceController;
use App\Http\Controllers\Api\Mobile\V1\PaymentController;
use App\Http\Controllers\Api\Mobile\V1\NotificationController;
use App\Http\Controllers\Api\Mobile\V1\TicketController as MobileTicketController;


/*
|--------------------------------------------------------------------------
| EXISTING API
|--------------------------------------------------------------------------
| API existing PublikNet.
| Jangan diarahkan ke controller Mobile.
|--------------------------------------------------------------------------
*/

Route::post(
    '/login',
    [AuthController::class, 'login']
);

Route::middleware('auth:sanctum')->group(function () {

    Route::get(
        '/me',
        [AuthController::class, 'me']
    );

    Route::post(
        '/logout',
        [AuthController::class, 'logout']
    );

    Route::post(
        '/provisioning/customers',
        [ProvisioningController::class, 'store']
    );
});


/*
|--------------------------------------------------------------------------
| EXISTING PROVISIONING API
|--------------------------------------------------------------------------
*/

Route::post(
    '/provisioning/validate-username',
    [ProvisioningController::class, 'validateUsername']
);

Route::get(
    '/provisioning/package-preview/{id}',
    [ProvisioningController::class, 'packagePreview']
);

Route::post(
    '/provisioning/billing-simulation',
    [ProvisioningController::class, 'billingSimulation']
);


/*
|--------------------------------------------------------------------------
| MOBILE APP API
|--------------------------------------------------------------------------
|
| Prefix:
|
| /api/mobile/v1
|
|--------------------------------------------------------------------------
*/

Route::prefix('mobile/v1')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | PUBLIC MOBILE ROUTE
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/login',
        [MobileAuthController::class, 'login']
    );


    /*
    |--------------------------------------------------------------------------
    | PROTECTED MOBILE ROUTES
    |--------------------------------------------------------------------------
    */

    Route::middleware('auth:sanctum')->group(function () {

        /*
        |--------------------------------------------------------------------------
        | AUTH
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/logout',
            [MobileAuthController::class, 'logout']
        );


        /*
        |--------------------------------------------------------------------------
        | PROFILE
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/profile',
            [ProfileController::class, 'show']
        );


        /*
        |--------------------------------------------------------------------------
        | DASHBOARD
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/dashboard',
            [DashboardController::class, 'show']
        );


        /*
        |--------------------------------------------------------------------------
        | NOTIFICATIONS
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/notifications',
            [NotificationController::class, 'index']
        );

        Route::get(
            '/notifications/unread-count',
            [NotificationController::class, 'unreadCount']
        );

        /*
         * PENTING:
         * read-all diletakkan sebelum route {notification}
         * supaya "read-all" tidak dianggap sebagai ID notification.
         */
        Route::post(
            '/notifications/read-all',
            [NotificationController::class, 'readAll']
        );

        Route::post(
            '/notifications/{notification}/read',
            [NotificationController::class, 'read']
        );


        /*
        |--------------------------------------------------------------------------
        | INVOICES
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/invoices',
            [InvoiceController::class, 'index']
        );

        Route::get(
            '/invoices/{invoice}',
            [InvoiceController::class, 'show']
        );


        /*
        |--------------------------------------------------------------------------
        | PAYMENTS
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/payment-channels',
            [PaymentController::class, 'channels']
        );

        Route::post(
            '/payments',
            [PaymentController::class, 'store']
        );

        Route::get(
            '/payments/{payment}',
            [PaymentController::class, 'show']
        );


        /*
        |--------------------------------------------------------------------------
        | TICKETS
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/tickets',
            [MobileTicketController::class, 'index']
        );

        Route::post(
            '/tickets',
            [MobileTicketController::class, 'store']
        );

        /*
         * PENTING:
         * Route attachment diletakkan sebelum /tickets/{ticket}
         * agar "attachment" tidak dianggap sebagai parameter {ticket}.
         */
        Route::get(
            '/tickets/attachment/{reply}/url',
            [MobileTicketController::class, 'attachmentUrl']
        );

        Route::get(
            '/tickets/{ticket}',
            [MobileTicketController::class, 'show']
        );

        Route::post(
            '/tickets/{ticket}/reply',
            [MobileTicketController::class, 'reply']
        );
    });
});

// END MOBILE APP API