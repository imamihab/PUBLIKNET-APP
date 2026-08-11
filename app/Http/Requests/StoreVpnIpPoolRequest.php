<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreVpnIpPoolRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check()
            && auth()->user()->role === 'SUPER_ADMIN';
    }

    public function rules(): array
    {
        return [
            'vpn_server_id' => [
                'required',
                'integer',
                Rule::exists('vpn_servers', 'id'),
            ],

            'name' => [
                'required',
                'string',
                'max:150',
            ],

            'network_cidr' => [
                'required',
                'string',
                'max:50',
                'regex:/^\d{1,3}(\.\d{1,3}){3}\/([1-9]|[12][0-9]|30)$/',
            ],

            'local_ip' => [
                'required',
                'ipv4',
            ],

            'allocation_start' => [
                'nullable',
                'ipv4',
            ],

            'allocation_end' => [
                'nullable',
                'ipv4',
            ],

            'dns_primary' => [
                'nullable',
                'ipv4',
            ],

            'dns_secondary' => [
                'nullable',
                'ipv4',
            ],

            'status' => [
                'required',
                Rule::in([
                    'ACTIVE',
                    'INACTIVE',
                ]),
            ],

            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if (
                    !$this->filled('vpn_server_id')
                    || !$this->filled('network_cidr')
                ) {
                    return;
                }

                $exists = \App\Models\VpnIpPool::query()
                    ->where(
                        'vpn_server_id',
                        $this->integer('vpn_server_id')
                    )
                    ->where(
                        'network_cidr',
                        $this->string('network_cidr')->toString()
                    )
                    ->exists();

                if ($exists) {
                    $validator->errors()->add(
                        'network_cidr',
                        'CIDR tersebut sudah terdaftar pada VPN Server yang dipilih.'
                    );
                }
            },
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim(
                (string) $this->name
            ),

            'network_cidr' => trim(
                (string) $this->network_cidr
            ),

            'local_ip' => trim(
                (string) $this->local_ip
            ),

            'allocation_start' => $this->filled('allocation_start')
                ? trim((string) $this->allocation_start)
                : null,

            'allocation_end' => $this->filled('allocation_end')
                ? trim((string) $this->allocation_end)
                : null,

            'dns_primary' => $this->filled('dns_primary')
                ? trim((string) $this->dns_primary)
                : null,

            'dns_secondary' => $this->filled('dns_secondary')
                ? trim((string) $this->dns_secondary)
                : null,

            'status' => strtoupper(
                trim(
                    (string) (
                        $this->status
                        ?: 'ACTIVE'
                    )
                )
            ),

            'description' => $this->filled('description')
                ? trim((string) $this->description)
                : null,
        ]);
    }

    public function messages(): array
    {
        return [
            'vpn_server_id.required' =>
                'VPN Server wajib dipilih.',

            'vpn_server_id.exists' =>
                'VPN Server tidak ditemukan.',

            'name.required' =>
                'Nama IP Pool wajib diisi.',

            'network_cidr.required' =>
                'Network CIDR wajib diisi.',

            'network_cidr.regex' =>
                'Format CIDR harus seperti 192.168.0.0/24.',

            'local_ip.required' =>
                'Local IP wajib diisi.',

            'local_ip.ipv4' =>
                'Local IP harus berupa alamat IPv4.',

            'allocation_start.ipv4' =>
                'Allocation start harus berupa alamat IPv4.',

            'allocation_end.ipv4' =>
                'Allocation end harus berupa alamat IPv4.',
        ];
    }
}