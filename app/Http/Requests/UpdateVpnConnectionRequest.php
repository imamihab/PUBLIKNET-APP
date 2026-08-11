<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateVpnConnectionRequest extends FormRequest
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
        $vpnConnection = $this->route('vpnConnection');

        return [
            'connection_name' => [
                'required',
                'string',
                'max:150',
            ],

            'username' => [
                'required',
                'string',
                'max:100',
                'regex:/^[A-Za-z0-9._-]+$/',

                Rule::unique(
                    'vpn_connections',
                    'username'
                )->ignore($vpnConnection?->id),
            ],

            'password' => [
                'nullable',
                'string',
                'min:8',
                'max:255',
            ],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'connection_name' => trim(
                (string) $this->connection_name
            ),

            'username' => trim(
                (string) $this->username
            ),
        ]);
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

            'password.min' =>
                'Password VPN minimal 8 karakter.',
        ];
    }
}