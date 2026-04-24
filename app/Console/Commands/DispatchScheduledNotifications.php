<?php

namespace App\Console\Commands;

use App\Jobs\SendPushNotificationJob;
use App\Models\PushNotification;
use Illuminate\Console\Command;

class DispatchScheduledNotifications extends Command
{
    protected $signature   = 'notifications:dispatch-scheduled';
    protected $description = 'Dispatch all push notifications whose scheduled_at time has arrived.';

    public function handle(): int
    {
        $due = PushNotification::scheduled()->get();

        if ($due->isEmpty()) {
            $this->info('No scheduled notifications due at this time.');
            return self::SUCCESS;
        }

        $this->info("Found {$due->count()} notification(s) to dispatch.");

        foreach ($due as $notification) {
            // Mark as pending before dispatching to prevent double-dispatch
            $notification->update(['status' => PushNotification::STATUS_PENDING]);

            SendPushNotificationJob::dispatch($notification);

            $this->line("  → Dispatched notification #{$notification->id}: {$notification->title}");
        }

        $this->info('Done.');

        return self::SUCCESS;
    }
}
