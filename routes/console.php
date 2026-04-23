<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Scheduler marketplace
Schedule::command('orders:cancel-expired')->everyFiveMinutes();
Schedule::command('orders:poll-tracking')->everyThirtyMinutes();