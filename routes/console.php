<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(
        Inspiring::quote()
    );
})->purpose(
    'Display an inspiring quote'
);

Schedule::command(
    'billing:generate'
)
    ->dailyAt('00:00')
    ->withoutOverlapping();

Schedule::command(
    'billing:send-reminder'
)
    ->dailyAt('08:00')
    ->withoutOverlapping();

Schedule::command(
    'billing:auto-suspend'
)
    ->hourly()
    ->withoutOverlapping();

Schedule::command(
    'billing:auto-unsuspend'
)
    ->everyFiveMinutes()
    ->withoutOverlapping();

Schedule::command(
    'subscriptions:update-statuses --grace-days=3'
)
    ->hourly()
    ->withoutOverlapping();

Schedule::command(
    'subscriptions:generate-renewal-invoices --days-before=7'
)
    ->dailyAt('00:05')
    ->withoutOverlapping();