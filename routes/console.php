<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;


Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command(
    'billing:generate'
)->daily();



Schedule::command(
    'billing:send-reminder'
)->everyMinute();

Schedule::command(
    'billing:auto-suspend'
)->hourly();

Schedule::command(
    'billing:auto-unsuspend'
)->everyFiveMinutes();
