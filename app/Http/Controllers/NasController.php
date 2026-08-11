<?php

namespace App\Http\Controllers;

use App\Models\Nas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Throwable;

class NasController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if (
            $user->role !== 'SUPER_ADMIN'
            && is_null($user->account_id)
        ) {
            abort(
                403,
                'User is not connected to an account'
            );
        }

        $nasQuery = Nas::query()
            ->latest();

        if ($user->role !== 'SUPER_ADMIN') {
            $nasQuery->where(
                'account_id',
                $user->account_id
            );
        }

        $nas = $nasQuery->get();

        return view(
            'settings.nas.index',
            compact('nas')
        );
    }

    public function store(Request $request)
    {
        $loginUser = auth()->user();

        if (!$loginUser) {
            abort(
                401,
                'Unauthenticated'
            );
        }

        if ($loginUser->role === 'SUPER_ADMIN') {
            $accountId = $request->input(
                'account_id'
            );

            if (!$accountId) {
                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'Pilih tenant untuk Router NAS.'
                    );
            }
        } else {
            if (is_null($loginUser->account_id)) {
                abort(
                    403,
                    'User is not connected to an account'
                );
            }

            $accountId = $loginUser->account_id;
        }

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
            ],

            'short_name' => [
                'required',
                'string',
                'max:50',

                Rule::unique(
                    'nas',
                    'short_name'
                )->where(
                    function ($query) use (
                        $accountId
                    ) {
                        return $query->where(
                            'account_id',
                            $accountId
                        );
                    }
                ),
            ],

            'ip_address' => [
                'required',
                'ip',
                'max:45',
                'unique:nas,ip_address',
            ],

            'radius_secret' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
                'max:255',
            ],
        ]);

        $applicationNas = null;
        $radiusNasId = null;

        try {
            $existingRadiusNas = DB::connection('radius')
                ->table('nas')
                ->where(
                    'nasname',
                    $validated['ip_address']
                )
                ->first();

            if ($existingRadiusNas) {
                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'IP NAS sudah terdaftar pada database Radius.'
                    );
            }

            DB::beginTransaction();

            $applicationNas = Nas::create([
                'account_id' => $accountId,
                'name' => $validated['name'],
                'short_name' => $validated['short_name'],
                'ip_address' => $validated['ip_address'],
                'radius_secret' => $validated['radius_secret'],
                'description' =>
                    $validated['description']
                    ?? null,
                'status' => 'OFFLINE',
            ]);

            $radiusNasId = DB::connection('radius')
                ->table('nas')
                ->insertGetId([
                    'nasname' =>
                        $validated['ip_address'],

                    'shortname' =>
                        $validated['short_name'],

                    'type' => 'mikrotik',

                    'ports' => null,

                    'secret' =>
                        $validated['radius_secret'],

                    'server' => null,

                    'community' => null,

                    'description' =>
                        $validated['description']
                        ?? $validated['name'],

                    'account_id' => $accountId,

                    'vpn_connection_id' => null,
                ]);

            DB::commit();

            return redirect()
                ->route('settings.nas.index')
                ->with(
                    'success',
                    'Router NAS berhasil disimpan.'
                );
        } catch (Throwable $exception) {
            DB::rollBack();

            if ($radiusNasId) {
                DB::connection('radius')
                    ->table('nas')
                    ->where(
                        'id',
                        $radiusNasId
                    )
                    ->delete();
            }

            if (
                $applicationNas
                && $applicationNas->exists
            ) {
                $applicationNas->delete();
            }

            report($exception);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Gagal menyimpan Router NAS: '
                    . $exception->getMessage()
                );
        }
    }

    public function destroy($id)
{
    $loginUser = auth()->user();

    if (!$loginUser) {
        abort(
            401,
            'Unauthenticated'
        );
    }

    $nasQuery = Nas::query();

    if ($loginUser->role !== 'SUPER_ADMIN') {
        if (is_null($loginUser->account_id)) {
            abort(
                403,
                'User is not connected to an account'
            );
        }

        $nasQuery->where(
            'account_id',
            $loginUser->account_id
        );
    }

    $applicationNas = $nasQuery->findOrFail($id);

    try {
        /*
        |--------------------------------------------------------------------------
        | CARI NAS PADA DATABASE RADIUS
        |--------------------------------------------------------------------------
        |
        | Gunakan nasname/IP sebagai penghubung karena ID tabel nas pada
        | database aplikasi berbeda dengan ID tabel nas database Radius.
        |
        | Jangan wajibkan account_id pada pencarian karena data NAS lama
        | mungkin masih mempunyai account_id NULL.
        */

        $radiusNas = DB::connection('radius')
            ->table('nas')
            ->where(
                'nasname',
                $applicationNas->ip_address
            )
            ->first();

        if ($radiusNas) {
            /*
            |--------------------------------------------------------------------------
            | CEK APAKAH NAS MASIH DIGUNAKAN
            |--------------------------------------------------------------------------
            */

            $radiusUserExists =
                DB::connection('radius')
                    ->table('radcheck')
                    ->where(
                        'nas_id',
                        $radiusNas->id
                    )
                    ->exists()
                ||
                DB::connection('radius')
                    ->table('radreply')
                    ->where(
                        'nas_id',
                        $radiusNas->id
                    )
                    ->exists()
                ||
                DB::connection('radius')
                    ->table('radusergroup')
                    ->where(
                        'nas_id',
                        $radiusNas->id
                    )
                    ->exists();

            if ($radiusUserExists) {
                return back()->with(
                    'error',
                    'Router NAS tidak dapat dihapus karena masih digunakan oleh akun PPP.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | HAPUS NAS DATABASE RADIUS
            |--------------------------------------------------------------------------
            */

            DB::connection('radius')
                ->table('nas')
                ->where(
                    'id',
                    $radiusNas->id
                )
                ->delete();

            /*
            |--------------------------------------------------------------------------
            | VERIFIKASI PENGHAPUSAN RADIUS
            |--------------------------------------------------------------------------
            */

            $radiusNasStillExists =
                DB::connection('radius')
                    ->table('nas')
                    ->where(
                        'id',
                        $radiusNas->id
                    )
                    ->exists();

            if ($radiusNasStillExists) {
                throw new \RuntimeException(
                    'NAS gagal dihapus dari database Radius.'
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | HAPUS NAS DATABASE APLIKASI
        |--------------------------------------------------------------------------
        |
        | Dilakukan setelah penghapusan Radius berhasil agar tidak terjadi
        | kondisi NAS aplikasi hilang tetapi NAS Radius masih tertinggal.
        */

        $applicationNas->delete();

        return redirect()
            ->route('settings.nas.index')
            ->with(
                'success',
                'Router NAS berhasil dihapus dari aplikasi dan Radius.'
            );
    } catch (Throwable $exception) {
        report($exception);

        return back()->with(
            'error',
            'Gagal menghapus Router NAS: '
            . $exception->getMessage()
        );
    }
    }
}