<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MyAccountController extends Controller
{
    public function index()
    {
        return view(
            'settings.account.index'
        );
    }

    public function update(
        Request $request
    )
    {
        $request->validate([

            'name' =>
                'required',

            'email' =>
                'required|email'

        ]);

        $user = auth()->user();

        $user->update([

            'name' =>
                $request->name,

            'email' =>
                $request->email

        ]);

        if (
            $request->filled(
                'password'
            )
        ) {

            $user->update([

                'password' =>
                    Hash::make(
                        $request->password
                    )

            ]);

        }

        return back()
            ->with(
                'success',
                'Account updated successfully'
            );
    }
}