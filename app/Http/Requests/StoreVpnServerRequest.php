<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreVpnServerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check()
            && auth()->user()->role === 'SUPER_ADMIN';
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:100',
            ],

            'code' => [
                'required',
                'string',
                'max:50',
                'regex:/^[A-Z0-9_-]+$/',
                Rule::unique(
                    'vpn_servers',
                    'code'
                ),
            ],

            'host' => [
                'nullable',
                'string',
                'max:255',
            ],

            'api_port' => [
                'required',
                'integer',
                'min:1',
                'max:65535',
            ],

            'api_ssl' => [
                'nullable',
                'boolean',
            ],

            'api_username' => [
                'nullable',
                'string',
                'max:100',
            ],

            'api_password' => [
                'nullable',
                'string',
                'max:255',
            ],

            'default_protocol' => [
                'required',
                Rule::in([
                    'L2TP',
                    'SSTP',
                ]),
            ],

            'local_address' => [
                'nullable',
                'ip',
            ],

            'profile_name' => [
                'nullable',
                'string',
                'max:100',
            ],

            'sstp_domain' => [
                'nullable',
                'string',
                'max:255',
            ],

            'sstp_port' => [
                'required',
                'integer',
                'min:1',
                'max:65535',
            ],

            'l2tp_port' => [
                'required',
                'integer',
                'min:1',
                'max:65535',
            ],

            'status' => [
                'required',
                Rule::in([
                    'DRAFT',
                    'ACTIVE',
                    'DISABLED',
                ]),
            ],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' =>
                trim((string) $this->name),

            'code' =>
                strtoupper(
                    trim((string) $this->code)
                ),

            'host' =>
                $this->filled('host')
                    ? trim((string) $this->host)
                    : null,

            'api_ssl' =>
                $this->boolean('api_ssl'),

            'api_username' =>
                $this->filled('api_username')
                    ? trim((string) $this->api_username)
                    : null,

            'local_address' =>
                $this->filled('local_address')
                    ? trim((string) $this->local_address)
                    : null,

            'profile_name' =>
                $this->filled('profile_name')
                    ? trim((string) $this->profile_name)
                    : null,

            'sstp_domain' =>
                $this->filled('sstp_domain')
                    ? trim((string) $this->sstp_domain)
                    : null,
        ]);
    }

    public function messages(): array
    {
        return [
            'code.regex' =>
                'Code hanya boleh berisi huruf besar, angka, underscore, dan tanda minus.',

            'code.unique' =>
                'Code VPN server sudah digunakan.',
        ];
    }
}