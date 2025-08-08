<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Jobs\QueueDueTomorrowRemindersJob;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Schedule daily reminders for tasks due tomorrow
Schedule::job(new QueueDueTomorrowRemindersJob())
    ->dailyAt('09:00');
