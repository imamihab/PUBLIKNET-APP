<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\ProvisioningController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/me', [AuthController::class, 'me']);

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post(
    '/provisioning/customers',
    [ProvisioningController::class, 'store']
    );

});

Route::post(
    '/provisioning/validate-username',
    [ProvisioningController::class,
    'validateUsername']
);

Route::get(
    '/provisioning/package-preview/{id}',
    [ProvisioningController::class,
    'packagePreview']
);

Route::post(
    '/provisioning/billing-simulation',
    [ProvisioningController::class,
    'billingSimulation']
);