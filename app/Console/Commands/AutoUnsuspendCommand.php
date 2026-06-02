<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\CustomerService;

class AutoUnsuspendCommand extends Command
{
    protected $signature =
        'billing:auto-unsuspend';

    protected $description =
        'Auto unsuspend paid customer';

    public function handle()
    {
        $services = CustomerService::where(
            'member_status',
            'SUSPEND'
        )->get();

        foreach ($services as $service) {

            $unpaidInvoice =
                $service->customer
                ->invoices()
                ->where(
                    'status',
                    'UNPAID'
                )
                ->exists();

            // no unpaid invoice
            if (!$unpaidInvoice) {

                $service->update([

                    'member_status' =>
                        'ACTIVE'

                ]);

                $this->info(
                    'Unsuspended: '
                    . $service->customer->full_name
                );
            }
        }

        $this->info(
            'Auto unsuspend completed'
        );
    }
}