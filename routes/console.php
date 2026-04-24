<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| Scheduled Tasks
|--------------------------------------------------------------------------
|
| Run every minute to check for push notifications whose scheduled_at
| time has arrived and dispatch them to the queue.
|
*/

Schedule::command('notifications:dispatch-scheduled')
    ->everyMinute()
    ->withoutOverlapping()
    ->runInBackground();

/*
|--------------------------------------------------------------------------
| Gym Management Automation
|--------------------------------------------------------------------------
*/

// Update active members to expired if date has passed
Schedule::command('gym:update-status')->daily();

// Send email reminders 3 days before expiry
Schedule::command('gym:send-reminders')->daily();
