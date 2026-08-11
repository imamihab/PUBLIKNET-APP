<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WhatsAppTemplateDefaultSeeder extends Seeder
{
    public static function templates(): array
    {
        return [
            [
                'name' => 'Invoice Reminder',
                'code' => 'INVOICE_REMINDER',
                'message' => 'Yth. {customer_name}, tagihan Anda sebesar {amount} akan jatuh tempo pada {due_date}.',
                'is_active' => true,
            ],
            [
                'name' => 'Payment Confirmation',
                'code' => 'PAYMENT_CONFIRMATION',
                'message' => 'Pembayaran invoice {invoice_number} telah kami terima. Terima kasih.',
                'is_active' => true,
            ],
            [
                'name' => 'Service Suspension',
                'code' => 'SERVICE_SUSPENSION',
                'message' => 'Layanan Anda telah ditangguhkan karena tagihan belum dibayar.',
                'is_active' => true,
            ],
            [
                'name' => 'Service Activation',
                'code' => 'SERVICE_ACTIVATION',
                'message' => 'Layanan Anda telah aktif kembali. Terima kasih.',
                'is_active' => true,
            ],
        ];
    }

    public static function createForAccount(int $accountId): void
    {
        foreach (self::templates() as $template) {
            DB::table('whatsapp_templates')->updateOrInsert(
                [
                    'account_id' => $accountId,
                    'code' => $template['code'],
                ],
                [
                    'name' => $template['name'],
                    'message' => $template['message'],
                    'is_active' => $template['is_active'],
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }

    public function run(): void
    {
        $accountIds = DB::table('accounts')
            ->pluck('id');

        foreach ($accountIds as $accountId) {
            self::createForAccount($accountId);
        }
    }
}