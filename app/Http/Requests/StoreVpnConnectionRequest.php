<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreVpnConnectionRequest extends FormRequest
{
    public function authorize(): bool
{
    $user = $this->user();

    if (!$user) {
        return false;
    }

    return $user->hasRole('SUPER_ADMIN')
        || $user->hasRole('ADMIN')
        || $user->role === 'SUPER_ADMIN'
        || $user->role === 'ADMIN';
}

    public function rules(): array
{
    $rules = [
        'connection_name' => [
            'required',
            'string',
            'max:255',
        ],

        'username' => [
            'required',
            'string',
            'max:255',
            'unique:vpn_connections,username',
        ],

        'password' => [
            'required',
            'string',
            'min:8',
        ],
    ];

    if ($this->user()?->hasRole('SUPER_ADMIN')) {
        $rules['account_id'] = [
            'required',
            'integer',
            'exists:accounts,id',
        ];
    }

    return $rules;
}

    public function messages(): array
    {
        return [
            'connection_name.required' =>
                'Nama VPN wajib diisi.',

            'username.required' =>
                'Username VPN wajib diisi.',

            'username.unique' =>
                'Username VPN sudah digunakan.',

            'username.regex' =>
                'Username hanya boleh berisi huruf, angka, titik, underscore, dan tanda minus.',

            'password.required' =>
                'Password VPN wajib diisi.',

            'password.min' =>
                'Password VPN minimal 8 karakter.',
        ];
    }
}