<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Services\SettingService;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        SettingService::set(
            'company_name',
            'PT Publik Teknologi Solusi',
            'general'
        );

        SettingService::set(
            'invoice_prefix',
            'INV',
            'billing'
        );

        SettingService::set(
            'timezone',
            'Asia/Jakarta',
            'general'
        );

        SettingService::set(
            'currency',
            'IDR',
            'general'
        );
    }
}