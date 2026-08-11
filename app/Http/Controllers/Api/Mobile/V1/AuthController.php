<?php

namespace App\Http\Controllers\Api\Mobile\V1;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Login Customer Mobile App.
     *
     * Menggunakan mekanisme ID pelanggan yang sama
     * dengan Customer Portal existing.
     *
     * Format yang diterima:
     *
     * CUST-0036
     * CUST0036
     * 0036
     * 36
     */
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate(
            [
                'customer_id' => [
                    'required',
                    'string',
                    'max:30',
                    'regex:/^(?:CUST-?)?\d+$/i',
                ],

                'password' => [
                    'required',
                    'string',
                ],
            ],
            [
                'customer_id.required' =>
                    'ID pelanggan wajib diisi.',

                'customer_id.regex' =>
                    'Format ID pelanggan tidak valid. Contoh: CUST-0036.',

                'password.required' =>
                    'Password wajib diisi.',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | NORMALISASI CUSTOMER ID
        |--------------------------------------------------------------------------
        |
        | Sama seperti Customer Portal.
        |
        | CUST-0036 -> 36
        | CUST0036  -> 36
        | 0036      -> 36
        | 36        -> 36
        |
        */

        $numericCustomerId = preg_replace(
            '/\D/',
            '',
            $validated['customer_id']
        );

        $customerId = (int) $numericCustomerId;

        /*
        |--------------------------------------------------------------------------
        | VALIDASI CUSTOMER
        |--------------------------------------------------------------------------
        */

        if ($customerId <= 0) {
            return response()->json(
                [
                    'success' => false,
                    'message' =>
                        'ID pelanggan atau password salah.',
                ],
                401
            );
        }

        $customer = Customer::query()
            ->find($customerId);

        if (
            ! $customer
            || ! Hash::check(
                $validated['password'],
                $customer->password
            )
        ) {
            return response()->json(
                [
                    'success' => false,
                    'message' =>
                        'ID pelanggan atau password salah.',
                ],
                401
            );
        }

        /*
        |--------------------------------------------------------------------------
        | SANCTUM TOKEN
        |--------------------------------------------------------------------------
        |
        | Token hanya digunakan Mobile Customer App.
        |
        */

        $token = $customer
            ->createToken(
                'publiknet-customer-mobile',
                [
                    'customer-mobile',
                ]
            )
            ->plainTextToken;

        /*
        |--------------------------------------------------------------------------
        | RESPONSE
        |--------------------------------------------------------------------------
        |
        | account_id sengaja TIDAK dikirim.
        |
        | Tenant/account context tetap ditentukan backend
        | berdasarkan Customer yang sudah terautentikasi.
        |
        */

        return response()->json([
            'success' => true,

            'message' => 'Login berhasil.',

            'data' => [
                'token' => $token,

                'customer' => [
                    'id' => $customer->id,

                    'customer_code' =>
                        $customer->customer_code,

                    'full_name' =>
                        $customer->full_name,

                    'email' =>
                        $customer->email,

                    'phone' =>
                        $customer->phone,
                ],
            ],
        ]);
    }

    /**
     * Logout Mobile Customer.
     */
    public function logout(Request $request): JsonResponse
    {
        $customer = $request->user();

        if (! $customer) {
            return response()->json(
                [
                    'success' => false,
                    'message' =>
                        'Customer tidak terautentikasi.',
                ],
                401
            );
        }

        /*
        |--------------------------------------------------------------------------
        | HAPUS TOKEN SAAT INI SAJA
        |--------------------------------------------------------------------------
        |
        | Tidak menghapus token device/customer lainnya.
        |
        */

        $customer
            ->currentAccessToken()
            ?->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil.',
        ]);
    }
}