<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\CustomerService;
use App\Models\Nas;
use App\Models\ServicePackage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class CustomerProvisioningService
{
    public static function provision(
        array $data
    ): array {
        $loginUser = auth()->user();

        if (!$loginUser) {
            abort(
                401,
                'Unauthenticated'
            );
        }

        if (
            $loginUser->role !== 'SUPER_ADMIN'
            && is_null($loginUser->account_id)
        ) {
            abort(
                403,
                'User is not connected to an account'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | AMBIL PACKAGE DAN NAS
        |--------------------------------------------------------------------------
        */

        $packageQuery =
            ServicePackage::query();

        $nasQuery =
            Nas::query();

        /*
        |--------------------------------------------------------------------------
        | FILTER TENANT
        |--------------------------------------------------------------------------
        */

        if (
            $loginUser->role !== 'SUPER_ADMIN'
        ) {
            $packageQuery->where(
                'account_id',
                $loginUser->account_id
            );

            $nasQuery->where(
                'account_id',
                $loginUser->account_id
            );
        }

        $package = $packageQuery
            ->findOrFail(
                $data['account'][
                    'service_package_id'
                ]
            );

        $nas = $nasQuery
            ->findOrFail(
                $data['account']['nas_id']
            );

        /*
        |--------------------------------------------------------------------------
        | TENTUKAN ACCOUNT ID
        |--------------------------------------------------------------------------
        |
        | Tenant biasa:
        | account_id diambil dari user login.
        |
        | SUPER_ADMIN:
        | account_id diambil dari NAS yang dipilih.
        |
        */

        $accountId =
            $loginUser->role === 'SUPER_ADMIN'
                ? $nas->account_id
                : $loginUser->account_id;

        if (is_null($accountId)) {
            throw ValidationException::withMessages([
                'account.nas_id' => [
                    'Router NAS belum terhubung dengan tenant.',
                ],
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | PASTIKAN PACKAGE DAN NAS SATU TENANT
        |--------------------------------------------------------------------------
        */

        if (
            (int) $package->account_id
            !== (int) $accountId
        ) {
            throw ValidationException::withMessages([
                'account.service_package_id' => [
                    'Service Package dan Router NAS tidak berada pada tenant yang sama.',
                ],
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | CEK USERNAME
        |--------------------------------------------------------------------------
        */

        $username =
            trim(
                $data['account']['username']
            );

        $usernameExists =
            CustomerService::query()
                ->where(
                    'account_id',
                    $accountId
                )
                ->where(
                    'username',
                    $username
                )
                ->exists();

        if ($usernameExists) {
            throw ValidationException::withMessages([
                'account.username' => [
                    'Username sudah digunakan pada tenant ini.',
                ],
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | TRANSACTION DATABASE APLIKASI
        |--------------------------------------------------------------------------
        */

        DB::beginTransaction();

        try {
            /*
            |--------------------------------------------------------------------------
            | CUSTOMER
            |--------------------------------------------------------------------------
            */

            $customer =
                Customer::create([
                    'account_id' =>
                        $accountId,

                    'customer_code' =>
                        self::generateCustomerCode(),

                    'full_name' =>
                        $data['customer'][
                            'full_name'
                        ],

                    'phone' =>
                        $data['customer'][
                            'phone'
                        ],

                    'email' =>
                        $data['customer'][
                            'email'
                        ] ?? null,

                    'address' =>
                        $data['customer'][
                            'address'
                        ],

                    'latitude' =>
                        $data['customer'][
                            'latitude'
                        ] ?? null,

                    'longitude' =>
                        $data['customer'][
                            'longitude'
                        ] ?? null,

                    'id_card_number' =>
                        $data['customer'][
                            'id_card_number'
                        ] ?? null,
                ]);

            /*
            |--------------------------------------------------------------------------
            | CUSTOMER SERVICE
            |--------------------------------------------------------------------------
            */

            $service =
                CustomerService::create([
                    'account_id' =>
                        $accountId,

                    'customer_id' =>
                        $customer->id,

                    'service_package_id' =>
                        $package->id,

                    'package_name' =>
                        $package->name,

                    'price' =>
                        $package->price,

                    'nas_id' =>
                        $nas->id,

                    'nas_ip' =>
                        $nas->ip_address,

                    'nas_mode' =>
                        $data['account'][
                            'nas_mode'
                        ] ?? 'SPECIFIC',

                    'service_type' =>
                        $data['account'][
                            'service_type'
                        ] ?? 'PPPOE',

                    'username' =>
                        $username,

                    'password' =>
                        $data['account'][
                            'password'
                        ],

                    'billing_type' =>
                        $data['billing'][
                            'payment_type'
                        ],

                    'billing_period' =>
                        $data['billing'][
                            'billing_period'
                        ],

                    'activation_date' =>
                        $data['billing'][
                            'activation_date'
                        ],

                    'vat_percent' =>
                        $data['billing'][
                            'vat_percent'
                        ] ?? 0,

                    'discount_amount' =>
                        $data['billing'][
                            'discount_amount'
                        ] ?? 0,

                    'generate_invoice' =>
                        $data['billing'][
                            'generate_invoice'
                        ] ?? true,

                    'invoice_status' =>
                        $data['billing'][
                            'invoice_status'
                        ] ?? 'UNPAID',

                    'status' =>
                        'ACTIVE',
                ]);

            /*
            |--------------------------------------------------------------------------
            | RADIUS PROVISIONING
            |--------------------------------------------------------------------------
            */

            RadiusService::createUser(
                    (int) $service->account_id,
                    $service->nas_ip,
                    $service->username,
                    $service->password,
                    $package->mikrotik_profile
                );
            DB::commit();

            return [
                'customer' =>
                    $customer,

                'service' =>
                    $service,

                'package' =>
                    $package,

                'nas' =>
                    $nas,
            ];
        } catch (Throwable $exception) {
            DB::rollBack();

            report($exception);

            throw $exception;
        }
    }

    private static function generateCustomerCode(): string
    {
        do {
            $customerCode =
                'CUST'
                . strtoupper(
                    Str::random(8)
                );
        } while (
            Customer::query()
                ->where(
                    'customer_code',
                    $customerCode
                )
                ->exists()
        );

        return $customerCode;
    }
}