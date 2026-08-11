<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class WebLoginController extends Controller
{
    /**
     * Tampilkan halaman login.
     */
    public function loginPage(): View
    {
        return view('auth.login');
    }

    /**
     * Proses login user.
     */
    public function login(
        Request $request
    ): RedirectResponse {
        $credentials = $request->validate([
            'email' => [
                'required',
                'email',
            ],

            'password' => [
                'required',
                'string',
            ],
        ]);

        if (!Auth::attempt($credentials)) {
            return back()
                ->withErrors([
                    'email' =>
                        'Email atau password tidak valid.',
                ])
                ->onlyInput('email');
        }

        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | SUPER ADMIN
        |--------------------------------------------------------------------------
        |
        | SUPER_ADMIN tidak terikat tenant dan tetap dapat login.
        |
        */

        if ($user->role === 'SUPER_ADMIN') {
            $request
                ->session()
                ->regenerate();

            return redirect()
                ->intended('/dashboard');
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI TENANT
        |--------------------------------------------------------------------------
        |
        | Semua user selain SUPER_ADMIN wajib memiliki account_id
        | dan tenant dengan status ACTIVE.
        |
        */

        $user->loadMissing('account');

        if (!$user->account_id || !$user->account) {
            $this->logoutInvalidUser(
                $request
            );

            return back()
                ->withErrors([
                    'email' =>
                        'Akun belum terhubung ke tenant.',
                ])
                ->onlyInput('email');
        }

        if (
            strtoupper(
                (string) $user->account->status
            )
            !==
            'ACTIVE'
        ) {
            $this->logoutInvalidUser(
                $request
            );

            return back()
                ->withErrors([
                    'email' =>
                        'Tenant sedang tidak aktif. Hubungi administrator platform.',
                ])
                ->onlyInput('email');
        }

        $request
            ->session()
            ->regenerate();

        return redirect()
            ->intended('/dashboard');
    }

    /**
     * Logout user.
     */
    public function logout(
        Request $request
    ): RedirectResponse {
        Auth::logout();

        $request
            ->session()
            ->invalidate();

        $request
            ->session()
            ->regenerateToken();

        return redirect('/login');
    }

    /**
     * Bersihkan autentikasi user yang gagal
     * melewati validasi tenant.
     */
    private function logoutInvalidUser(
        Request $request
    ): void {
        Auth::logout();

        $request
            ->session()
            ->invalidate();

        $request
            ->session()
            ->regenerateToken();
    }
}