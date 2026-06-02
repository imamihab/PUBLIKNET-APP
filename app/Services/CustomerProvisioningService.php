<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\CustomerService;
use App\Models\ServicePackage;
use App\Models\Nas;

class CustomerProvisioningService
{
    public static function provision(
        array $data
    ) {

        /*
        |--------------------------------------------------------------------------
        | CUSTOMER
        |--------------------------------------------------------------------------
        */

        $customer = Customer::create([
            'customer_code' => 'CUST' . str_pad(
               rand(1, 999999),
               6,
               '0',
               STR_PAD_LEFT
            ),

            'full_name' => $data['customer']['full_name'],

            'phone' => $data['customer']['phone'],

            'email' => $data['customer']['email'] ?? null,

            'address' => $data['customer']['address'],

            'latitude' => $data['customer']['latitude'] ?? null,

            'longitude' => $data['customer']['longitude'] ?? null,

            'id_card_number' => $data['customer']['id_card_number'] ?? null,

        ]);

        /*
        |--------------------------------------------------------------------------
        | PACKAGE
        |--------------------------------------------------------------------------
        */

        $package = ServicePackage::findOrFail(
            $data['account']['service_package_id']
        );
        $nas = Nas::findOrFail(

            $data['account']['nas_id']

        );

        /*
        |--------------------------------------------------------------------------
        | CUSTOMER SERVICE
        |--------------------------------------------------------------------------
        */

        $service = CustomerService::create([

            'service_package_id' => $package->id,

            'package_name' => $package->name,

            'price' => $package->price,

            'customer_id' => $customer->id,

            'nas_id' => $data['account']['nas_id'],
            'nas_ip' => $nas->ip_address,

            'nas_mode' => $data['account']['nas_mode'] ?? 'SPECIFIC',

            'service_package_id' => $package->id,

            'service_type' => $data['account']['service_type'],

            'username' => $data['account']['username'],

            'password' => $data['account']['password'],

            'billing_type' => $data['billing']['payment_type'],

            'billing_period' => $data['billing']['billing_period'],

            'activation_date' => $data['billing']['activation_date'],

            'vat_percent' => $data['billing']['vat_percent'] ?? 0,

            'discount_amount' => $data['billing']['discount_amount'] ?? 0,

            'generate_invoice' => $data['billing']['generate_invoice'] ?? true,

            'invoice_status' => $data['billing']['invoice_status'] ?? 'UNPAID',

            'status' => 'ACTIVE'
        ]);

        /*
        |--------------------------------------------------------------------------
        | RADIUS PROVISIONING
        |--------------------------------------------------------------------------
        */

        RadiusService::createUser(

            $service->username,

            $service->password,

            $package->mikrotik_profile
        );

        /*
        |--------------------------------------------------------------------------
        | RETURN
        |--------------------------------------------------------------------------
        */

        return [

            'customer' => $customer,

            'service' => $service

        ];
    }
}