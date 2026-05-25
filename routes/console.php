<?php

use App\Jobs\ProcessNotificationOutboxJob;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::job(new ProcessNotificationOutboxJob)->everyFiveMinutes();

Artisan::command('notifications:process-outbox', function () {
    (new ProcessNotificationOutboxJob)->handle();
    $this->info('Bildirim outbox işlendi.');
})->purpose('Bekleyen bildirimleri işle (stub)');
