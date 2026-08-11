<?php

namespace App\Http\Controllers;

use App\Models\ServicePackage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PackageController extends Controller
{
    /**
     * Menampilkan package sesuai tenant.
     */
    public function index()
    {
        $query = ServicePackage::query();

        $this->applyTenantFilter($query);

        $packages = $query
            ->latest()
            ->get();

        return view(
            'packages.index',
            compact('packages')
        );
    }

    /**
     * Menyimpan package baru.
     */
    public function store(Request $request)
    {
        $loginUser = auth()->user();

        if (
            $loginUser->role !== 'SUPER_ADMIN'
            && is_null($loginUser->account_id)
        ) {
            abort(
                403,
                'User is not connected to an account'
            );
        }

        $validated = $request->validate([
            'package_code' => [
                'required',
                'string',
                'max:100',

                /*
                 * Kode package boleh sama pada tenant berbeda,
                 * tetapi tidak boleh duplikat dalam tenant yang sama.
                 */
                Rule::unique(
                    'service_packages',
                    'package_code'
                )->where(function ($query) use ($loginUser) {
                    if ($loginUser->role === 'SUPER_ADMIN') {
                        return $query;
                    }

                    return $query->where(
                        'account_id',
                        $loginUser->account_id
                    );
                }),
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'price' => [
                'required',
                'numeric',
                'min:0',
            ],

            'tax' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'group_name' => [
                'required',
                'string',
                'max:255',
            ],

            'mikrotik_profile' => [
                'required',
                'string',
                'max:255',
            ],

            'upload_rate' => [
                'required',
                'string',
                'max:100',
            ],

            'download_rate' => [
                'required',
                'string',
                'max:100',
            ],

            'priority' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'status' => [
                'nullable',
                Rule::in([
                    'ACTIVE',
                    'INACTIVE',
                ]),
            ],

            /*
             * SUPER_ADMIN wajib menentukan tenant
             * saat membuat package.
             */
            'account_id' => [
                Rule::requiredIf(
                    $loginUser->role === 'SUPER_ADMIN'
                ),
                'nullable',
                'exists:accounts,id',
            ],
        ]);

        $accountId =
            $loginUser->role === 'SUPER_ADMIN'
                ? $validated['account_id']
                : $loginUser->account_id;

        ServicePackage::create([
            'account_id' =>
                $accountId,

            'package_code' =>
                $validated['package_code'],

            'name' =>
                $validated['name'],

            'description' =>
                $validated['description'] ?? null,

            'price' =>
                $validated['price'],

            'tax' =>
                $validated['tax'] ?? 0,

            'group_name' =>
                $validated['group_name'],

            'mikrotik_profile' =>
                $validated['mikrotik_profile'],

            'upload_rate' =>
                $validated['upload_rate'],

            'download_rate' =>
                $validated['download_rate'],

            'priority' =>
                $validated['priority'] ?? null,

            'status' =>
                $validated['status'] ?? 'ACTIVE',
        ]);

        return back()->with(
            'success',
            'Package created successfully'
        );
    }

    /**
     * Memperbarui package.
     */
    public function update(
        Request $request,
        $id
    ) {
        $package =
            $this->findPackageForCurrentUser($id);

        $loginUser = auth()->user();

        $validated = $request->validate([
            'package_code' => [
                'required',
                'string',
                'max:100',

                Rule::unique(
                    'service_packages',
                    'package_code'
                )
                    ->ignore($package->id)
                    ->where(function ($query) use (
                        $package
                    ) {
                        return $query->where(
                            'account_id',
                            $package->account_id
                        );
                    }),
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'upload_rate' => [
                'required',
                'string',
                'max:100',
            ],

            'download_rate' => [
                'required',
                'string',
                'max:100',
            ],

            'price' => [
                'required',
                'numeric',
                'min:0',
            ],

            'tax' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'group_name' => [
                'required',
                'string',
                'max:255',
            ],

            'mikrotik_profile' => [
                'required',
                'string',
                'max:255',
            ],

            'priority' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'status' => [
                'nullable',
                Rule::in([
                    'ACTIVE',
                    'INACTIVE',
                ]),
            ],

            /*
             * SUPER_ADMIN boleh memindahkan package
             * ke tenant lain.
             */
            'account_id' => [
                Rule::requiredIf(
                    $loginUser->role === 'SUPER_ADMIN'
                ),
                'nullable',
                'exists:accounts,id',
            ],
        ]);

        $updateData = [
            'package_code' =>
                $validated['package_code'],

            'name' =>
                $validated['name'],

            'description' =>
                $validated['description'] ?? null,

            'upload_rate' =>
                $validated['upload_rate'],

            'download_rate' =>
                $validated['download_rate'],

            'price' =>
                $validated['price'],

            'tax' =>
                $validated['tax'] ?? 0,

            'group_name' =>
                $validated['group_name'],

            'mikrotik_profile' =>
                $validated['mikrotik_profile'],

            'priority' =>
                $validated['priority'] ?? null,

            'status' =>
                $validated['status'] ?? 'ACTIVE',
        ];

        if ($loginUser->role === 'SUPER_ADMIN') {
            $updateData['account_id'] =
                $validated['account_id'];
        }

        $package->update($updateData);

        return back()->with(
            'success',
            'Package updated successfully'
        );
    }

    /**
     * Menghapus package.
     */
    public function destroy($id)
    {
        $package =
            $this->findPackageForCurrentUser($id);

        /*
         * Sebaiknya cegah hapus jika package
         * masih digunakan customer service.
         */
        if (
            method_exists($package, 'services')
            && $package->services()->exists()
        ) {
            return back()->with(
                'error',
                'Package is still used by customer services'
            );
        }

        $package->delete();

        return back()->with(
            'success',
            'Package deleted successfully'
        );
    }

    /**
     * Filter package berdasarkan tenant.
     */
    private function applyTenantFilter(
        Builder $query
    ): Builder {
        $loginUser = auth()->user();

        if ($loginUser->role === 'SUPER_ADMIN') {
            return $query;
        }

        if (is_null($loginUser->account_id)) {
            abort(
                403,
                'User is not connected to an account'
            );
        }

        return $query->where(
            $query->getModel()->qualifyColumn(
                'account_id'
            ),
            $loginUser->account_id
        );
    }

    /**
     * Mencari package yang boleh diakses user login.
     */
    private function findPackageForCurrentUser(
        $id
    ): ServicePackage {
        $query = ServicePackage::query();

        $this->applyTenantFilter($query);

        return $query->findOrFail($id);
    }
}