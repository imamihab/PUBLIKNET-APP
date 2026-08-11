<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\CustomerProvisioningService;

class ProvisioningController extends Controller
{
    public function store(
        Request $request
    ) {

        /*
        |--------------------------------------------------------------------------
        | Validation
        |--------------------------------------------------------------------------
        */

        $request->validate([

            'account.username' => 'required',

            'account.password' => 'required',

            'account.nas_id' => 'required',

            'account.service_package_id' => 'required',

            'customer.full_name' => 'required',

            'customer.phone' => 'required',

            'customer.address' => 'required',

            'billing.payment_type' => 'required',

            'billing.billing_period' => 'required',

        ]);

        /*
        |--------------------------------------------------------------------------
        | Provisioning
        |--------------------------------------------------------------------------
        */

        $result = CustomerProvisioningService::provision(
            $request->all()
        );

        /*
        |--------------------------------------------------------------------------
        | Response
        |--------------------------------------------------------------------------
        */

        return response()->json([

            'success' => true,

            'message' => 'Customer provisioned successfully',

            'data' => $result

        ]);
    }

    public function validateUsername(
    Request $request
) {
    $loginUser = auth()->user();

    if (!$loginUser) {
        return response()->json([
            'available' => false,
            'message' => 'Unauthenticated',
        ], 401);
    }

    $validated = $request->validate([
        'username' => [
            'required',
            'string',
            'max:255',
        ],

        'account_id' => [
            'nullable',
            'integer',
        ],
    ]);

    if ($loginUser->role === 'SUPER_ADMIN') {
        $accountId = $validated['account_id']
            ?? null;

        if (!$accountId) {
            return response()->json([
                'available' => false,
                'message' => 'Pilih tenant terlebih dahulu.',
            ], 422);
        }
    } else {
        if (is_null($loginUser->account_id)) {
            return response()->json([
                'available' => false,
                'message' =>
                    'User is not connected to an account',
            ], 403);
        }

        $accountId = $loginUser->account_id;
    }

    $exists = \App\Models\CustomerService::query()
        ->where(
            'account_id',
            $accountId
        )
        ->where(
            'username',
            $validated['username']
        )
        ->exists();

    return response()->json([
        'available' => !$exists,
    ]);
}
    public function packagePreview(
    $id
) {

    $package = \App\Models\ServicePackage
        ::findOrFail($id);

    return response()->json([

        'name' => $package->name,

        'price' => $package->price,

        'tax' => $package->tax,

        'upload_rate' =>
            $package->upload_rate,

        'download_rate' =>
            $package->download_rate,

        'mikrotik_profile' =>
            $package->mikrotik_profile

     ]);
    }

    public function billingSimulation(
    Request $request
) {

    $package = \App\Models\ServicePackage
        ::findOrFail(
            $request->service_package_id
        );

    $price =
        $package->price;

    $vatPercent =
        $request->vat_percent ?? 0;

    $discount =
        $request->discount_amount ?? 0;

    $billingPeriod =
        $request->billing_period;

    $activationDate =
        \Carbon\Carbon::parse(
            $request->activation_date
        );

    /*
    |--------------------------------------------------------------------------
    | Prorata
    |--------------------------------------------------------------------------
    */

    $prorataAmount =
        $price;

    if($billingPeriod === 'RECYCLE')
    {

        $daysInMonth =
            $activationDate
                ->daysInMonth;

        $remainingDays =
            $daysInMonth
            - $activationDate->day + 1;

        $prorataAmount =
            (
                $price / $daysInMonth
            ) * $remainingDays;

    }

    /*
    |--------------------------------------------------------------------------
    | VAT
    |--------------------------------------------------------------------------
    */

    $vatAmount =
        ($prorataAmount
        * $vatPercent)
        / 100;

    /*
    |--------------------------------------------------------------------------
    | Grand Total
    |--------------------------------------------------------------------------
    */

    $grandTotal =
        $prorataAmount
        + $vatAmount
        - $discount;

    return response()->json([

        'package_price' =>
            round($price),

        'prorata_amount' =>
            round($prorataAmount),

        'vat_amount' =>
            round($vatAmount),

        'discount_amount' =>
            round($discount),

        'grand_total' =>
            round($grandTotal),

        'billing_period' =>
            $billingPeriod

      ]);
    }
}